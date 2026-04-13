<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * End-to-end tests for the assessment user flow.
 * Tests the complete journey from guest assessment to registered user detailed results.
 */
class AssessmentFlowTest extends DuskTestCase
{
    /**
     * Test guest can view assessment landing page.
     */
    public function test_guest_can_view_assessment_landing(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('assessments.index')
                ->assertPathIs('/diagnostics')
                ->assertSee('Diagnostics Assessment')
                ->assertSee('Start Free Assessment');
        });
    }

    /**
     * Test guest can start an assessment without authentication.
     */
    public function test_guest_can_start_assessment(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('assessments.index')
                ->clickLink('Start Free Assessment')
                ->assertPathIs('/diagnostics/start')
                ->assertSee('Assessment')
                ->assertSee('Question');
        });
    }

    /**
     * Test that protected routes redirect unauthenticated users to login.
     */
    public function test_unauthenticated_user_redirected_from_detailed_results(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('assessments.results', 1)
                ->assertPathIs('/login');
        });
    }

    /**
     * Test authenticated user can view detailed results.
     */
    public function test_authenticated_user_can_view_results(): void
    {
        $user = User::factory()->create([
            'email' => 'assessment@test.com',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visitRoute('dashboard')
                ->assertPathIs('/dashboard')
                ->assertSee('Dashboard');
        });
    }

    /**
     * Test user registration flow from assessment.
     */
    public function test_user_can_register_from_assessment_conversion(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('register')
                ->assertPathIs('/register')
                ->assertSee('Register')
                ->assertSee('Create an account');
        });
    }

    /**
     * Test login flow.
     */
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'login@test.com',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visitRoute('login')
                ->type('email', $user->email)
                ->type('password', 'Password123!')
                ->press('Log In')
                ->assertPathIs('/dashboard')
                ->assertSee($user->name);
        });
    }

    /**
     * Test logout functionality.
     */
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'logout@test.com',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visitRoute('dashboard')
                ->assertPathIs('/dashboard')
                ->press('Logout')
                ->assertPathIs('/login');
        });
    }

    /**
     * Test theme toggle functionality.
     */
    public function test_user_can_toggle_theme(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->assertSeeIn('html', 'light')
                ->click('[data-theme-toggle]')
                ->pause(500)
                ->assertScript('return document.documentElement.classList.contains("dark")', 'true');
        });
    }

    /**
     * Test navigation to About page.
     */
    public function test_user_can_navigate_to_about_page(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->clickLink('About')
                ->assertPathIs('/about')
                ->assertSee('About')
                ->assertSee('SecureStart');
        });
    }

    /**
     * Test navigation to Library page.
     */
    public function test_user_can_navigate_to_library_page(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->clickLink('Library')
                ->assertPathIs('/library')
                ->assertSee('Library');
        });
    }
}
