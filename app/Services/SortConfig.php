<?php

namespace App\Services;

use Illuminate\Http\Request;

/**
 * Sort configuration DTO
 *
 * Encapsulates both model sorting rules and resolved sort parameters.
 */
class SortConfig
{
    /**
     * @param  array<int, string>  $allowedFields
     * @param  array<string, string>  $secondarySorts
     */
    public function __construct(
        public readonly array $allowedFields,
        public readonly string $defaultField,
        public readonly string $defaultDirection = 'asc',
        public readonly array $secondarySorts = [],
        public readonly ?string $sortBy = null,
        public readonly ?string $sortDirection = null,
    ) {
    }

    /**
     * Resolve sort parameters from request
     *
     * Creates a new config with sortBy and sortDirection set from request.
     */
    public function resolveFromRequest(Request $request): self
    {
        $sortByInput = $request->get('sort_by', $this->defaultField);
        $sortDirectionInput = $request->get('sort_direction', $this->defaultDirection);

        // Ensure we have strings
        $sortBy = is_string($sortByInput) ? $sortByInput : $this->defaultField;
        $sortDirection = is_string($sortDirectionInput) ? $sortDirectionInput : $this->defaultDirection;

        // Validate sort field
        if (!in_array($sortBy, $this->allowedFields, true)) {
            $sortBy = $this->defaultField;
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = $this->defaultDirection;
        }

        return new self(
            allowedFields: $this->allowedFields,
            defaultField: $this->defaultField,
            defaultDirection: $this->defaultDirection,
            secondarySorts: $this->secondarySorts,
            sortBy: $sortBy,
            sortDirection: $sortDirection,
        );
    }

    /**
     * Get the active sort field (resolved or default)
     */
    public function getSortBy(): string
    {
        return $this->sortBy ?? $this->defaultField;
    }

    /**
     * Get the active sort direction (resolved or default)
     */
    public function getSortDirection(): string
    {
        return $this->sortDirection ?? $this->defaultDirection;
    }
}
