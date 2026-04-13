<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Models\PBQ;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Storage::fake('public');

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage pbqs']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage pbqs']);

    $this->adminUser = User::factory()->create(['is_active' => true]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users are redirected to login', function () {
    $response = $this->get(route('admin.pbqs.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.pbqs.index'));

    $response->assertStatus(403);
});

test('admin users can access PBQ index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.pbqs.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('pbqs'));
});

test('admin users can create PBQ via store endpoint', function () {
    $pbqData = [
        'title' => 'Test PBQ',
        'description' => 'A test performance-based question',
        'instructions' => '<p>Complete all components.</p>',
        'background_image' => 'storage/pbq/backgrounds/test.png',
        'background_containers' => [
            'use_percentage' => true,
            'width' => 800,
            'height' => 600,
        ],
        'options' => [
            ['id' => 'opt_1', 'label' => 'Option 1'],
            ['id' => 'opt_2', 'label' => 'Option 2'],
        ],
        'constraints' => [
            'max_answers' => 5,
            'min_answers' => 1,
        ],
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Enter answer',
                'position' => ['x' => 10, 'y' => 10],
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
            'passing_score' => 70,
        ],
        'metadata' => ['tags' => ['test']],
    ];

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.store'), $pbqData);

    $response->assertStatus(201);
    $response->assertJson([
        'success' => true,
        'message' => 'PBQ created successfully.',
    ]);

    $this->assertDatabaseHas('pbqs', [
        'title' => 'Test PBQ',
        'status' => 'draft',
    ]);
});

test('PBQ creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.store'), []);

    $response->assertSessionHasErrors([
        'title',
        'instructions',
        'background_image',
        'background_containers',
        'options',
        'constraints',
        'components',
    ]);
});

test('PBQ creation validates components is array', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'background_containers' => [],
            'options' => [],
            'constraints' => [],
            'components' => 'not_array',
        ]);

    $response->assertSessionHasErrors(['components']);
});

test('admin users can update PBQ', function () {
    $pbq = PBQ::factory()->create([
        'title' => 'Original Title',
        'status' => 'draft',
    ]);

    $updateData = [
        'title' => 'Updated Title',
        'description' => 'Updated description',
        'instructions' => '<p>Updated instructions.</p>',
        'background_image' => 'storage/pbq/backgrounds/updated.png',
        'background_containers' => [
            'use_percentage' => true,
            'width' => 1024,
            'height' => 768,
        ],
        'options' => [
            ['id' => 'opt_1', 'label' => 'New Option'],
        ],
        'constraints' => [
            'max_answers' => 3,
        ],
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Updated',
                'position' => ['x' => 20, 'y' => 20],
                'correct_answers' => ['new_answer'],
                'scorable' => true,
            ],
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.update', $pbq->pbq_id), $updateData);

    $response->assertJson([
        'success' => true,
        'message' => 'PBQ updated successfully.',
    ]);

    $pbq->refresh();
    expect($pbq->title)->toEqual('Updated Title');
    expect($pbq->description)->toEqual('Updated description');
});

test('admin users can delete PBQ', function () {
    $pbq = PBQ::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->deleteJson(route('admin.pbqs.destroy', $pbq->pbq_id));

    $response->assertJson([
        'success' => true,
        'message' => 'PBQ deleted successfully.',
    ]);

    expect($pbq->fresh())->toBeNull();
});

test('admin users can access PBQ builder', function () {
    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.builder'));

    $response->assertStatus(200);
    $response->assertJson([
        'pbq' => null,
        'builderConfig' => [
            'supportsDragDrop' => true,
            'supportsPercentagePosition' => true,
            'supportsPixelPosition' => true,
            'defaultPositionMode' => 'percentage',
        ],
    ]);
});

test('admin users can access PBQ builder with existing PBQ', function () {
    $pbq = PBQ::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.builder', $pbq->pbq_id));

    $response->assertStatus(200);
    $response->assertJsonFragment(['title' => $pbq->title]);
});

test('admin users can duplicate PBQ', function () {
    $pbq = PBQ::factory()->create([
        'title' => 'Original PBQ',
        'description' => 'Original description',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.duplicate', $pbq->pbq_id));

    $response->assertJson([
        'success' => true,
        'message' => 'PBQ duplicated successfully.',
    ]);

    $this->assertDatabaseHas('pbqs', [
        'title' => 'Original PBQ (Copy)',
    ]);
});

test('PBQ slug is human readable', function () {
    $pbq = PBQ::factory()->create([
        'slug' => 'my-test-pbq',
    ]);

    expect($pbq->slug)->not->toBeEmpty();
    expect($pbq->slug)->toContain('-');
});

test('PBQ pbq_id is auto-generated UUID', function () {
    $pbq = PBQ::factory()->create();

    expect($pbq->pbq_id)->not->toBeNull();
    expect(Str::isUuid($pbq->pbq_id))->toBeTrue();
});

test('admin can preview PBQ', function () {
    $pbq = PBQ::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.preview', $pbq->pbq_id));

    $response->assertStatus(200);
    $response->assertJson([
        'pbq' => [
            'title' => $pbq->title,
            'slug' => $pbq->slug,
        ],
    ]);
});

test('admin can save component position', function () {
    $pbq = PBQ::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.save-component-position', $pbq->pbq_id), [
            'componentId' => 'comp_1',
            'position' => [
                'x' => 50,
                'y' => 50,
                'width' => 200,
                'height' => 100,
            ],
            'usePercentage' => true,
        ]);

    $response->assertJson([
        'success' => true,
        'message' => 'Component position saved.',
    ]);

    $pbq->refresh();
    $components = $pbq->components;
    $updatedComponent = collect($components)->firstWhere('id', 'comp_1');
    expect($updatedComponent['position']['x'])->toEqual(50);
});
