<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssessmentResponse extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'assessment_id',
        'questionable_type',
        'questionable_id',
        'selected_options',
        'is_correct',
        'partial_score',
        'response_time_seconds',
        'is_flagged',
        'is_skipped',
        'ability_before',
        'ability_after',
        'metadata',
        'answered_at',
    ];

    protected $casts = [
        'selected_options' => 'array',
        'metadata' => 'array',
        'is_correct' => 'boolean',
        'is_flagged' => 'boolean',
        'is_skipped' => 'boolean',
        'partial_score' => 'float',
        'ability_before' => 'float',
        'ability_after' => 'float',
        'answered_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<Assessment, $this>
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /** @return MorphTo<Model, $this> */
    public function questionable(): MorphTo
    {
        return $this->morphTo();
    }
}
