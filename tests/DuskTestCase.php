<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Prepare for Dusk test execution.
     *
     * Points to the chromedriver bundled with the project's npm dependencies,
     * which is guaranteed to match the installed Chrome version.
     *
     * The #[BeforeClass] attribute is what wires this into PHPUnit's lifecycle —
     * without it, this method is dead code and ChromeDriver never starts.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (static::runningInSail()) {
            return;
        }

        static::useChromedriver(
            __DIR__ . '/../node_modules/chromedriver/lib/chromedriver/chromedriver'
        );

        static::startChromeDriver(['--port=9515']);

        // Give ChromeDriver a moment to bind to the port before tests connect.
        usleep(500_000);
    }

    /**
     * Create the RemoteWebDriver instance.
     *
     * Connects to ChromeDriver (port 9515), not the app server.
     * Chrome binary is resolved by ChromeDriver itself — no PATH detection needed.
     */
    protected function driver(): RemoteWebDriver
    {
        $arguments = [
            '--disable-dev-shm-usage',
            '--no-sandbox',
            '--disable-gpu',
            '--window-size=1920,1080',
        ];

        $headlessValue = $_ENV['DUSK_HEADLESS'] ?? $_SERVER['DUSK_HEADLESS'] ?? env('DUSK_HEADLESS', 'false');
        $isHeadless = filter_var($headlessValue, FILTER_VALIDATE_BOOL);

        if ($isHeadless) {
            $arguments[] = '--headless=new';
        }

        $options = (new ChromeOptions)->addArguments($arguments);

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL', 'http://localhost:9515'),
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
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

        config()->set('database.default', 'pgsql');
        config()->set('database.connections.pgsql', [
            'driver'         => 'pgsql',
            'host'           => env('DB_HOST', '127.0.0.1'),
            'port'           => env('DB_PORT', '5432'),
            'database'       => env('DB_DATABASE', 'zziippee_test'),
            'username'       => env('DB_USERNAME', 'saaz'),
            'password'       => env('DB_PASSWORD', 'Password'),
            'charset'        => 'utf8',
            'prefix'         => '',
            'prefix_indexes' => true,
        ]);
    }

    /**
     * Base URL for the running application server.
     */
    public function baseUrl(): string
    {
        return env('APP_URL', 'http://127.0.0.1:8000');
    }
}
