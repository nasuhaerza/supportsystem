<?php

namespace App\Livewire\ManpowerRequest;

use App\Concerns\HasToastNotifications;
use App\Enums\EducationLevel;
use App\Enums\EmploymentType;
use App\Enums\JobCategory;
use App\Enums\RequirementType;
use App\Models\Division;
use App\Models\ManpowerRequest;
use App\Services\ManpowerRequestService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;

class RequestForm extends Component
{
    use HasToastNotifications;

    public ?int $requestId = null;

    // Identity
    public string $title = '';

    public int|string $divisionId = '';

    public string $positionName = '';

    public string $jobCategory = 'staff';

    public string $employmentType = 'full_time';

    public int $quantity = 1;

    // Requirement details
    public ?string $workLocation = null;

    public string $reason = '';

    public ?string $jobDescription = null;

    public ?string $requiredEducationLevel = null;

    public ?int $requiredExperienceYears = null;

    public ?string $requiredSkills = null;

    public ?string $estimatedSalary = null;

    public ?string $estimatedBudget = null;

    public ?string $targetStartDate = null;

    /** @var array<int, array{type: string, description: string, is_mandatory: bool}> */
    public array $requirements = [];

    public function mount(?ManpowerRequest $manpowerRequest = null): void
    {
        // $manpowerRequest resolved via route model binding
        if ($manpowerRequest?->exists) {
            $this->requestId = $manpowerRequest->id;

            Gate::authorize('update', $manpowerRequest);

            $this->title = $manpowerRequest->title;
            $this->divisionId = $manpowerRequest->division_id;
            $this->positionName = $manpowerRequest->position_name;
            $this->jobCategory = $manpowerRequest->job_category->value;
            $this->employmentType = $manpowerRequest->employment_type->value;
            $this->quantity = $manpowerRequest->quantity;
            $this->workLocation = $manpowerRequest->work_location;
            $this->reason = $manpowerRequest->reason;
            $this->jobDescription = $manpowerRequest->job_description;
            $this->requiredEducationLevel = $manpowerRequest->required_education_level?->value;
            $this->requiredExperienceYears = $manpowerRequest->required_experience_years;
            $this->requiredSkills = $manpowerRequest->required_skills;
            $this->estimatedSalary = $manpowerRequest->estimated_salary;
            $this->estimatedBudget = $manpowerRequest->estimated_budget;
            $this->targetStartDate = $manpowerRequest->target_start_date?->format('Y-m-d');

            $this->requirements = $manpowerRequest->requirements
                ->map(fn ($r) => [
                    'type' => $r->requirement_type->value,
                    'description' => $r->description,
                    'is_mandatory' => (bool) $r->is_mandatory,
                ])
                ->values()
                ->toArray();
        } else {
            Gate::authorize('create', ManpowerRequest::class);

            // Default division = user's own division
            if (auth()->user()->division_id) {
                $this->divisionId = auth()->user()->division_id;
            }
        }
    }

    // ── Validation ─────────────────────────────────────────────────────

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'divisionId' => ['required', 'exists:divisions,id'],
            'positionName' => ['required', 'string', 'max:200'],
            'jobCategory' => ['required', 'in:dosen,staff,other'],
            'employmentType' => ['required', 'in:full_time,part_time,contract,internship,other'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'workLocation' => ['nullable', 'string', 'max:255'],
            'reason' => ['required', 'string', 'min:20'],
            'jobDescription' => ['nullable', 'string'],
            'requiredEducationLevel' => ['nullable', 'in:sma,d3,s1,s2,s3'],
            'requiredExperienceYears' => ['nullable', 'integer', 'min:0', 'max:50'],
            'requiredSkills' => ['nullable', 'string'],
            'estimatedSalary' => ['nullable', 'numeric', 'min:0'],
            'estimatedBudget' => ['nullable', 'numeric', 'min:0'],
            'targetStartDate' => ['nullable', 'date', 'after:today'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'title' => 'Judul Pengajuan',
            'divisionId' => 'Divisi',
            'positionName' => 'Nama Posisi',
            'jobCategory' => 'Kategori Pekerjaan',
            'employmentType' => 'Jenis Hubungan Kerja',
            'quantity' => 'Jumlah Tenaga',
            'workLocation' => 'Lokasi Kerja',
            'reason' => 'Alasan Kebutuhan',
            'jobDescription' => 'Deskripsi Pekerjaan',
            'requiredEducationLevel' => 'Tingkat Pendidikan',
            'requiredExperienceYears' => 'Pengalaman Minimal',
            'requiredSkills' => 'Keterampilan Wajib',
            'estimatedSalary' => 'Estimasi Gaji',
            'estimatedBudget' => 'Estimasi Total Anggaran',
            'targetStartDate' => 'Tanggal Mulai',
        ];
    }

    public function updatedEstimatedSalary(): void
    {
        // Auto-compute total budget = salary × quantity when budget empty
        if ($this->estimatedSalary !== '' && $this->estimatedSalary !== null && $this->estimatedBudget === null) {
            $this->estimatedBudget = (string) ((float) $this->estimatedSalary * $this->quantity);
        }
    }

    public function updatedQuantity(): void
    {
        if ($this->estimatedSalary !== '' && $this->estimatedSalary !== null) {
            $this->estimatedBudget = (string) ((float) $this->estimatedSalary * $this->quantity);
        }
    }

    // ── Requirement rows ────────────────────────────────────────────────

    public function addRequirement(): void
    {
        $this->requirements[] = [
            'type' => 'competency',
            'description' => '',
            'is_mandatory' => true,
        ];
    }

    public function removeRequirement(int $index): void
    {
        unset($this->requirements[$index]);
        $this->requirements = array_values($this->requirements);
    }

    // ── Save ────────────────────────────────────────────────────────────

    public function save(ManpowerRequestService $service): void
    {
        $validated = $this->validate();

        $data = [
            'title' => $validated['title'],
            'division_id' => (int) $validated['divisionId'],
            'position_name' => $validated['positionName'],
            'job_category' => $validated['jobCategory'],
            'employment_type' => $validated['employmentType'],
            'quantity' => $validated['quantity'],
            'work_location' => $validated['workLocation'],
            'reason' => $validated['reason'],
            'job_description' => $validated['jobDescription'],
            'required_education_level' => $validated['requiredEducationLevel'],
            'required_experience_years' => $validated['requiredExperienceYears'],
            'required_skills' => $validated['requiredSkills'],
            'estimated_salary' => $validated['estimatedSalary'],
            'estimated_budget' => $validated['estimatedBudget'],
            'target_start_date' => $validated['targetStartDate'],
        ];

        $requirements = $this->validatedRequirements();

        try {
            if ($this->requestId) {
                $request = ManpowerRequest::findOrFail($this->requestId);
                $service->updateRequest($request, auth()->user(), $data, $requirements);
                $this->toast('Pengajuan berhasil diperbarui.');

                $this->redirectRoute('requests.show', ['manpowerRequest' => $request->id], navigate: true);

                return;
            }

            $request = $service->createRequest(auth()->user(), $data, $requirements);
            $this->toast('Pengajuan berhasil dibuat sebagai draft.');

            $this->redirectRoute('requests.show', ['manpowerRequest' => $request->id], navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage() ?: 'Gagal menyimpan pengajuan.', 'danger');
        }
    }

    /**
     * @return array<int, array{type: string, description: string, is_mandatory: bool}>
     */
    private function validatedRequirements(): array
    {
        $out = [];
        foreach ($this->requirements as $req) {
            $description = trim($req['description'] ?? '');
            if ($description === '') {
                continue;
            }

            $type = $req['type'] ?? 'other';
            if (! in_array($type, RequirementType::values(), true)) {
                $type = 'other';
            }

            $out[] = [
                'type' => $type,
                'description' => $description,
                'is_mandatory' => (bool) ($req['is_mandatory'] ?? true),
            ];
        }

        return $out;
    }

    // ── Lookups ─────────────────────────────────────────────────────────

    #[Computed]
    public function divisions()
    {
        return Division::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function jobCategories(): array
    {
        return collect(JobCategory::cases())
            ->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])
            ->toArray();
    }

    #[Computed]
    public function employmentTypes(): array
    {
        return collect(EmploymentType::cases())
            ->map(fn ($t) => ['value' => $t->value, 'label' => $t->label()])
            ->toArray();
    }

    #[Computed]
    public function educationLevels(): array
    {
        return collect(EducationLevel::cases())
            ->map(fn ($l) => ['value' => $l->value, 'label' => $l->label()])
            ->toArray();
    }

    #[Computed]
    public function requirementTypes(): array
    {
        return collect(RequirementType::cases())
            ->map(fn ($t) => ['value' => $t->value, 'label' => $t->label()])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.manpower-request.request-form')
            ->title($this->requestId ? 'Edit Pengajuan' : 'Buat Pengajuan SDM');
    }
}
