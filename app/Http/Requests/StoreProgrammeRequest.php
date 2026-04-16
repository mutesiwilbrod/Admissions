<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProgrammeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'programme_name'         => ['required', 'string', 'max:255'],
            'faculty'                => ['required', 'string', 'max:255'],
            'duration_years'         => ['required', 'integer', 'min:1', 'max:10'],
            'study_session'          => ['required', Rule::in(['DAY', 'EVENING', 'WEEKEND'])],
            'campus'                 => ['required', 'string', 'max:255'],
            'programme_level'        => ['required', Rule::in(['CERTIFICATE', 'DIPLOMA', 'DEGREE'])],
            'entry_requirements'     => ['nullable', 'string'],
            'academic_qualification' => ['nullable', 'string', 'max:255'],
            'minimum_grades'         => ['nullable', 'string'],
        ];
    }
}
