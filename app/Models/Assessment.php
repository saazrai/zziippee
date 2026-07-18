<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends BaseModel
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'exam_setting_id',
        'type',
        'status',
        'total_questions',
        'answered_questions',
        'correct_answers',
        'score',
        'duration_seconds',
        'max_duration_seconds',
        'state_version',
        'started_at',
        'completed_at',
        'paused_at',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'score' => 'float',
        'state_version' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'paused_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<ExamSetting, $this>
     */
    public function examSetting(): BelongsTo
    {
        return $this->belongsTo(ExamSetting::class);
    }

    /**
     * @return HasMany<AssessmentResponse, $this>
     */
    public function assessmentResponses(): HasMany
    {
        return $this->hasMany(AssessmentResponse::class);
    }
}
