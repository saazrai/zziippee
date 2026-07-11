<?php

namespace App\Enums;

enum AgentTaskType: string
{
    case Generate = 'generate';
    case Validate = 'validate';
    case Regenerate = 'regenerate';

    public function label(): string
    {
        return match ($this) {
            self::Generate => 'Generate',
            self::Validate => 'Validate',
            self::Regenerate => 'Regenerate',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
