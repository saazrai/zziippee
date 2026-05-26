<?php

namespace Tests\Browser\Pages;

use Laravel\Dusk\Page;

class AssessmentPage extends Page
{
    /**
     * Get the URL for the page.
     */
    public function url(): string
    {
        return '/diagnostics';
    }

    /**
     * Assert that the browser is on the assessment page.
     */
    public function assert($browser): void
    {
        parent::assert($browser);

        $this->assertTitle($browser, 'SecureStart Diagnostics');
    }

    /**
     * Get the element locator for the assessment title.
     */
    public function getAssessmentTitleElement($browser)
    {
        return $browser->element('.assessment-title');
    }

    /**
     * Assert that the assessment title is visible.
     */
    public function assertAssessmentTitle($browser): void
    {
        $this->assertVisible($browser, '.assessment-title');
    }

    /**
     * Get the progress indicator element.
     */
    public function getProgressIndicator($browser)
    {
        return $browser->element('.progress-indicator');
    }

    /**
     * Assert that the progress indicator shows a specific value.
     */
    public function assertProgress($browser, $percentage): void
    {
        $this->assertSee($browser, "{$percentage}%");
    }

    /**
     * Click the next question button.
     */
    public function clickNext($browser): void
    {
        $browser->click('.btn-next');
    }

    /**
     * Select an answer option.
     */
    public function selectAnswer($browser, $optionIndex): void
    {
        $browser->click(".answer-option[aria-index='{$optionIndex}']");
    }

    /**
     * Assert that the submit button is disabled.
     */
    public function assertSubmitDisabled($browser): void
    {
        $this->assertAttribute($browser, 'disabled', '.btn-submit');
    }
}
