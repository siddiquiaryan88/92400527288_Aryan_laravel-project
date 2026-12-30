<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'verification_status' => ['required', 'in:approved,rejected'],
            'admin_remarks' => ['nullable', 'string', 'max:1000', 'required_if:verification_status,rejected'],
        ];
    }

    public function messages(): array
    {
        return [
            'admin_remarks.required_if' => 'Admin remarks are mandatory when rejecting a document.',
        ];
    }
}
