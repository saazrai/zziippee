<?php

namespace App\Providers;

use App\Events\EnrollmentCreatedEvent;
use App\Events\PaymentConfirmedEvent;
use App\Events\RefundProcessedEvent;
use App\Listeners\CreateEnrollmentsOnPayment;
use App\Listeners\LogAuthenticationEvents;
use App\Listeners\RevokeEnrollmentsOnRefund;
use App\Listeners\SendEnrollmentConfirmationEmail;
use App\Listeners\SendRefundNotificationEmail;
use App\Listeners\TrackPaymentAnalytics;
use App\Listeners\UpdateLastLoginAt;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Registration events
        Registered::class => [
            UpdateLastLoginAt::class,
        ],

        // Enrollment events
        EnrollmentCreatedEvent::class => [
            SendEnrollmentConfirmationEmail::class,
        ],

        // Payment events
        PaymentConfirmedEvent::class => [
            CreateEnrollmentsOnPayment::class,
            TrackPaymentAnalytics::class,
        ],

        // Refund events
        RefundProcessedEvent::class => [
            RevokeEnrollmentsOnRefund::class,
            SendRefundNotificationEmail::class,
        ],
    ];

    /**
     * The subscribers to register.
     *
     * ASVS V16.3.1: LogAuthenticationEvents maps five auth events to five distinct
     * handler methods, which $listen's array<class-string, array<int, class-string>>
     * type can't express (each entry there must be a plain class-string invoking
     * handle(), not a [Class, 'method'] tuple) — the subscriber pattern is Laravel's
     * built-in, type-safe way to register a class with several event-specific methods.
     *
     * @var array<int, class-string>
     */
    protected $subscribe = [
        LogAuthenticationEvents::class,
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
