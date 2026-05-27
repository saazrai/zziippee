<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Domain extends BaseModel
{
    use SoftDeletes;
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
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the lessons for the domain.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * Get the topics for the domain.
     */
    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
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
