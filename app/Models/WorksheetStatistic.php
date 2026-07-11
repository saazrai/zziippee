<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $worksheet_id
 * @property int $rows
 * @property int $mapped
 * @property int $ready
 * @property int $importable
 * @property int $needs_mapping
 * @property int $needs_validation
 * @property int $needs_regeneration
 * @property float $progress
 * @property Carbon|null $computed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class WorksheetStatistic extends BaseModel
{
    protected $fillable = [
        'worksheet_id',
        'rows',
        'mapped',
        'ready',
        'importable',
        'needs_mapping',
        'needs_validation',
        'needs_regeneration',
        'progress',
        'computed_at',
    ];

    /** @return BelongsTo<Worksheet, $this> */
    public function worksheet(): BelongsTo
    {
        return $this->belongsTo(Worksheet::class);
    }

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'rows' => 'integer',
            'mapped' => 'integer',
            'ready' => 'integer',
            'importable' => 'integer',
            'needs_mapping' => 'integer',
            'needs_validation' => 'integer',
            'needs_regeneration' => 'integer',
            'progress' => 'decimal:2',
            'computed_at' => 'datetime',
        ];
    }
}
