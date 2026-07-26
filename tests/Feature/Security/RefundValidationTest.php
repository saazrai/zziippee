<?php

namespace Tests\Feature\Security;

use App\Enums\PaymentStatus;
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
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage refunds']);

    $role = Role::create(['name' => 'admin']);
    $role->givePermissionTo(['access admin panel', 'manage refunds']);

    $this->admin = User::factory()->create(['is_active' => true]);
    $this->admin->assignRole('admin');
    // AdminAccess middleware requires MFA for admin-panel access (ASVS 6.3.3).
    $this->admin->forceFill(['two_factor_confirmed_at' => now(), 'two_factor_secret' => 'test-secret'])->save();

    $this->order = Order::factory()->create(['status' => 'paid', 'total_amount' => 100.00]);
    $this->payment = Payment::factory()->create([
        'order_id' => $this->order->id,
        'amount' => 100.00,
        'status' => PaymentStatus::Captured,
        'payment_gateway' => 'razorpay',
    ]);
});

// C-01 — Refund amount validation must enforce max = payment amount

test('refund amount exceeding payment amount is rejected with 422', function () {
    $response = $this->actingAs($this->admin)
        ->postJson(route('admin.refunds.process', $this->payment), [
            'amount' => 999.99,
        ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['amount']);
});

test('refund amount of zero is rejected', function () {
    $response = $this->actingAs($this->admin)
        ->postJson(route('admin.refunds.process', $this->payment), [
            'amount' => 0,
        ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['amount']);
});

test('refund amount of negative value is rejected', function () {
    $response = $this->actingAs($this->admin)
        ->postJson(route('admin.refunds.process', $this->payment), [
            'amount' => -50,
        ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['amount']);
});

test('partial refund within payment amount passes form validation', function () {
    $response = $this->actingAs($this->admin)
        ->postJson(route('admin.refunds.process', $this->payment), [
            'amount' => 50.00,
        ]);

    // Should not get a validation error on amount specifically
    // (may get 422 from gateway since no real gateway in test, but not from form validation)
    $errors = $response->json('errors.amount');
    expect($errors)->toBeNull();
});

test('unauthenticated users cannot process refunds', function () {
    $response = $this->postJson(route('admin.refunds.process', $this->payment), [
        'amount' => 50.00,
    ]);

    $response->assertStatus(401);
});

test('refund amount exactly equal to payment amount passes validation', function () {
    $response = $this->actingAs($this->admin)
        ->postJson(route('admin.refunds.process', $this->payment), [
            'amount' => 100.00,
        ]);

    $errors = $response->json('errors.amount');
    expect($errors)->toBeNull();
});
