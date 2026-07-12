<?php

namespace App\Models;

use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $inventory_course_id
 * @property ScanLevel $level
 * @property ScanStatus $status
 * @property string|null $stage
 * @property string|null $message
 * @property int $progress
 * @property array<string, mixed>|null $cursor
 * @property array<string, mixed>|null $stats
 * @property string|null $error
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class CourseScan extends BaseModel
{
    protected $fillable = [
        'inventory_course_id',
        'level',
        'status',
        'stage',
        'message',
        'progress',
        'cursor',
        'stats',
        'error',
        'started_at',
        'finished_at',
    ];

    /** @return BelongsTo<InventoryCourse, $this> */
    public function inventoryCourse(): BelongsTo
    {
        return $this->belongsTo(InventoryCourse::class, 'inventory_course_id');
    }

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'level' => ScanLevel::class,
            'status' => ScanStatus::class,
            'progress' => 'integer',
            'cursor' => 'array',
            'stats' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }
}
