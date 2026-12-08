<?php

namespace App\Services;

use App\Models\ManpowerRequest;

class RequestNumberGenerator
{
    public function generate(): string
    {
        $year = now()->year;
        $last = ManpowerRequest::whereYear('created_at', $year)->max('id') ?? 0;
        $seq = str_pad($last + 1, 4, '0', STR_PAD_LEFT);

        return "REQ-{$year}-{$seq}";
    }
}
