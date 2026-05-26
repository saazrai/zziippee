<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as Auditing;
use OwenIt\Auditing\Contracts\Auditable;

class Question extends BaseModel implements Auditable
{
    use Auditing;
    use HasFactory;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'uuid',
        'hash',
        'content',
        'type_id',
        'options',
        'correct_options',
        'justifications',
        'settings',
        'difficulty_id',
        'bloom_id',
        'status',
        'irt_difficulty_b',
        'irt_discrimination_a',
        'irt_guessing_c',
    ];

    protected $casts = [
        'uuid' => 'string',
        'options' => 'array',
        'correct_options' => 'array',
        'justifications' => 'array',
        'settings' => 'array',
    ];

    /**
     * Scope a query to only include published questions.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include draft questions.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to only include retired questions.
     */
    public function scopeRetired($query)
    {
        return $query->where('status', 'retired');
    }

    /**
     * Scope a query to include active questions (published).
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to filter by usage type.
     */
    public function scopeUsage($query, $usage)
    {
        return $query->whereHas('usages', fn ($q) => $q->where('name', $usage));
    }

    /**
     * Scope a query to only include free questions.
     */
    public function scopeFree($query)
    {
        return $query->usage('free');
    }

    /**
     * Scope a query to only include exam questions.
     */
    public function scopeExam($query)
    {
        return $query->usage('exam');
    }

    /**
     * Scope a query to only include knowledge questions.
     */
    public function scopeKnowledge($query)
    {
        return $query->usage('knowledge');
    }

    public function topics()
    {
        return $this->belongsToMany(Topic::class, 'question_topic')
            ->withTimestamps();
    }

    public function objectives()
    {
        return $this->belongsToMany(Objective::class, 'question_objective')
            ->withTimestamps();
    }

    public function usages()
    {
        return $this->morphToMany(Usage::class, 'usageable');
    }

    public function difficulty()
    {
        return $this->belongsTo(DifficultyLevel::class, 'difficulty_id');
    }

    public function bloom()
    {
        return $this->belongsTo(Bloom::class, 'bloom_id');
    }

    public function type()
    {
        return $this->belongsTo(QuestionType::class, 'type_id');
    }

    /**
     * Get domains through topics -> lessons -> domain relationship
     */
    public function domain()
    {
        return $this->topics()
            ->join('lesson_topic', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('lessons', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('domains', 'lessons.domain_id', '=', 'domains.id')
            ->select('domains.*');
    }

    public function getCoursesAttribute()
      {
        return Course::join('topics', 'topics.id', '=', 'question_topic.topic_id')
                 ->join('domains', 'domains.id', '=', 'topics.domain_id')
                 ->join('question_topic', 'question_topic.topic_id', '=', 'topics.id')
                 ->where('question_topic.question_id', $this->id)
                 ->distinct()
                 ->orderBy('courses.code')
                 ->get();
      }


    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}
