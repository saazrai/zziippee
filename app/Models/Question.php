<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use OwenIt\Auditing\Auditable as Auditing;
use OwenIt\Auditing\Contracts\Auditable;

class Question extends BaseModel implements Auditable
{
    use Auditing;

    /** @use HasFactory<QuestionFactory> */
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
        'is_exam',
    ];

    protected $casts = [
        'uuid' => 'string',
        'options' => 'array',
        'correct_options' => 'array',
        'justifications' => 'array',
        'settings' => 'array',
        'is_exam' => 'boolean',
    ];

    /**
     * Scope a query to only include published questions.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include draft questions.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to only include retired questions.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeRetired(Builder $query): Builder
    {
        return $query->where('status', 'retired');
    }

    /**
     * Scope a query to include active questions (published).
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to filter by usage type.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeUsage(Builder $query, string $usage): Builder
    {
        return $query->whereHas('usages', fn ($q) => $q->where('name', $usage));
    }

    /**
     * Scope a query to only include free questions.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeFree(Builder $query): Builder
    {
        return $query->usage('free');
    }

    /**
     * Scope a query to only include exam questions.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeExam(Builder $query): Builder
    {
        return $query->usage('exam');
    }

    /**
     * Scope a query to only include knowledge questions.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeKnowledge(Builder $query): Builder
    {
        return $query->usage('knowledge');
    }

    /**
     * @return MorphToMany<Concept, $this>
     */
    public function concepts(): MorphToMany
    {
        return $this->morphedByMany(Concept::class, 'questionable')
            ->withTimestamps();
    }

    /**
     * @return MorphToMany<Topic, $this>
     */
    public function topics(): MorphToMany
    {
        return $this->morphedByMany(Topic::class, 'questionable')
            ->withTimestamps();
    }

    /**
     * @return MorphToMany<Objective, $this>
     */
    public function objectives(): MorphToMany
    {
        return $this->morphedByMany(Objective::class, 'questionable')
            ->withTimestamps();
    }

    /**
     * @return MorphToMany<Domain, $this>
     */
    public function domains(): MorphToMany
    {
        return $this->morphedByMany(Domain::class, 'questionable')
            ->withTimestamps();
    }

    /**
     * @return MorphToMany<Course, $this>
     */
    public function courses(): MorphToMany
    {
        return $this->morphedByMany(Course::class, 'questionable')
            ->withTimestamps();
    }

    /**
     * All topics via direct mappings plus topics reached through concept mappings.
     * Requires concepts and concepts.topics to be eager-loaded for performance.
     *
     * @return Collection<int, Topic>
     */
    public function allTopics(): Collection
    {
        $direct = $this->topics ?? collect();
        $viaConcepts = ($this->concepts ?? collect())
            ->flatMap(fn (Concept $concept) => $concept->topics ?? collect());

        return $direct->merge($viaConcepts)->unique('id')->values();
    }

    /**
     * All courses this question belongs to, resolved via questionables hierarchy.
     *
     * @return Collection<int, Course>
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

    /**
     * @return MorphToMany<Usage, $this>
     */
    public function usages(): MorphToMany
    {
        return $this->morphToMany(Usage::class, 'usageable');
    }

    /**
     * @return BelongsTo<DifficultyLevel, $this>
     */
    public function difficulty(): BelongsTo
    {
        return $this->belongsTo(DifficultyLevel::class, 'difficulty_id');
    }

    /**
     * @return BelongsTo<Bloom, $this>
     */
    public function bloom(): BelongsTo
    {
        return $this->belongsTo(Bloom::class, 'bloom_id');
    }

    /**
     * @return BelongsTo<QuestionType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(QuestionType::class, 'type_id');
    }

    /**
     * @return MorphOne<Image, $this>
     */
    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}
