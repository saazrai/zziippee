<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\ExamSetting;
use App\Models\ExamType;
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
    Permission::create(['name' => 'manage exam settings']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage exam settings']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users are redirected to login', function () {
    $response = $this->get(route('admin.exam-settings.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.exam-settings.index'));

    $response->assertStatus(404);
});

test('admin users can access exam settings index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-settings.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('examSettings'));
});

test('admin users can create exam settings', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.store'), [
            'course_id' => $course->id,
            'exam_type_id' => $examType->id,
            'question_count' => 100,
            'duration_minutes' => 180,
            'passing_percentage' => 70,
            'max_attempts' => 3,
            'cooldown_minutes' => 15,
            'randomize_questions' => true,
            'randomize_answers' => true,
            'show_results' => true,
            'show_correct_answers' => false,
            'allow_review' => true,
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.exam-settings.index'));
    $response->assertSessionHas('success');

    $setting = ExamSetting::where('course_id', $course->id)->first();
    expect($setting)->not->toBeNull();
    expect($setting->question_count)->toEqual(100);
    expect($setting->duration_minutes)->toEqual(180);
    expect($setting->passing_percentage)->toEqual(70);
    expect($setting->max_attempts)->toEqual(3);
});

test('exam settings creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.store'), []);

    $response->assertSessionHasErrors([
        'course_id',
        'exam_type_id',
        'question_count',
        'duration_minutes',
        'passing_percentage',
        'max_attempts',
        'cooldown_minutes',
    ]);
});

test('exam settings creation validates question count range', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.store'), [
            'course_id' => $course->id,
            'exam_type_id' => $examType->id,
            'question_count' => 0,
            'duration_minutes' => 60,
            'passing_percentage' => 70,
            'max_attempts' => 3,
            'cooldown_minutes' => 0,
        ]);

    $response->assertSessionHasErrors(['question_count']);
});

test('exam settings creation validates duration range', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.store'), [
            'course_id' => $course->id,
            'exam_type_id' => $examType->id,
            'question_count' => 50,
            'duration_minutes' => 700,
            'passing_percentage' => 70,
            'max_attempts' => 3,
            'cooldown_minutes' => 0,
        ]);

    $response->assertSessionHasErrors(['duration_minutes']);
});

test('exam settings creation validates passing percentage range', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.store'), [
            'course_id' => $course->id,
            'exam_type_id' => $examType->id,
            'question_count' => 50,
            'duration_minutes' => 60,
            'passing_percentage' => 150,
            'max_attempts' => 3,
            'cooldown_minutes' => 0,
        ]);

    $response->assertSessionHasErrors(['passing_percentage']);
});

test('exam settings creation validates available date range', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.store'), [
            'course_id' => $course->id,
            'exam_type_id' => $examType->id,
            'question_count' => 50,
            'duration_minutes' => 60,
            'passing_percentage' => 70,
            'max_attempts' => 3,
            'cooldown_minutes' => 0,
            'available_from' => '2026-12-31',
            'available_until' => '2026-01-01',
        ]);

    $response->assertSessionHasErrors(['available_until']);
});

test('admin users can update exam settings', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();
    $setting = ExamSetting::factory()->create([
        'course_id' => $course->id,
        'exam_type_id' => $examType->id,
        'question_count' => 50,
        'duration_minutes' => 120,
        'passing_percentage' => 60,
        'max_attempts' => 2,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.exam-settings.update', $setting->id), [
            'exam_type_id' => $examType->id,
            'question_count' => 100,
            'duration_minutes' => 180,
            'passing_percentage' => 75,
            'max_attempts' => 5,
            'cooldown_minutes' => 30,
            'randomize_questions' => false,
            'randomize_answers' => false,
            'show_results' => false,
            'show_correct_answers' => true,
            'allow_review' => false,
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.exam-settings.index'));
    $response->assertSessionHas('success');

    $setting->refresh();
    expect($setting->question_count)->toEqual(100);
    expect($setting->duration_minutes)->toEqual(180);
    expect($setting->passing_percentage)->toEqual(75);
    expect($setting->max_attempts)->toEqual(5);
    expect($setting->randomize_questions)->toBeFalse();
    expect($setting->randomize_answers)->toBeFalse();
    expect($setting->show_results)->toBeFalse();
    expect($setting->show_correct_answers)->toBeTrue();
    expect($setting->allow_review)->toBeFalse();
});

test('exam settings update validates exam type exists', function () {
    $setting = ExamSetting::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.exam-settings.update', $setting->id), [
            'exam_type_id' => 9999,
            'question_count' => 50,
            'duration_minutes' => 60,
            'passing_percentage' => 70,
            'max_attempts' => 3,
            'cooldown_minutes' => 0,
        ]);

    $response->assertSessionHasErrors(['exam_type_id']);
});

test('admin users can toggle exam settings status', function () {
    $setting = ExamSetting::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-settings.toggle-status', $setting->id));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $setting->refresh();
    expect($setting->is_active)->toBeFalse();
});

test('admin users can delete exam settings', function () {
    $setting = ExamSetting::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.exam-settings.destroy', $setting->id));

    $response->assertRedirect(route('admin.exam-settings.index'));
    $response->assertSessionHas('success');
    // Model::fresh() bypasses global scopes (including SoftDeletingScope) by
    // design, so it would never return null for a soft-deleted row.
    $this->assertSoftDeleted('exam_settings', ['id' => $setting->id]);
});

test('admin users can view single exam setting', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();
    $setting = ExamSetting::factory()->create([
        'course_id' => $course->id,
        'exam_type_id' => $examType->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-settings.show', $setting->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('examSetting'));
});

test('admin users can see create form', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-settings.create'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('courses'));
    $response->assertInertia(fn ($page) => $page->has('examTypes'));
    $response->assertInertia(fn ($page) => $page->has('defaultSettings'));
});

test('admin users can see edit form', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();
    $setting = ExamSetting::factory()->create([
        'course_id' => $course->id,
        'exam_type_id' => $examType->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-settings.edit', $setting->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('examSetting'));
    $response->assertInertia(fn ($page) => $page->has('courses'));
    $response->assertInertia(fn ($page) => $page->has('examTypes'));
});

test('exam settings has_unlimited_attempts is true when max_attempts is 0', function () {
    $setting = ExamSetting::factory()->create(['max_attempts' => 0]);

    expect($setting->has_unlimited_attempts)->toBeTrue();
});

test('exam settings is_available returns false when expired', function () {
    $setting = ExamSetting::factory()->create([
        'is_active' => true,
        'available_from' => now()->subDay(),
        'available_until' => now()->subHour(),
    ]);

    expect($setting->is_available)->toBeFalse();
});

test('exam settings is_available returns false when not yet available', function () {
    $setting = ExamSetting::factory()->create([
        'is_active' => true,
        'available_from' => now()->addDay(),
        'available_until' => now()->addMonth(),
    ]);

    expect($setting->is_available)->toBeFalse();
});

test('exam settings is_available returns false when inactive', function () {
    $setting = ExamSetting::factory()->create([
        'is_active' => false,
        'available_from' => now()->subDay(),
        'available_until' => now()->addMonth(),
    ]);

    expect($setting->is_available)->toBeFalse();
});
