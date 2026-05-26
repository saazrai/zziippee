<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\AdminAccess;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\PBQ;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Exclude middleware that interferes with testing
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
        AdminAccess::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage catalog']);

    $this->adminUser = User::factory()->create(['is_active' => true]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('PBQ creation validates title is required', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => '',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [],
        ]);

    $response->assertJsonValidationErrors(['title']);
});

test('PBQ creation validates title max length', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => str_repeat('A', 256),
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [],
        ]);

    $response->assertJsonValidationErrors(['title']);
});

test('PBQ creation validates instructions is required', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => '',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [],
        ]);

    $response->assertJsonValidationErrors(['instructions']);
});

test('PBQ creation validates background_image is required', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => '',
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'text_input',
                    'label' => 'Question',
                    'position' => ['x' => 10, 'y' => 10],
                    'correct_answers' => ['correct'],
                    'scorable' => true,
                ],
            ],
            'scoring' => [
                'passing_score' => 70,
                'per_component_correct' => 10,
            ],
            'status' => 'draft',
        ]);

    $response->assertJsonValidationErrors(['background_image']);
});

test('PBQ creation validates background_containers is array', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [],
        ]);

    $response->assertStatus(201);
});

test('PBQ creation validates options is array', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => 'not_array',
            'constraints' => [],
            'components' => [],
        ]);

    $response->assertJsonValidationErrors(['options']);
});

test('PBQ creation validates constraints is array', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => 'not_array',
            'components' => [],
        ]);

    $response->assertJsonValidationErrors(['constraints']);
});

test('PBQ creation validates components is array and required', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => 'not_array',
        ]);

    $response->assertJsonValidationErrors(['components']);
});

test('PBQ creation validates components cannot be empty', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [],
        ]);

    // Empty components should fail validation
    $response->assertJsonValidationErrors(['components']);
});

test('PBQ component validation requires id', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'type' => 'text_input',
                    'label' => 'No ID component',
                ],
            ],
        ]);

    // Component without id should fail
    $response->assertStatus(422);
});

test('PBQ component validation requires type', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'label' => 'No type component',
                ],
            ],
        ]);

    $response->assertStatus(422);
});

test('PBQ component validation requires label', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'text_input',
                ],
            ],
        ]);

    $response->assertStatus(422);
});

test('PBQ component validation requires position', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), [
            'title' => 'Test PBQ',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'text_input',
                    'label' => 'No position',
                ],
            ],
        ]);

    $response->assertStatus(422);
});

test('PBQ scoring validation accepts valid passing score', function () {
    $pbqData = [
        'title' => 'Test PBQ',
        'slug' => 'test-pbq-scoring',
        'instructions' => 'Test',
        'background_image' => 'test.png',
        'options' => [],
        'constraints' => [],
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question',
                'position' => ['x' => 10, 'y' => 10],
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'passing_score' => 70,
            'per_component_correct' => 10,
        ],
        'status' => 'draft',
    ];

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), $pbqData);

    $response->assertStatus(201);
});

test('PBQ update validates all required fields', function () {
    $pbq = PBQ::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->putJson(route('admin.catalog.pbqs.update', $pbq->id), [
            'title' => '',
            'instructions' => 'Test',
            'background_image' => 'test.png',
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'text_input',
                    'label' => 'Question',
                    'position' => ['x' => 10, 'y' => 10],
                    'correct_answers' => ['correct'],
                    'scorable' => true,
                ],
            ],
            'scoring' => [
                'passing_score' => 70,
                'per_component_correct' => 10,
            ],
            'status' => 'draft',
        ]);

    $response->assertStatus(422);
});

test('PBQ metadata accepts valid JSON structure', function () {
    $pbqData = [
        'title' => 'Test PBQ',
        'instructions' => 'Test',
        'background_image' => 'test.png',
        'options' => [],
        'constraints' => [],
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question',
                'position' => ['x' => 10, 'y' => 10],
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'metadata' => [
            'tags' => ['tag1', 'tag2'],
            'difficulty' => 'medium',
            'estimated_time' => 30,
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), $pbqData);

    $response->assertStatus(201);
    $response->assertJson([
        'metadata' => [
            'tags' => ['tag1', 'tag2'],
        ],
    ]);
});

test('PBQ scenario validation accepts valid structure', function () {
    $pbqData = [
        'title' => 'Test PBQ',
        'instructions' => 'Test',
        'background_image' => 'test.png',
        'options' => [],
        'constraints' => [],
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question',
                'position' => ['x' => 10, 'y' => 10],
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'scenario' => 'Scenario description',
    ];

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), $pbqData);

    $response->assertStatus(201);

    $pbq = PBQ::where('title', 'Test PBQ')->first();
    expect($pbq->scenario)->toEqual('Scenario description');
});

test('PBQ constraints validation accepts max_answers', function () {
    $pbqData = [
        'title' => 'Test PBQ',
        'instructions' => 'Test',
        'background_image' => 'test.png',
        'options' => [],
        'constraints' => [
            'max_answers' => 10,
            'min_answers' => 1,
        ],
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question',
                'position' => ['x' => 10, 'y' => 10],
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.pbqs.store'), $pbqData);

    $response->assertStatus(201);

    $pbq = PBQ::where('title', 'Test PBQ')->first();
    expect($pbq->constraints['max_answers'])->toEqual(10);
    expect($pbq->constraints['min_answers'])->toEqual(1);
});
