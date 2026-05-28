<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Concept extends BaseModel
{
    use HasUuids, HasQuestions, SoftDeletes;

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

    public function studyNotes(): BelongsToMany
    {
        return $this->belongsToMany(StudyNote::class, 'concept_study_note')
            ->withPivot('sort_order', 'priority', 'is_required', 'notes', 'added_at')
            ->withTimestamps();
    }
}
