<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\User;
use App\Models\Vendor;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

/**
 * End-to-end tests for catalog management in admin panel.
 * Tests the complete journey for managing courses, vendors, and course levels.
 */
class CatalogManagementTest extends DuskTestCase
{
    /**
     * Admin user for testing.
     */
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Clean up test users
        User::where('email', 'catalogadmin@test.com')->delete();

        // Create admin user
        $this->adminUser = User::factory()->create([
            'email' => 'catalogadmin@test.com',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        // Setup admin role and permissions
        $role = Role::firstOrCreate(['name' => 'admin']);
        $role->givePermissionTo([
            'access admin panel',
            'manage catalog',
        ]);
        $this->adminUser->assignRole('admin');
    }

    /**
     * Test admin can access catalog index.
     */
    public function test_admin_can_access_catalog_index(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.index')
                ->assertPathIs('/admin/catalog/courses')
                ->assertSee('Courses')
                ->assertSee('Manage Catalog');
        });
    }

    /**
     * Test admin can create a new course.
     */
    public function test_admin_can_create_course(): void
    {
        $vendor = Vendor::factory()->create();
        $level = CourseLevel::factory()->create();

        $this->browse(function (Browser $browser) use ($vendor, $level) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.create')
                ->type('name', 'Test Course')
                ->type('code', 'TEST101')
                ->type('description', 'Test Course Description')
                ->select('vendor_id', $vendor->id)
                ->select('course_level_id', $level->id)
                ->type('exam_duration_minutes', '60')
                ->type('passing_score', '70')
                ->type('total_questions', '50')
                ->check('is_active')
                ->press('Create Course')
                ->assertSee('Course created successfully')
                ->assertSee('Test Course');
        });
    }

    /**
     * Test admin can view course details.
     */
    public function test_admin_can_view_course_details(): void
    {
        $course = Course::factory()->create([
            'name' => 'View Test Course',
            'code' => 'VIEWTEST',
        ]);

        $this->browse(function (Browser $browser) use ($course) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.show', $course->slug)
                ->assertPathIs("/admin/catalog/courses/{$course->slug}")
                ->assertSee('View Course')
                ->assertSee('View Test Course');
        });
    }

    /**
     * Test admin can edit a course.
     */
    public function test_admin_can_edit_course(): void
    {
        $course = Course::factory()->create([
            'name' => 'Edit Test Course',
            'code' => 'EDITTEST',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($course) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.edit', $course->slug)
                ->type('name', 'Updated Course')
                ->type('code', 'UPDATES')
                ->type('exam_duration_minutes', '90')
                ->type('passing_score', '75')
                ->press('Update Course')
                ->assertSee('Course updated successfully')
                ->assertSee('Updated Course');
        });
    }

    /**
     * Test admin can toggle course status.
     */
    public function test_admin_can_toggle_course_status(): void
    {
        $course = Course::factory()->create([
            'name' => 'Toggle Test Course',
            'code' => 'TOGGLE',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($course) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.index')
                ->click(".toggle-status-{$course->id}")
                ->pause(500)
                ->assertSee('Course status updated');
        });
    }

    /**
     * Test admin can search courses.
     */
    public function test_admin_can_search_courses(): void
    {
        Course::factory()->create([
            'name' => 'Search Test Course',
            'code' => 'SEARCH',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.index')
                ->type('search', 'Search')
                ->press('Filter')
                ->assertSee('Search Test Course');
        });
    }

    /**
     * Test admin can filter courses by status.
     */
    public function test_admin_can_filter_courses_by_status(): void
    {
        Course::factory()->active()->create();
        Course::factory()->inactive()->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.index')
                ->select('status', 'active')
                ->press('Filter')
                ->assertSee('active');
        });
    }

    /**
     * Test unauthenticated user cannot access catalog.
     */
    public function test_unauthenticated_user_redirected_from_catalog(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('admin.catalog.courses.index')
                ->assertPathIs('/login');
        });
    }

    /**
     * Test regular user cannot access catalog.
     */
    public function test_regular_user_cannot_access_catalog(): void
    {
        $user = User::factory()->create([
            'email' => 'cataloguser@test.com',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visitRoute('admin.catalog.courses.index')
                ->assertStatus(403);
        });
    }

    /**
     * Test course creation validation.
     */
    public function test_course_creation_requires_required_fields(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.catalog.courses.create')
                ->press('Create Course')
                ->assertSee('The name field is required')
                ->assertSee('The code field is required');
        });
    }
}
