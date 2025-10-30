<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AllergenCreateOrUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => 'required|string|max:50',
            'description' => 'nullable|string',
        ];
    }
}


