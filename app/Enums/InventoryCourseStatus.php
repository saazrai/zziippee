<?php

namespace App\Enums;

enum InventoryCourseStatus: string
{
    case Discovered = 'discovered';
    case Scanning = 'scanning';
    case Scanned = 'scanned';
    case Error = 'error';

    /**
     * Get the human-readable label for the course scan status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Discovered => 'Discovered',
            self::Scanning => 'Scanning',
            self::Scanned => 'Scanned',
            self::Error => 'Error',
        };
    }

    /**
     * Check if the course is in a healthy, fully-scanned state.
     */
    public function isHealthy(): bool
    {
        return $this === self::Scanned;
    }

    /**
     * Check if a scan is currently in progress.
     */
    public function isScanning(): bool
    {
        return $this === self::Scanning;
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
