<?php

namespace App\Models;

use App\Enums\AgentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $api_token
 * @property AgentStatus $status
 * @property array<string, mixed>|null $capabilities
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $last_seen_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Agent extends BaseModel
{
    protected $fillable = [
        'name',
        'api_token',
        'status',
        'capabilities',
        'metadata',
        'last_seen_at',
    ];

    protected $hidden = [
        'api_token',
    ];

    protected function casts(): array
    {
        return [
            'status' => AgentStatus::class,
            'capabilities' => 'array',
            'metadata' => 'array',
            'last_seen_at' => 'datetime',
        ];
    }

    /** @return HasMany<AgentTask, $this> */
    public function tasks(): HasMany
    {
        return $this->hasMany(AgentTask::class);
    }
}
