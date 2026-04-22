<?php

namespace Tests\Browser;

use App\Models\Enrollment;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * End-to-end tests for storefront enrollment flow.
 * Replaces stale AssessmentFlowTest.php.
 */
class StorefrontEnrollmentTest extends DuskTestCase
{
    /**
     * Test unauthenticated user is redirected to login when visiting certifications.
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/certifications')
                ->assertPathIs('/login');
        });
    }

    /**
     * Test authenticated non-enrolled user sees "View & Enroll" button.
     */
    public function test_non_enrolled_user_sees_view_enroll_button(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee('View & Enroll');
        });
    }

    /**
     * Test authenticated enrolled user sees "Start Learning" button.
     */
    public function test_enrolled_user_sees_start_learning_button(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee('Start Learning');
        });
    }

    /**
     * Test clicking "View & Enroll" navigates to product detail page.
     */
    public function test_view_enroll_navigates_to_product_detail(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $browser->loginAs($user)
                ->visit('/certifications')
                ->clickLink('View & Enroll')
                ->assertPathStartsWith('/certifications/')
                ->assertSee($product->name);
        });
    }

    /**
     * Test clicking "Start Learning" navigates to certifications.show (product page).
     */
    public function test_start_learning_navigates_to_product_page(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $browser->loginAs($user)
                ->visit('/certifications')
                ->clickLink('Start Learning')
                ->assertPathIs(route('certifications.show', $product->slug));
        });
    }

    /**
     * Test enrolled user navigating to checkout is redirected to library.
     */
    public function test_enrolled_user_redirected_from_checkout(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->assertPathIs('/library');
        });
    }

    /**
     * Test user can complete free enrollment from checkout page.
     */
    public function test_user_can_complete_free_enrollment(): void
    {
        $user = User::factory()->create(['is_active' => true, 'name' => 'Test User', 'email' => 'test@example.com']);
        $product = Product::factory()->create(['is_active' => true]);
        $product->activePrices()->create([
            'price' => 0,
            'discount_percent' => 0,
            'plan' => 'lifetime',
            'duration' => null,
            'currency_code' => 'USD',
            'is_active' => true,
        ]);
        $this->browse(function (Browser $browser) use ($user, $product) {
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->assertPathIs("/checkout/{$product->slug}")
                ->press('Enroll')
                ->assertPathStartsWith('/order-status/');
        });
     }
}
