<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FilterService
{
    /**
     * Apply filters to a query based on filter configuration
     *
     * @param Builder $query
     * @param Request $request
     * @param array $filterConfig Configuration array defining how to filter
     * @return Builder
     */
    public function applyFilters(Builder $query, Request $request, array $filterConfig): Builder
    {
        foreach ($filterConfig as $filterName => $filterSettings) {
            if (!$request->filled($filterName)) {
                continue;
            }

            $filterValue = $request->input($filterName);
            $filterType = $filterSettings['type'] ?? 'equals';
            $column = $filterSettings['column'] ?? $filterName;

            match ($filterType) {
                'like' => $this->applyLikeFilter($query, $column, $filterValue),
                'equals' => $this->applyEqualsFilter($query, $column, $filterValue),
                'greater_than_or_equal' => $this->applyGreaterThanOrEqualFilter($query, $column, $filterValue),
                'less_than_or_equal' => $this->applyLessThanOrEqualFilter($query, $column, $filterValue),
                'in' => $this->applyInFilter($query, $column, $filterValue),
                default => $this->applyEqualsFilter($query, $column, $filterValue),
            };
        }

        return $query;
    }

    /**
     * Apply LIKE filter for partial text matching
     *
     * @param Builder $query
     * @param string $column
     * @param mixed $value
     * @return void
     */
    protected function applyLikeFilter(Builder $query, string $column, mixed $value): void
    {
        $query->where($column, 'like', '%' . $value . '%');
    }

    /**
     * Apply equals filter for exact matching
     *
     * @param Builder $query
     * @param string $column
     * @param mixed $value
     * @return void
     */
    protected function applyEqualsFilter(Builder $query, string $column, mixed $value): void
    {
        $query->where($column, '=', $value);
    }

    /**
     * Apply greater than or equal filter
     *
     * @param Builder $query
     * @param string $column
     * @param mixed $value
     * @return void
     */
    protected function applyGreaterThanOrEqualFilter(Builder $query, string $column, mixed $value): void
    {
        $query->where($column, '>=', $value);
    }

    /**
     * Apply less than or equal filter
     *
     * @param Builder $query
     * @param string $column
     * @param mixed $value
     * @return void
     */
    protected function applyLessThanOrEqualFilter(Builder $query, string $column, mixed $value): void
    {
        $query->where($column, '<=', $value);
    }

    /**
     * Apply IN filter for multiple values
     *
     * @param Builder $query
     * @param string $column
     * @param mixed $value
     * @return void
     */
    protected function applyInFilter(Builder $query, string $column, mixed $value): void
    {
        $values = is_array($value) ? $value : [$value];
        $query->whereIn($column, $values);
    }

    /**
     * Get all filter parameters from request based on filter configuration
     *
     * @param Request $request
     * @param array $filterConfig
     * @return array
     */
    public function getActiveFilters(Request $request, array $filterConfig): array
    {
        $filters = [];
        foreach (array_keys($filterConfig) as $filterName) {
            if ($request->filled($filterName)) {
                $filters[$filterName] = $request->input($filterName);
            }
        }
        return $filters;
    }
}

