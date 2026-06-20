<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCaseExtractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('extraction'));
    }

    public function rules(): array
    {
        return [
            'case_number'      => ['nullable', 'string', 'max:100'],
            'case_type'        => ['nullable', 'string', 'in:civil,criminal,special_proceeding,other'],
            'court_branch'     => ['nullable', 'string', 'max:150'],
            'judge'            => ['nullable', 'string', 'max:150'],
            'plaintiff'        => ['nullable', 'string', 'max:255'],
            'defendant'        => ['nullable', 'string', 'max:255'],
            'filing_date'      => ['nullable', 'date'],
            'hearing_dates'    => ['nullable', 'array'],
            'hearing_dates.*'  => ['date'],
            'case_summary'     => ['nullable', 'string'],
        ];
    }
}
