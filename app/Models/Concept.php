<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Concept extends BaseModel
{
    use HasUuids, SoftDeletes;

    protected $table = 'concepts';

    protected $fillable = [
        'name',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class, 'topic_concept')
            ->withPivot('order', 'is_core')
            ->withTimestamps();
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'concept_question')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes', 'added_at')
            ->withTimestamps();
    }

    public function studyNotes(): BelongsToMany
    {
        return $this->belongsToMany(StudyNote::class, 'concept_study_note')
            ->withPivot('sort_order', 'priority', 'is_required', 'notes', 'added_at')
            ->withTimestamps();
    }
}
