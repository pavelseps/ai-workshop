<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
    ];

    /**
     * @return BelongsToMany<Meal, $this>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function meals(): BelongsToMany
    {
        return $this->belongsToMany(Meal::class);
    }
}
