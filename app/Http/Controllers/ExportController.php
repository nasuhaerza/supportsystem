<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function selectionPdf(Request $request, JobVacancy $vacancy)
    {
        Gate::authorize('view', $vacancy);

        // TODO: Implement in Increment 5
        abort(501, 'PDF export not yet implemented.');
    }

    public function selectionExcel(Request $request, JobVacancy $vacancy)
    {
        Gate::authorize('view', $vacancy);

        // TODO: Implement in Increment 5
        abort(501, 'Excel export not yet implemented.');
    }
}
