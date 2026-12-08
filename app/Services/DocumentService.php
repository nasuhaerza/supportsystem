<?php

namespace App\Services;

use App\Enums\DocumentType;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    private const ALLOWED_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
    ];

    private const MAX_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB

    public function store(
        UploadedFile $file,
        Candidate $candidate,
        DocumentType $documentType,
        User $uploadedBy
    ): CandidateDocument {
        $this->validate($file);

        $hashedName = Str::uuid().'.'.$file->getClientOriginalExtension();
        $path = "candidates/{$candidate->job_vacancy_id}/{$candidate->id}/{$hashedName}";

        Storage::disk('private')->put($path, file_get_contents($file->getRealPath()));

        return CandidateDocument::create([
            'candidate_id' => $candidate->id,
            'document_type' => $documentType,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => $uploadedBy->id,
            'uploaded_at' => now(),
        ]);
    }

    public function delete(CandidateDocument $document): void
    {
        Storage::disk('private')->delete($document->file_path);
        $document->delete();
    }

    private function validate(UploadedFile $file): void
    {
        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException('File size exceeds the maximum allowed limit of 5 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file->getRealPath());

        if (! in_array($mimeType, self::ALLOWED_MIMES, true)) {
            throw new \InvalidArgumentException("File type '{$mimeType}' is not allowed.");
        }
    }
}
