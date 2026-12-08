<?php

namespace App\Livewire\Dashboard;

use App\Enums\RequestStatus;
use App\Models\ApprovalRecord;
use App\Models\ManpowerRequest;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PimpinanDashboard extends Component
{
    #[Computed]
    public function stats(): array
    {
        return [
            'pending_pimpinan' => ManpowerRequest::where('status', RequestStatus::UnderPimpinanReview)->count(),
            'decided' => ApprovalRecord::whereHas('decider', fn ($q) => $q->where('id', auth()->id()))->count(),
            'fully_approved' => ManpowerRequest::where('status', RequestStatus::FullyApproved)->count(),
        ];
    }

    #[Computed]
    public function pendingRequests()
    {
        return ManpowerRequest::where('status', RequestStatus::UnderPimpinanReview)
            ->with(['division:id,name', 'requester:id,name'])
            ->latest()
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.pimpinan-dashboard');
    }
}
