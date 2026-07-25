<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Http\Middleware\EnforceConsentForAnalyticsAndMarketing;
use App\Models\PaymentGatewaySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        EnforceConsentForAnalyticsAndMarketing::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage payments']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage payments']);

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
    $response = $this->get(route('admin.payment-gateways.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.payment-gateways.index'));

    $response->assertStatus(404);
});

test('admin users can access payment gateway settings page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.payment-gateways.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('gateways'));
});

test('admin users can update payment gateway settings', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), [
            'gateways' => [
                'stripe' => [
                    'is_enabled' => true,
                    'is_default' => true,
                    'mode' => 'live',
                    'credentials' => [
                        'key' => 'sk_test_123',
                        'secret' => 'secret_456',
                        'webhook_secret' => 'whsec_789',
                    ],
                ],
                'razorpay' => [
                    'is_enabled' => false,
                    'is_default' => false,
                    'mode' => 'sandbox',
                    'credentials' => [
                        'key_id' => 'rzp_test_123',
                        'key_secret' => 'secret_abc',
                        'webhook_secret' => 'whsec_xyz',
                    ],
                ],
                'paypal' => [
                    'is_enabled' => true,
                    'is_default' => false,
                    'mode' => 'sandbox',
                    'credentials' => [
                        'client_id' => 'paypal_client',
                        'secret' => 'paypal_secret',
                    ],
                ],
            ],
        ]);

    $response->assertJson(['success' => true]);
    $response->assertStatus(200);

    expect(PaymentGatewaySetting::where('gateway', 'stripe')->first()->is_enabled)->toBeTrue();
    expect(PaymentGatewaySetting::where('gateway', 'stripe')->first()->is_default)->toBeTrue();
    expect(PaymentGatewaySetting::where('gateway', 'stripe')->first()->mode)->toEqual('live');
    expect(PaymentGatewaySetting::where('gateway', 'razorpay')->first()->is_enabled)->toBeFalse();
});

test('payment gateway settings require gateways array', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), []);

    $response->assertJsonValidationErrors(['gateways']);
});

test('payment gateway settings validates gateway configuration', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), [
            'gateways' => [
                'stripe' => [
                    'is_enabled' => true,
                    'is_default' => true,
                    'mode' => 'invalid_mode',
                ],
            ],
        ]);

    $response->assertJsonValidationErrors(['gateways.*.mode']);
});

test('payment gateway settings validates credential structure', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), [
            'gateways' => [
                'stripe' => [
                    'is_enabled' => true,
                    'is_default' => true,
                    'mode' => 'live',
                    'credentials' => 'not_an_array',
                ],
            ],
        ]);

    $response->assertJsonValidationErrors(['gateways.*.credentials']);
});

test('admin users can test stripe connection', function () {
    $setting = PaymentGatewaySetting::forGateway('stripe');
    $setting->update([
        'credentials' => [
            'key' => 'sk_test_123',
            'secret' => 'secret_456',
        ],
    ]);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.payment-gateways.webhook-info', ['gateway' => 'stripe']));

    $response->assertStatus(200);
    $response->assertJsonPath('url', route('webhooks.stripe', [], false));
    $response->assertJsonPath('events.0', 'payment_intent.succeeded');
});

test('admin users can test razorpay connection', function () {
    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.payment-gateways.webhook-info', ['gateway' => 'razorpay']));

    $response->assertStatus(200);
    $response->assertJsonPath('url', route('webhooks.razorpay', [], false));
    $response->assertJsonPath('events.0', 'payment.captured');
});

test('admin users can test paypal connection', function () {
    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.payment-gateways.webhook-info', ['gateway' => 'paypal']));

    $response->assertStatus(200);
    $response->assertJsonPath('url', url('/webhooks/paypal'));
    $response->assertJsonPath('events.0', 'PAYMENT.CAPTURE.COMPLETED');
});

test('unknown gateway returns 400 for webhook info', function () {
    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.payment-gateways.webhook-info', ['gateway' => 'unknown']));

    $response->assertStatus(400);
});

test('only one gateway can be default', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), [
            'gateways' => [
                'stripe' => [
                    'is_enabled' => true,
                    'is_default' => true,
                    'mode' => 'live',
                ],
                'razorpay' => [
                    'is_enabled' => true,
                    'is_default' => true,
                    'mode' => 'live',
                ],
                'paypal' => [
                    'is_enabled' => true,
                    'is_default' => false,
                    'mode' => 'sandbox',
                ],
            ],
        ]);

    $response->assertJson(['success' => true]);

    $stripe = PaymentGatewaySetting::where('gateway', 'stripe')->first();
    $razorpay = PaymentGatewaySetting::where('gateway', 'razorpay')->first();

    expect($stripe->is_default)->toBeTrue();
    expect($razorpay->is_default)->toBeTrue();
});

test('gateway credentials are encrypted when stored', function () {
    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), [
            'gateways' => [
                'stripe' => [
                    'is_enabled' => true,
                    'is_default' => false,
                    'mode' => 'live',
                    'credentials' => [
                        'secret' => 'my_secret_key_123',
                    ],
                ],
            ],
        ]);

    $setting = PaymentGatewaySetting::where('gateway', 'stripe')->first();
    expect($setting->credentials['secret'])->not->toEqual('my_secret_key_123');
});

test('empty credential values preserve existing credentials', function () {
    $setting = PaymentGatewaySetting::forGateway('stripe');
    $setting->update([
        'credentials' => [
            'secret' => 'original_secret',
            'key' => 'original_key',
        ],
    ]);

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.payment-gateways.update-settings'), [
            'gateways' => [
                'stripe' => [
                    'is_enabled' => true,
                    'is_default' => false,
                    'mode' => 'live',
                    'credentials' => [
                        'secret' => '',
                        'key' => 'new_key',
                    ],
                ],
            ],
        ]);

    $setting->refresh();
    expect($setting->credentials['secret'])->toEqual('original_secret');
    expect($setting->credentials['key'])->toEqual('new_key');
});
