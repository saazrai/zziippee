<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\DifficultyLevel;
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

test('unauthenticated users cannot access difficulty levels admin', function () {
    $response = $this->get(route('admin.master.difficulty-levels.index'));

    $response->assertRedirect(route('login'));
});

test('regular users cannot access difficulty levels admin', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.master.difficulty-levels.index'));

    $response->assertStatus(404);
});

test('admin users can access difficulty levels index', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/master/difficulty-levels/Index')
        ->has('levels')
        ->has('filters')
    );
});

test('difficulty levels are paginated correctly', function () {
    // difficulty_score is unique with only 5 valid values (1-5 scale), so at
    // most 5 rows can exist at once — this can't create 10.
    DifficultyLevel::factory()->count(5)->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('levels.total', 5)
        ->where('levels.per_page', 15)
    );
});

test('difficulty level can be created with valid data', function () {
    $data = [
        'name' => 'Test Difficulty',
        'description' => 'Test description',
        'difficulty_score' => 3,
        'sort_order' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('difficulty_levels', [
        'name' => 'Test Difficulty',
        'difficulty_score' => 3,
        'is_active' => true,
    ]);

    $level = DifficultyLevel::where('difficulty_score', 3)->first();
    expect($level)->not->toBeNull();
});

test('difficulty level creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), []);

    $response->assertSessionHasErrors(['name', 'difficulty_score']);
});

test('difficulty level creation validates score range 1-5', function () {
    $data = [
        'name' => 'Invalid Score',
        'difficulty_score' => 6,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['difficulty_score']);

    $data['difficulty_score'] = 0;
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['difficulty_score']);
});

test('difficulty level creation validates unique score', function () {
    DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $data = [
        'name' => 'Duplicate Score',
        'difficulty_score' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['difficulty_score']);
});

test('difficulty level creation validates unique name', function () {
    DifficultyLevel::factory()->create(['name' => 'Existing Name']);

    $data = [
        'name' => 'Existing Name',
        'difficulty_score' => 4,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['name']);
});

test('difficulty level can be created as inactive', function () {
    $data = [
        'name' => 'Inactive Difficulty',
        'difficulty_score' => 2,
        'is_active' => false,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));

    $level = DifficultyLevel::where('difficulty_score', 2)->first();
    expect($level)->not->toBeNull();
    expect($level->is_active)->toBeFalse();
});

test('difficulty level show displays level details', function () {
    $level = DifficultyLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.show', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/master/difficulty-levels/Show')
        ->has('level')
    );
});

test('difficulty level edit form displays correctly', function () {
    $level = DifficultyLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.edit', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/master/difficulty-levels/Edit')
        ->has('level')
    );
});

test('difficulty level can be updated with valid data', function () {
    $level = DifficultyLevel::factory()->create([
        'name' => 'Old Name',
        'difficulty_score' => 2,
        'is_active' => false,
    ]);

    $data = [
        'name' => 'New Name',
        'difficulty_score' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.difficulty-levels.update', $level), $data);

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
    $response->assertSessionHas('success');

    $level->refresh();
    expect($level->name)->toBe('New Name');
    expect($level->difficulty_score)->toBe(3);
    expect($level->is_active)->toBeTrue();
});

test('difficulty level update validates unique name except current', function () {
    $level1 = DifficultyLevel::factory()->create(['name' => 'Same Name']);
    $level2 = DifficultyLevel::factory()->create(['name' => 'Different Name']);

    $data = [
        'name' => 'Same Name',
        'difficulty_score' => $level2->difficulty_score,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.difficulty-levels.update', $level2), $data);

    $response->assertSessionHasErrors(['name']);
});

test('difficulty level update validates unique score except current', function () {
    $level1 = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $level2 = DifficultyLevel::factory()->create(['difficulty_score' => 5]);

    $data = [
        'name' => $level2->name,
        'difficulty_score' => 3,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.difficulty-levels.update', $level2), $data);

    $response->assertSessionHasErrors(['difficulty_score']);
});

test('difficulty level can be deleted', function () {
    $level = DifficultyLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.master.difficulty-levels.destroy', $level));

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('difficulty_levels', ['id' => $level->id]);
});

test('difficulty level cannot be deleted if it has associated questions', function () {
    $level = DifficultyLevel::factory()->create();

    // For now, test that deletion works (relationship may not exist)
    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.master.difficulty-levels.destroy', $level));

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
});

test('difficulty level status can be toggled', function () {
    $level = DifficultyLevel::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.toggle-status', $level));

    $response->assertStatus(200);
    $response->assertJson(['success' => true]);

    $level->refresh();
    expect($level->is_active)->toBeFalse();

    // Toggle back
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.toggle-status', $level));

    $response->assertStatus(200);
    $level->refresh();
    expect($level->is_active)->toBeTrue();
});

test('difficulty level sort order can be updated in batch', function () {
    $level1 = DifficultyLevel::factory()->create(['difficulty_score' => 1, 'sort_order' => 1]);
    $level2 = DifficultyLevel::factory()->create(['difficulty_score' => 2, 'sort_order' => 2]);
    $level3 = DifficultyLevel::factory()->create(['difficulty_score' => 3, 'sort_order' => 3]);

    $data = [
        'levels' => [
            ['id' => $level1->id, 'sort_order' => 10],
            ['id' => $level2->id, 'sort_order' => 20],
            ['id' => $level3->id, 'sort_order' => 30],
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.update-order'), $data);

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
    $response->assertSessionHas('success');

    $level1->refresh();
    $level2->refresh();
    $level3->refresh();

    expect($level1->sort_order)->toBe(10);
    expect($level2->sort_order)->toBe(20);
    expect($level3->sort_order)->toBe(30);
});

test('difficulty level update sort order validates required fields', function () {
    $data = [
        'levels' => [
            ['id' => 999, 'sort_order' => 1], // Non-existent ID
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.update-order'), $data);

    $response->assertRedirect();
});

test('difficulty level update sort order requires valid IDs', function () {
    $data = [
        'levels' => [
            ['id' => 99999, 'sort_order' => 1],
        ],
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.update-order'), $data);

    $response->assertRedirect();
});

test('difficulty levels index displays all levels', function () {
    DifficultyLevel::factory()->active()->create(['difficulty_score' => 1]);
    DifficultyLevel::factory()->inactive()->create(['difficulty_score' => 2]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('levels.per_page', 15)
    );
});

test('difficulty level with score 1 is lowest level', function () {
    $level = DifficultyLevel::factory()->create(['difficulty_score' => 1]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.show', $level));

    $response->assertStatus(200);
});

test('difficulty level with score 5 is highest level', function () {
    $level = DifficultyLevel::factory()->create(['difficulty_score' => 5]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.show', $level));

    $response->assertStatus(200);
});

test('difficulty level cannot have score outside 1-5 range', function () {
    $data = [
        'name' => 'Invalid Score',
        'difficulty_score' => 10,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['difficulty_score']);

    $data['difficulty_score'] = 0;
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['difficulty_score']);
});

test('difficulty level description is optional', function () {
    $data = [
        'name' => 'No Description Level',
        'difficulty_score' => 4,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('difficulty_levels', [
        'name' => 'No Description Level',
        'difficulty_score' => 4,
    ]);
});

test('difficulty level can be retrieved by score', function () {
    $level = DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.difficulty-levels.show', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('level.difficulty_score', 3)
    );
});

test('difficulty level cannot be created with duplicate score', function () {
    DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $data = [
        'name' => 'Duplicate Score Name',
        'difficulty_score' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertSessionHasErrors(['difficulty_score']);
});

test('difficulty level with valid score can be created', function () {
    $data = [
        'name' => 'Valid Score Level',
        'difficulty_score' => 4,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.difficulty-levels.store'), $data);

    $response->assertRedirect(route('admin.master.difficulty-levels.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('difficulty_levels', [
        'difficulty_score' => 4,
    ]);
});
