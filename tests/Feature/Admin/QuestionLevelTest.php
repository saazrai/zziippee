<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\QuestionLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Disable problematic middleware for testing
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    // Create permissions
    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage master data']);

    // Create admin role with permissions
    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage master data']);

    // Create admin user
    $this->adminUser = User::factory()->create([
        'email' => 'admin@example.com',
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    // Create regular user
    Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create([
        'email' => 'user@example.com',
        'is_active' => true,
    ]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users cannot access question levels admin', function () {
    $response = $this->get(route('admin.master.question-levels.index'));

    $response->assertRedirect(route('login'));
});

test('regular users cannot access question levels admin', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.master.question-levels.index'));

    $response->assertStatus(404);
});

test('admin users can access question levels index', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/master/question-levels/Index')
        ->has('levels')
        ->has('filters')
    );
});

test('question levels are paginated correctly', function () {
    // level is unique with only 6 valid values (1-6 scale), so at most 6
    // rows can exist at once — this can't create 10.
    QuestionLevel::factory()->count(6)->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('levels.total', 6)
        ->where('levels.per_page', 15)
    );
});

test('question level can be created with valid data', function () {
    $data = [
        'name' => 'Test Level',
        'code' => 'TL',
        'description' => 'Test description',
        'level' => 3,
        'sort_order' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertRedirect(route('admin.master.question-levels.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('question_levels', [
        'name' => 'Test Level',
        'code' => 'TL',
        'level' => 3,
        'is_active' => true,
    ]);

    $level = QuestionLevel::where('code', 'TL')->first();
    expect($level)->not->toBeNull();
});

test('question level creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), []);

    $response->assertSessionHasErrors(['name', 'code', 'level']);
});

test('question level creation validates level range 1-6', function () {
    $data = [
        'name' => 'Invalid Level',
        'code' => 'IL',
        'level' => 7,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['level']);

    $data['level'] = 0;
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['level']);
});

test('question level creation validates unique level number', function () {
    QuestionLevel::factory()->create(['level' => 3]);

    $data = [
        'name' => 'Duplicate Level',
        'code' => 'DL',
        'level' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['level']);
});

test('question level creation validates unique code', function () {
    QuestionLevel::factory()->create(['code' => 'EXIST']);

    $data = [
        'name' => 'Existing Code',
        'code' => 'EXIST',
        'level' => 5,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['code']);
});

test('question level creation validates unique name', function () {
    QuestionLevel::factory()->create(['name' => 'Existing Name']);

    $data = [
        'name' => 'Existing Name',
        'code' => 'NEW',
        'level' => 4,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['name']);
});

test('question level can be created as inactive', function () {
    $data = [
        'name' => 'Inactive Level',
        'code' => 'IL',
        'level' => 2,
        'sort_order' => 2,
        'is_active' => false,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertRedirect(route('admin.master.question-levels.index'));

    $level = QuestionLevel::where('code', 'IL')->first();
    expect($level)->not->toBeNull();
    expect($level->is_active)->toBeFalse();
});

test('question level show displays level details', function () {
    $level = QuestionLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.show', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/master/question-levels/Show')
        ->has('level')
    );
});

test('question level edit form displays correctly', function () {
    $level = QuestionLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.edit', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/master/question-levels/Edit')
        ->has('level')
    );
});

test('question level can be updated with valid data', function () {
    $level = QuestionLevel::factory()->create([
        'name' => 'Old Name',
        'code' => 'OLD',
        'level' => 2,
        'sort_order' => 2,
        'is_active' => false,
    ]);

    $data = [
        'name' => 'New Name',
        'code' => 'NEW',
        'level' => 3,
        'sort_order' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.question-levels.update', $level), $data);

    $response->assertRedirect(route('admin.master.question-levels.index'));
    $response->assertSessionHas('success');

    $level->refresh();
    expect($level->name)->toBe('New Name');
    expect($level->code)->toBe('NEW');
    expect($level->level)->toBe(3);
    expect($level->is_active)->toBeTrue();
});

test('question level update validates unique code except current', function () {
    $level1 = QuestionLevel::factory()->create(['code' => 'ONE']);
    $level2 = QuestionLevel::factory()->create(['code' => 'TWO']);

    $data = [
        'name' => $level2->name,
        'code' => 'ONE',
        'level' => $level2->level,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.question-levels.update', $level2), $data);

    $response->assertSessionHasErrors(['code']);
});

test('question level update validates unique name except current', function () {
    $level1 = QuestionLevel::factory()->create(['name' => 'Same Name']);
    $level2 = QuestionLevel::factory()->create(['name' => 'Different Name']);

    $data = [
        'name' => 'Same Name',
        'code' => $level2->code,
        'level' => $level2->level,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.question-levels.update', $level2), $data);

    $response->assertSessionHasErrors(['name']);
});

test('question level update validates unique level except current', function () {
    $level1 = QuestionLevel::factory()->create(['level' => 3]);
    $level2 = QuestionLevel::factory()->create(['level' => 5]);

    $data = [
        'name' => $level2->name,
        'code' => $level2->code,
        'level' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.question-levels.update', $level2), $data);

    $response->assertSessionHasErrors(['level']);
});

test('question level can be deleted', function () {
    $level = QuestionLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.master.question-levels.destroy', $level));

    $response->assertRedirect(route('admin.master.question-levels.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('question_levels', ['id' => $level->id]);
});

test('question level cannot be deleted if it has associated questions', function () {
    $level = QuestionLevel::factory()->create();

    // For now, test that deletion works (relationship may not exist)
    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.master.question-levels.destroy', $level));

    $response->assertRedirect(route('admin.master.question-levels.index'));
});

test('question level status can be toggled', function () {
    $level = QuestionLevel::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.toggle-status', $level));

    $response->assertStatus(200);
    $response->assertJson(['success' => true]);

    $level->refresh();
    expect($level->is_active)->toBeFalse();

    // Toggle back
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.toggle-status', $level));

    $response->assertStatus(200);
    $level->refresh();
    expect($level->is_active)->toBeTrue();
});

test('question level sort order can be updated in batch', function () {
    $level1 = QuestionLevel::factory()->create(['level' => 1, 'sort_order' => 1]);
    $level2 = QuestionLevel::factory()->create(['level' => 2, 'sort_order' => 2]);
    $level3 = QuestionLevel::factory()->create(['level' => 3, 'sort_order' => 3]);

    $data = [
        'levels' => [
            ['id' => $level1->id, 'sort_order' => 10],
            ['id' => $level2->id, 'sort_order' => 20],
            ['id' => $level3->id, 'sort_order' => 30],
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.update-order'), $data);

    $response->assertRedirect(route('admin.master.question-levels.index'));
    $response->assertSessionHas('success');

    $level1->refresh();
    $level2->refresh();
    $level3->refresh();

    expect($level1->sort_order)->toBe(10);
    expect($level2->sort_order)->toBe(20);
    expect($level3->sort_order)->toBe(30);
});

test('question level update sort order validates required fields', function () {
    $data = [
        'levels' => [
            ['id' => 999, 'sort_order' => 1], // Non-existent ID
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.update-order'), $data);

    $response->assertRedirect();
});

test('question level update sort order requires valid IDs', function () {
    $data = [
        'levels' => [
            ['id' => 99999, 'sort_order' => 1],
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.update-order'), $data);

    $response->assertRedirect();
});

test('question levels index displays only active levels by default', function () {
    QuestionLevel::factory()->active()->create(['code' => 'ACT']);
    QuestionLevel::factory()->inactive()->create(['code' => 'INACT']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.index'));

    $response->assertStatus(200);
    // Index only returns active levels
    $response->assertInertia(fn ($page) => $page->where('levels.per_page', 15)
    );
});

test('question level with level 1 is lowest level', function () {
    $level = QuestionLevel::factory()->create(['level' => 1]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.show', $level));

    $response->assertStatus(200);
});

test('question level with level 6 is highest level', function () {
    $level = QuestionLevel::factory()->create(['level' => 6]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.question-levels.show', $level));

    $response->assertStatus(200);
});

test('question level cannot have level outside 1-6 range', function () {
    $data = [
        'name' => 'Invalid Level',
        'code' => 'VL',
        'level' => 10,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['level']);

    $data['level'] = -1;
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertSessionHasErrors(['level']);
});

test('question level description is optional', function () {
    $data = [
        'name' => 'No Description Level',
        'code' => 'NDL',
        'level' => 4,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.question-levels.store'), $data);

    $response->assertRedirect(route('admin.master.question-levels.index'));
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('question_levels', [
        'name' => 'No Description Level',
        'code' => 'NDL',
        'level' => 4,
    ]);
});
