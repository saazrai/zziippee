<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Database\Factories\ObjectiveFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Objective extends BaseModel
{
    /** @use HasFactory<ObjectiveFactory> */
    use HasFactory, HasQuestions;

    protected $table = 'objectives';

    protected $fillable = [
        'domain_id',
        'number',
        'code',
        'name',
        'slug',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * @return BelongsTo<Domain, $this>
     */
    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    /**
     * @return HasMany<Topic, $this>
     */
    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    /**
     * @return Builder<Question>
     */
    public function resolvedQuestions(): Builder
    {
        $objectiveId = $this->id;

        $topicIds = \DB::table('topics')
            ->where('objective_id', $objectiveId)
            ->pluck('id');

        $conceptIds = \DB::table('topic_concept')
            ->whereIn('topic_id', $topicIds)
            ->pluck('concept_id');

        return Question::query()
            ->whereExists(function ($q) use ($objectiveId, $topicIds, $conceptIds) {
                $q->select(\DB::raw(1))
                    ->from('questionables')
                    ->whereColumn('questionables.question_id', 'questions.id')
                    ->where(function ($q) use ($objectiveId, $topicIds, $conceptIds) {
                        $q->where(fn ($q) => $q
                            ->where('questionable_type', Objective::class)
                            ->where('questionable_id', $objectiveId))
                            ->orWhere(fn ($q) => $q
                                ->where('questionable_type', Topic::class)
                                ->whereIn('questionable_id', $topicIds))
                            ->orWhere(fn ($q) => $q
                                ->where('questionable_type', Concept::class)
                                ->whereIn('questionable_id', $conceptIds));
                    });
            });
    }

    public function resolveChildRouteBinding($childType, $value, $field)
    {
        if ($childType === 'assessment') {
            return Assessment::where('id', $value)->firstOrFail();
        }

        return parent::resolveChildRouteBinding($childType, $value, $field);
    }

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
