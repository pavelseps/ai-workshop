<?php

namespace App\Models;

use App\Contracts\Filterable;
use App\Contracts\Sortable;
use App\Models\Concerns\HasFilterScopes;
use App\Models\Concerns\HasSortScopes;
use App\Services\SortConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @use HasFilterScopes<Meal>
 * @use HasSortScopes<Meal>
 */
class Meal extends Model implements Filterable, Sortable
{
    /** @phpstan-ignore missingType.generics */
    use HasFilterScopes;

    /** @phpstan-ignore missingType.generics */
    use HasSortScopes;

    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * @return HasMany<Menu, $this>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * @return BelongsToMany<Allergen, $this>
     */
    public function allergens(): BelongsToMany
    {
        return $this->belongsToMany(Allergen::class);
    }

    /**
     * @return BelongsToMany<Ingredient, $this>
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class);
    }

    /**
     * Get filter configuration for all filterable fields.
     *
     * @return array<string, string|array<string, mixed>>
     */
    public static function getFilterConfig(): array
    {
        return [
            'name' => 'text',
            'description' => 'text',
            'price_range' => [
                'type' => 'range',
                'field' => 'price',
                'parameters' => ['price_from', 'price_to'],
            ],
        ];
    }

    /**
     * Get sort configuration for this model.
     */
    public static function getSortConfig(): SortConfig
    {
        return new SortConfig(
            allowedFields: ['name', 'price', 'created_at'],
            defaultField: 'name',
            defaultDirection: 'asc',
            secondarySorts: ['created_at' => 'desc'],
        );
    }
}
