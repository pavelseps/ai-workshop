<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     * @phpstan-ignore shipmonk.deadMethod
     */
    public function rules(): array
    {
        return [
            'canteen_id' => 'required|exists:canteens,id',
            'meal_id' => 'required|exists:meals,id',
            'date' => 'required|date',
        ];
    }
}
