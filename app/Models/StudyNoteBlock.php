<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudyNoteBlock extends Model
{
    protected $fillable = [
        'study_note_id',
        'type',
        'question_type_id',
        'content',
        'sort_order',
        'is_visible',
        'is_active',
        'is_required',
        'difficulty_levels',
        'bloom_level',
        'is_adaptive',
        'view_count',
        'interaction_count',
        'average_completion_time',
        'success_rate',
        'skip_rate',
        'prerequisites',
    ];

    protected $casts = [
        'content' => 'array',
        'is_visible' => 'boolean',
        'is_active' => 'boolean',
        'is_required' => 'boolean',
        'is_adaptive' => 'boolean',
        'sort_order' => 'integer',
        'bloom_level' => 'integer',
        'view_count' => 'integer',
        'interaction_count' => 'integer',
        'average_completion_time' => 'decimal:2',
        'success_rate' => 'decimal:2',
        'skip_rate' => 'decimal:2',
        'prerequisites' => 'array',
        'difficulty_levels' => 'array',
    ];

    public function getContentAttribute($value)
    {
        $content = is_string($value) ? json_decode($value, true) : $value;

        if (isset($content['settings']) && is_string($content['settings'])) {
            $content['settings'] = json_decode($content['settings'], true) ?? [];
        }

        return $content;
    }

    public function setContentAttribute($value)
    {
        if (is_array($value) && isset($value['settings'])) {
            if (is_string($value['settings'])) {
                $value['settings'] = json_decode($value['settings'], true) ?? [];
            }
        }

        $this->attributes['content'] = json_encode($value);
    }

    public function studyNote(): BelongsTo
    {
        return $this->belongsTo(StudyNote::class);
    }

    public function questionType(): BelongsTo
    {
        return $this->belongsTo(QuestionType::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(StudyNoteBlockCompletion::class);
    }

    public function completionForUser(int $userId): HasOne
    {
        return $this->hasOne(StudyNoteBlockCompletion::class)->where('user_id', $userId);
    }

    public function learningStages(): BelongsToMany
    {
        return $this->belongsToMany(LearningStage::class, 'study_note_block_stages', 'study_note_block_id', 'stage_id');
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function isCompletedByUser(int $userId): bool
    {
        return $this->completions()
            ->where('user_id', $userId)
            ->where('is_completed', true)
            ->exists();
    }

    public function isAccessibleByUser(int $userId): bool
    {
        if (! $this->is_active || ! $this->is_visible) {
            return false;
        }

        if (empty($this->prerequisites)) {
            return true;
        }

        $completedBlockIds = StudyNoteBlockCompletion::getCompletedBlockIds($userId, $this->study_note_id);

        foreach ($this->prerequisites as $prerequisiteId) {
            if (! in_array($prerequisiteId, $completedBlockIds)) {
                return false;
            }
        }

        return true;
    }

    public function isQuiz(): bool
    {
        return $this->type === 'quiz';
    }

    public function hasDifficultyLevel(string $level): bool
    {
        return in_array($level, $this->difficulty_levels ?? []);
    }

    public function addDifficultyLevel(string $level): void
    {
        $levels = $this->difficulty_levels ?? [];
        if (! in_array($level, $levels)) {
            $levels[] = $level;
            $this->difficulty_levels = $levels;
        }
    }

    public function removeDifficultyLevel(string $level): void
    {
        $levels = $this->difficulty_levels ?? [];
        $this->difficulty_levels = array_values(array_filter($levels, fn ($l) => $l !== $level));
    }

    public function scopeForDifficultyLevel($query, string|array $levels)
    {
        $levels = is_array($levels) ? $levels : [$levels];

        return $query->whereRaw(
            'difficulty_levels ?| array['.implode(',', array_map(fn ($l) => "'$l'", $levels)).']'
        );
    }

    public function scopeForAllDifficultyLevels($query, array $levels)
    {
        return $query->whereRaw(
            'difficulty_levels @> ?',
            [json_encode($levels)]
        );
    }
}
