<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LearningStage extends Model
{
    protected $fillable = [
        'code',
        'display_name',
        'stage_order',
        'min_score_to_advance',
        'color_hex',
    ];

    protected $casts = [
        'stage_order' => 'integer',
        'min_score_to_advance' => 'integer',
    ];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_stage_mappings')
            ->withPivot('is_exam_ready')
            ->withTimestamps();
    }

    public function studyNoteBlocks(): BelongsToMany
    {
        return $this->belongsToMany(StudyNoteBlock::class, 'study_note_block_stages');
    }

    public function userProgress(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_stage_progress')
            ->withPivot(['course_id', 'started_at', 'completed_at', 'current_score', 'is_current'])
            ->withTimestamps();
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('stage_order');
    }

    public function isFoundation(): bool
    {
        return $this->code === 'foundation';
    }

    public function isIntermediate(): bool
    {
        return $this->code === 'intermediate';
    }

    public function isMastery(): bool
    {
        return $this->code === 'mastery';
    }

    public function getNextStage(): ?LearningStage
    {
        return self::where('stage_order', '>', $this->stage_order)
            ->orderBy('stage_order')
            ->first();
    }

    public function getPreviousStage(): ?LearningStage
    {
        return self::where('stage_order', '<', $this->stage_order)
            ->orderBy('stage_order', 'desc')
            ->first();
    }
}
