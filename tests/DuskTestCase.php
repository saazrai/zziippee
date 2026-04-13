<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Laravel\Dusk\TestCase as BaseTestCase;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Prepare for Dusk test execution.
     */
    public static function prepare(): void
    {
        ChromeOptions::addArguments([
            '--disable-dev-shm-usage',
            '--no-sandbox',
            '--headless=new',
            '--disable-gpu',
        ]);
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $url = env('DUSK_DRIVER_URL', 'http://127.0.0.1:8000');

        // Check if Chrome is available
        $chromePath = shell_exec('which google-chrome 2>/dev/null');
        $chromiumPath = shell_exec('which chromium-browser 2>/dev/null');
        $chromiumPath2 = shell_exec('which chromium 2>/dev/null');

        if (empty($chromePath) && empty($chromiumPath) && empty($chromiumPath2)) {
            // Skip browser tests if Chrome is not available
            $this->markTestSkipped('Chrome or Chromium is not installed. Please install it to run browser tests.');
        }

        $capabilities = DesiredCapabilities::chrome();
        $capabilities->setCapability(ChromeOptions::class, [
            'args' => [
                '--disable-dev-shm-usage',
                '--no-sandbox',
                '--headless=new',
                '--disable-gpu',
            ],
        ]);

        return RemoteWebDriver::create($url, $capabilities);
    }

    /**
     * Determine whether the WebDriver should be started.
     */
    protected static function shouldStartWebDriver(): bool
    {
        return false;
    }

    /**
     * Determine if the test should run in Sail mode.
     */
    protected static function runningInSail(): bool
    {
        return env('DUSK_RUNNING_IN_SAIL', false);
    }

    /**
     * Set up test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Set database config for browser tests
        config()->set('database.default', 'pgsql');
        config()->set('database.connections.pgsql', [
            'driver' => 'pgsql',
            'host' => '127.0.0.1',
            'port' => '5432',
            'database' => 'zziippee',
            'username' => 'saaz',
            'password' => 'Password',
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ]);
    }

    /**
     * Get the base URL for Dusk tests.
     */
    protected function getBaseUrl(): string
    {
        return 'http://127.0.0.1:8000';
    }

    /**
     * Get the base URL for Dusk tests (public override).
     */
    public function baseUrl(): string
    {
        return 'http://127.0.0.1:8000';
    }
}
