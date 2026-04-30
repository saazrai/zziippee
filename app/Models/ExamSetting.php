<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamSetting extends Model
{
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
        'question_distribution',
        'time_limits',
        'scoring_rules',
        'policy_overrides',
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
        'question_distribution' => 'array',
        'time_limits' => 'array',
        'scoring_rules' => 'array',
        'policy_overrides' => 'array',
        'available_from' => 'datetime',
        'available_until' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Get the course these settings apply to.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the exam type for these settings.
     */
    public function examType()
    {
        return $this->belongsTo(ExamType::class);
    }

    /**
     * Get a human-readable duration.
     */
    public function getDurationForHumansAttribute()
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
    public function getHasUnlimitedAttemptsAttribute()
    {
        return $this->max_attempts === 0;
    }

    /**
     * Check if the exam is currently available.
     */
    public function getIsAvailableAttribute()
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->available_from && now()->lt($this->available_from)) {
            return false;
        }

        if ($this->available_until && now()->gt($this->available_until)) {
            return false;
        }

        return true;
    }
}
