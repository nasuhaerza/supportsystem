<?php

namespace App\Events;

use App\Models\JobVacancy;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TOPSISCalculationCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly JobVacancy $vacancy) {}
}
