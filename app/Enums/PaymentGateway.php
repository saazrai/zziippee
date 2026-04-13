<?php

namespace App\Enums;

use App\Http\Controllers\Webhook\PaypalWebhookController;
use App\Http\Controllers\Webhook\RazorpayWebhookController;
use App\Http\Controllers\Webhook\StripeWebhookController;
use App\Services\PaypalPaymentService;
use App\Services\RazorpayPaymentService;
use App\Services\StripePaymentService;

enum PaymentGateway: string
{
    case Razorpay = 'razorpay';
    case Stripe = 'stripe';
    case Paypal = 'paypal';

    /**
     * Get the human-readable label for the gateway.
     */
    public function label(): string
    {
        return match ($this) {
            self::Razorpay => 'Razorpay',
            self::Stripe => 'Stripe',
            self::Paypal => 'PayPal',
        };
    }

    /**
     * Get the webhook handler class for this gateway.
     */
    public function webhookHandler(): string
    {
        return match ($this) {
            self::Razorpay => RazorpayWebhookController::class,
            self::Stripe => StripeWebhookController::class,
            self::Paypal => PaypalWebhookController::class,
        };
    }

    /**
     * Get the payment service class for this gateway.
     */
    public function paymentService(): string
    {
        return match ($this) {
            self::Razorpay => RazorpayPaymentService::class,
            self::Stripe => StripePaymentService::class,
            self::Paypal => PaypalPaymentService::class,
        };
    }

    /**
     * Check if the gateway supports refunds.
     */
    public function supportsRefunds(): bool
    {
        return in_array($this, [self::Razorpay, self::Stripe], true);
    }

    /**
     * Get all available gateways.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all gateways as label-value pairs for dropdowns.
     */
    public static function options(): array
    {
        return array_combine(
            self::values(),
            array_map(fn ($case) => $case->label(), self::cases())
        );
    }
}
