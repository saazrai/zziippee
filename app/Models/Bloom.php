<?php

namespace App\Models;

use Database\Factories\BloomFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bloom extends Model
{
    /** @use HasFactory<BloomFactory> */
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
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active bloom levels.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Get bloom level by code (L1, L2, etc).
     */
    public static function getByCode(string $code): ?self
    {
        return static::where('code', $code)->first();
    }

    /**
     * Get bloom level by numeric level (using ID).
     */
    public static function getByLevel(int $level): ?self
    {
        return static::find($level);
    }

    /**
     * Get the next bloom level.
     */
    public function getNextLevel(): ?self
    {
        return static::find($this->id + 1);
    }

    /**
     * Get the previous bloom level.
     */
    public function getPreviousLevel(): ?self
    {
        return static::find($this->id - 1);
    }

    /**
     * Check if this is the highest level.
     */
    public function isHighestLevel(): bool
    {
        return $this->id === 6;
    }

    /**
     * Check if this is the lowest level.
     */
    public function isLowestLevel(): bool
    {
        return $this->id === 1;
    }
}
