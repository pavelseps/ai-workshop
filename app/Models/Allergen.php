<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Allergen extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'description',
    ];

    public function meals(): BelongsToMany
    {
        return $this->belongsToMany(Meal::class)->withTimestamps();
    }
}


