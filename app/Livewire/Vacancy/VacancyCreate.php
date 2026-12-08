<?php

namespace App\Livewire\Vacancy;

use App\Concerns\HasToastNotifications;
use App\Enums\EducationLevel;
use App\Enums\EmploymentType;
use App\Enums\JobCategory;
use App\Models\Division;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Services\RecruitmentService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;

class VacancyCreate extends Component
{
    use HasToastNotifications;

    // Source request
    public int $manpowerRequestId = 0;

    // Form fields
    public string $title = '';

    public string $positionName = '';

    public string $jobCategory = 'staff';

    public string $employmentType = 'full_time';

    public int $quantity = 1;

    public int|string $divisionId = '';

    public ?string $workLocation = null;

    public ?string $description = null;

    public ?string $requirementsSummary = null;

    public ?string $requiredEducationLevel = null;

    public ?int $requiredExperienceYears = null;

    public ?string $requiredSkills = null;

    public ?string $notes = null;

    public ?string $openDate = null;

    public ?string $closeDate = null;

    public function mount(ManpowerRequest $manpowerRequest): void
    {
        Gate::authorize('create', [JobVacancy::class, $manpowerRequest]);

        $this->manpowerRequestId = $manpowerRequest->id;

        // Pre-fill from approved request
        $this->title = $manpowerRequest->title;
        $this->positionName = $manpowerRequest->position_name ?? '';
        $this->jobCategory = $manpowerRequest->job_category?->value ?? 'staff';
        $this->employmentType = $manpowerRequest->employment_type?->value ?? 'full_time';
        $this->quantity = $manpowerRequest->quantity;
        $this->divisionId = $manpowerRequest->division_id ?? '';
        $this->workLocation = $manpowerRequest->work_location;
        $this->requiredEducationLevel = $manpowerRequest->required_education_level?->value;
        $this->requiredExperienceYears = $manpowerRequest->required_experience_years;
        $this->requiredSkills = $manpowerRequest->required_skills;
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'positionName' => ['required', 'string', 'max:200'],
            'jobCategory' => ['required', 'in:dosen,staff,other'],
            'employmentType' => ['required', 'in:full_time,part_time,contract,internship,other'],
            'quantity' => ['required', 'integer', 'min:1', 'max:200'],
            'divisionId' => ['required', 'exists:divisions,id'],
            'workLocation' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'requirementsSummary' => ['nullable', 'string'],
            'requiredEducationLevel' => ['nullable', 'in:sma,d3,s1,s2,s3'],
            'requiredExperienceYears' => ['nullable', 'integer', 'min:0', 'max:50'],
            'requiredSkills' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'openDate' => ['nullable', 'date'],
            'closeDate' => ['nullable', 'date', 'after_or_equal:openDate'],
        ];
    }

    public function save(RecruitmentService $service): void
    {
        $v = $this->validate();

        $request = ManpowerRequest::findOrFail($this->manpowerRequestId);
        Gate::authorize('create', [JobVacancy::class, $request]);

        try {
            $vacancy = $service->createVacancy($request, auth()->user(), [
                'title' => $v['title'],
                'position_name' => $v['positionName'],
                'job_category' => $v['jobCategory'],
                'employment_type' => $v['employmentType'],
                'quantity' => $v['quantity'],
                'division_id' => (int) $v['divisionId'],
                'work_location' => $v['workLocation'],
                'description' => $v['description'],
                'requirements_summary' => $v['requirementsSummary'],
                'required_education_level' => $v['requiredEducationLevel'],
                'required_experience_years' => $v['requiredExperienceYears'],
                'required_skills' => $v['requiredSkills'],
                'notes' => $v['notes'],
                'open_date' => $v['openDate'],
                'close_date' => $v['closeDate'],
            ]);

            $this->toast('Lowongan berhasil dibuat.');
            $this->redirectRoute('vacancies.show', $vacancy, navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    #[Computed]
    public function manpowerRequest(): ManpowerRequest
    {
        return ManpowerRequest::with('division:id,name')->findOrFail($this->manpowerRequestId);
    }

    #[Computed]
    public function divisions()
    {
        return Division::where('is_active', true)->orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function jobCategories(): array
    {
        return collect(JobCategory::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->toArray();
    }

    #[Computed]
    public function employmentTypes(): array
    {
        return collect(EmploymentType::cases())->map(fn ($t) => ['value' => $t->value, 'label' => $t->label()])->toArray();
    }

    #[Computed]
    public function educationLevels(): array
    {
        return collect(EducationLevel::cases())->map(fn ($l) => ['value' => $l->value, 'label' => $l->label()])->toArray();
    }

    public function render()
    {
        return view('livewire.vacancy.vacancy-create')->title('Buat Lowongan');
    }
}
