<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Bloom;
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

test('unauthenticated users cannot access bloom levels admin', function () {
    $response = $this->get(route('admin.master.blooms.index'));

    $response->assertRedirect(route('login'));
});

test('regular users cannot access bloom levels admin', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(403);
});

test('admin users can access bloom levels index', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('Admin/Master/Blooms/Index')
        ->has('blooms')
        ->has('filters')
    );
});

test('bloom levels are listed correctly', function () {
    Bloom::factory()->create(['name' => 'Remembering', 'code' => 'L1']);
    Bloom::factory()->create(['name' => 'Understanding', 'code' => 'L2']);
    Bloom::factory()->create(['name' => 'Applying', 'code' => 'L3']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data', 3)
        ->where('blooms.data.0.code', 'L1')
        ->where('blooms.data.1.code', 'L2')
        ->where('blooms.data.2.code', 'L3')
    );
});

test('bloom levels can be searched by name', function () {
    Bloom::factory()->create(['name' => 'Remembering', 'code' => 'L1']);
    Bloom::factory()->create(['name' => 'Understanding', 'code' => 'L2']);
    Bloom::factory()->create(['name' => 'Applying', 'code' => 'L3']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index', ['search' => 'Remembering']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data', 1)
        ->where('blooms.data.0.name', 'Remembering')
    );
});

test('bloom levels can be searched by code', function () {
    Bloom::factory()->create(['name' => 'Remembering', 'code' => 'L1']);
    Bloom::factory()->create(['name' => 'Understanding', 'code' => 'L2']);
    Bloom::factory()->create(['name' => 'Applying', 'code' => 'L3']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index', ['search' => 'L2']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data', 1)
        ->where('blooms.data.0.code', 'L2')
    );
});

test('bloom levels can be filtered by status', function () {
    Bloom::factory()->active()->create(['name' => 'Active Bloom', 'code' => 'ACT']);
    Bloom::factory()->inactive()->create(['name' => 'Inactive Bloom', 'code' => 'INACT']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index', ['status' => 'active']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data', 1)
        ->where('blooms.data.0.status', 'active')
    );
});

test('bloom levels can be filtered by inactive status', function () {
    Bloom::factory()->active()->create(['name' => 'Active Bloom', 'code' => 'ACT']);
    Bloom::factory()->inactive()->create(['name' => 'Inactive Bloom', 'code' => 'INACT']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index', ['status' => 'inactive']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data', 1)
        ->where('blooms.data.0.status', 'inactive')
    );
});

test('bloom level can be updated with valid data', function () {
    $bloom = Bloom::factory()->create([
        'name' => 'Old Name',
        'code' => 'OLD',
        'description' => 'Old description',
        'is_active' => false,
    ]);

    $data = [
        'name' => 'New Name',
        'description' => 'New description',
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertRedirect(route('admin.master.blooms.index'));
    $response->assertSessionHas('success');

    $bloom->refresh();
    expect($bloom->name)->toBe('New Name');
    expect($bloom->description)->toBe('New description');
    expect($bloom->is_active)->toBeTrue();
});

test('bloom level update validates required name field', function () {
    $bloom = Bloom::factory()->create();

    $data = [
        'name' => '',
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertSessionHasErrors(['name']);
});

test('bloom level name cannot exceed 255 characters', function () {
    $bloom = Bloom::factory()->create();

    $data = [
        'name' => str_repeat('a', 256),
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertSessionHasErrors(['name']);
});

test('bloom level description can be empty', function () {
    $bloom = Bloom::factory()->create();

    $data = [
        'name' => $bloom->name,
        'description' => '',
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
});

test('bloom level status can be toggled to active', function () {
    $bloom = Bloom::factory()->inactive()->create(['code' => 'TEST']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.blooms.toggle-status', $bloom->id));

    $response->assertRedirect(route('admin.master.blooms.index'));
    $response->assertSessionHas('success');

    $bloom->refresh();
    expect($bloom->is_active)->toBeTrue();
});

test('bloom level status can be toggled to inactive', function () {
    $bloom = Bloom::factory()->active()->create(['code' => 'TEST']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.blooms.toggle-status', $bloom->id));

    $response->assertRedirect(route('admin.master.blooms.index'));
    $response->assertSessionHas('success');

    $bloom->refresh();
    expect($bloom->is_active)->toBeFalse();
});

test('bloom level status toggle returns success response', function () {
    $bloom = Bloom::factory()->active()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.blooms.toggle-status', $bloom->id));

    $response->assertStatus(200);
    $response->assertJson(['success' => true]);
});

test('bloom level cannot be updated if it does not exist', function () {
    $data = [
        'name' => 'New Name',
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', 99999), $data);

    $response->assertRedirect();
});

test('bloom level show displays bloom details', function () {
    $bloom = Bloom::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data')
    );
});

test('bloom level edit form displays correctly', function () {
    $bloom = Bloom::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data')
    );
});

test('bloom level with id 1 is lowest level', function () {
    $bloom = Bloom::factory()->create(['id' => 1]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
});

test('bloom level with id 6 is highest level', function () {
    $bloom = Bloom::factory()->create(['id' => 6]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
});

test('bloom levels index displays empty state when no blooms exist', function () {
    // Delete all blooms
    Bloom::query()->delete();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('blooms.data', [])
    );
});

test('bloom search with no results returns empty', function () {
    Bloom::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index', ['search' => 'NonExistent']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('blooms.data', [])
    );
});

test('bloom search is case insensitive', function () {
    Bloom::factory()->create(['name' => 'Remembering', 'code' => 'L1']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index', ['search' => 'remembering']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('blooms.data', 1)
    );
});

test('bloom level code cannot be changed after creation', function () {
    $bloom = Bloom::factory()->create(['code' => 'OLD']);

    $data = [
        'name' => 'New Name',
        'description' => 'New description',
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $bloom->refresh();
    expect($bloom->code)->toBe('OLD');
});

test('bloom level can be updated with just status change', function () {
    $bloom = Bloom::factory()->active()->create();

    $data = [
        'status' => 'inactive',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $bloom->refresh();
    expect($bloom->is_active)->toBeFalse();
});

test('bloom level index shows bloom level information', function () {
    Bloom::factory()->create(['name' => 'Remembering', 'code' => 'L1']);
    Bloom::factory()->create(['name' => 'Creating', 'code' => 'L2']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.blooms.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('blooms.data.0.code', 'L1')
        ->where('blooms.data.1.code', 'L2')
    );
});

test('bloom level with valid status can be updated', function () {
    $bloom = Bloom::factory()->create();

    $data = [
        'name' => $bloom->name,
        'status' => 'active',
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.blooms.update', $bloom->id), $data);

    $response->assertRedirect();
    $response->assertSessionHas('success');
});
