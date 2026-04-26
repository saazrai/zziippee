<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Enrollment;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Str;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CheckoutFlowTest extends DuskTestCase
{
    public function test_E1_guest_redirected_to_login_on_checkout(): void
    {
        $product = $this->createCcskProduct('CCSKv5 Checkout Guest', 'ccskv5-e1-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($product) {
            $this->clearBrowserSession($browser);
            $browser->visit("/checkout/{$product->slug}")
                ->assertPathIs('/login');
        });
    }

    public function test_E2_checkout_page_renders_with_product_info(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Checkout Render', 'ccskv5-e2-'.uniqid(), true);
        $product->prices()->updateOrCreate(
            ['plan' => 'monthly', 'duration' => 30, 'currency_code' => 'USD'],
            ['price' => 59, 'discount_percent' => 0, 'is_active' => true]
        );

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->assertPathIs("/checkout/{$product->slug}")
                ->assertSee($product->name)
                ->assertSee('Enroll');
        });
    }

    public function test_E3_price_selector_changes_selected_plan(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Plan Select', 'ccskv5-e3-'.uniqid(), true);
        $product->prices()->updateOrCreate(
            ['plan' => 'monthly', 'duration' => 30, 'currency_code' => 'USD'],
            ['price' => 100, 'discount_percent' => 0, 'is_active' => true]
        );
        $product->prices()->updateOrCreate(
            ['plan' => 'annual', 'duration' => 365, 'currency_code' => 'USD'],
            ['price' => 900, 'discount_percent' => 0, 'is_active' => true]
        );

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->tap(fn (Browser $b) => $this->dismissCookieBannerIfPresent($b))
                ->assertPathIs("/checkout/{$product->slug}")
                ->press('Annual')
                ->pause(500)
                ->assertScript(
                    "(() => {
                        const btn = [...document.querySelectorAll('button')].find(b => b.textContent.includes('Annual'));
                        return !!btn && btn.className.includes('border-indigo-500');
                    })()",
                    true
                );
        });
    }

    public function test_E4_free_product_enrollment_works(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Free', 'ccskv5-e4-'.uniqid(), true);
        $product->prices()->updateOrCreate(
            ['plan' => 'lifetime', 'duration' => null, 'currency_code' => 'USD'],
            ['price' => 0, 'discount_percent' => 0, 'is_active' => true]
        );

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->tap(fn (Browser $b) => $this->dismissCookieBannerIfPresent($b))
                ->assertPathIs("/checkout/{$product->slug}")
                ->press('Enroll')
                ->pause(1200)
                ->assertScript("window.location.pathname.startsWith('/order-status/')", true);
        });
    }

    public function test_E5_enrolled_user_redirected_to_library(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Enrolled Checkout', 'ccskv5-e5-'.uniqid(), true);

        Enrollment::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->assertPathIs('/library');
        });
    }

    public function test_E6_inactive_product_returns_404_on_checkout(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Inactive Checkout', 'ccskv5-e6-'.uniqid(), false);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->assertSee('404');
        });
    }

    public function test_E7_coming_soon_product_returns_404(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Coming Soon', 'ccskv5-e7-'.uniqid(), true);
        $product->update(['starts_at' => now()->addDays(7)]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/checkout/{$product->slug}")
                ->assertSee('404');
        });
    }

    private function createVerifiedUserWithConsent(): User
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        PrivacyConsent::factory()->given()->create([
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Dusk',
        ]);

        return $user;
    }

    private function createCcskProduct(string $productName, string $slug, bool $isActive = true): Product
    {
        $vendor = Vendor::firstOrCreate(
            ['name' => 'Cloud Security Alliance'],
            [
                'slug' => 'cloud-security-alliance',
                'code' => 'CSA',
                'description' => 'Cloud Security Alliance vendor profile',
                'website' => 'https://cloudsecurityalliance.org',
                'logo_url' => null,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $course = Course::firstOrCreate(
            ['slug' => 'certificate-of-cloud-security-knowledge-ccsk'],
            [
                'vendor_id' => $vendor->id,
                'course_level_id' => CourseLevel::query()->value('id') ?? CourseLevel::factory()->create()->id,
                'name' => 'Certificate of Cloud Security Knowledge (CCSK)',
                'code' => 'CCSK',
                'description' => 'CCSK cloud security certification prep course',
                'exam_duration_minutes' => 120,
                'passing_score' => 70,
                'total_questions' => 60,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        return Product::updateOrCreate(
            ['slug' => Str::slug($slug)],
            [
                'course_id' => $course->id,
                'name' => $productName,
                'short_description' => 'Cloud security fundamentals and architecture',
                'description' => 'CCSKv5 checkout flow test fixture',
                'is_active' => $isActive,
                'starts_at' => null,
                'ends_at' => null,
            ]
        );
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }

    private function dismissCookieBannerIfPresent(Browser $browser): void
    {
        $browser->script("
            const btn = [...document.querySelectorAll('button')]
                .find((b) => b.textContent && b.textContent.trim() === 'Accept All Cookies');
            if (btn) btn.click();
        ");
        $browser->pause(300);
    }
}

