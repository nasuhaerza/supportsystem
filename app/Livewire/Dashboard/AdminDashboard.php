<?php

namespace App\Livewire\Dashboard;

use App\Models\AuditLog;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

class AdminDashboard extends Component
{
    #[Computed]
    public function stats(): array
    {
        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'total_divisions' => Division::where('is_active', true)->count(),
        ];
    }

    #[Computed]
    public function roleSummary()
    {
        return Role::withCount('users')->orderBy('display_name')->get();
    }

    #[Computed]
    public function recentLogs()
    {
        return AuditLog::with('user:id,name')
            ->latest()
            ->limit(8)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.admin-dashboard');
    }
}
