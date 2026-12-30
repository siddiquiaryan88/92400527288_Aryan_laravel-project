<?php

namespace App\Http\Requests;

use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isActive();
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'document_type' => ['required', 'string', 'in:' . implode(',', Document::DOCUMENT_TYPES)],
            'document_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_file.required' => 'Please select a document file to upload.',
            'document_file.mimes' => 'Only PDF, JPG, JPEG, and PNG files are allowed.',
            'document_file.max' => 'The document file size must not exceed 5 MB.',
            'document_type.in' => 'Please select a valid document type.',
        ];
    }
}
