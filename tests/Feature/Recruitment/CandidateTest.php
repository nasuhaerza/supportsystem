<?php

use App\Enums\CandidateStatus;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\InvalidWorkflowStateException;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\CandidateStatusHistory;
use App\Models\JobVacancy;
use App\Models\Role;
use App\Models\User;
use App\Services\CandidateService;
use App\Services\CandidateStatusService;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;

function makeSdmForCandidates(): User
{
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();

    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $user->roles()->attach(Role::where('name', 'sdm')->first()->id, [
        'assigned_by' => $user->id, 'assigned_at' => now(),
    ]);

    return $user;
}

test('SDM can create a candidate', function () {
    $sdm = makeSdmForCandidates();
    $service = app(CandidateService::class);

    $candidate = $service->createCandidate($sdm, [
        'full_name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '08123456789',
        'last_education' => 's2',
    ]);

    expect($candidate->full_name)->toBe('John Doe');
    expect($candidate->created_by)->toBe($sdm->id);
    $this->assertDatabaseHas('candidates', ['email' => 'john@example.com']);
});

test('SDM can update a candidate', function () {
    $sdm = makeSdmForCandidates();
    $service = app(CandidateService::class);

    $candidate = $service->createCandidate($sdm, [
        'full_name' => 'Jane', 'email' => 'jane@example.com',
    ]);

    $updated = $service->updateCandidate($candidate, ['full_name' => 'Jane Updated']);
    expect($updated->full_name)->toBe('Jane Updated');
});

test('candidate can be applied to a published vacancy', function () {
    $sdm = makeSdmForCandidates();

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(CandidateService::class);
    $application = $service->applyToVacancy($candidate, $vacancy, $sdm);

    expect($application->status)->toBe(CandidateStatus::Registered);
    $this->assertDatabaseHas('candidate_applications', [
        'candidate_id' => $candidate->id,
        'job_vacancy_id' => $vacancy->id,
    ]);
});

test('candidate cannot apply to same vacancy twice', function () {
    $sdm = makeSdmForCandidates();

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(CandidateService::class);
    $service->applyToVacancy($candidate, $vacancy, $sdm);

    expect(fn () => $service->applyToVacancy($candidate, $vacancy, $sdm))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('candidate cannot be added to a draft vacancy', function () {
    $sdm = makeSdmForCandidates();

    $vacancy = JobVacancy::factory()->draft()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(CandidateService::class);

    expect(fn () => $service->applyToVacancy($candidate, $vacancy, $sdm))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('requester cannot update candidate', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();

    $sdm = User::factory()->create();
    $sdm->roles()->attach(Role::where('name', 'sdm')->first()->id, [
        'assigned_by' => $sdm->id, 'assigned_at' => now(),
    ]);

    $requester = User::factory()->create();
    $requester->roles()->attach(Role::where('name', 'requester')->first()->id, [
        'assigned_by' => $requester->id, 'assigned_at' => now(),
    ]);

    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $this->actingAs($requester);
    expect(auth()->user()->can('update', $candidate))->toBeFalse();
});

test('candidate archive soft deletes applications too', function () {
    $sdm = makeSdmForCandidates();

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(CandidateService::class);
    $service->applyToVacancy($candidate, $vacancy, $sdm);

    $service->archiveCandidate($candidate);

    expect($candidate->fresh()->deleted_at)->not->toBeNull();
    expect(
        CandidateApplication::where('candidate_id', $candidate->id)->withTrashed()->first()->deleted_at
    )->not->toBeNull();
});

// ── Status Workflow Tests ─────────────────────────────────────────────────────

test('initial application status is registered', function () {
    $sdm = makeSdmForCandidates();

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $app = app(CandidateService::class)->applyToVacancy($candidate, $vacancy, $sdm);

    expect($app->status)->toBe(CandidateStatus::Registered);
});

test('valid status transitions work', function () {
    $sdm = makeSdmForCandidates();
    $statusService = app(CandidateStatusService::class);

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);
    $app = app(CandidateService::class)->applyToVacancy($candidate, $vacancy, $sdm);

    // registered → document_review
    $app = $statusService->transition($app, CandidateStatus::DocumentReview, $sdm);
    expect($app->status)->toBe(CandidateStatus::DocumentReview);

    // document_review → administrative_eligible
    $app = $statusService->transition($app, CandidateStatus::AdministrativeEligible, $sdm);
    expect($app->status)->toBe(CandidateStatus::AdministrativeEligible);

    // administrative_eligible → shortlisted
    $app = $statusService->transition($app, CandidateStatus::Shortlisted, $sdm);
    expect($app->status)->toBe(CandidateStatus::Shortlisted);

    // shortlisted → interview
    $app = $statusService->transition($app, CandidateStatus::Interview, $sdm);
    expect($app->status)->toBe(CandidateStatus::Interview);

    // interview → final_review
    $app = $statusService->transition($app, CandidateStatus::FinalReview, $sdm);
    expect($app->status)->toBe(CandidateStatus::FinalReview);

    // final_review → accepted
    $app = $statusService->transition($app, CandidateStatus::Accepted, $sdm);
    expect($app->status)->toBe(CandidateStatus::Accepted);
});

test('invalid status transition is rejected', function () {
    $sdm = makeSdmForCandidates();
    $statusService = app(CandidateStatusService::class);

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);
    $app = app(CandidateService::class)->applyToVacancy($candidate, $vacancy, $sdm);

    // registered → accepted (skipping stages) is invalid
    expect(fn () => $statusService->transition($app, CandidateStatus::Accepted, $sdm))
        ->toThrow(InvalidStatusTransitionException::class);
});

test('status history records actor and timestamp', function () {
    $sdm = makeSdmForCandidates();
    $statusService = app(CandidateStatusService::class);

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);
    $app = app(CandidateService::class)->applyToVacancy($candidate, $vacancy, $sdm);

    $statusService->transition($app, CandidateStatus::DocumentReview, $sdm, 'Mulai review dokumen.');

    $history = CandidateStatusHistory::where('application_id', $app->id)->first();
    expect($history->from_status)->toBe('registered');
    expect($history->to_status)->toBe('document_review');
    expect($history->changed_by)->toBe($sdm->id);
    expect($history->changed_at)->not->toBeNull();
    expect($history->reason)->toBe('Mulai review dokumen.');
});

test('final status cannot be changed further', function () {
    $sdm = makeSdmForCandidates();
    $statusService = app(CandidateStatusService::class);

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);
    $app = app(CandidateService::class)->applyToVacancy($candidate, $vacancy, $sdm);

    // registered → withdrawn (valid final state)
    $app = $statusService->transition($app, CandidateStatus::Withdrawn, $sdm);

    // withdrawn → document_review is invalid (no transitions from final)
    expect(fn () => $statusService->transition($app, CandidateStatus::DocumentReview, $sdm))
        ->toThrow(InvalidStatusTransitionException::class);
});

test('administrative eligible does not auto-accept', function () {
    $sdm = makeSdmForCandidates();
    $statusService = app(CandidateStatusService::class);

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);
    $app = app(CandidateService::class)->applyToVacancy($candidate, $vacancy, $sdm);

    $statusService->transition($app, CandidateStatus::DocumentReview, $sdm);
    $app = $statusService->transition($app, CandidateStatus::AdministrativeEligible, $sdm);

    // eligible ≠ accepted; still needs shortlisted → interview → final_review → accepted
    expect($app->status)->toBe(CandidateStatus::AdministrativeEligible);
    expect($app->status)->not->toBe(CandidateStatus::Accepted);
});
