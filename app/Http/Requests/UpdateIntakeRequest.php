<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIntakeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                => ['sometimes', 'string', 'max:255'],
            'semester_start_date' => ['sometimes', 'date'],
            'programme_ids'       => ['nullable', 'array'],
            'programme_ids.*'     => ['integer', 'exists:programmes,id'],
        ];
    }
}
