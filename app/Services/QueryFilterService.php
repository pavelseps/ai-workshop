<?php

namespace App\Services;

use App\DTO\FilterDefinition;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class QueryFilterService
{
    /**
     * Aplikuje definované filtry na Eloquent dotaz.
     *
     * Definice filtrů:
     *  - ['type' => 'like', 'param' => 'name', 'field' => 'name']
     *  - ['type' => 'equals', 'param' => 'canteen_id', 'field' => 'canteen_id']
     *  - ['type' => 'range', 'param_from' => 'price_from', 'param_to' => 'price_to', 'field' => 'price']
     *  - ['type' => 'date_range', 'param_from' => 'date_from', 'param_to' => 'date_to', 'field' => 'date']
     */
    public function applyFilters(Builder $query, Request $request, array $definitions): Builder
    {
        foreach ($definitions as $definition) {
            // podpora i pro starý formát pole, ale preferujeme DTO
            $def = $definition instanceof FilterDefinition
                ? $definition
                : $this->fromArray($definition);

            match ($def->type) {
                'like' => $this->applyLike($query, $request, $def),
                'equals' => $this->applyEquals($query, $request, $def),
                'range' => $this->applyRange($query, $request, $def),
                'date_range' => $this->applyDateRange($query, $request, $def),
                'global_like' => $this->applyGlobalLike($query, $request, $def),
                default => null,
            };
        }

        return $query;
    }

    private function fromArray(array $definition): FilterDefinition
    {
        $type = $definition['type'] ?? '';
        $field = $definition['field'] ?? ($definition['param'] ?? null);
        $param = $definition['param'] ?? null;
        $paramFrom = $definition['param_from'] ?? null;
        $paramTo = $definition['param_to'] ?? null;
        return new FilterDefinition($type, $field, $param, $paramFrom, $paramTo);
    }

    private function applyLike(Builder $query, Request $request, FilterDefinition $def): void
    {
        if ($def->param && $request->filled($def->param) && $def->field) {
            $value = $request->input($def->param);
            $query->where($def->field, 'like', '%' . $value . '%');
        }
    }

    private function applyEquals(Builder $query, Request $request, FilterDefinition $def): void
    {
        if ($def->param && $request->filled($def->param) && $def->field) {
            $query->where($def->field, $request->input($def->param));
        }
    }

    private function applyRange(Builder $query, Request $request, FilterDefinition $def): void
    {
        if ($def->field) {
            if ($def->paramFrom && $request->filled($def->paramFrom)) {
                $query->where($def->field, '>=', $request->input($def->paramFrom));
            }
            if ($def->paramTo && $request->filled($def->paramTo)) {
                $query->where($def->field, '<=', $request->input($def->paramTo));
            }
        }
    }

    private function applyDateRange(Builder $query, Request $request, FilterDefinition $def): void
    {
        if ($def->field) {
            if ($def->paramFrom && $request->filled($def->paramFrom)) {
                $query->whereDate($def->field, '>=', $request->input($def->paramFrom));
            }
            if ($def->paramTo && $request->filled($def->paramTo)) {
                $query->whereDate($def->field, '<=', $request->input($def->paramTo));
            }
        }
    }

    private function applyGlobalLike(Builder $query, Request $request, FilterDefinition $def): void
    {
        if (!$def->param || !$request->filled($def->param) || empty($def->fields)) {
            return;
        }

        $value = $request->input($def->param);
        $query->where(function (Builder $sub) use ($def, $value) {
            foreach ($def->fields as $field) {
                if (str_contains($field, '.')) {
                    [$relation, $column] = explode('.', $field, 2);
                    $sub->orWhereHas($relation, function (Builder $relQ) use ($column, $value) {
                        $relQ->where($column, 'like', '%' . $value . '%');
                    });
                } else {
                    $sub->orWhere($field, 'like', '%' . $value . '%');
                }
            }
        });
    }
}


