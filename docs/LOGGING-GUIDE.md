# Logging Guide

## Overview

The application uses Laravel's built-in logging system with structured context arrays. The `LoggingService` provides a consistent interface for logging across the application.

## LoggingService Usage

### Basic Usage

```php
use App\Services\LoggingService;

// In any service or controller
LoggingService::info('User logged in', [
    'user_id' => $user->id,
    'email' => $user->email,
    'ip_address' => request()->ip(),
]);

LoggingService::error('Payment failed', [
    'order_id' => $order->id,
    'gateway' => $gateway,
    'error' => $exception->getMessage(),
]);

LoggingService::warning('High transaction volume', [
    'count' => $transactionCount,
    'threshold' => $maxThreshold,
]);
```

### Channel-Specific Logging

```php
// Payment-specific logs (stored in storage/logs/payments.log)
LoggingService::payment('Payment processed', [
    'order_id' => $order->id,
    'amount' => $amount,
    'gateway' => $gateway,
]);

// Security-specific logs (stored in storage/logs/security.log)
LoggingService::security('Failed login attempt', [
    'email' => $email,
    'ip_address' => request()->ip(),
    'reason' => 'invalid_password',
]);
```

## Automatic Context Enrichment

The `LoggingService` automatically enriches all log entries with:

- `request_id` - Laravel request ID (if available)
- `user_id` - Authenticated user ID (if logged in)
- `user_email` - Authenticated user email (if logged in)
- `ip_address` - Client IP address
- `user_agent` - Client user agent string
- `route` - Request route URI
- `method` - HTTP method (GET, POST, etc.)

## Structured Logging Format

All logs use structured context arrays for easy parsing:

```php
// Good - structured context
LoggingService::info('Order created', [
    'order_id' => $order->id,
    'order_number' => $order->order_number,
    'total' => $total,
    'gateway' => $gateway,
]);

// Bad - concatenation in message
LoggingService::info("Order {$order->id} created for {$total}");
```

## Sentry Integration (Future)

To integrate Sentry for error tracking:

1. Install Sentry:
   ```bash
   composer require sentry/sentry-laravel
   php artisan vendor:publish --provider="Sentry\Laravel\ServiceProvider"
   ```

2. Configure in `.env`:
   ```
   SENTRY_LARAVEL_DSN=https://your-dsn@sentry.io/your-project-id
   SENTRY_RELEASE=v1.0.0
   ```

3. The `config/sentry.php` file is already prepared for configuration.

## Log Channels

The application uses the following log channels:

| Channel | File | Retention | Level | Use Case |
|---------|------|-----------|-------|----------|
| `default` (stack) | `laravel.log` | 14 days | debug | General application logs |
| `security` | `security.log` | 30 days | warning | Security events, auth failures |
| `payments` | `payments.log` | 90 days | debug | Payment processing, refunds |
| `slack` | Slack webhook | - | critical | Critical errors to Slack |
| `papertrail` | Papertrail | - | debug | External log aggregation |
| `stderr` | stderr | - | debug | Docker/container logging |

## Best Practices

1. **Always use structured context** - Never concatenate values into log messages
2. **Be specific** - Include relevant IDs, user info, and context
3. **Use appropriate level** - info for normal operations, warning for anomalies, error for failures
4. **Don't log sensitive data** - Never log passwords, tokens, or PII
5. **Use channel-specific logging** - Separate payment and security logs for easier debugging

## Example: Order Creation Flow

```php
// In OrderService::createOrder()
$order = $this->createOrderRecord(...);

$this->logging->payment('Order created', [
    'order_id' => $order->id,
    'order_number' => $order->order_number,
    'total' => $total,
    'gateway' => $selectedGateway,
]);
```

This produces a log entry like:
```
[2026-04-13 10:30:00] payments.INFO: Order created
context: {
    "order_id": 123,
    "order_number": "ORD-2026-000123",
    "total": 99.99,
    "gateway": "razorpay",
    "user_id": 456,
    "user_email": "user@example.com",
    "ip_address": "192.168.1.1",
    "route": "api.v1.orders.store",
    "method": "POST"
}
```
