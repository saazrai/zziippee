<?php

namespace Tests\Feature\Storefront;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_owner_can_view_their_order_status_page_200(): void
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
        $order = Order::factory()->create(['user_id' => $user->id, 'order_number' => 'ORD-2024-001']);

        $response = $this->actingAs($user)->get("/order-status/{$order->order_number}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('order'));
    }

    public function test_non_owner_receives_403(): void
    {
        $owner = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
        PrivacyConsent::create([
            'user_id' => $owner->id,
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
        $nonOwner = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
        PrivacyConsent::create([
            'user_id' => $nonOwner->id,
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
        $order = Order::factory()->create(['user_id' => $owner->id, 'order_number' => 'ORD-2024-001']);

        $response = $this->actingAs($nonOwner)->get("/order-status/{$order->order_number}");

        $response->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $order = Order::factory()->create(['order_number' => 'ORD-2024-001']);

        $response = $this->get("/order-status/{$order->order_number}");

        $response->assertRedirect('/login');
    }

    public function test_response_includes_order_prop_with_items_product_and_payment_loaded(): void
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

        $product = Product::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'order_number' => 'ORD-2024-001']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'unit_price' => 100,
            'quantity' => 1,
            'subtotal' => 100,
        ]);
        Payment::factory()->create([
            'order_id' => $order->id,
            'amount' => 100,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get("/order-status/{$order->order_number}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('order.items.0.product')
            ->has('order.payment'));
    }
}
