<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionLevel extends BaseModel
{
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
        'level',
        'sort_order',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'level' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active levels.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get question levels by level number.
     */
    public static function byLevel(int $level): ?self
    {
        return static::where('level', $level)->first();
    }

    /**
     * Get the next level.
     */
    public function getNextLevel(): ?self
    {
        return static::where('level', '>', $this->level)
            ->orderBy('level')
            ->first();
    }

    /**
     * Get the previous level.
     */
    public function getPreviousLevel(): ?self
    {
        return static::where('level', '<', $this->level)
            ->orderBy('level', 'desc')
            ->first();
    }

    /**
     * Check if this is the highest level.
     */
    public function isHighestLevel(): bool
    {
        return $this->level === 6;
    }

    /**
     * Check if this is the lowest level.
     */
    public function isLowestLevel(): bool
    {
        return $this->level === 1;
    }

    /**
     * Get the questions at this level.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'difficulty_level', 'level');
    }
}
