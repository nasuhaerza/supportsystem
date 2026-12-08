<?php

namespace App\Livewire\Dashboard;

use App\Enums\RequestStatus;
use App\Models\ApprovalRecord;
use App\Models\ManpowerRequest;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SdmDashboard extends Component
{
    #[Computed]
    public function stats(): array
    {
        return [
            'pending_sdm' => ManpowerRequest::where('status', RequestStatus::UnderSdmReview)->count(),
            'reviewed' => ApprovalRecord::whereHas('step', fn ($q) => $q->where('step_order', 1))
                ->distinct('manpower_request_id')
                ->count('manpower_request_id'),
            'needs_revision' => ManpowerRequest::where('status', RequestStatus::RevisionRequired)->count(),
            'fully_approved' => ManpowerRequest::where('status', RequestStatus::FullyApproved)->count(),
        ];
    }

    #[Computed]
    public function pendingRequests()
    {
        return ManpowerRequest::where('status', RequestStatus::UnderSdmReview)
            ->with(['division:id,name', 'requester:id,name'])
            ->latest()
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.sdm-dashboard');
    }
}
