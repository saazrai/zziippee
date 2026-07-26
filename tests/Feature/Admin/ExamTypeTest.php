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
    Permission::create(['name' => 'manage exam types']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage exam types']);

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
    $response = $this->get(route('admin.exam-types.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.exam-types.index'));

    $response->assertStatus(403);
});

test('admin users can access exam types index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-types.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('examTypes'));
});

test('admin users can create exam type', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-types.store'), [
            'name' => 'Certification Exam',
            'code' => 'CERT',
            'description' => 'Professional certification examination',
            'configuration' => [
                'duration_minutes' => 180,
                'passing_score' => 70,
            ],
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.exam-types.index'));
    $response->assertSessionHas('success');

    $examType = ExamType::where('code', 'CERT')->first();
    expect($examType)->not->toBeNull();
    expect($examType->name)->toEqual('Certification Exam');
    expect($examType->configuration)->toBeArray();
    expect($examType->is_active)->toBeTrue();
});

test('exam type creation validates required fields', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-types.store'), []);

    $response->assertSessionHasErrors([
        'name',
        'code',
        'description',
    ]);
});

test('exam type creation validates unique code', function () {
    ExamType::factory()->create(['code' => 'TEST']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-types.store'), [
            'name' => 'Test Exam',
            'code' => 'TEST',
            'description' => 'Test description',
        ]);

    $response->assertSessionHasErrors(['code' => 'unique']);
});

test('admin users can update exam type', function () {
    $examType = ExamType::factory()->create([
        'name' => 'Original Name',
        'code' => 'ORIG',
        'is_active' => true,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.exam-types.update', $examType->id), [
            'name' => 'Updated Name',
            'code' => 'UPDT',
            'description' => 'Updated description',
            'configuration' => [
                'duration_minutes' => 120,
            ],
            'is_active' => false,
        ]);

    $response->assertRedirect(route('admin.exam-types.index'));
    $response->assertSessionHas('success');

    $examType->refresh();
    expect($examType->name)->toEqual('Updated Name');
    expect($examType->code)->toEqual('UPDT');
    expect($examType->is_active)->toBeFalse();
    expect($examType->configuration['duration_minutes'])->toEqual(120);
});

test('exam type update validates unique code excluding current exam type', function () {
    ExamType::factory()->create(['code' => 'OTHER']);
    $examType = ExamType::factory()->create(['code' => 'MYCODE']);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.exam-types.update', $examType->id), [
            'name' => 'Updated',
            'code' => 'OTHER',
            'description' => 'Description',
        ]);

    $response->assertSessionHasErrors(['code' => 'unique']);
});

test('admin users can toggle exam type status', function () {
    $examType = ExamType::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.exam-types.toggle-status', $examType->id));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $examType->refresh();
    expect($examType->is_active)->toBeFalse();
});

test('admin users can delete exam type', function () {
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.exam-types.destroy', $examType->id));

    $response->assertRedirect(route('admin.exam-types.index'));
    $response->assertSessionHas('success');
    expect($examType->fresh())->toBeNull();
});

test('admin cannot delete exam type when referenced by exam settings', function () {
    $course = Course::factory()->create();
    $examType = ExamType::factory()->create();
    ExamSetting::factory()->create([
        'course_id' => $course->id,
        'exam_type_id' => $examType->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.exam-types.destroy', $examType->id));

    $response->assertRedirect(route('admin.exam-types.index'));
    $response->assertSessionHas('error');
    expect($examType->fresh())->not->toBeNull();
});

test('admin users can view exam type details', function () {
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-types.show', $examType->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('examType'));
});

test('admin users can see create form', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-types.create'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/exam-types/Create'));
});

test('admin users can see edit form', function () {
    $examType = ExamType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.exam-types.edit', $examType->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('examType'));
});

test('exam type configuration defaults to empty array when null', function () {
    $examType = ExamType::create([
        'name' => 'Test',
        'code' => 'TEST',
        'description' => 'Test description',
    ]);

    expect($examType->configuration)->toBeArray();
    expect($examType->configuration)->toBeEmpty();
});
