<?php

namespace App\Livewire\Dashboard;

use App\Enums\RequestStatus;
use App\Models\ManpowerRequest;
use Livewire\Attributes\Computed;
use Livewire\Component;

class RequesterDashboard extends Component
{
    #[Computed]
    public function stats(): array
    {
        $userId = auth()->id();

        return [
            'total' => ManpowerRequest::where('requested_by', $userId)->count(),
            'draft' => ManpowerRequest::where('requested_by', $userId)
                ->where('status', RequestStatus::Draft)->count(),
            'pending' => ManpowerRequest::where('requested_by', $userId)
                ->whereIn('status', [
                    RequestStatus::Submitted,
                    RequestStatus::UnderSdmReview,
                    RequestStatus::UnderFinanceReview,
                    RequestStatus::UnderPimpinanReview,
                ])->count(),
            'approved' => ManpowerRequest::where('requested_by', $userId)
                ->where('status', RequestStatus::FullyApproved)->count(),
            'rejected' => ManpowerRequest::where('requested_by', $userId)
                ->where('status', RequestStatus::Rejected)->count(),
            'revision' => ManpowerRequest::where('requested_by', $userId)
                ->where('status', RequestStatus::RevisionRequired)->count(),
        ];
    }

    #[Computed]
    public function recentRequests()
    {
        return ManpowerRequest::where('requested_by', auth()->id())
            ->with('division:id,name')
            ->latest()
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.requester-dashboard');
    }
}
