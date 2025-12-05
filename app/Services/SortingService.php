<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class SortingService
{
    /**
     * Get validated sorting parameters from request
     *
     * @param Request $request
     * @param array $allowedFields
     * @param string $defaultField
     * @param string $defaultDirection
     * @return array ['sort_by' => string, 'sort_direction' => string]
     */
    public function getSortingParameters(
        Request $request,
        array $allowedFields,
        string $defaultField = 'created_at',
        string $defaultDirection = 'desc'
    ): array {
        $sortBy = $request->get('sort_by', $defaultField);
        $sortDirection = $request->get('sort_direction', $defaultDirection);

        // Validate sort field
        if (!in_array($sortBy, $allowedFields)) {
            $sortBy = $defaultField;
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = $defaultDirection;
        }

        return [
            'sort_by' => $sortBy,
            'sort_direction' => $sortDirection,
        ];
    }

    /**
     * Apply sorting to query builder
     *
     * @param Builder $query
     * @param string $sortBy
     * @param string $sortDirection
     * @return Builder
     */
    public function applySorting(Builder $query, string $sortBy, string $sortDirection): Builder
    {
        return $query->orderBy($sortBy, $sortDirection);
    }

    /**
     * Apply sorting with model-specific rules
     * ANTI-PATTERN: Hard-coded logic for specific models
     *
     * @param Builder $query
     * @param string $sortBy
     * @param string $sortDirection
     * @param string $modelName
     * @return Builder
     */
    public function applySortingWithModelRules(Builder $query, string $sortBy, string $sortDirection, string $modelName): Builder
    {
        $query->orderBy($sortBy, $sortDirection);

        if ($modelName === 'Canteen') {
            $query->orderBy('id', 'asc');
        } elseif ($modelName === 'Meal') {
            $query->orderBy('created_at', 'desc');
        } elseif ($modelName === 'Menu') {
            $query->orderBy('canteen_id', 'asc');
        }

        return $query;
    }

    /**
     * Check if a sort field exists in the database table
     *
     * @param string $table
     * @param string $field
     * @return bool
     */
    public function sortFieldExists(string $table, string $field): bool
    {
        return Schema::hasColumn($table, $field);
    }

    /**
     * Get sorting parameters as a string
     *
     * @param Request $request
     * @param array $allowedFields
     * @param string $defaultField
     * @param string $defaultDirection
     * @return string
     */
    public function getSortingParametersAsText(
        Request $request,
        array $allowedFields,
        string $defaultField = 'created_at',
        string $defaultDirection = 'desc'
    ): string {
        $parameters = $this->getSortingParameters($request, $allowedFields, $defaultField, $defaultDirection);
        return $parameters['sort_by'] . ':' . $parameters['sort_direction'];
    }

    /**
     * Get sorting parameters for view with extra data
     *
     * @param Request $request
     * @param array $allowedFields
     * @param string $defaultField
     * @param string $defaultDirection
     * @return array
     */
    public function getSortingParametersForView(
        Request $request,
        array $allowedFields,
        string $defaultField = 'created_at',
        string $defaultDirection = 'desc'
    ): array {
        $parameters = $this->getSortingParameters($request, $allowedFields, $defaultField, $defaultDirection);

        $parameters['sort_icon'] = $parameters['sort_direction'] === 'asc' ? '↑' : '↓';
        $parameters['sort_label'] = ucfirst($parameters['sort_by']) . ' (' . strtoupper($parameters['sort_direction']) . ')';
        $parameters['opposite_direction'] = $parameters['sort_direction'] === 'asc' ? 'desc' : 'asc';

        return $parameters;
    }

    /**
     * Get sorting parameters from request (alternative method)
     *
     * @param Request $request
     * @param array $fields
     * @param string $default
     * @return array
     */
    public function getSortingParametersFromRequest(
        Request $request,
        array $fields = [],
        string $default = 'id'
    ): array {
        $sortBy = $request->input('sort_by', $default);
        $sortDirection = $request->input('sort_direction', 'asc');

        if (!empty($fields) && !in_array($sortBy, $fields)) {
            $sortBy = $default;
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        return [
            'sort_by' => $sortBy,
            'sort_direction' => $sortDirection,
        ];
    }
}

