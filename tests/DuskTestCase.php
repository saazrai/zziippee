<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Laravel\Dusk\Browser;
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
            __DIR__.'/../node_modules/chromedriver/lib/chromedriver/chromedriver'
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
            // Keep browser headed but start in a stable "normal" window state.
            '--window-size=1600,1000',
            '--window-position=40,40',
            '--disable-features=CalculateNativeWinOcclusion',
            '--no-first-run',
            '--no-default-browser-check',
            '--test-type=webdriver',
            '--incognito',
        ];

        $headlessValue = $_ENV['DUSK_HEADLESS'] ?? $_SERVER['DUSK_HEADLESS'] ?? (getenv('DUSK_HEADLESS') ?: 'true');
        $isHeadless = filter_var($headlessValue, FILTER_VALIDATE_BOOL);

        if ($isHeadless) {
            $arguments[] = '--headless=new';
        }

        $options = (new ChromeOptions)->addArguments($arguments);

        // Prefer a Chrome-for-Testing binary that matches our bundled ChromeDriver.
        $testingChromeBinary = base_path('.cache/puppeteer/chrome/mac_arm-147.0.7727.57/chrome-mac-arm64/Google Chrome for Testing.app/Contents/MacOS/Google Chrome for Testing');
        if (is_file($testingChromeBinary) && is_executable($testingChromeBinary)) {
            $options->setBinary($testingChromeBinary);
        }

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? (getenv('DUSK_DRIVER_URL') ?: 'http://localhost:9515'),
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }

    /**
     * Disable fitContent on failure to avoid macOS window-state WebDriver errors.
     */
    protected function newBrowser($driver): Browser
    {
        return tap(new Browser($driver), function (Browser $browser): void {
            $browser->disableFitOnFailure();
        });
    }

    /**
     * Determine if the test should run in Sail mode.
     */
    protected static function runningInSail(): bool
    {
        return filter_var(getenv('DUSK_RUNNING_IN_SAIL') ?: false, FILTER_VALIDATE_BOOL);
    }

    /**
     * Set up test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'pgsql');
        config()->set('database.connections.pgsql', [
            'driver' => 'pgsql',
            'host' => getenv('DB_HOST') ?: '127.0.0.1',
            'port' => getenv('DB_PORT') ?: '5432',
            'database' => getenv('DB_DATABASE') ?: 'zziippee_test',
            'username' => getenv('DB_USERNAME') ?: 'saaz',
            'password' => getenv('DB_PASSWORD') ?: 'Password',
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ]);
    }

    /**
     * Base URL for the running application server.
     */
    public function baseUrl(): string
    {
        return getenv('APP_URL') ?: 'http://127.0.0.1:8000';
    }
}
