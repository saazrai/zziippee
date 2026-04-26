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

class StorefrontCertificationsTest extends DuskTestCase
{
    public function test_C1_guest_redirected_to_login_on_certifications(): void
    {
        $this->browse(function (Browser $browser) {
            $this->clearBrowserSession($browser);

            $browser->visit('/certifications')
                ->assertPathIs('/login');
        });
    }

    public function test_C2_authenticated_user_sees_product_cards(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $suffix = uniqid();
        $first = $this->createCcskProduct('CCSKv5', "ccskv5-c2-alpha-{$suffix}");
        $second = $this->createCcskProduct('CCSKv5 Plus', "ccskv5-c2-beta-{$suffix}");

        $this->browse(function (Browser $browser) use ($user, $first, $second) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee($first->name)
                ->assertSee($second->name);
        });
    }

    public function test_C3_certifications_cards_show_active_prices(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $productName = 'CCSKv5 Price Check';
        $product = $this->createCcskProduct($productName, 'ccskv5-c3-priced-'.uniqid());
        $product->prices()->updateOrCreate(
            [
                'plan' => 'monthly',
                'duration' => 30,
                'currency_code' => 'USD',
            ],
            [
                'price' => 99,
                'discount_percent' => 0,
                'is_active' => true,
            ]
        );

        $this->browse(function (Browser $browser) use ($user, $productName) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertScript(
                    "(() => {
                        const cards = [...document.querySelectorAll('div.group')];
                        const card = cards.find((el) => el.textContent.includes('{$productName}'));
                        return !!card && card.textContent.includes('$99');
                    })()",
                    true
                );
        });
    }

    public function test_C4_non_enrolled_product_shows_view_enroll_button(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $this->createCcskProduct('CCSKv5 ViewEnroll', 'ccskv5-c4-'.uniqid());

        $this->browse(function (Browser $browser) use ($user) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee('View & Enroll');
        });
    }

    public function test_C5_enrolled_product_shows_start_learning_button(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $product = $this->createCcskProduct('CCSKv5 StartLearning', 'ccskv5-c5-'.uniqid());

        Enrollment::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'course_id' => $product->course_id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee('Start Learning');
        });
    }

    public function test_C6_clicking_product_cta_opens_detail_page(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $productName = 'CCSKv5 Clickable';
        $product = $this->createCcskProduct($productName, 'ccskv5-c6-clickable-'.uniqid());

        $this->browse(function (Browser $browser) use ($user, $product, $productName) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->script("
                    const cards = [...document.querySelectorAll('div.group')];
                    const card = cards.find((el) => el.textContent.includes('{$productName}'));
                    const link = card ? card.querySelector('a[href*=\"/certifications/\"]') : null;
                    if (link) link.click();
                ");
            $browser
                ->pause(800)
                ->assertPathIs("/certifications/{$product->slug}")
                ->assertSee($product->name);
        });
    }

    public function test_C7_only_active_products_are_listed(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $suffix = uniqid();
        $activeProduct = $this->createCcskProduct('CCSKv5 Active', "ccskv5-c7-active-{$suffix}", true);
        $inactiveProduct = $this->createCcskProduct('CCSKv5 Legacy', "ccskv5-c7-inactive-{$suffix}", false);

        $this->browse(function (Browser $browser) use ($user, $activeProduct, $inactiveProduct) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee($activeProduct->name)
                ->assertDontSee($inactiveProduct->name);
        });
    }

    public function test_C8_vendor_filter_displays_selected_vendor_products_only(): void
    {
        $user = $this->createVerifiedUserWithConsent();
        $suffix = uniqid();

        $vendorA = Vendor::factory()->create(['name' => "Cloud Security Alliance {$suffix}", 'is_active' => true]);
        $vendorB = Vendor::factory()->create(['name' => "CompTIA {$suffix}", 'is_active' => true]);

        Product::factory()->create([
            'name' => 'C8 Product A',
            'is_active' => true,
            'course_id' => \App\Models\Course::factory()->create([
                'vendor_id' => $vendorA->id,
                'name' => "C8 Course A {$suffix}",
                'slug' => "c8-course-a-{$suffix}",
                'code' => strtoupper(substr($suffix, -4)).'A',
                'is_active' => true,
            ])->id,
        ]);

        Product::factory()->create([
            'name' => 'C8 Product B',
            'is_active' => true,
            'course_id' => \App\Models\Course::factory()->create([
                'vendor_id' => $vendorB->id,
                'name' => "C8 Course B {$suffix}",
                'slug' => "c8-course-b-{$suffix}",
                'code' => strtoupper(substr($suffix, -4)).'B',
                'is_active' => true,
            ])->id,
        ]);

        $this->browse(function (Browser $browser) use ($user, $vendorA) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($user)
                ->visit('/certifications')
                ->assertPathIs('/certifications')
                ->assertSee('C8 Product A')
                ->assertSee('C8 Product B')
                ->press($vendorA->name)
                ->pause(500)
                ->assertSee('C8 Product A')
                ->assertDontSee('C8 Product B');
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
                'description' => 'CCSKv5 product test fixture',
                'is_active' => $isActive,
            ]
        );
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }
}

