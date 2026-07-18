<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Study Note Model
 *
 * Represents study materials and notes linked to topics.
 */
class StudyNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'study_notes';

    protected $fillable = [
        'topic_id',
        'slug',
        'title',
        'description',
        'level',
        'is_active',
        'tags',
        'sort_order',
        'ai_prompt',
        'learn_objectives',
        'estimated_read_time',
        'creator_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tags' => 'array',
        'learn_objectives' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    /**
     * @return BelongsTo<Topic, $this>
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * @return HasMany<StudyNoteBlock, $this>
     */
    public function blocks(): HasMany
    {
        return $this->hasMany(StudyNoteBlock::class);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
