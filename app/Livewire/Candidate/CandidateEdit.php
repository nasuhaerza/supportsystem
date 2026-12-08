<?php

namespace App\Livewire\Candidate;

use App\Concerns\HasToastNotifications;
use App\Enums\EducationLevel;
use App\Models\Candidate;
use App\Services\CandidateService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CandidateEdit extends Component
{
    use HasToastNotifications;

    public Candidate $candidate;

    public string $fullName = '';

    public string $email = '';

    public ?string $phone = null;

    public ?string $dateOfBirth = null;

    public string $gender = '';

    public ?string $address = null;

    public ?string $lastEducation = null;

    public ?string $educationMajor = null;

    public ?string $educationInstitution = null;

    public ?string $graduationYear = null;

    public ?string $gpa = null;

    public ?int $yearsOfExperience = null;

    public ?string $experienceSummary = null;

    public ?string $skills = null;

    public string $currentEmploymentStatus = '';

    public ?string $notes = null;

    public function mount(Candidate $candidate): void
    {
        Gate::authorize('update', $candidate);

        $this->candidate = $candidate;
        $this->fullName = $candidate->full_name;
        $this->email = $candidate->email;
        $this->phone = $candidate->phone;
        $this->dateOfBirth = $candidate->date_of_birth?->format('Y-m-d');
        $this->gender = $candidate->gender ?? '';
        $this->address = $candidate->address;
        $this->lastEducation = $candidate->last_education?->value;
        $this->educationMajor = $candidate->education_major;
        $this->educationInstitution = $candidate->education_institution;
        $this->graduationYear = $candidate->graduation_year;
        $this->gpa = $candidate->gpa;
        $this->yearsOfExperience = $candidate->years_of_experience;
        $this->experienceSummary = $candidate->experience_summary;
        $this->skills = $candidate->skills;
        $this->currentEmploymentStatus = $candidate->current_employment_status ?? '';
        $this->notes = $candidate->notes;
    }

    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'dateOfBirth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:,male,female'],
            'address' => ['nullable', 'string', 'max:500'],
            'lastEducation' => ['nullable', 'in:sma,d3,s1,s2,s3'],
            'educationMajor' => ['nullable', 'string', 'max:200'],
            'educationInstitution' => ['nullable', 'string', 'max:255'],
            'graduationYear' => ['nullable', 'integer', 'min:1990', 'max:'.now()->year],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'yearsOfExperience' => ['nullable', 'integer', 'min:0', 'max:50'],
            'experienceSummary' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string'],
            'currentEmploymentStatus' => ['nullable', 'in:,employed,unemployed,freelance'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function save(CandidateService $service): void
    {
        Gate::authorize('update', $this->candidate);

        $v = $this->validate();

        try {
            $service->updateCandidate($this->candidate, [
                'full_name' => $v['fullName'],
                'email' => $v['email'],
                'phone' => $v['phone'],
                'date_of_birth' => $v['dateOfBirth'] ?: null,
                'gender' => $v['gender'] ?: null,
                'address' => $v['address'],
                'last_education' => $v['lastEducation'] ?: null,
                'education_major' => $v['educationMajor'],
                'education_institution' => $v['educationInstitution'],
                'graduation_year' => $v['graduationYear'] ?: null,
                'gpa' => $v['gpa'],
                'years_of_experience' => $v['yearsOfExperience'],
                'experience_summary' => $v['experienceSummary'],
                'skills' => $v['skills'],
                'current_employment_status' => $v['currentEmploymentStatus'] ?: null,
                'notes' => $v['notes'],
            ]);

            $this->toast('Data kandidat diperbarui.');
            $this->redirectRoute('candidates.show', $this->candidate, navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    #[Computed]
    public function educationLevels(): array
    {
        return collect(EducationLevel::cases())->map(fn ($l) => ['value' => $l->value, 'label' => $l->label()])->toArray();
    }

    public function render()
    {
        return view('livewire.candidate.candidate-edit')->title('Edit Kandidat');
    }
}
