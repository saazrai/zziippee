<?php

namespace App\Models;

use Database\Factories\DifficultyLevelFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DifficultyLevel extends BaseModel
{
    /** @use HasFactory<DifficultyLevelFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'difficulty_score',
        'sort_order',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'difficulty_score' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active levels.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Get difficulty level by score.
     */
    public static function byScore(int $score): ?self
    {
        return static::where('difficulty_score', $score)->first();
    }

    /**
     * Get the next difficulty level.
     */
    public function getNextLevel(): ?self
    {
        return static::where('difficulty_score', '>', $this->difficulty_score)
            ->orderBy('difficulty_score')
            ->first();
    }

    /**
     * Get the previous difficulty level.
     */
    public function getPreviousLevel(): ?self
    {
        return static::where('difficulty_score', '<', $this->difficulty_score)
            ->orderBy('difficulty_score', 'desc')
            ->first();
    }

    /**
     * Check if this is the highest level.
     */
    public function isHighestLevel(): bool
    {
        return $this->difficulty_score === 5;
    }

    /**
     * Check if this is the lowest level.
     */
    public function isLowestLevel(): bool
    {
        return $this->difficulty_score === 1;
    }

    /**
     * Get the PBQs at this difficulty level.
     *
     * @return HasMany<PBQ, $this>
     */
    public function pbqs(): HasMany
    {
        return $this->hasMany(PBQ::class, 'difficulty_level');
    }
}
