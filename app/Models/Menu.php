<?php

namespace App\Models;

use App\Contracts\Filterable;
use App\Contracts\Sortable;
use App\Models\Concerns\HasFilterScopes;
use App\Models\Concerns\HasSortScopes;
use App\Services\SortConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @use HasFilterScopes<Menu>
 * @use HasSortScopes<Menu>
 */
class Menu extends Model implements Filterable, Sortable
{
    /** @phpstan-ignore missingType.generics */
    use HasFilterScopes;

    /** @phpstan-ignore missingType.generics */
    use HasSortScopes;

    protected $fillable = [
        'canteen_id',
        'meal_id',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * @return BelongsTo<Canteen, $this>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    /**
     * @return BelongsTo<Meal, $this>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function meal(): BelongsTo
    {
        return $this->belongsTo(Meal::class);
    }

    /**
     * Get filter configuration for all filterable fields.
     *
     * @return array<string, string|array<string, mixed>>
     */
    public static function getFilterConfig(): array
    {
        return [
            'canteen_id' => 'exact',
            'meal_id' => 'exact',
            'date_range' => [
                'type' => 'range',
                'field' => 'date',
                'parameters' => ['date_from', 'date_to'],
            ],
        ];
    }

    /**
     * Get sort configuration for this model.
     */
    public static function getSortConfig(): SortConfig
    {
        return new SortConfig(
            allowedFields: ['date', 'created_at'],
            defaultField: 'date',
            defaultDirection: 'desc',
            secondarySorts: ['canteen_id' => 'asc'],
        );
    }
}
