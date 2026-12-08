<?php

namespace App\Providers;

use App\Models\ApprovalRecord;
use App\Models\Candidate;
use App\Models\Criteria;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\TopsisResult;
use App\Observers\ApprovalRecordObserver;
use App\Observers\CandidateObserver;
use App\Observers\JobVacancyObserver;
use App\Observers\ManpowerRequestObserver;
use App\Policies\ApprovalRecordPolicy;
use App\Policies\CandidatePolicy;
use App\Policies\CriteriaPolicy;
use App\Policies\JobVacancyPolicy;
use App\Policies\ManpowerRequestPolicy;
use App\Policies\TopsisResultPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\LoginResponse;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            LoginResponse::class,
            \App\Http\Responses\LoginResponse::class,
        );
    }

    public function boot(): void
    {
        $this->configureDefaults();
        $this->registerObservers();
        $this->registerPolicies();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);
        DB::prohibitDestructiveCommands(app()->isProduction());
        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised()
            : null
        );
    }

    protected function registerObservers(): void
    {
        ManpowerRequest::observe(ManpowerRequestObserver::class);
        Candidate::observe(CandidateObserver::class);
        ApprovalRecord::observe(ApprovalRecordObserver::class);
        JobVacancy::observe(JobVacancyObserver::class);
    }

    protected function registerPolicies(): void
    {
        Gate::policy(ManpowerRequest::class, ManpowerRequestPolicy::class);
        Gate::policy(ApprovalRecord::class, ApprovalRecordPolicy::class);
        Gate::policy(JobVacancy::class, JobVacancyPolicy::class);
        Gate::policy(Candidate::class, CandidatePolicy::class);
        Gate::policy(Criteria::class, CriteriaPolicy::class);
        Gate::policy(TopsisResult::class, TopsisResultPolicy::class);
    }
}
