<?php

namespace App\Http\Requests\ManpowerRequest;

use Illuminate\Foundation\Http\FormRequest;

class StoreManpowerRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'requester']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'division_id' => ['required', 'exists:divisions,id'],
            'position_name' => ['required', 'string', 'max:200'],
            'job_category' => ['required', 'in:dosen,staff,other'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,internship,other'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'work_location' => ['nullable', 'string', 'max:255'],
            'reason' => ['required', 'string', 'min:20'],
            'job_description' => ['nullable', 'string'],
            'required_education_level' => ['nullable', 'in:sma,d3,s1,s2,s3'],
            'required_experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'required_skills' => ['nullable', 'string'],
            'estimated_salary' => ['nullable', 'numeric', 'min:0'],
            'estimated_budget' => ['nullable', 'numeric', 'min:0'],
            'target_start_date' => ['nullable', 'date', 'after:today'],

            'requirements' => ['nullable', 'array'],
            'requirements.*.type' => ['required_with:requirements.*.description', 'in:education,experience,competency,certification,other'],
            'requirements.*.description' => ['required_with:requirements.*.type', 'string', 'max:1000'],
            'requirements.*.is_mandatory' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.min' => 'Alasan kebutuhan harus minimal 20 karakter.',
            'target_start_date.after' => 'Tanggal mulai harus setelah hari ini.',
        ];
    }
}
