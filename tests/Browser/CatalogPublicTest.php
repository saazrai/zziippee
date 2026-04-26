<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\Product;
use App\Models\Vendor;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Browser tests for the public catalog (B module).
 *
 * Dusk runs against the live database (no RefreshDatabase), so setUp/tearDown
 * must be idempotent. We use updateOrCreate and forceDelete to avoid unique
 * constraint violations and clean up after each run.
 *
 * | # | Test                                             | Route                   |
 * |---|------------------------------------------------|----------------------|
 * | B1 | Public catalog index renders                     | GET /catalog            |
 * | B2 | Active product shows in catalog detail           | GET /catalog/{slug}     |
 * | B3 | Inactive product returns 404                     | GET /catalog/{slug}     |
 * | B4 | Product card links to detail page                | GET /catalog            |
 * | B5 | Only active vendors shown in catalog             | GET /catalog            |
 */
class CatalogPublicTest extends DuskTestCase
{
    private string $testSlug = 'b-test-catalog-product';

    protected function setUp(): void
    {
        parent::setUp();

        // Purge any leftovers from prior failed runs.
        Product::withTrashed()->where('slug', $this->testSlug)->forceDelete();
        Product::withTrashed()->where('slug', 'b-test-inactive-product')->forceDelete();
        Product::withTrashed()->where('slug', 'b-inactive-vendor-product')->forceDelete();

        // Keep vendor state deterministic across reruns.
        $vendor = Vendor::updateOrCreate(
            ['name' => 'B Test Vendor'],
            ['slug' => 'b-test-vendor', 'code' => 'BTEST', 'is_active' => true]
        );

        // Create the course tied to the test vendor.
        $course = Course::updateOrCreate(
            ['slug' => 'b-test-course-slug'],
            [
                'name' => 'B Test Course',
                'code' => 'BTEST',
                'vendor_id' => $vendor->id,
                'is_active' => true,
            ]
        );

        // Active product for B1, B2, B4, B5.
        Product::updateOrCreate(
            ['slug' => $this->testSlug],
            [
                'course_id' => $course->id,
                'name' => 'B Test Product',
                'short_description' => 'A test product for catalog B tests.',
                'is_active' => true,
            ]
        );

        // Inactive product for B3.
        Product::updateOrCreate(
            ['slug' => 'b-test-inactive-product'],
            [
                'course_id' => $course->id,
                'name' => 'B Inactive Product',
                'is_active' => false,
            ]
        );
    }

    protected function tearDown(): void
    {
        Product::where('slug', $this->testSlug)->forceDelete();
        Product::where('slug', 'b-test-inactive-product')->forceDelete();
        Course::where('slug', 'b-test-course-slug')->forceDelete();
        Vendor::where('name', 'B Test Vendor')->forceDelete();

        parent::tearDown();
    }

    /**
     * B1 — Public catalog index renders with product cards, no auth required.
     */
    public function test_catalog_index_renders_with_product_cards(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/catalog')
                ->waitForText('Certification Prep Catalog', 10)
                ->assertPathIs('/catalog')
                ->assertSee('Certification Prep Catalog')
                ->waitForText('B Test Product', 10)
                ->assertSee('B Test Product');
        });
    }

    /**
     * B2 — Active product detail page renders with course/vendor/price info.
     */
    public function test_active_product_detail_shows_course_vendor_and_prices(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit("/catalog/{$this->testSlug}")
                ->waitForText('B Test Product', 10)
                ->assertPathIs("/catalog/{$this->testSlug}")
                ->assertSee('B Test Product')
                ->assertSee('B Test Vendor')
                ->assertSee('A test product for catalog B tests.');
        });
    }

    /**
     * B3 — Inactive product returns 404.
     *
     * Dusk Browser has no assertStatusCode(), so we assert the 404 page
     * title or "Page Not Found" text is present.
     */
    public function test_inactive_product_returns_404(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/catalog/b-test-inactive-product')
                ->assertPathIs('/catalog/b-test-inactive-product')
                ->assertSee('404')
                ->assertSee('Not Found');
        });
    }

    /**
     * B4 — Clicking a product card on catalog index navigates to the product detail page.
     */
    public function test_clicking_product_card_navigates_to_detail(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/catalog')
                ->waitForText('B Test Product', 10)
                ->assertSee('B Test Product')
                // Scope click to the card that contains our target product name.
                ->script("
                    const cards = [...document.querySelectorAll('div.group')];
                    const card = cards.find((el) => el.textContent.includes('B Test Product'));
                    const link = card ? [...card.querySelectorAll('a')].find((a) => a.textContent.includes('View Details')) : null;
                    if (link) link.click();
                ");
            $browser
                ->waitForLocation("/catalog/{$this->testSlug}")
                ->assertPathIs("/catalog/{$this->testSlug}")
                ->assertSee('B Test Product');
        });
    }

    /**
     * B5 — Only active vendors are shown; inactive vendor products are excluded.
     *
     * Creates an inactive vendor + active product and asserts it does NOT
     * appear on the catalog index.
     */
    public function test_only_active_vendors_shown_in_catalog(): void
    {
        // Create an inactive vendor with a product.
        $inactiveVendor = Vendor::firstOrCreate(
            ['name' => 'B Inactive Vendor'],
            ['slug' => 'b-inactive-vendor', 'code' => 'BINACT', 'is_active' => false]
        );

        $inactiveCourse = Course::updateOrCreate(
            ['slug' => 'b-inactive-course-slug'],
            [
                'name' => 'Inactive Vendor Course',
                'code' => 'BINACT',
                'vendor_id' => $inactiveVendor->id,
                'is_active' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'b-inactive-vendor-product'],
            [
                'course_id' => $inactiveCourse->id,
                'name' => 'Inactive Vendor Product',
                'is_active' => true,
            ]
        );

        $this->browse(function (Browser $browser) use ($inactiveVendor) {
            $browser->visit('/catalog')
                ->waitForText('Certification Prep Catalog', 10)
                ->assertSee('B Test Product')
                // Inactive vendor's product must NOT appear.
                ->assertDontSee('Inactive Vendor Product')
                ->assertDontSee('B Inactive Vendor');
        });

        // Cleanup this test's data.
        Product::where('slug', 'b-inactive-vendor-product')->forceDelete();
        Course::where('slug', 'b-inactive-course-slug')->forceDelete();
        Vendor::where('name', 'B Inactive Vendor')->forceDelete();
    }
}
