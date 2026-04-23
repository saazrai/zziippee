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
     */
    public function scopeForDifficultyLevel(Builder $query, string|array $levels): Builder
        {
            $levels = is_array($levels) ? $levels : [$levels];
            $placeholders = implode(',', array_fill(0, count($levels), '?'));

            return $query->whereRaw(
                "difficulty_levels ?| array[{$placeholders}]::text[]",
                $levels
            );
        }

    /**
     * Filter records where difficulty_levels JSONB array contains ALL of the given levels.
     */
    public function scopeForAllDifficultyLevels(Builder $query, array $levels): Builder
        {
            return $query->whereRaw(
                'difficulty_levels @> ?',
                [json_encode($levels)]
            );
        }
}
