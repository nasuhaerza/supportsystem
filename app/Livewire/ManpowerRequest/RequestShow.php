<?php

namespace App\Livewire\ManpowerRequest;

use App\Concerns\HasToastNotifications;
use App\Models\ManpowerRequest;
use App\Services\ManpowerRequestService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class RequestShow extends Component
{
    use HasToastNotifications;

    public ManpowerRequest $manpowerRequest;

    public bool $showCancelModal = false;

    public string $cancelReason = '';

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

    public function submit(ManpowerRequestService $service): void
    {
        Gate::authorize('submit', $this->manpowerRequest);

        try {
            $service->submitRequest($this->manpowerRequest);
            $this->toast('Pengajuan berhasil dikirim ke SDM.');
            $this->redirectRoute('requests.show', ['manpowerRequest' => $this->manpowerRequest->id], navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    public function resubmit(ManpowerRequestService $service): void
    {
        Gate::authorize('resubmit', $this->manpowerRequest);

        try {
            $service->resubmitRequest($this->manpowerRequest);
            $this->toast('Pengajuan berhasil dikirim ulang.');
            $this->redirectRoute('requests.show', ['manpowerRequest' => $this->manpowerRequest->id], navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    public function confirmCancel(): void
    {
        Gate::authorize('cancel', $this->manpowerRequest);
        $this->showCancelModal = true;
    }

    public function cancel(ManpowerRequestService $service): void
    {
        Gate::authorize('cancel', $this->manpowerRequest);

        try {
            $service->cancelRequest($this->manpowerRequest, $this->cancelReason ?: null);
            $this->showCancelModal = false;
            $this->toast('Pengajuan dibatalkan.');
            $this->redirectRoute('requests.show', ['manpowerRequest' => $this->manpowerRequest->id], navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    public function render()
    {
        return view('livewire.manpower-request.request-show')
            ->title("{$this->manpowerRequest->request_number}");
    }
}
