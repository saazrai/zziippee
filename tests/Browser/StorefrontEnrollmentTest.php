<?php

namespace Tests\Browser;

use App\Models\Enrollment;
use App\Models\Product;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * End-to-end tests for the unified catalog storefront + enrollment flow.
 */
class StorefrontEnrollmentTest extends DuskTestCase
{
    /**
     * The catalog is public — guests can browse it without logging in.
     */
    public function test_unauthenticated_user_can_view_catalog(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/catalog')
                ->assertPathIs('/catalog')
                ->assertSee('Certification Prep Catalog');
        });
    }

    /**
     * Legacy /certifications URL redirects to the unified catalog.
     */
    public function test_legacy_certifications_redirects_to_catalog(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/certifications')
                ->assertPathIs('/catalog');
        });
    }

    /**
     * A non-enrolled member sees the "View Details" catalog CTA.
     */
    public function test_non_enrolled_user_sees_view_details_button(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        Product::factory()->create(['is_active' => true]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/catalog')
                ->assertPathIs('/catalog')
                ->assertSee('View Details');
        });
    }

    /**
     * An enrolled member sees the "Start Learning" catalog CTA.
     */
    public function test_enrolled_user_sees_start_learning_button(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);
        Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/catalog')
                ->assertPathIs('/catalog')
                ->assertSee('Start Learning');
        });
    }

    /**
     * Clicking "View Details" navigates to the product detail page.
     */
    public function test_view_details_navigates_to_product_detail(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $browser->loginAs($user)
                ->visit('/catalog')
                ->clickLink('View Details')
                ->assertPathStartsWith('/catalog/')
                ->assertSee($product->name);
        });
    }

    /**
     * Clicking "Start Learning" takes an enrolled member into the learn hub.
     */
    public function test_start_learning_navigates_to_learn_hub(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);
        Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $browser->loginAs($user)
                ->visit('/catalog')
                ->clickLink('Start Learning')
                ->assertPathIs(route('learn.product', $product->slug));
        });
    }

    /**
     * Test enrolled user navigating to checkout is redirected to library.
     */
    public function test_enrolled_user_redirected_from_checkout(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['is_active' => true]);
        Enrollment::factory()->create([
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
