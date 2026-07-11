<?php

namespace App\Enums;

enum ScanLevel: string
{
    case Inventory = 'inventory';
    case Worksheet = 'worksheet';
    case Statistics = 'statistics';

    /**
     * Get the human-readable label for the scan level.
     */
    public function label(): string
    {
        return match ($this) {
            self::Inventory => 'Inventory',
            self::Worksheet => 'Worksheet',
            self::Statistics => 'Statistics',
        };
    }

    /**
     * Check if this is a course-wide scan (as opposed to inventory-wide).
     */
    public function isCourseWide(): bool
    {
        return in_array($this, [self::Worksheet, self::Statistics], true);
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            self::values(),
            array_map(fn ($case) => $case->label(), self::cases()),
        );
    }
}
