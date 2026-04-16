<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'programme_id'             => ['required', 'integer', 'exists:programmes,id'],
            'intake_id'                => ['required', 'integer', 'exists:intakes,id'],
            'bio_data'                 => ['nullable', 'array'],
            'education_background'     => ['nullable', 'array'],
            'work_experience'          => ['nullable', 'array'],
            'preferred_payment_method' => ['nullable', Rule::in(['MOBILE_MONEY', 'BANK', 'PAY_ON_REPORTING'])],
        ];
    }
}
