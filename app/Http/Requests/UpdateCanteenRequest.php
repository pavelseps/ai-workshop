<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCanteenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Název jídelny je povinný.',
            'name.max' => 'Název jídelny může mít maximálně :max znaků.',
            'location.max' => 'Umístění může mít maximálně :max znaků.',
        ];
    }
}
