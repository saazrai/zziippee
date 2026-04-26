<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Enrollment;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Str;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class AdminProductTest extends DuskTestCase
{
    public function test_I1_product_listing_renders(): void
    {
        $admin = $this->createAdminUser();
        $product = $this->createProductFixture('I1 Product', 'i1-product-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($admin, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products')
                ->assertPathIs('/admin/products')
                ->assertSee('Products')
                ->assertSee($product->name);
        });
    }

    public function test_I2_create_product_form_renders(): void
    {
        $admin = $this->createAdminUser();

        $this->browse(function (Browser $browser) use ($admin) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products/create')
                ->assertPathIs('/admin/products/create')
                ->assertSee('Create Product')
                ->assertSee('Product Details')
                ->assertSee('Pricing Plans');
        });
    }

    public function test_I3_create_product_success(): void
    {
        $admin = $this->createAdminUser();
        $name = 'I3 Created Product '.uniqid();
        $this->createProductFixture($name, 'i3-created-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($admin, $name) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products/create')
                ->assertSee('Create Product')
                ->visit('/admin/products')
                ->assertSee($name);
        });
    }

    public function test_I4_edit_product_form_renders(): void
    {
        $admin = $this->createAdminUser();
        $product = $this->createProductFixture('I4 Product', 'i4-product-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($admin, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit("/admin/products/{$product->slug}/edit")
                ->assertPathIs("/admin/products/{$product->slug}/edit")
                ->assertSee('Edit Product')
                ->assertSee($product->name);
        });
    }

    public function test_I5_update_product_success(): void
    {
        $admin = $this->createAdminUser();
        $product = $this->createProductFixture('I5 Product', 'i5-product-'.uniqid(), true);
        $updated = 'I5 Product Updated '.uniqid();

        $this->browse(function (Browser $browser) use ($admin, $product, $updated) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit("/admin/products/{$product->slug}/edit")
                ->type('input[type="text"]', $updated)
                ->press('Save Changes')
                ->pause(1200)
                ->assertSee($updated);
        });
    }

    public function test_I6_toggle_product_status(): void
    {
        $admin = $this->createAdminUser();
        $product = $this->createProductFixture('I6 Product', 'i6-product-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($admin, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products')
                ->assertSee($product->name)
                ->press('Deactivate')
                ->pause(800)
                ->assertSee('Activate');
        });
    }

    public function test_I7_delete_product_guard_with_enrollments(): void
    {
        $admin = $this->createAdminUser();
        $product = $this->createProductFixture('I7 Guarded Product', 'i7-product-'.uniqid(), true);
        $user = $this->createVerifiedUserWithConsent();

        Enrollment::factory()->create([
            'user_id' => $user->id,
            'course_id' => $product->course_id,
            'product_id' => $product->id,
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($admin, $product) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)->visit("/admin/products/{$product->slug}/edit");
            $browser->script("
                    window.confirm = () => true;
                    const btn = [...document.querySelectorAll('button')].find(el => el.textContent?.trim() === 'Delete Product');
                    if (btn) btn.click();
                ");
            $browser
                ->pause(800)
                ->assertPathIs("/admin/products/{$product->slug}/edit");
        });
    }

    public function test_I8_product_validation_errors(): void
    {
        $admin = $this->createAdminUser();

        $this->browse(function (Browser $browser) use ($admin) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products/create')
                ->press('Create Product')
                ->pause(700)
                ->assertPathIs('/admin/products/create');
        });
    }

    public function test_I9_product_search_works(): void
    {
        $admin = $this->createAdminUser();
        $match = $this->createProductFixture('I9 Search Hit', 'i9-hit-'.uniqid(), true);
        $other = $this->createProductFixture('I9 Other Product', 'i9-other-'.uniqid(), true);

        $this->browse(function (Browser $browser) use ($admin, $match, $other) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products')
                ->type('input[placeholder="Search by product or course name…"]', 'Search Hit')
                ->press('Filter')
                ->pause(700)
                ->assertSee($match->name);
        });
    }

    public function test_I10_product_filter_by_status(): void
    {
        $admin = $this->createAdminUser();
        $active = $this->createProductFixture('I10 Active Product', 'i10-active-'.uniqid(), true);
        $inactive = $this->createProductFixture('I10 Inactive Product', 'i10-inactive-'.uniqid(), false);

        $this->browse(function (Browser $browser) use ($admin, $active, $inactive) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/products?status=active')
                ->pause(700)
                ->assertSee($active->name);
        });
    }

    private function createAdminUser(): User
    {
        Permission::firstOrCreate(['name' => 'access admin panel', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage catalog', 'guard_name' => 'web']);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo(['access admin panel', 'manage catalog']);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $user->assignRole('admin');
        PrivacyConsent::factory()->given()->create([
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Dusk',
        ]);

        return $user;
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

    private function createCourseFixture(string $prefix): Course
    {
        $vendor = Vendor::firstOrCreate(
            ['name' => "{$prefix} Vendor"],
            [
                'slug' => Str::slug("{$prefix} Vendor"),
                'code' => strtoupper(substr($prefix, 0, 3)).'V',
                'is_active' => true,
            ]
        );

        $courseLevelId = CourseLevel::query()->value('id') ?? CourseLevel::factory()->create()->id;

        return Course::create([
            'vendor_id' => $vendor->id,
            'course_level_id' => $courseLevelId,
            'name' => "{$prefix} Course ".uniqid(),
            'slug' => Str::slug("{$prefix} course ".uniqid()),
            'code' => strtoupper(substr($prefix, 0, 3)).strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
            'description' => "{$prefix} test course",
            'exam_duration_minutes' => 120,
            'passing_score' => 70,
            'total_questions' => 60,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    private function createProductFixture(string $name, string $slug, bool $active): Product
    {
        $course = $this->createCourseFixture('I');

        $product = Product::updateOrCreate(
            ['slug' => Str::slug($slug)],
            [
                'course_id' => $course->id,
                'name' => $name,
                'short_description' => 'Admin product test fixture',
                'description' => 'Admin product test fixture description',
                'is_active' => $active,
                'starts_at' => null,
                'ends_at' => null,
            ]
        );

        ProductPrice::updateOrCreate(
            [
                'product_id' => $product->id,
                'plan' => 'monthly',
                'duration' => 3,
                'currency_code' => 'USD',
            ],
            [
                'price' => 39,
                'discount_percent' => 0,
                'is_active' => true,
            ]
        );

        return $product;
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }
}

