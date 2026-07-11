<?php

namespace App\Models;

use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $agent_id
 * @property int $worksheet_id
 * @property AgentTaskType $type
 * @property AgentTaskStatus $status
 * @property int $priority
 * @property array<int, string>|null $required_capabilities
 * @property array<string, mixed>|null $payload
 * @property array<string, mixed>|null $result_summary
 * @property string|null $error
 * @property int $attempt_count
 * @property int $max_attempts
 * @property Carbon|null $assigned_at
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Agent|null $agent
 * @property-read Worksheet $worksheet
 */
class AgentTask extends BaseModel
{
    protected $fillable = [
        'agent_id',
        'worksheet_id',
        'type',
        'status',
        'priority',
        'required_capabilities',
        'payload',
        'result_summary',
        'error',
        'attempt_count',
        'max_attempts',
        'assigned_at',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => AgentTaskType::class,
            'status' => AgentTaskStatus::class,
            'priority' => 'integer',
            'required_capabilities' => 'array',
            'payload' => 'array',
            'result_summary' => 'array',
            'attempt_count' => 'integer',
            'max_attempts' => 'integer',
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Agent, $this> */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /** @return BelongsTo<Worksheet, $this> */
    public function worksheet(): BelongsTo
    {
        return $this->belongsTo(Worksheet::class);
    }
}
