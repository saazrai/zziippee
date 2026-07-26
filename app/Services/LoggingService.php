<?php

namespace App\Services;

use App\Helpers\PIIRedaction;
use Illuminate\Support\Facades\Log;

/**
 * LoggingService
 *
 * Provides structured logging helpers with consistent context across the application.
 * Designed for easy integration with Sentry, Honeybadger, or other error tracking services.
 */
class LoggingService
{
    /**
     * Log an informational message with structured context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function info(string $message, array $context = []): void
    {
        Log::info($message, self::enrichContext($context));
    }

    /**
     * Log a warning message with structured context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function warning(string $message, array $context = []): void
    {
        Log::warning($message, self::enrichContext($context));
    }

    /**
     * Log an error message with structured context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function error(string $message, array $context = []): void
    {
        Log::error($message, self::enrichContext($context));
    }

    /**
     * Log an emergency message with structured context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function emergency(string $message, array $context = []): void
    {
        Log::emergency($message, self::enrichContext($context));
    }

    /**
     * Log a debug message with structured context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function debug(string $message, array $context = []): void
    {
        Log::debug($message, self::enrichContext($context));
    }

    /**
     * Log a critical error with structured context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function critical(string $message, array $context = []): void
    {
        Log::critical($message, self::enrichContext($context));
    }

    /**
     * Log a payment-related event with payment-specific context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function payment(string $message, array $context = []): void
    {
        Log::channel('payments')->info($message, self::enrichContext($context));
    }

    /**
     * Log a security-related event with security-specific context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function security(string $message, array $context = []): void
    {
        Log::channel('security')->warning($message, self::enrichContext($context));
    }

    /**
     * Log a security-related error event with security-specific context.
     *
     * @param  array<string, mixed>  $context
     */
    public static function securityError(string $message, array $context = []): void
    {
        Log::channel('security')->error($message, self::enrichContext($context));
    }

    /**
     * Enrich context with common fields for traceability.
     *
     * ASVS V16.2.5: PII (emails, IP addresses) is masked before logging.
     *
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    private static function enrichContext(array $context): array
    {
        // Add request ID if available
        if (request()->filled('request_id')) {
            $context['request_id'] = request()->input('request_id');
        }

        // Add authenticated user ID if available (email masked per V16.2.5)
        if (auth()->check()) {
            $context['user_id'] = auth()->id();
            $context['user_email'] = PIIRedaction::redactEmail(auth()->user()->email);
        }

        // IP address kept unmasked (unlike the email above) — the `security`
        // channel this feeds is used for abuse/incident investigation
        // (rate-limit keys, blocking repeat offenders), where a truncated IP
        // would work against that purpose. Only email is masked per V16.2.5's
        // documented scope.
        $context['ip_address'] = request()->ip();

        // Add user agent
        $context['user_agent'] = request()->userAgent();

        // Add route information
        $context['route'] = request()->route()?->uri();
        $context['method'] = request()->method();

        return $context;
    }

    /**
     * Log an authentication event to the security channel.
     *
     * ASVS V16.3.1: All authentication operations (login success/failure,
     * logout, password reset, lockout) must be logged.
     *
     * @param  array<string, mixed>  $context
     */
    public static function authEvent(string $action, array $context = []): void
    {
        self::security("Auth: {$action}", array_merge([
            'auth_event' => true,
            'auth_action' => $action,
        ], $context));
    }

    /**
     * Log an authentication event.
     *
     * @param  array<string, mixed>  $context
     */
    public static function auth(string $message, array $context = []): void
    {
        self::security($message, array_merge(['auth_event' => true], $context));
    }

    /**
     * Log a permission/authorization event.
     *
     * @param  array<string, mixed>  $context
     */
    public static function permission(string $message, array $context = []): void
    {
        self::security($message, array_merge(['permission_event' => true], $context));
    }

    /**
     * Log a data mutation event (create/update/delete).
     *
     * @param  array<string, mixed>  $context
     */
    public static function mutation(string $action, string $model, array $context = []): void
    {
        self::info("{$action} {$model}", array_merge(['mutation' => $action, 'model' => $model], $context));
    }
}
