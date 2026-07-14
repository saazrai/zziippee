<?php

namespace App\Enums;

enum AgentStatus: string
{
    case Pending = 'pending';
    case Online = 'online';
    case Busy = 'busy';
    case Paused = 'paused';
    case Throttled = 'throttled';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Online => 'Online',
            self::Busy => 'Busy',
            self::Paused => 'Paused',
            self::Throttled => 'Throttled',
            self::Offline => 'Offline',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
