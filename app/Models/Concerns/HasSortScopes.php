<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait providing reusable sorting scopes for Eloquent models
 *
 * This trait provides generic query scope methods for sorting operations.
 * Models using this trait can leverage these scopes for consistent sorting behavior.
 *
 * @template TModel of \Illuminate\Database\Eloquent\Model
 */
trait HasSortScopes
{
    /**
     * Scope to sort by a field in a specific direction
     *
     * @param  Builder<TModel>  $query  The query builder instance
     * @param  string  $field  The field to sort by
     * @param  string  $direction  The sort direction ('asc' or 'desc')
     * @return Builder<TModel>
     */
    public function scopeSortBy(Builder $query, string $field, string $direction = 'asc'): Builder
    {
        return $query->orderBy($field, $direction);
    }
}
