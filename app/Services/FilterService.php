<?php

namespace App\Services;

use App\Contracts\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FilterService
{
    /**
     * Apply filters to a query based on request data and model filter configuration.
     */
    public function apply(Builder $query, Request $request, string $modelClass): Builder
    {
        if (! is_subclass_of($modelClass, Filterable::class)) {
            return $query;
        }

        $filterConfig = $modelClass::getFilterConfig();

        foreach ($filterConfig as $fieldKey => $config) {
            $normalized = $this->normalizeConfig($fieldKey, $config);

            if ($this->shouldApplyFilter($request, $normalized)) {
                $query = $this->applyFilter($query, $request, $normalized);
            }
        }

        return $query;
    }

    /**
     * Normalize filter configuration (shorthand to full config).
     *
     * @param  string|array<string, mixed>  $config
     * @return array<string, mixed>
     */
    protected function normalizeConfig(string $fieldKey, $config): array
    {
        // Already full config
        if (is_array($config) && isset($config['scope'])) {
            return $config;
        }

        // Shorthand string: 'text', 'exact', etc.
        if (is_string($config)) {
            return match ($config) {
                'text' => [
                    'scope' => 'filterByTextField',
                    'parameters' => [$fieldKey, $fieldKey],
                ],
                'exact' => [
                    'scope' => 'filterByExactMatch',
                    'parameters' => [$fieldKey, $fieldKey],
                ],
                default => throw new \InvalidArgumentException("Unknown filter type: {$config}"),
            };
        }

        // Array with 'type' but no 'scope' - build scope from type
        if (is_array($config) && isset($config['type'])) {
            $type = $config['type'];
            $field = $config['field'] ?? $fieldKey;
            $parameters = $config['parameters'] ?? [$fieldKey];

            return match ($type) {
                'text' => [
                    'scope' => 'filterByTextField',
                    'parameters' => [$field, ...$parameters],
                ],
                'exact' => [
                    'scope' => 'filterByExactMatch',
                    'parameters' => [$field, ...$parameters],
                ],
                'range' => [
                    'scope' => 'filterByRange',
                    'parameters' => [$field, ...$parameters],
                ],
                default => throw new \InvalidArgumentException("Unknown filter type: {$type}"),
            };
        }

        throw new \InvalidArgumentException('Invalid filter configuration');
    }

    /**
     * Determine if filter should be applied based on request data.
     *
     * @param  array<string, mixed>  $config
     */
    protected function shouldApplyFilter(Request $request, array $config): bool
    {
        $parameters = $config['parameters'] ?? [];

        foreach ($parameters as $param) {
            if ($request->filled($param)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Apply the filter scope to the query.
     *
     * @param  array<string, mixed>  $config
     */
    protected function applyFilter(Builder $query, Request $request, array $config): Builder
    {
        $scope = $config['scope'] ?? null;
        $parameters = $config['parameters'] ?? [];

        if (! $scope) {
            return $query;
        }

        $values = array_map(fn ($param) => $request->input($param), $parameters);

        return $query->{$scope}(...$values);
    }
}
