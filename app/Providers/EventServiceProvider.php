<?php

namespace App\Providers;

use App\Events\ApprovalDecisionRecorded;
use App\Events\ManpowerRequestFullyApproved;
use App\Events\ManpowerRequestRejected;
use App\Events\ManpowerRequestSubmitted;
use App\Listeners\LogApprovalDecision;
use App\Listeners\SendApprovalDecisionNotification;
use App\Listeners\SendRequestSubmittedNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ManpowerRequestSubmitted::class => [
            SendRequestSubmittedNotification::class,
        ],
        ApprovalDecisionRecorded::class => [
            SendApprovalDecisionNotification::class,
            LogApprovalDecision::class,
        ],
        ManpowerRequestFullyApproved::class => [
            // SendRequestFullyApprovedNotification::class — add in Increment 5
        ],
        ManpowerRequestRejected::class => [
            // SendRequestRejectedNotification::class — add in Increment 5
        ],
    ];
}
