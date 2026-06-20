<?php

namespace App\Http\Requests;

use App\Models\CaseDocument;
use Illuminate\Foundation\Http\FormRequest;

class StoreCaseDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', CaseDocument::class);
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:pdf', 'max:25600'], // 25MB, in KB
        ];
    }
}
