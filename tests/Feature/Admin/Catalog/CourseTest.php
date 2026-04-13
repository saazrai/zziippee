<?php

namespace Tests\Feature\Admin\Catalog;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Enrollment;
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

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create(['is_active' => true]);
    $this->adminUser->assignRole('admin');

    $this->staffRole = Role::create(['name' => 'staff']);
    $this->staffRole->givePermissionTo('access admin panel');
    $this->staffUser = User::factory()->create(['is_active' => true]);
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
            'exam_duration_minutes' => 60,
            'passing_score' => 70,
            'total_questions' => 50,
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

test('course creation validates exam duration', function () {
    $vendor = Vendor::factory()->create();
    $level = CourseLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.courses.store'), [
            'vendor_id' => $vendor->id,
            'name' => 'Test',
            'code' => 'TEST',
            'course_level_id' => $level->id,
            'exam_duration_minutes' => -1,
        ]);

    $response->assertSessionHasErrors('exam_duration_minutes');
});

test('course creation validates passing score range', function () {
    $vendor = Vendor::factory()->create();
    $level = CourseLevel::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.courses.store'), [
            'vendor_id' => $vendor->id,
            'name' => 'Test',
            'code' => 'TEST',
            'course_level_id' => $level->id,
            'passing_score' => 150,
        ]);

    $response->assertSessionHasErrors('passing_score');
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
            'exam_duration_minutes' => 90,
            'passing_score' => 75,
            'total_questions' => 100,
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.catalog.courses.show', $course->slug));
    $response->assertSessionHas('success');

    $course->refresh();
    expect($course->name)->toEqual('Updated Course');
    expect($course->code)->toEqual('UPDCRS');
    expect($course->exam_duration_minutes)->toEqual(90);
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
