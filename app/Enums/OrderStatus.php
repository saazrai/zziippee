<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Paid = 'paid';
    case Failed = 'failed';
    case PartiallyRefunded = 'partial_refunded';
    case Refunded = 'refunded';
    case Cancelled = 'cancelled';

      /**
        * Get the human-readable label for the status.
        */
    public function label(): string
      {
        return match ($this) {
            self::Pending => 'Pending',
            self::Processing => 'Processing',
            self::Paid => 'Paid',
            self::Failed => 'Failed',
            self::PartiallyRefunded => 'Partially Refunded',
            self::Refunded => 'Refunded',
            self::Cancelled => 'Cancelled',
          };
      }

       /**
        * Check if the order is in a paid/completed state.
        */
    public function isPaid(): bool
      {
        return $this === self::Paid;
      }

       /**
        * Check if the order is in a pending state.
        */
    public function isPending(): bool
      {
        return $this === self::Pending;
      }

       /**
        * Check if the order has failed.
        */
    public function isFailed(): bool
      {
        return $this === self::Failed;
      }

       /**
        * Check if the order has been refunded (fully or partially).
        */
    public function isRefunded(): bool
      {
        return in_array($this, [self::Refunded, self::PartiallyRefunded], true);
      }

       /**
        * Check if the order is in an actionable state (pending or processing).
        */
    public function isActionable(): bool
      {
        return in_array($this, [self::Pending, self::Processing], true);
      }

       /**
        * Get all available statuses.
        */
    public static function values(): array
      {
        return array_column(self::cases(), 'value');
      }

       /**
        * Get all statuses as label-value pairs for dropdowns.
        */
    public static function options(): array
      {
        return array_combine(
            self::values(),
            array_map(fn ($case) => $case->label(), self::cases())
          );
      }
}
