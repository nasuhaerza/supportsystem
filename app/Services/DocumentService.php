<?php

namespace App\Services;

use App\Enums\DocumentType;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\CandidateDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    public const ALLOWED_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
    ];

    public const MAX_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB

    public const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

    /**
     * Upload a document for a candidate (optionally scoped to an application).
     */
    public function upload(
        UploadedFile $file,
        Candidate $candidate,
        DocumentType $documentType,
        User $uploadedBy,
        ?CandidateApplication $application = null
    ): CandidateDocument {
        $this->validate($file);

        $ext = strtolower($file->getClientOriginalExtension());
        $hashedName = Str::uuid().'.'.$ext;
        $subdir = $application
            ? "candidates/{$candidate->id}/applications/{$application->id}"
            : "candidates/{$candidate->id}/profile";
        $path = "{$subdir}/{$hashedName}";

        // Write file first; if DB insert fails we clean it up
        Storage::disk('private')->put($path, file_get_contents($file->getRealPath()));

        try {
            return DB::transaction(function () use (
                $candidate, $application, $documentType,
                $file, $path, $uploadedBy
            ) {
                return CandidateDocument::create([
                    'candidate_id' => $candidate->id,
                    'application_id' => $application?->id,
                    'document_type' => $documentType,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'uploaded_by' => $uploadedBy->id,
                    'uploaded_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            // DB failed — remove orphaned file
            Storage::disk('private')->delete($path);
            throw $e;
        }
    }

    /**
     * Replace an existing document with a new file.
     * Old file is deleted only after the new record is committed.
     */
    public function replace(
        CandidateDocument $existing,
        UploadedFile $newFile,
        User $uploadedBy
    ): CandidateDocument {
        $this->validate($newFile);

        $ext = strtolower($newFile->getClientOriginalExtension());
        $hashedName = Str::uuid().'.'.$ext;

        // Derive same sub-path as the original
        $dir = dirname($existing->file_path);
        $newPath = "{$dir}/{$hashedName}";

        Storage::disk('private')->put($newPath, file_get_contents($newFile->getRealPath()));

        try {
            return DB::transaction(function () use ($existing, $newFile, $newPath, $uploadedBy) {
                $oldPath = $existing->file_path;

                $existing->update([
                    'file_name' => $newFile->getClientOriginalName(),
                    'file_path' => $newPath,
                    'file_size' => $newFile->getSize(),
                    'mime_type' => $newFile->getMimeType(),
                    'uploaded_by' => $uploadedBy->id,
                    'uploaded_at' => now(),
                ]);

                // Safe to delete old file now that DB is committed
                Storage::disk('private')->delete($oldPath);

                return $existing->fresh();
            });
        } catch (\Throwable $e) {
            Storage::disk('private')->delete($newPath);
            throw $e;
        }
    }

    /**
     * Delete a document record and its physical file.
     */
    public function delete(CandidateDocument $document): void
    {
        DB::transaction(function () use ($document) {
            $path = $document->file_path;
            $document->delete();
            Storage::disk('private')->delete($path);
        });
    }

    /**
     * @throws \InvalidArgumentException
     */
    public function validate(UploadedFile $file): void
    {
        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException(
                'Ukuran file melebihi batas maksimum 5 MB.'
            );
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            throw new \InvalidArgumentException(
                "Ekstensi file '.{$ext}' tidak diizinkan. Gunakan: ".implode(', ', self::ALLOWED_EXTENSIONS).'.'
            );
        }

        // Verify actual MIME via finfo, not just extension
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file->getRealPath());

        if (! in_array($mimeType, self::ALLOWED_MIMES, true)) {
            throw new \InvalidArgumentException(
                "Tipe file '{$mimeType}' tidak diizinkan."
            );
        }
    }
}
