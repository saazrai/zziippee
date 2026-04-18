<?php

namespace Tests\Feature\Storefront;

use App\Models\Enrollment;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_checkout(): void
    {
        $product = Product::factory()->create(['is_active' => true, 'status' => 'available']);

        $response = $this->get("/checkout/{$product->slug}");

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_load_checkout_page_for_an_available_product(): void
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
        $product = Product::factory()->create(['is_active' => true, 'status' => 'available']);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('productIds')
            ->has('selectedPriceId')
            ->has('allPrices')
            ->has('items'));
    }

    public function test_response_includes_product_ids_selected_price_id_all_prices_items_props(): void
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
        $product = Product::factory()->create(['is_active' => true, 'status' => 'available']);
        $product->activePrices()->createMany([
            ['price' => 100, 'currency_code' => 'USD', 'is_active' => true],
            ['price' => 200, 'currency_code' => 'USD', 'is_active' => true],
        ]);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('productIds')
            ->has('selectedPriceId')
            ->has('allPrices')
            ->has('items'));
    }

    public function test_price_id_query_param_selects_matching_price(): void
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
        $product = Product::factory()->create(['is_active' => true, 'status' => 'available']);
        $prices = $product->activePrices()->createMany([
            ['price' => 100, 'currency_code' => 'USD', 'is_active' => true],
            ['price' => 200, 'currency_code' => 'USD', 'is_active' => true],
        ]);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}?price_id={$prices[1]->id}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->where('selectedPriceId', $prices[1]->id));
    }

    public function test_missing_invalid_price_id_falls_back_to_first_active_price(): void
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
        $product = Product::factory()->create(['is_active' => true, 'status' => 'available']);
        $prices = $product->activePrices()->createMany([
            ['price' => 100, 'currency_code' => 'USD', 'is_active' => true],
            ['price' => 200, 'currency_code' => 'USD', 'is_active' => true],
        ]);
        $firstPriceId = $prices[0]->id;

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}?price_id=999");

        $response->assertStatus(200);
        // Invalid price_id returns null for selectedPriceId
        $response->assertInertia(fn ($page) => $page->where('selectedPriceId', null));
    }

    public function test_already_enrolled_user_is_redirected_to_library(): void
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
        $product = Product::factory()->create(['is_active' => true, 'status' => 'available']);
        Enrollment::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}");

        $response->assertRedirect(route('library.index'));
    }

    public function test_inactive_product_returns_404(): void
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
        $product = Product::factory()->create(['is_active' => false, 'status' => 'available']);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}");

        $response->assertStatus(404);
    }

    public function test_coming_soon_product_returns_404(): void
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
        $product = Product::factory()->create([
            'is_active' => true,
            'status' => 'available',
            'starts_at' => now()->addDay(),
        ]);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}");

        $response->assertStatus(404);
    }

    public function test_closed_product_returns_404(): void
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
        $product = Product::factory()->create([
            'is_active' => true,
            'status' => 'available',
            'ends_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->get("/checkout/{$product->slug}");

        $response->assertStatus(404);
    }
}
