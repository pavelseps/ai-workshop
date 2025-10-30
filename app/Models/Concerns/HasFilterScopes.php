<?php

namespace App\Models\Concerns;

trait HasFilterScopes
{
    /**
     * Generic scope to filter by text field using LIKE search.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilterByTextField($query, string $field, ?string $value)
    {
        return $value ? $query->where($field, 'like', '%'.$value.'%') : $query;
    }

    /**
     * Generic scope to filter by exact match.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $value
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilterByExactMatch($query, string $field, $value)
    {
        return $value !== null ? $query->where($field, $value) : $query;
    }

    /**
     * Generic scope to filter by numeric or date range.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $from
     * @param  mixed  $to
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilterByRange($query, string $field, $from, $to)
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
