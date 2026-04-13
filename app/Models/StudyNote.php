<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Study Note Model
 *
 * Represents study materials and notes linked to topics.
 */
class StudyNote extends Model
{
    protected $table = 'study_notes';

    protected $primaryKey = 'study_note_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'topic_id',
        'study_note_id',
        'slug',
        'title',
        'content',
        'content_type',
        'study_material_type',
        'access_level',
        'level',
        'version',
        'is_active',
        'ai_prompt',
        'learn_objectives',
        'estimated_read_time',
        'created_by',
        'generated_at',
        'generation_metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'learn_objectives' => 'array',
        'generation_metadata' => 'array',
        'generated_at' => 'datetime',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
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

    public function scopePublic($query)
    {
        return $query->where('access_level', 'public');
    }

    public function scopePremium($query)
    {
        return $query->where('access_level', 'premium');
    }
}
