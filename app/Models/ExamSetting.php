<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamSetting extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory, SoftDeletes;

    protected $table = 'exam_settings';

    protected $fillable = [
        'course_id',
        'exam_type_id',
        'question_count',
        'duration_minutes',
        'passing_percentage',
        'max_attempts',
        'cooldown_minutes',
        'randomize_questions',
        'randomize_answers',
        'show_results',
        'show_correct_answers',
        'allow_review',
        'available_from',
        'available_until',
        'is_active',
    ];

    protected $casts = [
        'course_id' => 'integer',
        'exam_type_id' => 'integer',
        'question_count' => 'integer',
        'duration_minutes' => 'integer',
        'passing_percentage' => 'integer',
        'max_attempts' => 'integer',
        'cooldown_minutes' => 'integer',
        'randomize_questions' => 'boolean',
        'randomize_answers' => 'boolean',
        'show_results' => 'boolean',
        'show_correct_answers' => 'boolean',
        'allow_review' => 'boolean',
        'available_from' => 'datetime',
        'available_until' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Get the course these settings apply to.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the exam type for these settings.
     *
     * @return BelongsTo<ExamType, $this>
     */
    public function examType(): BelongsTo
    {
        return $this->belongsTo(ExamType::class);
    }

    /**
     * Get a human-readable duration.
     */
    public function getDurationForHumansAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        }

        return "{$minutes}m";
    }

    /**
     * Check if attempts are unlimited.
     */
    public function getHasUnlimitedAttemptsAttribute(): bool
    {
        return $this->max_attempts === 0;
    }

    /**
     * Whether the exam is currently available: active, and (if scheduling
     * bounds are set) within the available_from/available_until window.
     */
    public function getIsAvailableAttribute(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        if ($this->available_from !== null && $now->lt($this->available_from)) {
            return false;
        }

        if ($this->available_until !== null && $now->gt($this->available_until)) {
            return false;
        }

        return true;
    }
}
