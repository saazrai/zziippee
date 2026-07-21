<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearnerProficiency extends BaseModel
{
    protected $table = 'learner_proficiency';

    protected $fillable = [
        'user_id',
        'product_id',
        'scope_type',
        'scope_id',
        'proficiency_score',
        'proficiency_level',
        'proficiency_label',
        'best_level',
        'attempts_count',
        'coverage',
        'source_assessment_id',
        'last_assessed_at',
    ];

    protected $casts = [
        'proficiency_score' => 'float',
        'proficiency_level' => 'integer',
        'best_level' => 'integer',
        'attempts_count' => 'integer',
        'coverage' => 'float',
        'last_assessed_at' => 'datetime',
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
     * @return BelongsTo<Assessment, $this>
     */
    public function sourceAssessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class, 'source_assessment_id');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForUser(Builder $query, int $userId, int $productId): Builder
    {
        return $query->where('user_id', $userId)->where('product_id', $productId);
    }
}
