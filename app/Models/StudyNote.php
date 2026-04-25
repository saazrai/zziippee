<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    protected $primaryKey = 'study_note_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'topic_id',
        'study_note_id',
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
        return 'study_note_id';
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(StudyNoteBlock::class, 'study_note_id', 'study_note_id');
    }

    /**
     * Many-to-many relationship with Concepts
     */
    public function concepts(): BelongsToMany
    {
        return $this->belongsToMany(Concept::class, 'concept_study_note', 'study_note_id', 'concept_id')
            ->withPivot('sort_order', 'priority', 'is_required', 'notes', 'added_at', 'order_token')
            ->withTimestamps()
            ->orderByPivot('sort_order')
            ->orderByPivot('priority');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
