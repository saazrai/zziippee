<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends BaseModel
{
    use HasQuestions;

    protected $fillable = [
        'vendor_id',
        'name',
        'slug',
        'code',
        'description',
        'image_url',
        'course_level_id',
        'exam_duration_minutes',
        'passing_score',
        'total_questions',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'exam_duration_minutes' => 'integer',
        'passing_score' => 'integer',
        'total_questions' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Get the vendor that owns the course.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Get the domains for the course.
     *
     * @return HasMany<Domain, $this>
     */
    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    /**
     * Get the enrollments for the course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the products for the course.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get PBQs that belong to this course.
     */
    public function pbqs()
    {
        return $this->belongsToMany(PBQ::class, 'pbq_course', 'course_id', 'id');
    }

    /**
     * Get the course level for this course.
     */
    public function courseLevel(): BelongsTo
    {
        return $this->belongsTo(CourseLevel::class);
    }

    /**
     * Resolve URLs using the SEO-friendly slug, with code/id fallback for legacy URLs.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Resolve route bindings by slug, with code/id fallback for legacy URLs.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        $query = static::query();

        if (is_numeric($value)) {
            return $query->where('id', $value)->firstOrFail();
        }

        return $query
            ->where('slug', $value)
            ->orWhere('code', $value)
            ->firstOrFail();
    }
}
