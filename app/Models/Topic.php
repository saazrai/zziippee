<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function concepts(): BelongsToMany
    {
        return $this->belongsToMany(Concept::class, 'topic_concept')
            ->withPivot('order', 'is_core')
            ->withTimestamps();
    }

    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'lesson_topic')
            ->withPivot('order', 'is_core')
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
