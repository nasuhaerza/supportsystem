<?php

namespace App\Livewire\Candidate;

use App\Concerns\HasToastNotifications;
use App\Enums\EducationLevel;
use App\Models\Candidate;
use App\Models\JobVacancy;
use App\Services\CandidateService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CandidateCreate extends Component
{
    use HasToastNotifications;

    // Personal
    public string $fullName = '';

    public string $email = '';

    public ?string $phone = null;

    public ?string $dateOfBirth = null;

    public string $gender = '';

    public ?string $address = null;

    // Education
    public ?string $lastEducation = null;

    public ?string $educationMajor = null;

    public ?string $educationInstitution = null;

    public ?string $graduationYear = null;

    public ?string $gpa = null;

    // Experience
    public ?int $yearsOfExperience = null;

    public ?string $experienceSummary = null;

    public ?string $skills = null;

    public string $currentEmploymentStatus = '';

    // Application
    public int|string $vacancyId = '';

    public ?string $notes = null;

    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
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
            'vacancyId' => ['nullable', 'exists:job_vacancies,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function save(CandidateService $service): void
    {
        Gate::authorize('create', Candidate::class);

        $v = $this->validate();

        try {
            $candidate = $service->createCandidate(auth()->user(), [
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

            // Optionally apply to a vacancy
            if (! empty($v['vacancyId'])) {
                $vacancy = JobVacancy::findOrFail($v['vacancyId']);
                $service->applyToVacancy($candidate, $vacancy, auth()->user());
            }

            $this->toast('Kandidat berhasil ditambahkan.');
            $this->redirectRoute('candidates.show', $candidate, navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    #[Computed]
    public function openVacancies()
    {
        return JobVacancy::where('status', 'published')->orderBy('title')->get(['id', 'vacancy_number', 'title']);
    }

    #[Computed]
    public function educationLevels(): array
    {
        return collect(EducationLevel::cases())->map(fn ($l) => ['value' => $l->value, 'label' => $l->label()])->toArray();
    }

    public function render()
    {
        return view('livewire.candidate.candidate-create')->title('Tambah Kandidat');
    }
}
