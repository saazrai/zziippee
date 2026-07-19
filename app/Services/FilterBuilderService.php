<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * FilterBuilderService
 *
 * Centralizes complex search and filter logic for database queries.
 * Provides reusable methods for common filtering patterns.
 */
class FilterBuilderService
{
    /**
     * Apply search filter across multiple model columns or relationships.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  The database query builder
     * @param  string  $search  The search term
     * @param  array<int, string>  $columns  Columns to search in the main table
     * @param  array<string, array<int, string>>  $relations  Array of ['relation' => ['columns']] for relationship searches
     * @return Builder<TModel>
     */
    public function applySearch(Builder $query, string $search, array $columns = [], array $relations = []): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search, $columns, $relations) {
            // Search in main table columns
            if (! empty($columns)) {
                $q->where(function ($columnQuery) use ($search, $columns) {
                    foreach ($columns as $index => $column) {
                        $operator = $index === 0 ? 'where' : 'orWhere';
                        $columnQuery->$operator($column, 'like', "%{$search}%");
                    }
                });
            }

            // Search in related tables
            if (! empty($relations)) {
                foreach ($relations as $relation => $columns) {
                    $q->whereHas($relation, function ($relationQuery) use ($search, $columns) {
                        $relationQuery->where(function ($relQ) use ($search, $columns) {
                            foreach ($columns as $index => $column) {
                                $operator = $index === 0 ? 'where' : 'orWhere';
                                $relQ->$operator($column, 'like', "%{$search}%");
                            }
                        });
                    });
                }
            }
        });
    }

    /**
     * Apply status filter to query.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  The database query builder
     * @param  string|null  $status  The status to filter by (null or 'all' returns all)
     * @param  string  $statusColumn  The status column name (default: 'status')
     * @return Builder<TModel>
     */
    public function applyStatusFilter(Builder $query, ?string $status, string $statusColumn = 'status'): Builder
    {
        if ($status === null || $status === '' || $status === 'all') {
            return $query;
        }

        return $query->where($statusColumn, $status);
    }

    /**
     * Apply date range filter to query.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  The database query builder
     * @param  string|null  $dateFrom  Start date (Y-m-d format)
     * @param  string|null  $dateTo  End date (Y-m-d format)
     * @param  string  $dateColumn  The date column name (default: 'created_at')
     * @return Builder<TModel>
     */
    public function applyDateRangeFilter(Builder $query, ?string $dateFrom = null, ?string $dateTo = null, string $dateColumn = 'created_at'): Builder
    {
        if ($dateFrom) {
            $query->whereDate($dateColumn, '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate($dateColumn, '<=', $dateTo);
        }

        return $query;
    }

    /**
     * Apply single column filter to query.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  The database query builder
     * @param  string|null  $value  The filter value (null returns all)
     * @param  string  $column  The column to filter
     * @return Builder<TModel>
     */
    public function applyFilter(Builder $query, ?string $value, string $column): Builder
    {
        if ($value === null) {
            return $query;
        }

        return $query->where($column, $value);
    }

    /**
     * Apply multiple single column filters to query.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  The database query builder
     * @param  array<string, mixed>  $filters  Array of ['column' => value]
     * @return Builder<TModel>
     */
    public function applyMultipleFilters(Builder $query, array $filters): Builder
    {
        foreach ($filters as $column => $value) {
            if ($value !== null) {
                $query->where($column, $value);
            }
        }

        return $query;
    }

    /**
     * Apply eager loading based on configuration.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  The database query builder
     * @param  array<int, string|array<string, mixed>>  $defaultLoads  Default relationships to load
     * @param  string|null  $requestKey  Request parameter key for dynamic loading
     * @return Builder<TModel>
     */
    public function applyEagerLoading(Builder $query, array $defaultLoads, ?string $requestKey = null): Builder
    {
        $loads = $defaultLoads;

        // Allow dynamic loading via request parameter if specified
        if ($requestKey && request($requestKey)) {
            $additional = is_array(request($requestKey)) ? request($requestKey) : [request($requestKey)];
            $loads = array_merge($loads, $additional);
        }

        return $query->with($loads);
    }
}
