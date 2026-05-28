<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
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

    public function concepts(): MorphToMany
    {
        return $this->morphedByMany(Concept::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function topics(): MorphToMany
    {
        return $this->morphedByMany(Topic::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function objectives(): MorphToMany
    {
        return $this->morphedByMany(Objective::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function domains(): MorphToMany
    {
        return $this->morphedByMany(Domain::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function courses(): MorphToMany
    {
        return $this->morphedByMany(Course::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    /**
     * All topics via direct mappings plus topics reached through concept mappings.
     * Requires concepts and concepts.topics to be eager-loaded for performance.
     */
    public function allTopics(): Collection
    {
        $direct = $this->topics ?? collect();
        $viaConcepts = ($this->concepts ?? collect())
            ->flatMap(fn ($concept) => $concept->topics ?? collect());

        return $direct->merge($viaConcepts)->unique('id')->values();
    }

    /**
     * All courses this question belongs to, resolved via questionables hierarchy.
     */
    public function getCoursesAttribute(): Collection
    {
        return Course::query()
            ->whereHas('domains.objectives.topics.concepts.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('domains.objectives.topics.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('domains.objectives.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('domains.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('questions', fn ($q) => $q->where('questions.id', $this->id))
            ->distinct()
            ->orderBy('code')
            ->get();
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

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

}
