<?php

namespace App\Livewire\Dashboard;

use App\Enums\CandidateStatus;
use App\Enums\RequestStatus;
use App\Enums\VacancyStatus;
use App\Models\ApprovalRecord;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\JobVacancy;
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
            'total_vacancies' => JobVacancy::count(),
            'active_vacancies' => JobVacancy::where('status', VacancyStatus::Published)->count(),
            'closed_vacancies' => JobVacancy::where('status', VacancyStatus::Closed)->count(),
            'total_candidates' => Candidate::count(),
            'doc_review' => CandidateApplication::where('status', CandidateStatus::DocumentReview)->count(),
            'incomplete_docs' => CandidateApplication::where('status', CandidateStatus::IncompleteDocuments)->count(),
            'admin_eligible' => CandidateApplication::where('status', CandidateStatus::AdministrativeEligible)->count(),
            'interview' => CandidateApplication::where('status', CandidateStatus::Interview)->count(),
            'accepted' => CandidateApplication::where('status', CandidateStatus::Accepted)->count(),
            'rejected' => CandidateApplication::where('status', CandidateStatus::Rejected)->count(),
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

    #[Computed]
    public function recentVacancies()
    {
        return JobVacancy::withCount('applications')
            ->with('division:id,name')
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function recentCandidates()
    {
        return Candidate::withCount('applications')
            ->latest()
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.sdm-dashboard');
    }
}
