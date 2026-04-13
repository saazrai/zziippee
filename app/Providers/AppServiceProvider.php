<?php

namespace App\Providers;

use App\Events\EnrollmentCreatedEvent;
use App\Events\PaymentConfirmedEvent;
use App\Events\RefundProcessedEvent;
use App\Listeners\CreateEnrollmentsOnPayment;
use App\Listeners\RevokeEnrollmentsOnRefund;
use App\Listeners\SendEnrollmentConfirmationEmail;
use App\Listeners\SendRefundNotificationEmail;
use App\Listeners\TrackPaymentAnalytics;
use App\Listeners\UpdateLastLoginAt;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
      {
          // Bind services
         $this->app->singleton(\App\Services\FilterBuilderService::class, function ($app) {
             return new \App\Services\FilterBuilderService();
          });

         $this->app->singleton(\App\Services\FileUploadService::class, function ($app) {
             return new \App\Services\FileUploadService();
          });

         $this->app->singleton(\App\Services\PBQComponentService::class, function ($app) {
             return new \App\Services\PBQComponentService();
          });

         $this->app->singleton(\App\Services\PrivacyConsentService::class, function ($app) {
             return new \App\Services\PrivacyConsentService();
          });

         $this->app->singleton(\App\Services\LogFileManagerService::class, function ($app) {
             return new \App\Services\LogFileManagerService();
          });
      }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, UpdateLastLoginAt::class);
        Event::listen(PaymentConfirmedEvent::class, CreateEnrollmentsOnPayment::class);
        Event::listen(PaymentConfirmedEvent::class, TrackPaymentAnalytics::class);
        Event::listen(EnrollmentCreatedEvent::class, SendEnrollmentConfirmationEmail::class);
        Event::listen(RefundProcessedEvent::class, SendRefundNotificationEmail::class);
        Event::listen(RefundProcessedEvent::class, RevokeEnrollmentsOnRefund::class);
    }
}
