<?php

namespace App\Http\Requests;

use App\Models\CourtCase;
use Illuminate\Foundation\Http\FormRequest;

class StoreCaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', CourtCase::class);
    }

    public function rules(): array
    {
        return [
            'case_number'      => ['required', 'string', 'max:100', 'unique:cases,case_number'],
            'case_type'        => ['required', 'string', 'in:civil,criminal,special_proceeding,other'],
            'court_branch'     => ['nullable', 'string', 'max:150'],
            'judge'            => ['nullable', 'string', 'max:150'],
            'plaintiff'        => ['nullable', 'string', 'max:255'],
            'defendant'        => ['nullable', 'string', 'max:255'],
            'filing_date'      => ['nullable', 'date'],
            'hearing_dates'    => ['nullable', 'array'],
            'hearing_dates.*'  => ['nullable', 'date'],
            'case_summary'     => ['nullable', 'string'],
        ];
    }
}
