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
        $sortBy = $request->get('sort_by', $this->defaultField);
        $sortDirection = $request->get('sort_direction', $this->defaultDirection);

        // Validate sort field
        if (!in_array($sortBy, $this->allowedFields)) {
            $sortBy = $this->defaultField;
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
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

    /**
     * Get the opposite direction (for toggle links)
     */
    public function getOppositeDirection(): string
    {
        return $this->getSortDirection() === 'asc' ? 'desc' : 'asc';
    }

    /**
     * Get sort icon for display
     */
    public function getIcon(): string
    {
        return $this->getSortDirection() === 'asc' ? '↑' : '↓';
    }

    /**
     * Get formatted label for display
     */
    public function getLabel(): string
    {
        return ucfirst($this->getSortBy()) . ' (' . strtoupper($this->getSortDirection()) . ')';
    }

    /**
     * Get as string representation
     */
    public function toString(): string
    {
        return $this->getSortBy() . ':' . $this->getSortDirection();
    }

    /**
     * Get as array for view
     */
    public function toArray(): array
    {
        return [
            'sort_by' => $this->getSortBy(),
            'sort_direction' => $this->getSortDirection(),
            'sort_icon' => $this->getIcon(),
            'sort_label' => $this->getLabel(),
            'opposite_direction' => $this->getOppositeDirection(),
        ];
    }
}
