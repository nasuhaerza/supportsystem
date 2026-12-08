<?php

namespace App\Http\Requests\ManpowerRequest;

use App\Enums\EmploymentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreManpowerRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'requester']);
    }

    public function rules(): array
    {
        return [
            'division_id' => ['required', 'exists:divisions,id'],
            'position_name' => ['required', 'string', 'max:200'],
            'employment_type' => ['required', Rule::enum(EmploymentType::class)],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'reason' => ['required', 'string', 'min:20'],
            'estimated_budget' => ['nullable', 'numeric', 'min:0'],
            'target_start_date' => ['nullable', 'date', 'after:today'],

            'requirements' => ['nullable', 'array'],
            'requirements.*.type' => ['required', 'string', Rule::in([
                'education', 'experience', 'competency', 'certification', 'other',
            ])],
            'requirements.*.description' => ['required', 'string', 'max:1000'],
            'requirements.*.is_mandatory' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.min' => 'Alasan kebutuhan harus minimal 20 karakter.',
        ];
    }
}
