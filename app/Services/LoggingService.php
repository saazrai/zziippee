<?php

namespace App\Services;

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
     * Enrich context with common fields for traceability.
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

        // Add authenticated user ID if available
        if (auth()->check()) {
            $context['user_id'] = auth()->id();
            $context['user_email'] = auth()->user()->email;
        }

        // Add IP address
        $context['ip_address'] = request()->ip();

        // Add user agent
        $context['user_agent'] = request()->userAgent();

        // Add route information
        $context['route'] = request()->route()?->uri();
        $context['method'] = request()->method();

        return $context;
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
