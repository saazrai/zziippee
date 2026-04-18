<?php

namespace Tests\Feature\Storefront;

use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_returns_401(): void
    {
        $product = Product::factory()->create(['is_active' => true]);
        $price = $product->activePrices()->create(['price' => 0, 'is_active' => true]);

        $response = $this->postJson('/api/orders', [
            'product_ids' => [$product->id],
            'product_price_ids' => [$price->id],
            'gateway' => 'free',
        ]);

        $response->assertStatus(401);
    }

    public function test_valid_free_enrollment_returns_success_with_order_number(): void
    {
        $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now(), 'name' => 'Test User', 'email' => 'test@example.com']);
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
        ]);
        $product = Product::factory()->create(['is_active' => true]);
        $price = $product->activePrices()->create(['price' => 0, 'is_active' => true]);

        $response = $this->actingAs($user)->postJson('/api/orders', [
            'product_ids' => [$product->id],
            'product_price_ids' => [$price->id],
            'gateway' => 'free',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'free', 'order' => ['order_number']]);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('free', true);
    }

    public function test_free_enrollment_creates_enrollment_record_with_status_active(): void
    {
        $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now(), 'name' => 'Test User', 'email' => 'test@example.com']);
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
        ]);
        $product = Product::factory()->create(['is_active' => true]);
        $price = $product->activePrices()->create(['price' => 0, 'is_active' => true]);

        $this->actingAs($user)->postJson('/api/orders', [
            'product_ids' => [$product->id],
            'product_price_ids' => [$price->id],
            'gateway' => 'free',
        ]);

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);
    }

    public function test_free_enrollment_creates_order_record_with_status_paid_and_total_amount_0(): void
    {
        $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now(), 'name' => 'Test User', 'email' => 'test@example.com']);
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
        ]);
        $product = Product::factory()->create(['is_active' => true]);
        $price = $product->activePrices()->create(['price' => 0, 'is_active' => true]);

        $this->actingAs($user)->postJson('/api/orders', [
            'product_ids' => [$product->id],
            'product_price_ids' => [$price->id],
            'gateway' => 'free',
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'paid',
            'total_amount' => 0,
        ]);
    }

    public function test_missing_product_ids_returns_422_validation_error(): void
    {
        $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
        ]);

        $response = $this->actingAs($user)->postJson('/api/orders', [
            'product_price_ids' => [1],
            'gateway' => 'free',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('product_ids');
    }

    public function test_product_ids_referencing_inactive_products_returns_422(): void
    {
        $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now(), 'name' => 'Test User', 'email' => 'test@example.com']);
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
        ]);
        $inactiveProduct = Product::factory()->create(['is_active' => false]);
        $inactivePrice = $inactiveProduct->activePrices()->create(['price' => 0, 'is_active' => true]);

        $response = $this->actingAs($user)->postJson('/api/orders', [
            'product_ids' => [$inactiveProduct->id],
            'product_price_ids' => [$inactivePrice->id],
            'gateway' => 'free',
        ]);

        $response->assertStatus(422);
    }
}
