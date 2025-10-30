<?php

namespace App\Models;

use App\Contracts\Filterable;
use App\Contracts\Sortable;
use App\Models\Concerns\HasFilterScopes;
use App\Models\Concerns\HasSortScopes;
use App\Services\SortConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Canteen extends Model implements Filterable, Sortable
{
    use HasFilterScopes;
    use HasSortScopes;

    protected $fillable = [
        'name',
        'location',
        'description',
    ];

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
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
            'location' => 'text',
            'description' => 'text',
        ];
    }

    /**
     * Get sort configuration for this model.
     */
    public static function getSortConfig(): SortConfig
    {
        return new SortConfig(
            allowedFields: ['name', 'location', 'created_at'],
            defaultField: 'name',
            defaultDirection: 'asc',
            secondarySorts: ['id' => 'asc'],
        );
    }
}
