<?php

namespace App\Contracts;

interface Filterable
{
    /**
     * Get filter configuration for all filterable fields.
     *
     * Returns an array where keys are field names and values are filter configs.
     * Values can be shorthand strings ('text', 'exact') or full array configs:
     * [
     *     'field_name' => 'text', // shorthand
     *     'other_field' => [
     *         'type' => 'range',
     *         'field' => 'price',
     *         'parameters' => ['price_from', 'price_to'],
     *     ]
     * ]
     *
     * @return array<string, string|array<string, mixed>>
     */
    public static function getFilterConfig(): array;
}
