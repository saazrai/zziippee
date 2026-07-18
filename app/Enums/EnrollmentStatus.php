<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Revoked = 'revoked';
    case Expired = 'expired';
    case Suspended = 'suspended';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Completed => 'Completed',
            self::Revoked => 'Revoked',
            self::Expired => 'Expired',
            self::Suspended => 'Suspended',
        };
    }

    /**
     * Check if the enrollment is in an active state.
     */
    public function isActive(): bool
    {
        return $this === self::Active;
    }

    /**
     * Check if the enrollment has ended (completed, revoked, or expired).
     */
    public function isEnded(): bool
    {
        return in_array($this, [self::Completed, self::Revoked, self::Expired], true);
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
