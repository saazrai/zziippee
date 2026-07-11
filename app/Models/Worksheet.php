<?php

namespace App\Models;

use App\Enums\OntologyKind;
use App\Enums\WorksheetType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $inventory_course_id
 * @property string $title
 * @property string|null $gid
 * @property WorksheetType $type
 * @property OntologyKind|null $ontology_kind
 * @property int $row_count
 * @property Carbon|null $last_scanned_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Worksheet extends BaseModel
{
    protected $fillable = [
        'inventory_course_id',
        'title',
        'gid',
        'type',
        'ontology_kind',
        'row_count',
        'last_scanned_at',
    ];

    /** @return HasOne<WorksheetStatistic, $this> */
    public function statistic(): HasOne
    {
        return $this->hasOne(WorksheetStatistic::class);
    }

    /** @return BelongsTo<InventoryCourse, $this> */
    public function course(): BelongsTo
    {
        return $this->belongsTo(InventoryCourse::class, 'inventory_course_id');
    }

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'type' => WorksheetType::class,
            'ontology_kind' => OntologyKind::class,
            'row_count' => 'integer',
            'last_scanned_at' => 'datetime',
        ];
    }
}
