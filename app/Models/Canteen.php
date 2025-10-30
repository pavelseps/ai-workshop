<?php

namespace App\Models;

use App\Contracts\Filterable;
use App\Models\Concerns\HasFilterScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Canteen extends Model implements Filterable
{
    use HasFilterScopes;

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
}
