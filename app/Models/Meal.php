<?php

namespace App\Models;

use App\Contracts\Filterable;
use App\Models\Concerns\HasFilterScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meal extends Model implements Filterable
{
    use HasFilterScopes;

    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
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
            'description' => 'text',
            'price_range' => [
                'type' => 'range',
                'field' => 'price',
                'parameters' => ['price_from', 'price_to'],
            ],
        ];
    }
}
