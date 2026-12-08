<?php

namespace App\Providers;

use App\Events\ApprovalDecisionRecorded;
use App\Events\ManpowerRequestCancelled;
use App\Events\ManpowerRequestFullyApproved;
use App\Events\ManpowerRequestRejected;
use App\Events\ManpowerRequestResubmitted;
use App\Events\ManpowerRequestRevisionRequired;
use App\Events\ManpowerRequestSubmitted;
use App\Listeners\LogApprovalDecision;
use App\Listeners\SendApprovalDecisionNotification;
use App\Listeners\SendRequestCancelledNotification;
use App\Listeners\SendRequestFullyApprovedNotification;
use App\Listeners\SendRequestRejectedNotification;
use App\Listeners\SendRequestResubmittedNotification;
use App\Listeners\SendRequestRevisionRequiredNotification;
use App\Listeners\SendRequestSubmittedNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ManpowerRequestSubmitted::class => [
            SendRequestSubmittedNotification::class,
        ],
        ManpowerRequestResubmitted::class => [
            SendRequestResubmittedNotification::class,
        ],
        ApprovalDecisionRecorded::class => [
            SendApprovalDecisionNotification::class,
            LogApprovalDecision::class,
        ],
        ManpowerRequestFullyApproved::class => [
            SendRequestFullyApprovedNotification::class,
        ],
        ManpowerRequestRejected::class => [
            SendRequestRejectedNotification::class,
        ],
        ManpowerRequestRevisionRequired::class => [
            SendRequestRevisionRequiredNotification::class,
        ],
        ManpowerRequestCancelled::class => [
            SendRequestCancelledNotification::class,
        ],
    ];
}
