<?php

use App\Enums\VacancyStatus;
use App\Exceptions\InvalidWorkflowStateException;
use App\Models\Candidate;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\VacancyStatusHistory;
use App\Services\CandidateService;
use App\Services\RecruitmentService;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;

function makeVacancySdm(): User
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

function makeVacancyRequester(): User
{
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();

    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $user->roles()->attach(Role::where('name', 'requester')->first()->id, [
        'assigned_by' => $user->id, 'assigned_at' => now(),
    ]);

    return $user;
}

test('SDM can create a vacancy from an approved manpower request', function () {
    $sdm = makeVacancySdm();

    $request = ManpowerRequest::factory()->approved()->create(['requested_by' => $sdm->id]);

    $service = app(RecruitmentService::class);
    $vacancy = $service->createVacancy($request, $sdm, [
        'title' => 'Dosen Data Science',
        'position_name' => 'Dosen',
        'quantity' => 2,
        'division_id' => $request->division_id,
    ]);

    expect($vacancy->status)->toBe(VacancyStatus::Draft);
    expect($vacancy->manpower_request_id)->toBe($request->id);
    expect($vacancy->vacancy_number)->toMatch('/^VAC-\d{4}-\d{4}$/');

    // Status history recorded
    expect(VacancyStatusHistory::where('job_vacancy_id', $vacancy->id)->count())->toBe(1);
});

test('SDM cannot create a vacancy from a pending request', function () {
    $sdm = makeVacancySdm();

    $request = ManpowerRequest::factory()->pendingSdm()->create(['requested_by' => $sdm->id]);

    $service = app(RecruitmentService::class);

    expect(fn () => $service->createVacancy($request, $sdm, [
        'title' => 'Test', 'position_name' => 'Test', 'quantity' => 1,
        'division_id' => $request->division_id,
    ]))->toThrow(InvalidWorkflowStateException::class);
});

test('SDM cannot create a vacancy from a rejected request', function () {
    $sdm = makeVacancySdm();

    $request = ManpowerRequest::factory()->rejected()->create(['requested_by' => $sdm->id]);

    $service = app(RecruitmentService::class);

    expect(fn () => $service->createVacancy($request, $sdm, [
        'title' => 'Test', 'position_name' => 'Test', 'quantity' => 1,
        'division_id' => $request->division_id,
    ]))->toThrow(InvalidWorkflowStateException::class);
});

test('requester cannot create a vacancy', function () {
    $requester = makeVacancyRequester();

    $request = ManpowerRequest::factory()->approved()->create(['requested_by' => $requester->id]);

    // Policy check
    $this->actingAs($requester);
    expect(auth()->user()->can('create', [JobVacancy::class, $request]))->toBeFalse();
});

test('vacancy can be published', function () {
    $sdm = makeVacancySdm();
    $service = app(RecruitmentService::class);

    $vacancy = JobVacancy::factory()->draft()->create(['created_by' => $sdm->id]);
    $published = $service->publishVacancy($vacancy, $sdm);

    expect($published->status)->toBe(VacancyStatus::Published);
    expect($published->published_at)->not->toBeNull();
    expect(VacancyStatusHistory::where('job_vacancy_id', $vacancy->id)->count())->toBe(1);
});

test('vacancy can be closed', function () {
    $sdm = makeVacancySdm();
    $service = app(RecruitmentService::class);

    $vacancy = JobVacancy::factory()->published()->create(['created_by' => $sdm->id]);
    $closed = $service->closeVacancy($vacancy, $sdm);

    expect($closed->status)->toBe(VacancyStatus::Closed);
    expect($closed->closed_at)->not->toBeNull();
});

test('closed vacancy cannot accept new candidates', function () {
    $sdm = makeVacancySdm();

    $vacancy = JobVacancy::factory()->closed()->create(['created_by' => $sdm->id]);
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(CandidateService::class);

    expect(fn () => $service->applyToVacancy($candidate, $vacancy, $sdm))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('vacancy history is preserved across transitions', function () {
    $sdm = makeVacancySdm();
    $service = app(RecruitmentService::class);

    $vacancy = JobVacancy::factory()->draft()->create(['created_by' => $sdm->id]);
    $service->publishVacancy($vacancy, $sdm);
    $service->closeVacancy($vacancy->fresh(), $sdm);

    $histories = VacancyStatusHistory::where('job_vacancy_id', $vacancy->id)->get();
    expect($histories->count())->toBe(2); // draft (creation) + published + closed = 3? no: creation history is in createVacancy
});

test('draft vacancy cannot be closed directly', function () {
    $sdm = makeVacancySdm();
    $service = app(RecruitmentService::class);

    $vacancy = JobVacancy::factory()->draft()->create(['created_by' => $sdm->id]);

    expect(fn () => $service->closeVacancy($vacancy, $sdm))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('cancel requires a reason', function () {
    $sdm = makeVacancySdm();
    $service = app(RecruitmentService::class);

    $vacancy = JobVacancy::factory()->draft()->create(['created_by' => $sdm->id]);

    expect(fn () => $service->cancelVacancy($vacancy, $sdm, ''))
        ->toThrow(InvalidWorkflowStateException::class);
});

test('one manpower request can have multiple vacancies', function () {
    $sdm = makeVacancySdm();
    $service = app(RecruitmentService::class);

    $request = ManpowerRequest::factory()->approved()->create(['requested_by' => $sdm->id]);

    $v1 = $service->createVacancy($request, $sdm, [
        'title' => 'Vacancy A', 'position_name' => 'Dosen A', 'quantity' => 1,
        'division_id' => $request->division_id,
    ]);
    $v2 = $service->createVacancy($request, $sdm, [
        'title' => 'Vacancy B', 'position_name' => 'Dosen B', 'quantity' => 1,
        'division_id' => $request->division_id,
    ]);

    expect($request->vacancies()->count())->toBe(2);
    expect($v1->id)->not->toBe($v2->id);
    expect($v1->vacancy_number)->not->toBe($v2->vacancy_number);
});
