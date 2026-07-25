<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Order;
use App\Models\Payment;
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
    Permission::create(['name' => 'manage refunds']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage refunds']);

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

test('admin users can view refunds index page', function () {
    $payment = Payment::factory()->create(['status' => 'refunded']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.refunds.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('refunds'));
});

test('admin users can filter refunds by gateway', function () {
    $razorpayRefund = Payment::factory()->create([
        'status' => 'refunded',
        'payment_gateway' => 'razorpay',
    ]);
    $stripeRefund = Payment::factory()->create([
        'status' => 'refunded',
        'payment_gateway' => 'stripe',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.refunds.index', ['gateway' => 'razorpay']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});

test('admin users can filter refunds by date range', function () {
    $today = now()->toDateString();
    $yesterday = now()->subDay()->toDateString();

    Payment::factory()->create([
        'status' => 'refunded',
        'paid_at' => now(),
    ]);
    Payment::factory()->create([
        'status' => 'refunded',
        'paid_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.refunds.index', [
            'start_date' => $yesterday,
            'end_date' => $today,
        ]));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});

test('admin users can view eligible payments for refund', function () {
    $order1 = Order::factory()->create(['status' => 'paid']);
    $order2 = Order::factory()->create(['status' => 'processing']);

    Payment::factory()->create([
        'order_id' => $order1->id,
        'status' => 'paid',
        'payment_gateway' => 'stripe',
    ]);
    Payment::factory()->create([
        'order_id' => $order2->id,
        'status' => 'paid',
        'payment_gateway' => 'stripe',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.refunds.eligible'));

    $response->assertStatus(200);
    $response->assertJsonStructure(['payments']);
});

test('admin users can view refund history for payment', function () {
    $order = Order::factory()->create(['status' => 'paid']);
    $payment = Payment::factory()->create([
        'order_id' => $order->id,
        'amount' => 100,
        'status' => 'refunded',
        'payment_gateway' => 'stripe',
        'paid_at' => now(),
        'response_data' => [
            'refunds' => [
                [
                    'amount' => 5000,
                    'created_at' => now()->subDay(),
                ],
            ],
        ],
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.refunds.history', $payment->id));

    $response->assertStatus(200);
    $response->assertJsonStructure(['history']);
});

test('admin can filter refunds by multiple criteria', function () {
    $stripeRefund = Payment::factory()->create([
        'status' => 'refunded',
        'payment_gateway' => 'stripe',
        'amount' => 100,
        'paid_at' => now(),
    ]);

    $today = now()->toDateString();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.refunds.index', [
            'gateway' => 'stripe',
            'start_date' => $today,
            'end_date' => $today,
        ]));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters'));
});
