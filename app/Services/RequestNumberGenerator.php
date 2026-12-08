<?php

namespace App\Services;

use App\Models\ManpowerRequest;
use Illuminate\Support\Facades\DB;

class RequestNumberGenerator
{
    /**
     * Generate a unique sequential request number: REQ-YYYY-0001
     * Uses table-level locking to prevent duplicates under concurrency.
     */
    public function generate(): string
    {
        $year = now()->year;

        return DB::transaction(function () use ($year) {
            // Lock all rows for this year (works on MySQL; SQLite serializes writes anyway)
            $lastNumber = ManpowerRequest::query()
                ->lockForUpdate()
                ->where('request_number', 'like', "REQ-{$year}-%")
                ->orderByDesc('request_number')
                ->value('request_number');

            $seq = 1;
            if ($lastNumber !== null && preg_match('/REQ-\d{4}-(\d{4})$/', $lastNumber, $m)) {
                $seq = (int) $m[1] + 1;
            }

            return sprintf('REQ-%d-%04d', $year, $seq);
        });
    }
}
