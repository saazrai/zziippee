<?php

namespace App\Providers;

use App\Events\EnrollmentCreatedEvent;
use App\Events\PaymentConfirmedEvent;
use App\Events\RefundProcessedEvent;
use App\Http\Services\PaymentGatewayManager;
use App\Listeners\CreateEnrollmentsOnPayment;
use App\Listeners\RevokeEnrollmentsOnRefund;
use App\Listeners\SendEnrollmentConfirmationEmail;
use App\Listeners\SendRefundNotificationEmail;
use App\Listeners\TrackPaymentAnalytics;
use App\Listeners\UpdateLastLoginAt;
use App\Models\User;
use App\Services\EnrollmentService as EnrollmentServiceAlias;
use App\Services\FileUploadService;
use App\Services\FilterBuilderService;
use App\Services\LogFileManagerService;
use App\Services\LoggingService;
use App\Services\OrderService;
use App\Services\PBQComponentService;
use App\Services\PrivacyConsentService;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind services
        $this->app->singleton(FilterBuilderService::class, function ($app) {
            return new FilterBuilderService;
        });

        $this->app->singleton(FileUploadService::class, function ($app) {
            return new FileUploadService;
        });

        $this->app->singleton(PBQComponentService::class, function ($app) {
            return new PBQComponentService;
        });

        $this->app->singleton(PrivacyConsentService::class, function ($app) {
            return new PrivacyConsentService;
        });

        $this->app->singleton(LogFileManagerService::class, function ($app) {
            return new LogFileManagerService;
        });

        // Logging service is available globally via app(LoggingService::class)
        // or through the LoggingService facade-like static methods
        $this->app->singleton(LoggingService::class, function ($app) {
            return new LoggingService;
        });

        // Bind services that depend on LoggingService
        $this->app->bind(OrderService::class, function ($app) {
            return new OrderService(
                $app->make(PaymentGatewayManager::class),
                $app->make(EnrollmentServiceAlias::class),
                $app->make(LoggingService::class)
            );
        });

        $this->app->bind(EnrollmentServiceAlias::class, function ($app) {
            return new EnrollmentServiceAlias(
                $app->make(LoggingService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Default throttle for /api/v1 (mobile app) endpoints — 60/min per
        // authenticated user, or per IP for the public auth endpoints.
        RateLimiter::for('api', function (Request $request) {
            $userKey = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(60)->by('api:'.$userKey);
        });

        RateLimiter::for('question-import', function (Request $request) {
            $userKey = $request->user()?->id ?: $request->ip();

            return [
                Limit::perMinute(5)->by('question-import:'.$userKey),
            ];
        });

        $aiGenerationLimiter = function (Request $request) {
            $userKey = $request->user()?->id ?: $request->ip();

            return [
                Limit::perMinute(20)->by('ai-generation:'.$userKey),
            ];
        };

        RateLimiter::for('ai-generation', $aiGenerationLimiter);
        RateLimiter::for(User::class.'::ai-generation', $aiGenerationLimiter);

        // PBQ public submit — 30/min per IP to limit automated answer-scraping.
        RateLimiter::for('pbq-submit', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(30)->by('pbq-submit:'.$key);
        });

        // Crypto tool endpoints — 60/min per IP (compute-heavy operations like RSA key gen).
        RateLimiter::for('crypto-tools', function (Request $request) {
            return Limit::perMinute(60)->by('crypto-tools:'.$request->ip());
        });

        // Exam submit-answer — 90/min per user, matching web exam controller rate.
        RateLimiter::for('exam_submit', function (Request $request) {
            $userKey = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(90)->by('exam-submit:'.$userKey);
        });

        // Exam heartbeat — 30/min per user, matching web exam controller rate.
        RateLimiter::for('exam_heartbeat', function (Request $request) {
            $userKey = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(30)->by('exam-heartbeat:'.$userKey);
        });

        Event::listen(Login::class, UpdateLastLoginAt::class);
        Event::listen(PaymentConfirmedEvent::class, CreateEnrollmentsOnPayment::class);
        Event::listen(PaymentConfirmedEvent::class, TrackPaymentAnalytics::class);
        Event::listen(EnrollmentCreatedEvent::class, SendEnrollmentConfirmationEmail::class);
        Event::listen(RefundProcessedEvent::class, SendRefundNotificationEmail::class);
        Event::listen(RefundProcessedEvent::class, RevokeEnrollmentsOnRefund::class);
    }
}
