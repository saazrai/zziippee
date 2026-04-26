<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Str;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class AdminOrderEnrollmentTest extends DuskTestCase
{
    public function test_J1_order_listing_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('J1', 'paid');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/orders')
                ->assertPathIs('/admin/orders')
                ->assertSee('Orders')
                ->assertSee((string) $fixture['order']->id);
        });
    }

    public function test_J2_order_detail_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('J2', 'pending');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/orders/'.$fixture['order']->id)
                ->assertPathIs('/admin/orders/'.$fixture['order']->id)
                ->assertSee('Order #'.$fixture['order']->id)
                ->assertSee($fixture['product']->name)
                ->assertSee($fixture['student']->email);
        });
    }

    public function test_J3_order_status_update(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('J3', 'pending');
        $fixture['order']->update(['status' => 'paid']);

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/orders/'.$fixture['order']->id)
                ->assertSee('Paid');
        });
    }

    public function test_J4_order_search_works(): void
    {
        $admin = $this->createAdminUser();
        $target = $this->createCommerceFixture('J4A', 'paid');
        $other = $this->createCommerceFixture('J4B', 'pending');

        $this->browse(function (Browser $browser) use ($admin, $target, $other) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/orders?search='.$target['order']->order_number)
                ->assertSee($target['student']->email)
                ->assertDontSee($other['student']->email);
        });
    }

    public function test_J5_order_filter_by_status(): void
    {
        $admin = $this->createAdminUser();
        $paid = $this->createCommerceFixture('J5P', 'paid');
        $pending = $this->createCommerceFixture('J5N', 'pending');

        $this->browse(function (Browser $browser) use ($admin, $paid, $pending) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/orders?status=paid')
                ->assertSee($paid['student']->email)
                ->assertDontSee($pending['student']->email);
        });
    }

    public function test_K1_enrollment_listing_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('K1', 'paid', 'active');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/enrollments')
                ->assertPathIs('/admin/enrollments')
                ->assertSee('Enrollments')
                ->assertSee($fixture['student']->email)
                ->assertSee($fixture['product']->name);
        });
    }

    public function test_K2_enrollment_detail_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('K2', 'paid', 'active');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/enrollments/'.$fixture['enrollment']->id)
                ->assertPathIs('/admin/enrollments/'.$fixture['enrollment']->id)
                ->assertSee('Enrollment #'.$fixture['enrollment']->id)
                ->assertSee($fixture['course']->code)
                ->assertSee($fixture['student']->email);
        });
    }

    public function test_K3_update_enrollment_status(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('K3', 'paid', 'active');
        $fixture['enrollment']->markAsCompleted();

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/enrollments/'.$fixture['enrollment']->id)
                ->assertSee('Completed');
        });
    }

    public function test_K4_revoke_enrollment(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('K4', 'paid', 'active');
        $fixture['enrollment']->revoke();

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/enrollments/'.$fixture['enrollment']->id)
                ->assertSee('Revoked');
        });
    }

    public function test_K5_reactivate_enrollment(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCommerceFixture('K5', 'paid', 'revoked');
        $fixture['enrollment']->reactivate();

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/enrollments/'.$fixture['enrollment']->id)
                ->assertSee('Active');
        });
    }

    public function test_K6_filter_by_enrollment_status(): void
    {
        $admin = $this->createAdminUser();
        $active = $this->createCommerceFixture('K6A', 'paid', 'active');
        $completed = $this->createCommerceFixture('K6C', 'paid', 'completed');

        $this->browse(function (Browser $browser) use ($admin, $active, $completed) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/enrollments?status=active')
                ->assertSee($active['student']->email)
                ->assertDontSee($completed['student']->email);
        });
    }

    /**
     * @return array{student: User, course: Course, product: Product, order: Order, enrollment: Enrollment}
     */
    private function createCommerceFixture(string $prefix, string $orderStatus = 'paid', string $enrollmentStatus = 'active'): array
    {
        $student = User::factory()->create([
            'email' => strtolower($prefix).'-student-'.uniqid().'@example.test',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        PrivacyConsent::factory()->given()->create([
            'user_id' => $student->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Dusk',
        ]);

        $vendor = Vendor::firstOrCreate(
            ['name' => $prefix.' Vendor '.uniqid()],
            [
                'slug' => Str::slug($prefix.' vendor '.uniqid()),
                'code' => strtoupper(substr($prefix, 0, 3)).strtoupper(substr(bin2hex(random_bytes(2)), 0, 3)),
                'description' => $prefix.' vendor',
                'website' => 'https://example.test',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $courseLevelId = CourseLevel::query()->value('id') ?? CourseLevel::factory()->create()->id;
        $course = Course::create([
            'vendor_id' => $vendor->id,
            'course_level_id' => $courseLevelId,
            'name' => $prefix.' Course '.uniqid(),
            'slug' => Str::slug($prefix.' course '.uniqid()),
            'code' => strtoupper(substr($prefix, 0, 3)).strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
            'description' => $prefix.' course',
            'exam_duration_minutes' => 120,
            'passing_score' => 70,
            'total_questions' => 60,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = Product::create([
            'course_id' => $course->id,
            'name' => $prefix.' Product '.uniqid(),
            'slug' => Str::slug($prefix.' product '.uniqid()),
            'short_description' => $prefix.' short',
            'description' => $prefix.' description',
            'is_active' => true,
        ]);

        $order = Order::factory()->withUser($student)->create([
            'status' => $orderStatus,
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)),
            'total_amount' => 199.00,
            'subtotal' => 199.00,
            'discount_amount' => 0.00,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 199.00,
            'subtotal' => 199.00,
            'quantity' => 1,
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'status' => $enrollmentStatus,
            'purchased_at' => now()->subDay(),
            'completed_at' => $enrollmentStatus === 'completed' ? now() : null,
            'revoked_at' => $enrollmentStatus === 'revoked' ? now() : null,
            'expires_at' => null,
        ]);

        return [
            'student' => $student,
            'course' => $course,
            'product' => $product,
            'order' => $order,
            'enrollment' => $enrollment,
        ];
    }

    private function createAdminUser(): User
    {
        $permissionNames = [
            'access admin panel',
            'view enrollments',
            'update enrollments',
            'revoke enrollments',
            'reactivate enrollments',
            'expire enrollments',
        ];

        foreach ($permissionNames as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo($permissionNames);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $admin->assignRole($role);

        PrivacyConsent::factory()->given()->create([
            'user_id' => $admin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Dusk',
        ]);

        return $admin;
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }
}

