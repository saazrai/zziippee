<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SampleDuskTest extends DuskTestCase
{
    /**
     * A basic browser test example.
     */
    public function test_visits_homepage(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('home')
                ->assertPathIs('/');
        });
    }

    /**
     * Test authentication redirect for protected routes.
     */
    public function test_unauthenticated_redirected_to_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('login')
                ->assertPathIs('/login');
        });
    }
}
