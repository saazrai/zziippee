<?php

namespace Tests\Browser\Pages;

use Laravel\Dusk\Page;

class HomePage extends Page
{
    /**
     * Get the URL for the page.
     */
    public function url(): string
    {
        return '/';
    }

    /**
     * Assert that the browser is on the page.
     */
    public function assert($browser): void
    {
        parent::assert($browser);

        $this->assertTitle($browser, 'zziippee');
    }

    /**
     * Get the element locator for the hero heading.
     */
    public function getHeroElement($browser)
    {
        return $browser->element('.hero-heading');
    }

    /**
     * Assert that the hero heading is visible.
     */
    public function assertSeeHero($browser): void
    {
        $this->assertVisible($browser, '.hero-heading');
    }

    /**
     * Get the navigation menu element.
     */
    public function getNavigationElement($browser)
    {
        return $browser->element('.nav-menu');
    }

    /**
     * Assert that the navigation menu is visible.
     */
    public function assertNavigationVisible($browser): void
    {
        $this->assertVisible($browser, '.nav-menu');
    }
}
