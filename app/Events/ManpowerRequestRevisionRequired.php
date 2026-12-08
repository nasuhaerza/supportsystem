<?php

namespace App\Events;

use App\Models\ApprovalRecord;
use App\Models\ManpowerRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ManpowerRequestRevisionRequired
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly ManpowerRequest $request,
        public readonly ApprovalRecord $record
    ) {}
}
