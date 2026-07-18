<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Domain extends BaseModel
{
    use HasQuestions, SoftDeletes;

    protected $table = 'domains';

    protected $fillable = [
        'course_id', 'name', 'slug', 'description',
        'weight_percentage', 'number', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'weight_percentage' => 'integer',
    ];

    /**
     * Get the course that owns the domain.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get a query for lessons belonging to this domain via lesson_topic → topics → objectives.
     * Lessons have no direct domain_id; they are linked through topics and objectives.
     *
     * @return Builder<Lesson>
     */
    public function lessons(): Builder
    {
        return Lesson::query()
            ->join('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->where('objectives.domain_id', $this->id)
            ->select('lessons.*')
            ->distinct();
    }

    /**
     * Get the objectives for the domain.
     *
     * @return HasMany<Objective, $this>
     */
    public function objectives(): HasMany
    {
        return $this->hasMany(Objective::class);
    }

    /**
     * Get the topics for the domain through objectives.
     *
     * @return HasManyThrough<Topic, Objective, $this>
     */
    public function topics(): HasManyThrough
    {
        return $this->hasManyThrough(Topic::class, Objective::class);
    }

    /**
     * Returns a Question builder scoped to all questions reachable through this domain's
     * hierarchy: directly on the domain, or via objectives, topics, or concepts.
     * This is the correct query to use anywhere you need "questions for a domain".
     *
     * @return Builder<Question>
     */
    public function resolvedQuestions(): Builder
    {
        $domainId = $this->id;

        $conceptIds = \DB::table('topic_concept')
            ->join('topics', 'topics.id', '=', 'topic_concept.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->where('objectives.domain_id', $domainId)
            ->pluck('topic_concept.concept_id');

        $topicIds = \DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->where('objectives.domain_id', $domainId)
            ->pluck('topics.id');

        $objectiveIds = \DB::table('objectives')
            ->where('domain_id', $domainId)
            ->pluck('id');

        return Question::query()
            ->whereExists(function ($q) use ($domainId, $conceptIds, $topicIds, $objectiveIds) {
                $q->select(\DB::raw(1))
                    ->from('questionables')
                    ->whereColumn('questionables.question_id', 'questions.id')
                    ->where(function ($q) use ($domainId, $conceptIds, $topicIds, $objectiveIds) {
                        $q->where(fn ($q) => $q
                            ->where('questionable_type', Domain::class)
                            ->where('questionable_id', $domainId))
                            ->orWhere(fn ($q) => $q
                                ->where('questionable_type', Objective::class)
                                ->whereIn('questionable_id', $objectiveIds))
                            ->orWhere(fn ($q) => $q
                                ->where('questionable_type', Topic::class)
                                ->whereIn('questionable_id', $topicIds))
                            ->orWhere(fn ($q) => $q
                                ->where('questionable_type', Concept::class)
                                ->whereIn('questionable_id', $conceptIds));
                    });
            });
    }

    /**
     * Assessments are scoped by user+product in the controller, not by domain.
     * All other child types fall back to the default (not currently used).
     */
    public function resolveChildRouteBinding($childType, $value, $field)
    {
        if ($childType === 'assessment') {
            return Assessment::where('id', $value)->firstOrFail();
        }

        return parent::resolveChildRouteBinding($childType, $value, $field);
    }

    /**
     * Admin routes pass numeric domain ids; public URLs may use slug.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        if (is_numeric($value)) {
            return static::query()->where('id', $value)->firstOrFail();
        }

        return static::query()->where('slug', $value)->firstOrFail();
    }
}
