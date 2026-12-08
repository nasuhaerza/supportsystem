<?php

namespace App\Events;

use App\Models\ManpowerRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ManpowerRequestResubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly ManpowerRequest $request) {}
}
