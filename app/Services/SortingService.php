<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SortingService
{
    /**
     * Get validated sorting parameters from request
     *
     * @param Request $request
     * @param array $allowedFields
     * @param string $defaultField
     * @param string $defaultOrder
     * @return array ['sort_by' => string, 'sort_order' => string]
     */
    public function getSortingParameters(
        Request $request,
        array $allowedFields,
        string $defaultField = 'created_at',
        string $defaultOrder = 'asc'
    ): array {
        $sortBy = $request->get('sort_by', $defaultField);
        $sortOrder = $request->get('sort_order', $defaultOrder);

        // Validate sort field
        if (!in_array($sortBy, $allowedFields)) {
            $sortBy = $defaultField;
        }

        // Validate sort order
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = $defaultOrder;
        }

        return [
            'sort_by' => $sortBy,
            'sort_order' => $sortOrder,
        ];
    }

    /**
     * Apply sorting to query builder
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $sortBy
     * @param string $sortOrder
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function applySorting($query, string $sortBy, string $sortOrder)
    {
        return $query->orderBy($sortBy, $sortOrder);
    }

    /**
     * Apply sorting with model-specific rules
     * ANTI-PATTERN: Hard-coded logic for specific models
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $sortBy
     * @param string $sortOrder
     * @param string $modelName
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function applySortingWithModelRules($query, string $sortBy, string $sortOrder, string $modelName)
    {
        $query->orderBy($sortBy, $sortOrder);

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
     * Check if a sorting field exists in the database table
     *
     * @param string $table
     * @param string $field
     * @return bool
     */
    public function sortingFieldExists(string $table, string $field): bool
    {
        return Schema::hasColumn($table, $field);
    }

    /**
     * Get sorting parameters as a string
     *
     * @param Request $request
     * @param array $allowedFields
     * @param string $defaultField
     * @param string $defaultOrder
     * @return string
     */
    public function getSortingParametersAsString(
        Request $request,
        array $allowedFields,
        string $defaultField = 'created_at',
        string $defaultOrder = 'asc'
    ): string {
        $params = $this->getSortingParameters($request, $allowedFields, $defaultField, $defaultOrder);
        return $params['sort_by'] . ':' . $params['sort_order'];
    }

    /**
     * Get sorting parameters for view with extra data
     *
     * @param Request $request
     * @param array $allowedFields
     * @param string $defaultField
     * @param string $defaultOrder
     * @return array
     */
    public function getSortingParametersForView(
        Request $request,
        array $allowedFields,
        string $defaultField = 'created_at',
        string $defaultOrder = 'asc'
    ): array {
        $params = $this->getSortingParameters($request, $allowedFields, $defaultField, $defaultOrder);

        $params['sort_icon'] = $params['sort_order'] === 'asc' ? '↑' : '↓';
        $params['sort_label'] = ucfirst($params['sort_by']) . ' (' . strtoupper($params['sort_order']) . ')';
        $params['opposite_order'] = $params['sort_order'] === 'asc' ? 'desc' : 'asc';

        return $params;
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
        $sortOrder = $request->input('sort_order', 'asc');

        if (!empty($fields) && !in_array($sortBy, $fields)) {
            $sortBy = $default;
        }

        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc';
        }

        return [
            'sort_by' => $sortBy,
            'sort_order' => $sortOrder,
        ];
    }
}
