<?php

use App\Enums\RequestStatus;
use App\Exceptions\InvalidWorkflowStateException;
use App\Exceptions\UnauthorizedApprovalException;
use App\Models\ApprovalRecord;
use App\Models\Division;
use App\Models\ManpowerRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\ManpowerRequestService;
use Database\Seeders\ApprovalWorkflowSeeder;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;

// ── Helpers ──────────────────────────────────────────────────────────────────

function setupWorkflow(): array
{
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();
    (new ApprovalWorkflowSeeder)->run();

    $division = Division::first();

    $requester = User::factory()->create(['is_active' => true]);
    $requester->roles()->attach(Role::where('name', 'requester')->first()->id, [
        'assigned_by' => $requester->id, 'assigned_at' => now(),
    ]);

    $sdm = User::factory()->create(['is_active' => true]);
    $sdm->roles()->attach(Role::where('name', 'sdm')->first()->id, [
        'assigned_by' => $sdm->id, 'assigned_at' => now(),
    ]);

    $finance = User::factory()->create(['is_active' => true]);
    $finance->roles()->attach(Role::where('name', 'finance')->first()->id, [
        'assigned_by' => $finance->id, 'assigned_at' => now(),
    ]);

    $pimpinan = User::factory()->create(['is_active' => true]);
    $pimpinan->roles()->attach(Role::where('name', 'pimpinan')->first()->id, [
        'assigned_by' => $pimpinan->id, 'assigned_at' => now(),
    ]);

    return compact('requester', 'sdm', 'finance', 'pimpinan', 'division');
}

function makePendingSdmRequest(User $requester, Division $division): ManpowerRequest
{
    return ManpowerRequest::factory()
        ->pendingSdm()
        ->create(['requested_by' => $requester->id, 'division_id' => $division->id]);
}

// ── Tests ─────────────────────────────────────────────────────────────────────

test('SDM can approve a request and it advances to finance stage', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    $service->approve($request, $sdm, 'Layak diproses.');

    expect($request->fresh()->status)->toBe(RequestStatus::UnderFinanceReview);
    expect($request->fresh()->current_approval_step)->toBe(2);
    expect(ApprovalRecord::where('manpower_request_id', $request->id)->count())->toBe(1);
});

test('Finance cannot approve before SDM', function () {
    ['finance' => $finance, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    expect(fn () => $service->approve($request, $finance))
        ->toThrow(UnauthorizedApprovalException::class);
});

test('Pimpinan cannot approve before Finance', function () {
    ['sdm' => $sdm, 'pimpinan' => $pimpinan, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    // SDM approves first
    $service->approve($request, $sdm);

    expect(fn () => $service->approve($request->fresh(), $pimpinan))
        ->toThrow(UnauthorizedApprovalException::class);
});

test('full approval chain results in fully_approved status', function () {
    ['sdm' => $sdm, 'finance' => $finance, 'pimpinan' => $pimpinan, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    $service->approve($request, $sdm);
    $service->approve($request->fresh(), $finance);
    $service->approve($request->fresh(), $pimpinan);

    expect($request->fresh()->status)->toBe(RequestStatus::FullyApproved);
    expect(ApprovalRecord::where('manpower_request_id', $request->id)->count())->toBe(3);
});

test('rejection stops the workflow', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);
    $service->reject($request, $sdm, 'Tidak sesuai kebutuhan saat ini.');

    expect($request->fresh()->status)->toBe(RequestStatus::Rejected);

    // Cannot approve a rejected request
    expect(fn () => $service->approve($request->fresh(), $sdm))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('revision required returns request to requester and step stays', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);
    $service->requestRevision($request, $sdm, 'Mohon lengkapi job description.');

    $fresh = $request->fresh();
    expect($fresh->status)->toBe(RequestStatus::RevisionRequired);
    expect($fresh->current_approval_step)->toBe(1); // stays at SDM step
});

test('revision_required allows resubmit which re-enters at same stage', function () {
    (new RoleSeeder)->run();
    (new DivisionSeeder)->run();
    (new ApprovalWorkflowSeeder)->run();

    $division = Division::first();
    $user = User::factory()->create(['is_active' => true]);

    $request = ManpowerRequest::factory()
        ->revisionRequired(2) // revision at finance stage
        ->create(['requested_by' => $user->id, 'division_id' => $division->id]);

    $requestService = app(ManpowerRequestService::class);
    $resubmitted = $requestService->resubmitRequest($request);

    expect($resubmitted->status)->toBe(RequestStatus::UnderFinanceReview);
    expect($resubmitted->current_approval_step)->toBe(2);
});

test('rejection requires notes', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    expect(fn () => $service->reject($request, $sdm, ''))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('revision requires notes', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    expect(fn () => $service->requestRevision($request, $sdm, ''))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('approval history is preserved after revision and resubmit', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $appService = app(ApprovalWorkflowService::class);
    $reqService = app(ManpowerRequestService::class);

    $request = makePendingSdmRequest($req, $div);

    // SDM requests revision
    $appService->requestRevision($request, $sdm, 'Perlu revisi.');
    expect(ApprovalRecord::where('manpower_request_id', $request->id)->count())->toBe(1);

    // Requester resubmits
    $reqService->resubmitRequest($request->fresh());

    // SDM approves this time
    $appService->approve($request->fresh(), $sdm, 'OK sudah direvisi.');

    // Both records preserved
    expect(ApprovalRecord::where('manpower_request_id', $request->id)->count())->toBe(2);
});

test('duplicate approval by same user at same step is blocked', function () {
    ['sdm' => $sdm, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);
    $service->approve($request, $sdm); // first approval → advances to Finance

    // Request is now at Finance stage, SDM cannot approve it again
    expect(fn () => $service->approve($request->fresh(), $sdm))
        ->toThrow(UnauthorizedApprovalException::class);
});

test('finance sees requests only after sdm approval', function () {
    ['sdm' => $sdm, 'finance' => $finance, 'requester' => $req, 'division' => $div] = setupWorkflow();

    $request = makePendingSdmRequest($req, $div);

    // Before SDM approval
    $this->actingAs($finance);
    expect(auth()->user()->can('view', $request))->toBeFalse();

    // After SDM approval
    app(ApprovalWorkflowService::class)->approve($request, $sdm);
    expect(auth()->user()->can('view', $request->fresh()))->toBeTrue();
});

test('pimpinan sees requests only after finance approval', function () {
    ['sdm' => $sdm, 'finance' => $finance, 'pimpinan' => $pimpinan, 'requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    $this->actingAs($pimpinan);
    expect(auth()->user()->can('view', $request))->toBeFalse();

    $service->approve($request, $sdm);
    $this->actingAs($pimpinan);
    expect(auth()->user()->can('view', $request->fresh()))->toBeFalse(); // still at finance

    $service->approve($request->fresh(), $finance);
    $this->actingAs($pimpinan);
    expect(auth()->user()->can('view', $request->fresh()))->toBeTrue();
});

test('non-approver cannot decide', function () {
    ['requester' => $req, 'division' => $div] = setupWorkflow();
    $service = app(ApprovalWorkflowService::class);

    $request = makePendingSdmRequest($req, $div);

    expect(fn () => $service->approve($request, $req))
        ->toThrow(UnauthorizedApprovalException::class);
});

test('notifications are sent on submit', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();
    (new ApprovalWorkflowSeeder)->run();

    $sdm = User::factory()->create(['email_verified_at' => now()]);
    $sdm->roles()->attach(Role::where('name', 'sdm')->first()->id, [
        'assigned_by' => $sdm->id, 'assigned_at' => now(),
    ]);

    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $user->roles()->attach(Role::where('name', 'requester')->first()->id, [
        'assigned_by' => $user->id, 'assigned_at' => now(),
    ]);

    $division = Division::first();
    $service = app(ManpowerRequestService::class);

    $request = $service->createRequest($user, [
        'title' => 'Test',
        'division_id' => $division->id,
        'position_name' => 'Dosen',
        'job_category' => 'dosen',
        'employment_type' => 'full_time',
        'quantity' => 1,
        'reason' => 'Kebutuhan mendesak karena kekosongan jabatan dosen.',
    ]);

    $service->submitRequest($request);

    // SDM should receive notification
    expect($sdm->notifications()->count())->toBeGreaterThan(0);
});
