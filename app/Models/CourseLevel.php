<?php

namespace App\Models;

use Database\Factories\CourseLevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseLevel extends BaseModel
{
    /** @use HasFactory<CourseLevelFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'min_experience',
        'skill_level',
        'job_roles',
        'style',
        'max_bloom_level',
        'sort_order',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'min_experience' => 'integer',
        'job_roles' => 'array',
        'style' => 'array',
        'max_bloom_level' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the courses for this level.
     *
     * @return HasMany<Course, $this>
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
