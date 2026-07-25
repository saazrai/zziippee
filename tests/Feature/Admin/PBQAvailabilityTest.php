<?php

namespace Tests\Feature\Admin;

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
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage pbqs']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage pbqs']);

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

test('published PBQs are available to users', function () {
    $publishedPbq = PBQ::factory()->published()->create();
    $draftPbq = PBQ::factory()->draft()->create();
    $archivedPbq = PBQ::factory()->archived()->create();

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.index'));

    $response->assertStatus(200);
    expect($response->json('pbqs'))->toHaveCount(1);
    expect($response->json('pbqs.0.id'))->toEqual($publishedPbq->id);
});

test('users can see published PBQs in list', function () {
    PBQ::factory()->count(3)->published()->create();
    PBQ::factory()->count(2)->draft()->create();

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.index'));

    $response->assertStatus(200);
    expect($response->json('pbqs'))->toHaveCount(3);
});

test('admin can see all PBQs regardless of status', function () {
    PBQ::factory()->count(2)->published()->create();
    PBQ::factory()->count(3)->draft()->create();
    PBQ::factory()->count(1)->archived()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.index'));

    $response->assertStatus(200);
    expect($response->json('pbqs'))->toHaveCount(6);
});

test('PBQ status scope filters correctly', function () {
    $active = PBQ::factory()->published()->create();
    $draft = PBQ::factory()->draft()->create();
    $archived = PBQ::factory()->archived()->create();

    $published = PBQ::published()->get();
    expect($published)->toHaveCount(1);
    expect($published->first()->id)->toEqual($active->id);

    $drafts = PBQ::draft()->get();
    expect($drafts)->toHaveCount(1);
    expect($drafts->first()->id)->toEqual($draft->id);

    $archivedQuery = PBQ::archived()->get();
    expect($archivedQuery)->toHaveCount(1);
    expect($archivedQuery->first()->id)->toEqual($archived->id);
});

test('admin can publish draft PBQ', function () {
    $pbq = PBQ::factory()->draft()->create();

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.publish', $pbq->pbq_id));

    $response->assertJson([
        'success' => true,
        'message' => 'PBQ published successfully.',
    ]);

    $pbq->refresh();
    expect($pbq->status)->toEqual('active');
    expect($pbq->is_published)->toBeTrue();
    expect($pbq->published_at)->not->toBeNull();
});

test('admin can archive active PBQ', function () {
    $pbq = PBQ::factory()->published()->create();

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbqs.archive', $pbq->pbq_id));

    $response->assertJson([
        'success' => true,
        'message' => 'PBQ archived successfully.',
    ]);

    $pbq->refresh();
    expect($pbq->status)->toEqual('archived');
    expect($pbq->is_published)->toBeFalse();
    expect($pbq->archived_at)->not->toBeNull();
});

test('non-admin users cannot publish PBQ', function () {
    $pbq = PBQ::factory()->draft()->create();

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('admin.pbqs.publish', $pbq->pbq_id));

    $response->assertStatus(403);
});

test('non-admin users cannot archive PBQ', function () {
    $pbq = PBQ::factory()->published()->create();

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('admin.pbqs.archive', $pbq->pbq_id));

    $response->assertStatus(403);
});

test('users cannot access draft PBQ details', function () {
    $pbq = PBQ::factory()->draft()->create();

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.show', $pbq->id));

    $response->assertStatus(404);
});

test('users cannot access archived PBQ details', function () {
    $pbq = PBQ::factory()->archived()->create();

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.show', $pbq->id));

    $response->assertStatus(404);
});

test('admin can search PBQs by title', function () {
    PBQ::factory()->create(['title' => 'Advanced Anatomy PBQ']);
    PBQ::factory()->create(['title' => 'Basic Physiology PBQ']);
    PBQ::factory()->create(['title' => 'Unrelated PBQ']);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.index', ['search' => 'Advanced']));

    $response->assertStatus(200);
    expect($response->json('pbqs'))->toHaveCount(1);
    expect($response->json('pbqs.0.title'))->toContain('Advanced');
});

test('admin can filter PBQs by status', function () {
    PBQ::factory()->count(2)->published()->create();
    PBQ::factory()->count(3)->draft()->create();
    PBQ::factory()->count(1)->archived()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.index', ['status' => 'draft']));

    $response->assertStatus(200);
    expect($response->json('pbqs'))->toHaveCount(3);
});

test('PBQ availability respects published status', function () {
    $publishedPbq = PBQ::factory()->published()->create();
    $draftPbq = PBQ::factory()->draft()->create();

    expect($publishedPbq->is_published)->toBeTrue();
    expect($draftPbq->is_published)->toBeFalse();
});

test('user can view available PBQs with full details', function () {
    $pbq = PBQ::factory()->published()->create([
        'title' => 'Available PBQ',
        'instructions' => '<p>Instructions</p>',
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.show', $pbq->id));

    $response->assertStatus(200);
    $response->assertJson([
        'pbq' => [
            'title' => 'Available PBQ',
        ],
    ]);
});

test('admin can filter PBQs by search and status combined', function () {
    PBQ::factory()->create([
        'title' => 'Draft Test PBQ',
        'status' => 'draft',
    ]);

    PBQ::factory()->create([
        'title' => 'Active Test PBQ',
        'status' => 'active',
    ]);

    PBQ::factory()->create([
        'title' => 'Draft Other PBQ',
        'status' => 'draft',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbqs.index', [
            'search' => 'Draft',
            'status' => 'draft',
        ]));

    $response->assertStatus(200);
    expect($response->json('pbqs'))->toHaveCount(2);
});
