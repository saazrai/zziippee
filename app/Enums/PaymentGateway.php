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
     * Check if the gateway supports refunds.
     */
    public function supportsRefunds(): bool
    {
        return in_array($this, [self::Razorpay, self::Stripe], true);
    }

    /**
     * Get all available gateways.
     *
     * @return string[]
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all gateways as label-value pairs for dropdowns.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_combine(
            self::values(),
            array_map(fn ($case) => $case->label(), self::cases())
        );
    }
}
