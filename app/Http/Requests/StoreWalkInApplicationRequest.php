<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWalkInApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'               => ['required', 'string', 'max:255'],
            'last_name'                => ['required', 'string', 'max:255'],
            'email'                    => ['required', 'email'],
            'phone'                    => ['nullable', 'string', 'max:20'],
            'date_of_birth'            => ['nullable', 'date'],
            'nationality'              => ['nullable', 'string', 'max:100'],
            'national_id'              => ['nullable', 'string', 'max:50'],
            'programme_id'             => ['required', 'integer', 'exists:programmes,id'],
            'intake_id'                => ['required', 'integer', 'exists:intakes,id'],
            'bio_data'                 => ['nullable', 'array'],
            'education_background'     => ['nullable', 'array'],
            'work_experience'          => ['nullable', 'array'],
            'preferred_payment_method' => ['nullable', Rule::in(['MOBILE_MONEY', 'BANK', 'PAY_ON_REPORTING'])],
        ];
    }
}
