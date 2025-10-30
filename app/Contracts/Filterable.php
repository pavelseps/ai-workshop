<?php

namespace App\Contracts;

interface Filterable
{
    /**
     * Get filter configuration for all filterable fields.
     *
     * Returns an array where keys are field names and values are filter configs:
     * [
     *     'field_name' => [
     *         'scope' => 'scopeMethodName',
     *         'parameters' => ['param1', 'param2'],
     *     ]
     * ]
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getFilterConfig(): array;
}
