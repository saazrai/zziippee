<?php

namespace Tests\Feature\Admin\Catalog;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->staffRole = Role::create(['name' => 'staff']);
    $this->staffRole->givePermissionTo('access admin panel');
    $this->staffUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->staffUser->assignRole('staff');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users are redirected to login', function () {
    $response = $this->get(route('admin.catalog.course-levels.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->staffUser)
        ->get(route('admin.catalog.course-levels.index'));

    $response->assertStatus(403);
});

test('admin users can access course levels index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.course-levels.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('levels'));
});

test('admin users can create course level', function () {
    $levelData = [
        'name' => 'Advanced',
        'code' => 'ADV',
        'description' => 'Advanced level',
        'min_experience' => 5,
        'skill_level' => 'Advanced',
        'job_roles' => ['Developer', 'Engineer'],
        'style' => ['color' => 'blue', 'icon' => '🚀'],
        'max_bloom_level' => 6,
        'sort_order' => 3,
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.store'), $levelData);

    $response->assertRedirect(route('admin.catalog.course-levels.index'));
    $response->assertSessionHas('success');

    $level = CourseLevel::where('code', 'ADV')->first();
    expect($level)->not->toBeNull();
    expect($level->name)->toEqual('Advanced');
    expect($level->min_experience)->toEqual(5);
    expect($level->skill_level)->toEqual('Advanced');
});

test('course level creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.store'), [
            'skill_level' => 'Beginner',
        ]);

    $response->assertSessionHasErrors(['name', 'code']);
});

test('course level code must be unique', function () {
    CourseLevel::create([
        'name' => 'Beginner',
        'code' => 'BEG',
        'description' => 'Beginner level',
        'skill_level' => 'Beginner',
        'job_roles' => [],
        'style' => [],
        'is_active' => true,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.store'), [
            'name' => 'Beginner 2',
            'code' => 'BEG',
            'skill_level' => 'Beginner',
            'description' => 'Test',
        ]);

    $response->assertSessionHasErrors('code');
});

test('admin users can update course level', function () {
    $level = CourseLevel::factory()->create([
        'name' => 'Old Name',
        'code' => 'OLD',
        'skill_level' => 'Beginner',
        'is_active' => true,
        'description' => 'Test',
    ]);

    $updateData = [
        'name' => 'Updated Name',
        'code' => 'UPD',
        'skill_level' => 'Intermediate',
        'is_active' => true,
    ];

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.course-levels.update', $level), $updateData);

    $response->assertRedirect(route('admin.catalog.course-levels.index'));
    $response->assertSessionHas('success');

    $level->refresh();
    expect($level->name)->toEqual('Updated Name');
    expect($level->code)->toEqual('UPD');
    expect($level->skill_level)->toEqual('Intermediate');
});

test('course level update validates required fields', function () {
    $level = CourseLevel::factory()->create([
        'description' => 'Test',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.course-levels.update', $level), [
            'skill_level' => 'Advanced',
        ]);

    $response->assertSessionHasErrors(['name', 'code']);
});

test('course level update preserves style and job_roles when not provided', function () {
    $level = CourseLevel::factory()->create([
        'job_roles' => ['Teacher', 'Developer'],
        'style' => ['color' => 'red', 'icon' => '⭐'],
        'description' => 'Test',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.course-levels.update', $level), [
            'name' => 'Updated',
            'code' => 'UPD',
            'skill_level' => 'Advanced',
        ]);

    $level->refresh();
    expect($level->job_roles)->toEqual(['Teacher', 'Developer']);
    expect($level->style)->toEqual(['color' => 'red', 'icon' => '⭐']);
});

test('admin users can toggle course level status', function () {
    $level = CourseLevel::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.toggle', $level));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $level->refresh();
    expect($level->is_active)->toBeFalse();
});

test('admin users can update sort order for multiple levels', function () {
    $level1 = CourseLevel::factory()->create(['sort_order' => 1, 'description' => 'Test']);
    $level2 = CourseLevel::factory()->create(['sort_order' => 2, 'description' => 'Test']);
    $level3 = CourseLevel::factory()->create(['sort_order' => 3, 'description' => 'Test']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.sort-order'), [
            'levels' => [
                ['id' => $level1->id, 'sort_order' => 10],
                ['id' => $level2->id, 'sort_order' => 20],
                ['id' => $level3->id, 'sort_order' => 30],
            ],
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $level1->refresh();
    $level2->refresh();
    $level3->refresh();

    expect($level1->sort_order)->toEqual(10);
    expect($level2->sort_order)->toEqual(20);
    expect($level3->sort_order)->toEqual(30);
});

test('sort order update validates levels array', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.sort-order'), [
            'levels' => [],
        ]);

    $response->assertSessionHasErrors('levels');
});

test('sort order update validates level IDs exist', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.course-levels.sort-order'), [
            'levels' => [
                ['id' => 9999, 'sort_order' => 1],
            ],
        ]);

    $response->assertSessionHasErrors('levels.0.id');
});

test('cannot delete course level with associated courses', function () {
    $level = CourseLevel::factory()->create(['description' => 'Test']);
    Course::factory()->create(['course_level_id' => $level->id]);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.course-levels.destroy', $level));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect($level->fresh())->not->toBeNull();
});

test('admin users can delete course level without courses', function () {
    $level = CourseLevel::factory()->create(['description' => 'Test']);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.course-levels.destroy', $level));

    $response->assertRedirect(route('admin.catalog.course-levels.index'));
    $response->assertSessionHas('success');
    expect($level->fresh())->toBeNull();
});

test('admin users can view single course level', function () {
    $level = CourseLevel::factory()->create(['description' => 'Test']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.course-levels.show', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('level'));
});

test('admin users can see create form', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.course-levels.create'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('level'));
});

test('admin users can see edit form', function () {
    $level = CourseLevel::factory()->create(['description' => 'Test']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.course-levels.edit', $level));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('level'));
});
