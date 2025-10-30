<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMealRequest extends FormRequest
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
            'allergens' => 'nullable|array',
            'allergens.*' => 'exists:allergens,id',
            'ingredients' => 'nullable|array',
            'ingredients.*.id' => 'nullable|exists:meal_ingredients,id',
            'ingredients.*.name' => 'required|string|max:255',
            'ingredients.*.quantity' => 'required|numeric|min:0',
            'ingredients.*.unit' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Název jídla je povinný.',
            'name.max' => 'Název jídla může mít maximálně :max znaků.',
            'price.numeric' => 'Cena musí být číslo.',
            'price.min' => 'Cena nemůže být záporná.',
        ];
    }
}
