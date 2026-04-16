<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgrammeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'programme_name'         => ['sometimes', 'string', 'max:255'],
            'faculty'                => ['sometimes', 'string', 'max:255'],
            'duration_years'         => ['sometimes', 'integer', 'min:1', 'max:10'],
            'study_session'          => ['sometimes', Rule::in(['DAY', 'EVENING', 'WEEKEND'])],
            'campus'                 => ['sometimes', 'string', 'max:255'],
            'programme_level'        => ['sometimes', Rule::in(['CERTIFICATE', 'DIPLOMA', 'DEGREE'])],
            'entry_requirements'     => ['nullable', 'string'],
            'academic_qualification' => ['nullable', 'string', 'max:255'],
            'minimum_grades'         => ['nullable', 'string'],
        ];
    }
}
