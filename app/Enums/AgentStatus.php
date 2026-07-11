<?php

namespace App\Enums;

enum AgentStatus: string
{
    case Online = 'online';
    case Busy = 'busy';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Online',
            self::Busy => 'Busy',
            self::Offline => 'Offline',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
