<?php

namespace App\Models;

use Database\Factories\StudyNoteFactory;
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
    /** @use HasFactory<StudyNoteFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'study_notes';

    protected $keyType = 'string';

    public $incrementing = false;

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

    public function getStudyNoteIdAttribute(): ?string
    {
        return isset($this->attributes['id']) ? (string) $this->attributes['id'] : null;
    }

    public function setStudyNoteIdAttribute(?string $value): void
    {
        $this->attributes['id'] = $value;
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
