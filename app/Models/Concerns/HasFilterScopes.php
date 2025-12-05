<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait providing reusable filter scopes for Eloquent models
 *
 * @template TModel of \Illuminate\Database\Eloquent\Model
 */
trait HasFilterScopes
{
    /**
     * Generic scope to filter by text field using LIKE search.
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function scopeFilterByTextField(Builder $query, string $field, ?string $value): Builder
    {
        return $value !== null && $value !== '' ? $query->where($field, 'like', '%'.$value.'%') : $query;
    }

    /**
     * Generic scope to filter by exact match.
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function scopeFilterByExactMatch(Builder $query, string $field, mixed $value): Builder
    {
        return $value !== null ? $query->where($field, $value) : $query;
    }

    /**
     * Generic scope to filter by numeric or date range.
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function scopeFilterByRange(Builder $query, string $field, mixed $from, mixed $to): Builder
    {
        if ($from !== null) {
            $query->where($field, '>=', $from);
        }

        if ($to !== null) {
            $query->where($field, '<=', $to);
        }

        return $query;
    }
}
