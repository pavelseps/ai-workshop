<?php

namespace App\Services;

use App\Contracts\Sortable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Service for applying sorting to Eloquent queries
 *
 * This service provides a configuration-driven approach to sorting models.
 * Models must implement the Sortable interface to define their sort configuration.
 */
class SortService
{
    /**
     * Create and resolve SortConfig from request and model
     */
    public function createConfig(Request $request, string $modelClass): ?SortConfig
    {
        // Verify model implements Sortable interface
        if (!is_subclass_of($modelClass, Sortable::class)) {
            return null;
        }

        // Get model config and resolve with request
        return $modelClass::getSortConfig()->resolveFromRequest($request);
    }

    /**
     * Apply sorting to a query using resolved SortConfig
     */
    public function apply(Builder $query, SortConfig $config): Builder
    {
        // Apply primary sort
        $query->sortBy($config->getSortBy(), $config->getSortDirection());

        // Apply secondary sorts
        foreach ($config->secondarySorts as $field => $direction) {
            $query->orderBy($field, $direction);
        }

        return $query;
    }

    /**
     * Convenience method: create config and apply in one call
     */
    public function applyFromRequest(Builder $query, Request $request, string $modelClass): Builder
    {
        $config = $this->createConfig($request, $modelClass);

        if (!$config) {
            return $query;
        }

        return $this->apply($query, $config);
    }
}
