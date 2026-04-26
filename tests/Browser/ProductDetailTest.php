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

class ProductDetailTest extends DuskTestCase
{
    public function test_D1_product_detail_page_renders(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Detail Render', 'ccskv5-d1-'.uniqid(), true);

        $product->prices()->updateOrCreate(
            ['plan' => 'lifetime', 'duration' => null, 'currency_code' => 'USD'],
            ['price' => 149, 'discount_percent' => 0, 'is_active' => true]
        );

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/certifications/{$product->slug}")
                ->assertPathIs("/certifications/{$product->slug}")
                ->assertSee($product->name)
                ->assertSee('CCSK')
                ->assertSee('Proceed to Checkout');
        });
    }

    public function test_D2_enrolled_user_sees_enrollment_state(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Enrolled State', 'ccskv5-d2-'.uniqid(), true);

        Enrollment::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/certifications/{$product->slug}")
                ->assertPathIs("/certifications/{$product->slug}")
                ->assertSee('Start Learning')
                ->assertSee('Go to Library');
        });
    }

    public function test_D3_non_enrolled_user_sees_checkout_cta(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 CTA', 'ccskv5-d3-'.uniqid(), true);

        $product->prices()->updateOrCreate(
            ['plan' => 'monthly', 'duration' => 30, 'currency_code' => 'USD'],
            ['price' => 49, 'discount_percent' => 0, 'is_active' => true]
        );

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/certifications/{$product->slug}")
                ->assertPathIs("/certifications/{$product->slug}")
                ->assertSee('Proceed to Checkout');
        });
    }

    public function test_D4_course_details_content_visible_on_product_detail(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Course Details', 'ccskv5-d4-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/certifications/{$product->slug}")
                ->assertPathIs("/certifications/{$product->slug}")
                ->assertSee('About this Certification')
                ->assertSee('120-minute exam')
                ->assertSee('CCSK cloud security certification prep course');
        });
    }

    public function test_D5_inactive_product_returns_404(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Inactive', 'ccskv5-d5-'.uniqid(), false);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/certifications/{$product->slug}")
                ->assertSee('404');
        });
    }

    public function test_D6_breadcrumb_navigation_back_to_certifications(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 Breadcrumb', 'ccskv5-d6-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($user, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit("/certifications/{$product->slug}")
                ->script("
                    const link = [...document.querySelectorAll('a')]
                        .find((a) => a.textContent.trim() === 'Certifications' && a.getAttribute('href')?.includes('/certifications'));
                    if (link) window.location.href = link.href;
                ");
            $browser->pause(700)
                ->assertPathIs('/certifications');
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
                'description' => 'CCSKv5 product detail test fixture',
                'is_active' => $isActive,
            ]
        );
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }
}

