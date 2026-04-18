<?php

namespace Tests\Feature\Storefront;

use App\Models\Enrollment;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_active_product_detail(): void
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
        $product = Product::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->get("/certifications/{$product->slug}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('product')
            ->has('userEnrollment'));
    }

    public function test_response_includes_nested_course_and_course_vendor_relationships(): void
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
        $product = Product::factory()->create(['is_active' => true]);
        $product->course->load('vendor');

        $response = $this->actingAs($user)->get("/certifications/{$product->slug}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('product.course')
            ->has('product.course.vendor'));
    }

    public function test_enrolled_user_user_enrollment_prop_is_populated(): void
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
        $product = Product::factory()->create(['is_active' => true]);
        Enrollment::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get("/certifications/{$product->slug}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->whereNotNull('userEnrollment')
            ->has('userEnrollment.id')
            ->has('userEnrollment.status')
            ->has('userEnrollment.purchased_at'));
    }

    public function test_non_enrolled_user_user_enrollment_prop_is_null(): void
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
        $product = Product::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->get("/certifications/{$product->slug}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->whereNull('userEnrollment'));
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
        $product = Product::factory()->create(['is_active' => false]);

        $response = $this->actingAs($user)->get("/certifications/{$product->slug}");

        $response->assertStatus(404);
    }
}
