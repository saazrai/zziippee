<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Topic extends BaseModel
{
    use HasQuestions;

    protected $table = 'topics';

    protected $fillable = [
        'objective_id',
        'name',
        'code',
        'slug',
        'instructional_guidance',
        'exam_refs',
        'objectives',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'sort_order',
    ];

    public function getSortOrderAttribute(): int
    {
        return (int) ($this->attributes['order'] ?? 0);
    }

    public function setSortOrderAttribute(int $value): void
    {
        $this->attributes['order'] = $value;
    }

    /**
     * @return BelongsTo<Objective, $this>
     */
    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    /** @return HasOneThrough<Domain, Objective, $this> */
    public function domain(): HasOneThrough
    {
        return $this->hasOneThrough(Domain::class, Objective::class, 'id', 'id', 'objective_id', 'domain_id');
    }

    /**
     * @return BelongsToMany<Lesson, $this>
     */
    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'lesson_topic')
            ->withPivot('order')
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Concept, $this>
     */
    public function concepts(): BelongsToMany
    {
        return $this->belongsToMany(Concept::class, 'topic_concept')
            ->withPivot('order')
            ->withTimestamps();
    }

    /**
     * Admin routes use topic id; other routes may use slug.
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
