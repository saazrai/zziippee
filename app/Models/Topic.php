<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Topic extends BaseModel
{
    protected $table = 'topics';

    protected $fillable = [
        'domain_id',
        'objective_id',
        'name',
        'code',
        'slug',
        'description',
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

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'lesson_topic')
            ->withPivot('order', 'is_core')
            ->withTimestamps();
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'question_topic')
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
