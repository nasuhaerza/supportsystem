<?php

namespace App\Policies;

use App\Models\ApprovalRecord;
use App\Models\ApprovalStep;
use App\Models\ManpowerRequest;
use App\Models\User;

class ApprovalRecordPolicy
{
    public function create(User $user, ManpowerRequest $request): bool
    {
        // Only the approver whose role matches the current step
        $stepRoleId = ApprovalStep::whereHas(
            'workflow', fn ($q) => $q->where('is_active', true)
        )->where('step_order', $request->current_approval_step)
            ->value('role_id');

        if (! $stepRoleId) {
            return false;
        }

        return $user->roles()->where('id', $stepRoleId)->exists();
    }

    public function view(User $user, ApprovalRecord $record): bool
    {
        return $user->hasAnyRole(['admin', 'sdm', 'finance', 'pimpinan']);
    }
}
