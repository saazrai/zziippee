<?php

namespace Tests\Feature\Admin\Catalog;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Domain;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Topic;
use App\Models\User;
use App\Models\Vendor;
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
    Permission::create(['name' => 'view courses']);
    Permission::create(['name' => 'create courses']);
    Permission::create(['name' => 'update courses']);
    Permission::create(['name' => 'delete courses']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo([
        'access admin panel',
        'manage catalog',
        'view courses',
        'create courses',
        'update courses',
        'delete courses',
    ]);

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
    $response = $this->get(route('admin.catalog.courses.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->staffUser)
        ->get(route('admin.catalog.courses.index'));

    $response->assertStatus(403);
});

test('admin users can access courses index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('courses'));
});

test('admin users can filter courses by search', function () {
    $course = Course::factory()->create();
    $enrollmentUser = User::factory()->create(['name' => 'John Doe']);
    $enrollment = Enrollment::factory()->create([
        'user_id' => $enrollmentUser->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.index', ['search' => 'John']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('filters.search', 'John'));
});

test('admin users can filter courses by status', function () {
    $course = Course::factory()->create();
    $enrollment = Enrollment::factory()->create([
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.index', ['status' => 'active']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('filters.status', 'active'));
});

test('admin users can create course', function () {
    $vendor = Vendor::factory()->create();
    $level = CourseLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.courses.store'), [
            'vendor_id' => $vendor->id,
            'name' => 'Advanced PHP',
            'code' => 'ADVPHP',
            'description' => 'Learn advanced PHP concepts',
            'course_level_id' => $level->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

    $response->assertRedirect(route('admin.catalog.courses.index'));
    $response->assertSessionHas('success');

    $course = Course::where('code', 'ADVPHP')->first();
    expect($course)->not->toBeNull();
    expect($course->name)->toEqual('Advanced PHP');
    expect($course->course_level_id)->toEqual($level->id);
});

test('course creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.courses.store'), [
            'name' => 'Test Course',
        ]);

    $response->assertSessionHasErrors(['vendor_id', 'code', 'course_level_id']);
});

test('course creation validates course level exists', function () {
    $vendor = Vendor::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.courses.store'), [
            'vendor_id' => $vendor->id,
            'name' => 'Test',
            'code' => 'TEST',
            'course_level_id' => 9999,
        ]);

    $response->assertSessionHasErrors('course_level_id');
});

test('admin users can update course', function () {
    $vendor = Vendor::factory()->create();
    $level = CourseLevel::factory()->create();
    $course = Course::factory()->create([
        'vendor_id' => $vendor->id,
        'course_level_id' => $level->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.courses.update', $course->slug), [
            'vendor_id' => $vendor->id,
            'name' => 'Updated Course',
            'code' => 'UPDCRS',
            'course_level_id' => $level->id,
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.catalog.courses.show', $course->slug));
    $response->assertSessionHas('success');

    $course->refresh();
    expect($course->name)->toEqual('Updated Course');
    expect($course->code)->toEqual('UPDCRS');
});

test('admin users can toggle course status', function () {
    $course = Course::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.courses.toggle', $course->slug));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $course->refresh();
    expect($course->is_active)->toBeFalse();
});

test('cannot delete course with enrollments', function () {
    $course = Course::factory()->create();
    $user = User::factory()->create();
    Enrollment::factory()->create([
        'user_id' => $user->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.courses.destroy', $course->slug));

    $response->assertRedirect(route('admin.catalog.courses.index'));
    $response->assertSessionHas('error');
    expect($course->fresh())->not->toBeNull();
});

test('admin users can delete course without enrollments', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.courses.destroy', $course->slug));

    $response->assertRedirect(route('admin.catalog.courses.index'));
    $response->assertSessionHas('success');
    expect($course->fresh())->toBeNull();
});

test('admin users can view course details', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.show', $course->slug));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('course'));
});

test('course details include topics and their objective metadata', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id, 'number' => 1]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id, 'code' => '1.1']);
    $topic = Topic::factory()->create([
        'objective_id' => $objective->id,
        'name' => 'Topic name',
        'slug' => 'topic-name',
    ]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    $lesson->topics()->attach($topic->id, ['order' => 1]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.show', $course->slug));

    $response->assertInertia(fn ($page) => $page
        ->where('course.domains.0.topics.0.name', 'Topic name')
        ->where('course.domains.0.topics.0.objective_id', $objective->id)
        ->where('course.domains.0.topics.0.objective_code', null));
});

test('admin users can see create form', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.create'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('course'));
});

test('admin users can see edit form', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.edit', $course->slug));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('course'));
});
