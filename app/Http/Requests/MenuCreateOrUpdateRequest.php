<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuCreateOrUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'canteen_id' => 'required|exists:canteens,id',
            'meal_id' => 'required|exists:meals,id',
            'date' => 'required|date',
        ];
    }
}


