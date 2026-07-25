<?php

namespace Tests\Feature\Admin\Catalog;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Topic;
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
    $response = $this->post(route('admin.catalog.domains.store'), [
        'course_id' => 1,
        'name' => 'Test Domain',
    ]);

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->staffUser)
        ->post(route('admin.catalog.domains.store'), [
            'course_id' => $course->id,
            'name' => 'Test Domain',
        ]);

    $response->assertStatus(403);
});

test('admin users can access courses index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.index'));

    $response->assertStatus(200);
});

test('admin users can create domain', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.domains.store'), [
            'course_id' => $course->id,
            'name' => 'Web Development',
            'description' => 'Learn web development',
            'weight_percentage' => 40,
            'sort_order' => 1,
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.catalog.courses.show', $course));
    $response->assertSessionHas('success');

    $domain = Domain::where('slug', 'web-development')->first();
    expect($domain)->not->toBeNull();
    expect($domain->name)->toEqual('Web Development');
    expect($domain->weight_percentage)->toEqual(40);
});

test('domain creation validates required fields', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.domains.store'), [
            'course_id' => $course->id,
        ]);

    $response->assertSessionHasErrors(['name']);
});

test('domain creation validates weight percentage range', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.domains.store'), [
            'course_id' => $course->id,
            'name' => 'Test Domain',
            'weight_percentage' => 150,
        ]);

    $response->assertSessionHasErrors('weight_percentage');
});

test('admin users can update domain', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create([
        'course_id' => $course->id,
        'name' => 'Old Domain',
        'weight_percentage' => 30,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.domains.update', $domain->id), [
            'course_id' => $course->id,
            'name' => 'Updated Domain',
            'description' => 'Updated description',
            'weight_percentage' => 50,
            'sort_order' => 2,
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.catalog.courses.show', $course));
    $response->assertSessionHas('success');

    $domain->refresh();
    expect($domain->name)->toEqual('Updated Domain');
    expect($domain->weight_percentage)->toEqual(50);
});

test('domain update validates weight percentage range', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.domains.update', $domain->id), [
            'course_id' => $course->id,
            'name' => 'Updated',
            'weight_percentage' => 120,
        ]);

    $response->assertSessionHasErrors('weight_percentage');
});

test('admin users can delete domain and its topics', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create([
        'course_id' => $course->id,
        'name' => 'Test Domain',
    ]);

    Topic::factory()->count(3)->create([
        'domain_id' => $domain->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.domains.destroy', $domain->id));

    $response->assertRedirect(route('admin.catalog.courses.show', $course));
    $response->assertSessionHas('success');

    expect($domain->fresh())->toBeNull();
    expect(Topic::where('domain_id', $domain->id)->count())->toEqual(0);
});

test('admin users can view edit form for domain', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.domains.edit', $domain->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('domain'));
});
