<?php

namespace App\Enums;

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
            self::Razorpay => \App\Http\Controllers\Webhook\RazorpayWebhookController::class,
            self::Stripe => \App\Http\Controllers\Webhook\StripeWebhookController::class,
            self::Paypal => \App\Http\Controllers\Webhook\PaypalWebhookController::class,
         };
     }

      /**
       * Get the payment service class for this gateway.
       */
    public function paymentService(): string
     {
        return match ($this) {
            self::Razorpay => \App\Services\RazorpayPaymentService::class,
            self::Stripe => \App\Services\StripePaymentService::class,
            self::Paypal => \App\Services\PaypalPaymentService::class,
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
