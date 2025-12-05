<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MealCreateOrUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'allergens' => 'sometimes|array',
            'allergens.*' => 'integer|exists:allergens,id',
        ];
    }
}


