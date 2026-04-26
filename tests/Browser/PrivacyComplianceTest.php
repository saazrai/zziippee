<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class PrivacyComplianceTest extends DuskTestCase
{
    public function test_Y11_guest_can_accept_cookie_banner(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();

            $browser->visit('/')
                ->script("
                    localStorage.removeItem('cookie_consent');
                    localStorage.removeItem('anonymous_session_id');
                    sessionStorage.clear();
                ");

            $browser->visit('/catalog')
                ->assertPathIs('/catalog')
                ->waitForText('We Use Cookies', 10)
                ->assertSee('Accept All Cookies')
                ->press('Accept All Cookies')
                ->pause(600)
                ->assertDontSee('We Use Cookies')
                ->assertScript(
                    "(() => {
                        const raw = localStorage.getItem('cookie_consent');
                        if (!raw) return false;
                        const parsed = JSON.parse(raw);
                        return parsed.essential === true
                            && parsed.performance === true
                            && parsed.functional === true
                            && parsed.marketing === true;
                    })()",
                    true
                );
        });
    }
}

