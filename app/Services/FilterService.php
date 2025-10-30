<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FilterService
{
    /**
     * Apply filters to query based on filter configuration
     *
     * @param Builder $query
     * @param Request $request
     * @param array $filterConfig Configuration array defining filters
     * @return Builder
     *
     * Example usage:
     * $filterConfig = [
     *     'name' => 'like',
     *     'location' => 'like',
     *     'description' => 'like',
     *     'price_from' => ['operator' => '>=', 'column' => 'price'],
     *     'price_to' => ['operator' => '<=', 'column' => 'price'],
     * ];
     */
    public function applyFilters(Builder $query, Request $request, array $filterConfig): Builder
    {
        foreach ($filterConfig as $field => $config) {
            if (!$request->filled($field)) {
                continue;
            }

            $value = $request->input($field);

            // Simple string config (shorthand for 'like' or '=' operator)
            if (is_string($config)) {
                $this->applySimpleFilter($query, $field, $value, $config);
                continue;
            }

            // Array config with operator and optional column
            if (is_array($config)) {
                $this->applyComplexFilter($query, $field, $value, $config);
                continue;
            }
        }

        return $query;
    }

    /**
     * Apply simple filter (like, exact match)
     *
     * @param Builder $query
     * @param string $field
     * @param mixed $value
     * @param string $type
     * @return void
     */
    private function applySimpleFilter(Builder $query, string $field, $value, string $type): void
    {
        if ($type === 'like') {
            $query->where($field, 'like', '%' . $value . '%');
        } elseif ($type === 'exact') {
            $query->where($field, '=', $value);
        }
    }

    /**
     * Apply complex filter with custom operator and column
     *
     * @param Builder $query
     * @param string $field
     * @param mixed $value
     * @param array $config
     * @return void
     */
    private function applyComplexFilter(Builder $query, string $field, $value, array $config): void
    {
        $operator = $config['operator'] ?? '=';
        $column = $config['column'] ?? $field;

        $query->where($column, $operator, $value);
    }

    /**
     * Apply text search filters (name, description, etc.)
     *
     * @param Builder $query
     * @param Request $request
     * @param array $fields Fields to search with LIKE
     * @return Builder
     */
    public function applyTextFilters(Builder $query, Request $request, array $fields): Builder
    {
        $filterConfig = array_fill_keys($fields, 'like');
        return $this->applyFilters($query, $request, $filterConfig);
    }

    /**
     * Apply range filters (from/to)
     *
     * @param Builder $query
     * @param Request $request
     * @param string $column Database column name
     * @param string $fromField Request field name for minimum value
     * @param string $toField Request field name for maximum value
     * @return Builder
     */
    public function applyRangeFilter(
        Builder $query,
        Request $request,
        string $column,
        string $fromField,
        string $toField
    ): Builder {
        if ($request->filled($fromField)) {
            $query->where($column, '>=', $request->input($fromField));
        }

        if ($request->filled($toField)) {
            $query->where($column, '<=', $request->input($toField));
        }

        return $query;
    }

    /**
     * Apply exact match filters
     *
     * @param Builder $query
     * @param Request $request
     * @param array $fields Fields to match exactly
     * @return Builder
     */
    public function applyExactFilters(Builder $query, Request $request, array $fields): Builder
    {
        $filterConfig = array_fill_keys($fields, 'exact');
        return $this->applyFilters($query, $request, $filterConfig);
    }
}
