<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait QueriesDifficultyLevels
{
    /**
     * Filter Eloquent queries on the difficulty_levels JSONB column.
     *
     * Provides scope methods to check containment (ANY) and
     * super-set (ALL) against PostgreSQL's native JSONB array operators.
     */
    /**
     * Filter records where difficulty_levels JSONB array contains ANY of the given levels.
     * Uses bound parameters to prevent SQL injection.
     *
     * @param  Builder<static>  $query
     * @param  string|array<int, string>  $levels
     * @return Builder<static>
     */
    public function scopeForDifficultyLevel(Builder $query, string|array $levels): Builder
    {
        $levels = array_values(array_filter(
            is_array($levels) ? $levels : [$levels],
            fn ($v) => is_string($v) && strlen($v) <= 100
        ));

        if (empty($levels)) {
            return $query->whereRaw('1=0');
        }

        $placeholders = implode(',', array_fill(0, count($levels), '?'));

        return $query->whereRaw(
            "difficulty_levels ?| array[{$placeholders}]::text[]",
            $levels
        );
    }

    /**
     * Filter records where difficulty_levels JSONB array contains ALL of the given levels.
     *
     * @param  Builder<static>  $query
     * @param  array<int, string>  $levels
     * @return Builder<static>
     */
    public function scopeForAllDifficultyLevels(Builder $query, array $levels): Builder
    {
        $levels = array_values(array_filter(
            $levels,
            fn ($v) => is_string($v) && strlen($v) <= 100
        ));

        if (empty($levels)) {
            return $query->whereRaw('1=0');
        }

        return $query->whereRaw(
            'difficulty_levels @> ?',
            [json_encode($levels)]
        );
    }
}
