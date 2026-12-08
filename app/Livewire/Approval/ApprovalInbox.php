<?php

namespace App\Livewire\Approval;

use App\Concerns\HasToastNotifications;
use App\Enums\RequestStatus;
use App\Models\ApprovalRecord;
use App\Models\ManpowerRequest;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ApprovalInbox extends Component
{
    use HasToastNotifications, WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function pendingRequests()
    {
        $user = auth()->user();

        // Which stage is this user responsible for?
        $step = match (true) {
            $user->hasRole('sdm') => 1,
            $user->hasRole('finance') => 2,
            $user->hasRole('pimpinan') => 3,
            default => null,
        };

        if ($step === null) {
            return collect();
        }

        return ManpowerRequest::query()
            ->with(['division:id,name,code', 'requester:id,name'])
            ->where('status', RequestStatus::pendingForStep($step)->value)
            ->when($this->search, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('request_number', 'like', "%{$this->search}%")
                        ->orWhere('position_name', 'like', "%{$this->search}%")
                        ->orWhere('title', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function decidedCount(): int
    {
        $user = auth()->user();

        return ApprovalRecord::where('decided_by', $user->id)->count();
    }

    public function render()
    {
        abort_unless(
            auth()->user()->hasAnyRole(['admin', 'sdm', 'finance', 'pimpinan']),
            403
        );

        return view('livewire.approval.approval-inbox')
            ->title('Approval Inbox');
    }
}
