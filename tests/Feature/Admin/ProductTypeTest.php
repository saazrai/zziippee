<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Product;
use App\Models\ProductType;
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
    Permission::create(['name' => 'manage system settings']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage system settings']);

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
    $response = $this->get(route('admin.master.product-types.index'));

    $response->assertRedirect(route('login'));
});

test('admin users can access product types index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.master.product-types.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('productTypes'));
});

test('admin users can create product type', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.product-types.store'), [
            'name' => 'Subscription',
            'is_active' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $productType = ProductType::where('name', 'Subscription')->first();
    expect($productType)->not->toBeNull();
    expect($productType->is_active)->toBeTrue();
});

test('product type creation validates required name', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.product-types.store'), []);

    $response->assertSessionHasErrors(['name']);
});

test('product type name must be unique', function () {
    ProductType::factory()->create(['name' => 'Subscription']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.product-types.store'), [
            'name' => 'Subscription',
            'is_active' => true,
        ]);

    $response->assertSessionHasErrors(['name']);
});

test('admin users can update product type', function () {
    $productType = ProductType::factory()->create([
        'name' => 'Old Type',
        'is_active' => true,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.product-types.update', $productType), [
            'name' => 'Updated Type',
            'is_active' => false,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $productType->refresh();
    expect($productType->name)->toEqual('Updated Type');
    expect($productType->is_active)->toBeFalse();
});

test('product type update validates name uniqueness', function () {
    $existingType = ProductType::factory()->create(['name' => 'Existing Type']);
    $productType = ProductType::factory()->create(['name' => 'Current Type']);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.master.product-types.update', $productType), [
            'name' => 'Existing Type',
        ]);

    $response->assertSessionHasErrors(['name']);
});

test('admin users can toggle product type status', function () {
    $productType = ProductType::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.master.product-types.status.toggle', $productType));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $productType->refresh();
    expect($productType->is_active)->toBeFalse();
});

test('cannot delete product type with products', function () {
    $productType = ProductType::factory()->create();
    $product = Product::factory()->create();
    $product->productTypes()->attach($productType);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.master.product-types.destroy', $productType));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect($productType->fresh())->not->toBeNull();
});

test('admin users can delete product type without products', function () {
    $productType = ProductType::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.master.product-types.destroy', $productType));

    $response->assertRedirect();
    $response->assertSessionHas('success');
    expect($productType->fresh())->toBeNull();
});

test('admin users can view product types as JSON API', function () {
    ProductType::factory()->count(3)->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.master.product-types.index'));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data' => [
            '*' => [
                'id',
                'name',
                'slug',
                'products_count',
                'is_active',
                'created_at',
                'updated_at',
            ],
        ],
    ]);
});

test('product types are ordered by name', function () {
    ProductType::factory()->create(['name' => 'Zebra']);
    ProductType::factory()->create(['name' => 'Apple']);
    ProductType::factory()->create(['name' => 'Mango']);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.master.product-types.index'));

    $response->assertStatus(200);
    $names = (array) $response->json('data.*.name');
    expect($names)->toEqual(collect($names)->sort()->values()->all());
});

test('product types include product count', function () {
    $productType = ProductType::factory()->create();
    $product = Product::factory()->create();
    $product->productTypes()->attach($productType);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.master.product-types.index'));

    $response->assertStatus(200);
    $data = $response->json('data');
    $found = false;
    foreach ($data as $item) {
        if ($item['id'] === $productType->id) {
            expect($item['products_count'])->toEqual(1);
            $found = true;
            break;
        }
    }
    expect($found)->toBeTrue();
});

// ── Authorization gates ──────────────────────────────────────────

test('admin without manage system settings permission cannot create product type', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $response = $this->actingAs($limitedUser)
        ->post(route('admin.master.product-types.store'), [
            'name' => 'Test Type',
            'is_active' => true,
        ]);

    $response->assertForbidden();
});

test('admin without manage system settings permission cannot update product type', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $productType = ProductType::factory()->create(['name' => 'Original']);

    $response = $this->actingAs($limitedUser)
        ->put(route('admin.master.product-types.update', $productType), [
            'name' => 'Modified',
            'is_active' => false,
        ]);

    $response->assertForbidden();
});

test('admin without manage system settings permission cannot delete product type', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $productType = ProductType::factory()->create();

    $response = $this->actingAs($limitedUser)
        ->delete(route('admin.master.product-types.destroy', $productType));

    $response->assertForbidden();
});

test('admin without manage system settings permission cannot toggle product type status', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $productType = ProductType::factory()->create(['is_active' => true]);

    $response = $this->actingAs($limitedUser)
        ->post(route('admin.master.product-types.status.toggle', $productType));

    $response->assertForbidden();
});
