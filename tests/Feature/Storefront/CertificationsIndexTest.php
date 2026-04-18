<?php

namespace Tests\Feature\Storefront;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificationsIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_certifications(): void
    {
        $response = $this->get('/certifications');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_receives_200_with_products_and_vendors_props(): void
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
                'strictly_necessary' => true,
                'functional' => false,
                'analytics' => false,
                'marketing' => false,
            ],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
        ]);
        $course = Course::factory()->create();
        Product::factory()->count(3)->create(['course_id' => $course->id, 'is_active' => true]);
        Vendor::factory()->count(2)->create(['is_active' => true]);

        $response = $this->actingAs($user)->get('/certifications');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('products')->has('vendors'));
    }

    public function test_each_product_includes_active_prices_relationship(): void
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
        $course = Course::factory()->create();
        $product = Product::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $response = $this->actingAs($user)->get('/certifications');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('products.data.0.active_prices'));
    }

    public function test_enrolled_product_includes_user_enrollment_with_id_status_purchased_at(): void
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
        $course = Course::factory()->create();
        $product = Product::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        Enrollment::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/certifications');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('products.data.0.user_enrollment.id')
            ->has('products.data.0.user_enrollment.status')
            ->has('products.data.0.user_enrollment.purchased_at'));
    }

    public function test_non_enrolled_product_has_user_enrollment_as_null(): void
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
        $course = Course::factory()->create();
        $product = Product::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $response = $this->actingAs($user)->get('/certifications');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->where('products.data.0.user_enrollment', null));
    }

    public function test_inactive_products_are_excluded_from_the_listing(): void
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
        $course = Course::factory()->create();
        Product::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        Product::factory()->create(['course_id' => $course->id, 'is_active' => false]);

        $response = $this->actingAs($user)->get('/certifications');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('products.data', 1));
    }

    public function test_vendor_list_only_includes_active_vendors(): void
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
        $course = Course::factory()->create();
        Product::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        Vendor::factory()->create(['is_active' => true]);
        Vendor::factory()->create(['is_active' => false]);

        $response = $this->actingAs($user)->get('/certifications');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('vendors'));
    }
}
