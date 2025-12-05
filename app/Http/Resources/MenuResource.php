<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'canteen_id' => $this->canteen_id,
            'meal_id' => $this->meal_id,
            'date' => $this->date,
            'canteen' => new CanteenResource($this->whenLoaded('canteen')),
            'meal' => new MealResource($this->whenLoaded('meal')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
