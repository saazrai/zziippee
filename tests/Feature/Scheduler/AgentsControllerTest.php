<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\User;
use App\Models\Worksheet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::firstOrCreate(['name' => 'access admin panel']);
    Permission::firstOrCreate(['name' => 'manage catalog']);

    $role = Role::firstOrCreate(['name' => 'admin']);
    $role->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->admin = User::factory()->create();
    $this->admin->assignRole($role);
});

test('agents index renders registered agents and pending tasks from db', function () {
    Agent::create([
        'name' => 'agent-online',
        'api_token_hash' => hash('sha256', 'token-online'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate', 'validate'],
        'last_seen_at' => now(),
    ]);

    $vendor = InventoryVendor::factory()->create(['name' => 'ISC2']);
    $course = InventoryCourse::factory()->create(['inventory_vendor_id' => $vendor->id, 'name' => 'CISSP']);
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id, 'title' => 'D1 Questions']);

    AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 5,
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.inventory.agents.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn (Assert $page) => $page
        ->component('Admin/Inventory/Agents')
        ->has('agents', 1)
        ->where('agents.0.name', 'agent-online')
        ->where('agents.0.status', 'online')
        ->has('pending_tasks', 1)
        ->where('pending_tasks.0.type', 'generate')
        ->where('pending_tasks.0.worksheet.title', 'D1 Questions')
        ->where('pending_tasks.0.worksheet.course.name', 'CISSP')
    );
});

test('agents index excludes non-pending tasks', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Completed,
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.inventory.agents.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Admin/Inventory/Agents')
        ->has('pending_tasks', 0)
    );
});

test('admin can create a pending agent and receive an enrollment code', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.inventory.agents.store'), [
        'name' => 'macbook-pro-01',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');
    $response->assertSessionHas('enrollment_code');

    $agent = Agent::where('name', 'macbook-pro-01')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Pending)
        ->and($agent->enrollment_code_hash)->not->toBeNull()
        ->and(session('enrollment_code'))->toStartWith("{$agent->id}|");
});

test('admin can reset enrollment for an agent revoking token and releasing tasks', function () {
    $agent = Agent::create([
        'name' => 'macbook-pro-02',
        'api_token_hash' => hash('sha256', 'old-secret'),
        'status' => AgentStatus::Online,
    ]);

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);
    $task = AgentTask::create([
        'agent_id' => $agent->id,
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Assigned,
    ]);

    $response = $this->actingAs($this->admin)->post(route('admin.inventory.agents.reset-enrollment', $agent));

    $response->assertRedirect();
    $response->assertSessionHas('success');
    $response->assertSessionHas('enrollment_code');

    $agent->refresh();
    $task->refresh();

    expect($agent->api_token_hash)->toBeNull()
        ->and($agent->status)->toBe(AgentStatus::Pending)
        ->and($agent->enrollment_code_hash)->not->toBeNull()
        ->and(session('enrollment_code'))->toStartWith("{$agent->id}|")
        ->and($task->status)->toBe(AgentTaskStatus::Pending)
        ->and($task->agent_id)->toBeNull();
});
