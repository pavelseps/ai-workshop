<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait providing reusable sorting scopes for Eloquent models
 *
 * This trait provides generic query scope methods for sorting operations.
 * Models using this trait can leverage these scopes for consistent sorting behavior.
 */
trait HasSortScopes
{
    /**
     * Scope to sort by a field in a specific direction
     *
     * @param  Builder  $query  The query builder instance
     * @param  string  $field  The field to sort by
     * @param  string  $direction  The sort direction ('asc' or 'desc')
     * @return Builder
     */
    public function scopeSortBy(Builder $query, string $field, string $direction = 'asc'): Builder
    {
        return $query->orderBy($field, $direction);
    }

    /**
     * Scope to apply multiple sorts at once
     *
     * @param  Builder  $query  The query builder instance
     * @param  array<string, string>  $sorts  Array of field => direction pairs
     * @return Builder
     */
    public function scopeSortByMultiple(Builder $query, array $sorts): Builder
    {
        foreach ($sorts as $field => $direction) {
            $query->orderBy($field, $direction);
        }

        return $query;
    }
}
