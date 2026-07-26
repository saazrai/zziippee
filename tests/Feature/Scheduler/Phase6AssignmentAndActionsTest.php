<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Enums\WorksheetType;
use App\Events\Scheduler\TaskAvailableEvent;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\InventoryCourse;
use App\Models\User;
use App\Models\Worksheet;
use App\Services\Scheduler\AgentRegistry;
use App\Services\Scheduler\TaskQueue;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->withoutVite();
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

function createCatalogAdminUser(): User
{
    Permission::firstOrCreate(['name' => 'access admin panel']);
    Permission::firstOrCreate(['name' => 'manage catalog']);

    $role = Role::firstOrCreate(['name' => 'admin']);
    $role->givePermissionTo(['access admin panel', 'manage catalog']);

    $user = User::factory()->create();
    $user->assignRole($role);

    return $user;
}

test('worksheet actions generate validate regenerate enqueue respective agent tasks', function () {
    $admin = createCatalogAdminUser();
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $course->id,
        'type' => WorksheetType::Question,
    ]);

    $this->actingAs($admin)
        ->postJson(route('admin.inventory.worksheets.generate', $worksheet))
        ->assertStatus(200)
        ->assertJsonPath('message', 'Generate task enqueued.');

    $this->actingAs($admin)
        ->postJson(route('admin.inventory.worksheets.validate', $worksheet))
        ->assertStatus(200)
        ->assertJsonPath('message', 'Validate task enqueued.');

    $this->actingAs($admin)
        ->postJson(route('admin.inventory.worksheets.regenerate', $worksheet))
        ->assertStatus(200)
        ->assertJsonPath('message', 'Regenerate task enqueued.');

    expect(AgentTask::count())->toBe(3)
        ->and(AgentTask::where('type', AgentTaskType::Generate->value)->exists())->toBeTrue()
        ->and(AgentTask::where('type', AgentTaskType::Validate->value)->exists())->toBeTrue()
        ->and(AgentTask::where('type', AgentTaskType::Regenerate->value)->exists())->toBeTrue();
});

test('assign task endpoint manually assigns task to agent and dispatches TaskAvailableEvent', function () {
    Event::fake([TaskAvailableEvent::class]);

    $admin = createCatalogAdminUser();
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $task = AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
    ]);

    $agent = Agent::create([
        'name' => 'manual-agent',
        'api_token_hash' => hash('sha256', 'manual-token'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate'],
    ]);

    $response = $this->actingAs($admin)
        ->postJson(route('admin.inventory.tasks.assign', $task), [
            'agent_id' => $agent->id,
        ]);

    $response->assertStatus(200)
        ->assertJsonPath('task.status', AgentTaskStatus::Assigned->value)
        ->assertJsonPath('task.agent_id', $agent->id);

    Event::assertDispatched(TaskAvailableEvent::class, function ($event) use ($agent, $task) {
        return $event->agentId === $agent->id && $event->taskId === $task->id;
    });
});

test('dashboard returns live count of online agents and pending tasks from DB', function () {
    $admin = createCatalogAdminUser();
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    Agent::create([
        'name' => 'online-agent-1',
        'api_token_hash' => hash('sha256', 'token-on-1'),
        'status' => AgentStatus::Online,
        'last_seen_at' => now(),
    ]);

    Agent::create([
        'name' => 'offline-agent-2',
        'api_token_hash' => hash('sha256', 'token-off-2'),
        'status' => AgentStatus::Offline,
        'last_seen_at' => now()->subHours(5),
    ]);

    AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
    ]);

    AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Validate,
        'status' => AgentTaskStatus::Pending,
    ]);

    $response = $this->actingAs($admin)
        ->get(route('admin.inventory.dashboard'));

    $response->assertStatus(200);
    $response->assertInertia(fn (Assert $page) => $page
        ->component('admin/Inventory/Dashboard')
        ->where('metrics.agents_online_count', 1)
        ->where('metrics.pending_tasks_count', 2)
    );
});

test('failed task returns to pending within retry cap and can be re-claimed by another agent', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = app(TaskQueue::class);
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate);
    $task->update(['max_attempts' => 3]);

    $registry = app(AgentRegistry::class);
    $agent1 = $registry->createPending('worker-alpha');
    $code1 = $registry->issueEnrollmentCode($agent1);
    $agent1Reg = $this->postJson('/api/agent/register', ['code' => $code1]);
    $token1 = $agent1Reg->json('token');

    $claim1 = $this->withHeader('Authorization', "Bearer {$token1}")
        ->postJson('/api/agent/tasks/claim');

    $taskId = $claim1->json('task.id');

    $failResponse = $this->withHeader('Authorization', "Bearer {$token1}")
        ->postJson("/api/agent/tasks/{$taskId}/result", [
            'status' => 'failed',
            'error' => 'Temporary API timeout',
        ]);

    $failResponse->assertStatus(200)
        ->assertJsonPath('task.status', AgentTaskStatus::Pending->value)
        ->assertJsonPath('task.attempt_count', 1);

    $agent2 = $registry->createPending('worker-beta');
    $code2 = $registry->issueEnrollmentCode($agent2);
    $agent2Reg = $this->postJson('/api/agent/register', ['code' => $code2]);
    $token2 = $agent2Reg->json('token');

    $claim2 = $this->withHeader('Authorization', "Bearer {$token2}")
        ->postJson('/api/agent/tasks/claim');

    $claim2->assertStatus(200)
        ->assertJsonPath('task.id', $taskId)
        ->assertJsonPath('task.attempt_count', 2);
});
