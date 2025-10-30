<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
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

    public function messages(): array
    {
        return [
            'canteen_id.required' => 'Jídelna je povinná.',
            'canteen_id.exists' => 'Vybraná jídelna neexistuje.',
            'meal_id.required' => 'Jídlo je povinné.',
            'meal_id.exists' => 'Vybrané jídlo neexistuje.',
            'date.required' => 'Datum je povinné.',
            'date.date' => 'Datum musí být ve správném formátu.',
        ];
    }
}
