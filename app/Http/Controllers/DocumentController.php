<?php

namespace App\Http\Controllers;

use App\Models\CandidateDocument;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function download(Request $request, CandidateDocument $document): StreamedResponse
    {
        // Authorization: check user can view this candidate's documents
        Gate::authorize('downloadDocument', $document->candidate);

        // Verify file exists
        abort_unless(
            Storage::disk('private')->exists($document->file_path),
            404,
            'Document file not found.'
        );

        // Log the access
        $this->auditLogService->log(
            userId: $request->user()->id,
            action: 'download',
            module: 'candidate_document',
            model: $document,
        );

        return Storage::disk('private')->download(
            $document->file_path,
            $document->file_name,
            ['Content-Type' => $document->mime_type]
        );
    }
}
