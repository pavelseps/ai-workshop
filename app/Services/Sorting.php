<?php

namespace App\Services;

use App\Contracts\Sortable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Sorting facade for convenient sorting operations
 *
 * Provides a clean API for applying sorting to queries.
 * Handles both query modification and config resolution in one call.
 */
class Sorting
{
    /**
     * Apply sorting to query and return resolved config
     *
     * This is the main method controllers should use.
     * Modifies the query in place and returns the config for views.
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query  Query to sort (modified in place)
     * @param  Request  $request  HTTP request with sort parameters
     * @param  class-string<TModel>  $modelClass  Model class name
     * @return SortConfig Resolved sort configuration for views
     */
    public static function apply(Builder $query, Request $request, string $modelClass): SortConfig
    {
        // Verify model implements Sortable
        if (! is_subclass_of($modelClass, Sortable::class)) {
            // Return default config if model not sortable
            return new SortConfig(
                allowedFields: [],
                defaultField: 'id',
                defaultDirection: 'asc',
            );
        }

        // Get and resolve config
        $config = $modelClass::getSortConfig()->resolveFromRequest($request);

        // Apply primary sort
        /** @phpstan-ignore method.notFound */
        $query->sortBy($config->getSortBy(), $config->getSortDirection());

        // Apply secondary sorts
        foreach ($config->secondarySorts as $field => $direction) {
            /** @phpstan-ignore staticMethod.dynamicCall */
            $query->orderBy($field, $direction);
        }

        return $config;
    }
}
