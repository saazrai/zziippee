<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Authorized = 'authorized';
    case Captured = 'captured';
    case Completed = 'completed';
    case Failed = 'failed';
    case Refunded = 'refunded';
    case PartiallyRefunded = 'partial_refunded';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Authorized => 'Authorized',
            self::Captured => 'Captured',
            self::Completed => 'Completed',
            self::Failed => 'Failed',
            self::Refunded => 'Refunded',
            self::PartiallyRefunded => 'Partially Refunded',
        };
    }

    /**
     * Check if the payment is successful.
     */
    public function isSuccessful(): bool
    {
        return in_array($this, [self::Completed, self::Captured], true);
    }

    /**
     * Check if the payment is in a pending state.
     */
    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    /**
     * Check if the payment has failed.
     */
    public function isFailed(): bool
    {
        return $this === self::Failed;
    }

    /**
     * Check if the payment has been refunded.
     */
    public function isRefunded(): bool
    {
        return in_array($this, [self::Refunded, self::PartiallyRefunded], true);
    }

    /**
     * Get all available statuses.
     *
     * @return string[]
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all statuses as label-value pairs for dropdowns.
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
