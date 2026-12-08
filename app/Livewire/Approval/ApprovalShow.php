<?php

namespace App\Livewire\Approval;

use App\Concerns\HasToastNotifications;
use App\Enums\ApprovalDecision;
use App\Exceptions\InvalidWorkflowStateException;
use App\Exceptions\UnauthorizedApprovalException;
use App\Models\ManpowerRequest;
use App\Services\ApprovalWorkflowService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ApprovalShow extends Component
{
    use HasToastNotifications;

    public ManpowerRequest $manpowerRequest;

    public bool $showDecisionModal = false;

    public string $decision = 'approved';

    public string $notes = '';

    public function mount(ManpowerRequest $manpowerRequest): void
    {
        Gate::authorize('view', $manpowerRequest);

        $this->manpowerRequest = $manpowerRequest->load([
            'division',
            'requester:id,name,email',
            'requirements',
            'approvalRecords.step.role',
            'approvalRecords.decider:id,name',
        ]);
    }

    public function openDecision(string $decision): void
    {
        Gate::authorize('decide', $this->manpowerRequest);

        $this->decision = $decision;
        $this->notes = '';
        $this->showDecisionModal = true;
    }

    public function submitDecision(ApprovalWorkflowService $service): void
    {
        Gate::authorize('decide', $this->manpowerRequest);

        $this->validate([
            'notes' => $this->decision === 'approved'
                ? ['nullable', 'string', 'max:1000']
                : ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'notes.required' => 'Catatan wajib diisi untuk penolakan atau permintaan revisi.',
            'notes.min' => 'Catatan minimal 5 karakter.',
        ]);

        try {
            $decision = ApprovalDecision::from($this->decision);

            match ($decision) {
                ApprovalDecision::Approved => $service->approve($this->manpowerRequest, auth()->user(), $this->notes ?: null),
                ApprovalDecision::Rejected => $service->reject($this->manpowerRequest, auth()->user(), $this->notes),
                ApprovalDecision::RevisionRequired => $service->requestRevision($this->manpowerRequest, auth()->user(), $this->notes),
            };

            $this->showDecisionModal = false;
            $this->toast('Keputusan berhasil disimpan.');

            $this->redirectRoute('approvals.show', ['manpowerRequest' => $this->manpowerRequest->id], navigate: true);
        } catch (UnauthorizedApprovalException $e) {
            $this->showDecisionModal = false;
            $this->toast($e->getMessage(), 'danger');
        } catch (InvalidWorkflowStateException $e) {
            $this->showDecisionModal = false;
            $this->toast($e->getMessage(), 'danger');
        } catch (\Throwable $e) {
            $this->toast($e->getMessage() ?: 'Gagal menyimpan keputusan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.approval.approval-show')
            ->title("Approval {$this->manpowerRequest->request_number}");
    }
}
