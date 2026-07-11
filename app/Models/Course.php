<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $vendor_id
 * @property string $name
 * @property string $slug
 * @property string|null $code
 * @property string|null $description
 * @property string|null $logo_path
 * @property int|null $course_level_id
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Course extends BaseModel
{
    use HasQuestions;

    protected $fillable = [
        'vendor_id',
        'name',
        'slug',
        'code',
        'description',
        'logo_path',
        'course_level_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** @var array<int, string> */
    protected $appends = ['exam_duration_minutes', 'passing_score', 'total_questions'];

    public function getExamDurationMinutesAttribute(): ?int
    {
        return $this->relationLoaded('examSetting') ? $this->examSetting?->duration_minutes : null;
    }

    public function getPassingScoreAttribute(): ?int
    {
        return $this->relationLoaded('examSetting') ? $this->examSetting?->passing_percentage : null;
    }

    public function getTotalQuestionsAttribute(): ?int
    {
        return $this->relationLoaded('examSetting') ? $this->examSetting?->question_count : null;
    }

    /** @return HasOne<ExamSetting, $this> */
    public function examSetting(): HasOne
    {
        return $this->hasOne(ExamSetting::class);
    }

    /**
     * Get the vendor that owns the course.
     *
     * @return BelongsTo<Vendor, $this>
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
     * Get the supporting tasks for the course.
     *
     * @return HasMany<SupportingTask, $this>
     */
    public function supportingTasks(): HasMany
    {
        return $this->hasMany(SupportingTask::class);
    }

    /**
     * Get the enrollments for the course.
     *
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the products for the course.
     *
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get PBQs that belong to this course.
     *
     * @return BelongsToMany<PBQ, $this>
     */
    public function pbqs()
    {
        return $this->belongsToMany(PBQ::class, 'pbq_course', 'course_id', 'id');
    }

    /**
     * Get the course level for this course.
     *
     * @return BelongsTo<CourseLevel, $this>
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
