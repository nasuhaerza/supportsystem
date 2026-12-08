<?php

namespace App\Livewire\Dashboard;

use App\Enums\RequestStatus;
use App\Models\AuditLog;
use App\Models\Division;
use App\Models\ManpowerRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class AdminDashboard extends Component
{
    #[Computed]
    public function userStats(): array
    {
        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'total_divisions' => Division::where('is_active', true)->count(),
        ];
    }

    #[Computed]
    public function requestStats(): array
    {
        return [
            'total' => ManpowerRequest::count(),
            'pending' => ManpowerRequest::whereIn('status', [
                RequestStatus::UnderSdmReview->value,
                RequestStatus::UnderFinanceReview->value,
                RequestStatus::UnderPimpinanReview->value,
            ])->count(),
            'approved' => ManpowerRequest::where('status', RequestStatus::FullyApproved)->count(),
            'rejected' => ManpowerRequest::where('status', RequestStatus::Rejected)->count(),
            'revision' => ManpowerRequest::where('status', RequestStatus::RevisionRequired)->count(),
        ];
    }

    #[Computed]
    public function requestsByDivision()
    {
        return ManpowerRequest::select('division_id', DB::raw('count(*) as total'))
            ->with('division:id,name,code')
            ->groupBy('division_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function roleSummary()
    {
        return Role::withCount('users')->orderBy('display_name')->get();
    }

    #[Computed]
    public function recentLogs()
    {
        return AuditLog::with('user:id,name,email')
            ->latest()
            ->limit(8)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.admin-dashboard');
    }
}
