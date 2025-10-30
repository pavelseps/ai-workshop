<?php

namespace App\Models;

use App\Contracts\Filterable;
use App\Models\Concerns\HasFilterScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model implements Filterable
{
    use HasFilterScopes;

    protected $fillable = [
        'canteen_id',
        'meal_id',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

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
}
