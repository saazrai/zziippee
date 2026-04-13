# Dusk Browser Testing

This directory contains Laravel Dusk browser automation tests for end-to-end testing.

## Setup

1. Install ChromeDriver:
```bash
./vendor/bin/dusk-updater detect --auto-update
```

2. Start the application:
```bash
php artisan serve
```

3. Run tests:
```bash
php artisan dusk
```

## Running Tests

### All Tests
```bash
php artisan dusk
```

### Single Test File
```bash
php artisan dusk tests/Browser/AssessmentFlowTest.php
```

### Specific Test Case
```bash
php artisan dusk --filter=test_user_can_register
```

## Creating Tests

### Basic Test Structure
```php
<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;

class SampleTest extends DuskTestCase
{
    public function test_basic_flow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->assertSee('SecureStart')
                ->assertPathIs('/');
        });
    }
}
```

### Page Object Pattern
```php
// tests/Browser/Pages/HomePage.php
class HomePage extends Page
{
    public function url(): string
    {
        return '/';
    }

    public function assert(Browser $browser): void
    {
        parent::assert($browser);
        $this->assertTitle($browser, 'zziippee');
    }

    public function clickLogin($browser): void
    {
        $browser->click('.btn-login');
    }
}

// In test file
$this->browse(function (Browser $browser) {
    $browser->visit(new HomePage())
        ->clickLogin()
        ->assertPathIs('/login');
});
```

## Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `DUSK_DRIVER` | `chrome` | WebDriver driver (chrome, firefox) |
| `DUSK_PORT` | `9515` | WebDriver port |
| `DUSK_BASE_URL` | `http://localhost:8000` | Base URL for testing |
| `DUSK_TIMEOUT` | `120` | Test timeout in seconds |

## Debugging

### Enable Screenshot Capture
```bash
php artisan dusk --screenshots
```

### Enable Video Recording
```bash
php artisan dusk --video
```

### Run in Headed Mode
```bash
php artisan dusk --headed
```

## Best Practices

1. **Use Page Objects** for complex page interactions
2. **Keep tests independent** - each test should be able to run alone
3. **Use meaningful assertions** - assert what you care about
4. **Add waits explicitly** - use `waitUntil()` for async content
5. **Clean up after tests** - use `DatabaseMigrations` trait
