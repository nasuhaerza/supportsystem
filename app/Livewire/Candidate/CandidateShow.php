<?php

namespace App\Livewire\Candidate;

use App\Concerns\HasToastNotifications;
use App\Enums\CandidateStatus;
use App\Enums\DocumentType;
use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\JobVacancy;
use App\Services\CandidateService;
use App\Services\CandidateStatusService;
use App\Services\DocumentService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class CandidateShow extends Component
{
    use HasToastNotifications, WithFileUploads;

    public Candidate $candidate;

    // Document upload
    public $documentFile = null;

    public string $documentType = 'cv';

    public ?int $applicationIdForDoc = null;

    // Apply to vacancy
    public int|string $applyVacancyId = '';

    // Status change
    public bool $showStatusModal = false;

    public int $statusApplicationId = 0;

    public string $newStatus = '';

    public string $statusReason = '';

    // Archive
    public bool $showArchiveModal = false;

    public function mount(Candidate $candidate): void
    {
        Gate::authorize('view', $candidate);

        $this->candidate = $candidate->load([
            'applications.vacancy:id,vacancy_number,title,job_category,quantity',
            'applications.statusHistories.changer:id,name',
            'documents.uploader:id,name',
            'creator:id,name',
        ]);
    }

    // ── Document upload ───────────────────────────────────────────────

    public function uploadDocument(DocumentService $service): void
    {
        Gate::authorize('uploadDocument', $this->candidate);

        $this->validate([
            'documentFile' => ['required', 'file', 'max:5120'], // 5MB (Livewire-level)
            'documentType' => ['required', 'in:'.implode(',', DocumentType::values())],
        ], [], ['documentFile' => 'Dokumen', 'documentType' => 'Jenis Dokumen']);

        $application = $this->applicationIdForDoc
            ? CandidateApplication::where('candidate_id', $this->candidate->id)
                ->where('id', $this->applicationIdForDoc)->firstOrFail()
            : null;

        try {
            $service->upload(
                $this->documentFile,
                $this->candidate,
                DocumentType::from($this->documentType),
                auth()->user(),
                $application
            );

            $this->documentFile = null;
            $this->toast('Dokumen berhasil diunggah.');
            $this->redirectRoute('candidates.show', $this->candidate, navigate: true);
        } catch (\InvalidArgumentException $e) {
            $this->toast($e->getMessage(), 'danger');
        } catch (\Throwable $e) {
            $this->toast($e->getMessage() ?: 'Gagal mengunggah dokumen.', 'danger');
        }
    }

    public function deleteDocument(DocumentService $service, int $documentId): void
    {
        $doc = $this->candidate->documents()->whereKey($documentId)->firstOrFail();
        Gate::authorize('deleteDocument', $doc);

        $service->delete($doc);
        $this->toast('Dokumen dihapus.');
        $this->redirectRoute('candidates.show', $this->candidate, navigate: true);
    }

    // ── Apply to vacancy ───────────────────────────────────────────────

    public function applyToVacancy(CandidateService $service): void
    {
        Gate::authorize('update', $this->candidate);

        $this->validate(['applyVacancyId' => ['required', 'exists:job_vacancies,id']], [], [
            'applyVacancyId' => 'Lowongan',
        ]);

        $vacancy = JobVacancy::findOrFail($this->applyVacancyId);

        try {
            $service->applyToVacancy($this->candidate, $vacancy, auth()->user());
            $this->toast("Kandidat didaftarkan ke lowongan {$vacancy->vacancy_number}.");
            $this->applyVacancyId = '';
            $this->redirectRoute('candidates.show', $this->candidate, navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    // ── Status transition ─────────────────────────────────────────────

    public function openStatusModal(int $applicationId): void
    {
        $application = $this->candidate->applications()->whereKey($applicationId)->firstOrFail();
        Gate::authorize('changeStatus', $application);

        $this->statusApplicationId = $applicationId;
        $this->newStatus = '';
        $this->statusReason = '';
        $this->showStatusModal = true;
    }

    public function changeStatus(CandidateStatusService $service): void
    {
        $application = $this->candidate->applications()
            ->whereKey($this->statusApplicationId)
            ->firstOrFail();
        Gate::authorize('changeStatus', $application);

        $this->validate([
            'newStatus' => ['required', 'in:'.implode(',', CandidateStatus::values())],
            'statusReason' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $service->transition(
                $application,
                CandidateStatus::from($this->newStatus),
                auth()->user(),
                $this->statusReason ?: null
            );

            $this->showStatusModal = false;
            $this->toast('Status lamaran diperbarui.');
            $this->redirectRoute('candidates.show', $this->candidate, navigate: true);
        } catch (InvalidStatusTransitionException $e) {
            $this->showStatusModal = false;
            $this->toast($e->getMessage(), 'danger');
        } catch (\Throwable $e) {
            $this->showStatusModal = false;
            $this->toast($e->getMessage(), 'danger');
        }
    }

    // ── Archive ────────────────────────────────────────────────────────

    public function confirmArchive(): void
    {
        Gate::authorize('archive', $this->candidate);
        $this->showArchiveModal = true;
    }

    public function archive(CandidateService $service): void
    {
        Gate::authorize('archive', $this->candidate);

        $service->archiveCandidate($this->candidate);
        $this->showArchiveModal = false;
        $this->toast('Kandidat diarsipkan.');
        $this->redirectRoute('candidates.index', navigate: true);
    }

    // ── Computed ───────────────────────────────────────────────────────

    #[Computed]
    public function allowedTransitions(): array
    {
        $service = app(CandidateStatusService::class);
        $result = [];
        foreach ($this->candidate->applications as $app) {
            $result[$app->id] = $service->allowedTransitions($app);
        }

        return $result;
    }

    #[Computed]
    public function openVacancies()
    {
        return JobVacancy::where('status', 'published')->orderBy('title')->get(['id', 'vacancy_number', 'title']);
    }

    #[Computed]
    public function documentTypes(): array
    {
        return collect(DocumentType::cases())
            ->map(fn ($t) => ['value' => $t->value, 'label' => $t->label()])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.candidate.candidate-show')
            ->title($this->candidate->full_name);
    }
}
