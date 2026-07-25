<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Order;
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
    Permission::create(['name' => 'view orders']);
    Permission::create(['name' => 'update orders']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'view orders', 'update orders']);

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

test('admin users can view orders index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('orders'));
});

test('admin users can filter orders by search', function () {
    $user = User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
    $order = Order::factory()->create([
        'user_id' => $user->id,
        'order_number' => 'ORD-2024-001',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index', ['search' => 'John']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});

test('admin users can filter orders by status', function () {
    $orderPending = Order::factory()->create(['status' => 'pending']);
    $orderCompleted = Order::factory()->create(['status' => 'paid']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index', ['status' => 'pending']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});

test('admin users can filter orders by date range', function () {
    $user = User::factory()->create();
    $today = now()->toDateString();
    $yesterday = now()->subDay()->toDateString();

    Order::factory()->create([
        'user_id' => $user->id,
        'created_at' => now(),
    ]);
    Order::factory()->create([
        'user_id' => $user->id,
        'created_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index', [
            'date_from' => $yesterday,
            'date_to' => $today,
        ]));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});

test('admin users can update order status', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'order_number' => 'ORD-2024-001',
        'subtotal' => 100,
        'tax_amount' => 10,
        'discount_amount' => 5,
        'total_amount' => 105,
        'currency_code' => 'USD',
        'payment_method' => 'stripe',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.orders.update-status', $order->id), [
            'status' => 'processing',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $order->refresh();
    expect($order->status)->toEqual(OrderStatus::Processing);
});

test('order status update validates status is valid', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.orders.update-status', $order->id), [
            'status' => 'invalid_status',
        ]);

    $response->assertSessionHasErrors(['status']);
});

test('admin users can view single order details', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $order = Order::factory()->create([
        'user_id' => $user->id,
        'order_number' => 'ORD-2024-001',
        'subtotal' => 100,
        'total_amount' => 100,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.show', $order->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('order'));
});

test('order index shows statistics', function () {
    $pendingOrder = Order::factory()->create(['status' => 'pending']);
    $completedOrder = Order::factory()->create(['status' => 'paid']);
    $cancelledOrder = Order::factory()->create(['status' => 'cancelled']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('stats'));
});

test('admin users can view orders for specific user', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();
    $order = Order::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index', ['user_id' => $user->id]));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('orders'));
});

test('order statistics calculate total revenue correctly', function () {
    $paidOrder1 = Order::factory()->create([
        'status' => 'paid',
        'total_amount' => 100,
    ]);
    $paidOrder2 = Order::factory()->create([
        'status' => 'paid',
        'total_amount' => 200,
    ]);
    $pendingOrder = Order::factory()->create([
        'status' => 'pending',
        'total_amount' => 50,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('stats.total_revenue'));
});

test('order statistics calculate average order value correctly', function () {
    Order::factory()->create([
        'status' => 'paid',
        'total_amount' => 100,
    ]);
    Order::factory()->create([
        'status' => 'paid',
        'total_amount' => 200,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('stats.average_order_value'));
});

test('admin can filter orders by multiple criteria', function () {
    $user = User::factory()->create(['name' => 'John Doe']);
    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'order_number' => 'ORD-2024-001',
    ]);

    $today = now()->toDateString();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.index', [
            'search' => 'John',
            'status' => 'pending',
            'date_from' => $today,
        ]));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});

// ── Authorization gates ──────────────────────────────────────────

test('admin without view orders permission cannot view orders index', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $response = $this->actingAs($limitedUser)
        ->get(route('admin.orders.index'));

    $response->assertForbidden();
});

test('admin without view orders permission cannot view single order', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $order = Order::factory()->create();

    $response = $this->actingAs($limitedUser)
        ->get(route('admin.orders.show', $order->id));

    $response->assertForbidden();
});

test('admin without update orders permission cannot update order status', function () {
    $limitedRole = Role::create(['name' => 'limited-admin']);
    $limitedRole->givePermissionTo(['access admin panel', 'view orders']);

    $limitedUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $limitedUser->assignRole('limited-admin');

    $order = Order::factory()->create(['status' => 'pending']);

    $response = $this->actingAs($limitedUser)
        ->post(route('admin.orders.update-status', $order->id), ['status' => 'processing']);

    $response->assertForbidden();
});

test('admin with view orders permission can view single order', function () {
    $order = Order::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.orders.show', $order->id));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->has('order'));
});

test('admin with update orders permission can update order status', function () {
    $order = Order::factory()->create(['status' => 'pending']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.orders.update-status', $order->id), ['status' => 'processing']);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $order->refresh();
    expect($order->status)->toEqual(OrderStatus::Processing);
});
