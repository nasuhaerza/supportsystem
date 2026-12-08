<?php

namespace App\Events;

use App\Models\ManpowerRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ManpowerRequestRejected
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly ManpowerRequest $request,
        public readonly ?string $reason = null
    ) {}
}
