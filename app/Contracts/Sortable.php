<?php

namespace App\Contracts;

use App\Services\SortConfig;

/**
 * Interface for models that support sorting functionality
 *
 * Models implementing this interface can be sorted by the Sorting facade.
 * The configuration defines what fields can be sorted and defaults.
 *
 * Example:
 * ```php
 * public static function getSortConfig(): SortConfig
 * {
 *     return new SortConfig(
 *         allowedFields: ['name', 'email', 'created_at'],
 *         defaultField: 'name',
 *         defaultDirection: 'asc',
 *         secondarySorts: ['id' => 'asc'],
 *     );
 * }
 * ```
 */
interface Sortable
{
    /**
     * Get the sorting configuration for this model
     */
    public static function getSortConfig(): SortConfig;
}
