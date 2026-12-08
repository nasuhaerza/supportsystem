<?php

namespace App\Http\Requests\Approval;

use App\Enums\ApprovalDecision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecordApprovalDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['sdm', 'finance', 'pimpinan', 'admin']);
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::enum(ApprovalDecision::class)],
            'notes' => [
                Rule::requiredIf(fn () => $this->decision !== ApprovalDecision::Approved->value),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required' => 'Catatan wajib diisi saat menolak atau meminta revisi.',
        ];
    }
}
