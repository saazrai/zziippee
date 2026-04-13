<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

/**
 * End-to-end tests for user management in admin panel.
 * Tests the complete user administration workflow.
 */
class UserManagementTest extends DuskTestCase
{
    /**
     * Admin user for testing.
     */
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Clean up test users
        User::where('email', 'admin@usertest.com')->delete();
        User::where('email', 'manageduser@usertest.com')->delete();

        // Create admin user
        $this->adminUser = User::factory()->create([
            'email' => 'admin@usertest.com',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        // Setup admin role
        $role = Role::firstOrCreate(['name' => 'admin']);
        $role->givePermissionTo([
            'access admin panel',
            'manage users',
        ]);
        $this->adminUser->assignRole('admin');
    }

    /**
     * Test admin can access users management page.
     */
    public function test_admin_can_access_users_index(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.users.index')
                ->assertPathIs('/admin/users')
                ->assertSee('User Management')
                ->assertSee('Users');
        });
    }

    /**
     * Test admin can view user details.
     */
    public function test_admin_can_view_user_details(): void
    {
        $user = User::factory()->create([
            'name' => 'View Test User',
            'email' => 'viewtest@usertest.com',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.users.show', $user->id)
                ->assertPathIs("/admin/users/{$user->id}")
                ->assertSee('View Test User')
                ->assertSee('viewtest@usertest.com');
        });
    }

    /**
     * Test admin can search users.
     */
    public function test_admin_can_search_users(): void
    {
        User::factory()->create([
            'name' => 'Search Test User',
            'email' => 'search@usertest.com',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.users.index')
                ->type('search', 'Search')
                ->press('Filter')
                ->assertSee('Search Test User');
        });
    }

    /**
     * Test admin can toggle user status.
     */
    public function test_admin_can_toggle_user_status(): void
    {
        $user = User::factory()->create([
            'name' => 'Toggle Test User',
            'email' => 'toggle@usertest.com',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.users.index')
                ->click(".toggle-status-{$user->id}")
                ->pause(500)
                ->assertSee('User status updated');
        });
    }

    /**
     * Test admin can filter users by status.
     */
    public function test_admin_can_filter_users_by_status(): void
    {
        User::factory()->active()->create();
        User::factory()->inactive()->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.users.index')
                ->select('status', 'active')
                ->press('Filter')
                ->assertSee('active');
        });
    }

    /**
     * Test user can view their own profile.
     */
    public function test_user_can_view_own_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'profile@usertest.com',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visitRoute('profile.edit')
                ->assertPathIs('/profile')
                ->assertSee('Profile')
                ->assertSee('profile@usertest.com');
        });
    }

    /**
     * Test user can update their profile.
     */
    public function test_user_can_update_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'update@usertest.com',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visitRoute('profile.edit')
                ->type('name', 'Updated Name')
                ->press('Update Profile')
                ->assertSee('Profile updated successfully')
                ->assertSee('Updated Name');
        });
    }

    /**
     * Test unauthenticated user redirected to login.
     */
    public function test_unauthenticated_redirected_to_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('admin.users.index')
                ->assertPathIs('/login');
        });
    }

    /**
     * Test regular user cannot access user management.
     */
    public function test_regular_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create([
            'email' => 'noupdate@usertest.com',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visitRoute('admin.users.index')
                ->assertStatus(403);
        });
    }
}
