<?php

namespace App\Services;

use App\Models\JobVacancy;

class ReportService
{
    // TODO: Implement in Increment 5
    // Will coordinate DomPDF and Laravel Excel generation

    public function generateSelectionPdf(JobVacancy $vacancy): string
    {
        // Returns file path of generated PDF
        throw new \RuntimeException('Not implemented yet.');
    }

    public function generateSelectionExcel(JobVacancy $vacancy): string
    {
        // Returns file path of generated Excel
        throw new \RuntimeException('Not implemented yet.');
    }
}
