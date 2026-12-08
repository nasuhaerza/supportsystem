<?php

use App\Enums\DocumentType;
use App\Models\Candidate;
use App\Models\Role;
use App\Models\User;
use App\Services\DocumentService;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function makeSdmForDocs(): User
{
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();

    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $user->roles()->attach(Role::where('name', 'sdm')->first()->id, [
        'assigned_by' => $user->id, 'assigned_at' => now(),
    ]);

    return $user;
}

function makePdfFile(): UploadedFile
{
    // Create a real PDF-like content so finfo detects application/pdf
    $content = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R >>\nendobj\nxref\n0 4\ntrailer\n<< /Size 4 /Root 1 0 R >>\nstartxref\n0\n%%EOF";

    return UploadedFile::fake()->createWithContent('cv.pdf', $content);
}

beforeEach(function () {
    Storage::fake('private');
});

test('SDM can upload a valid document', function () {
    $sdm = makeSdmForDocs();
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(DocumentService::class);
    $doc = $service->upload(makePdfFile(), $candidate, DocumentType::CV, $sdm);

    expect($doc->candidate_id)->toBe($candidate->id);
    expect($doc->file_name)->toBe('cv.pdf');

    // File is stored on the private disk, not public
    Storage::disk('private')->assertExists($doc->file_path);
});

test('invalid file type is rejected', function () {
    $sdm = makeSdmForDocs();
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(DocumentService::class);

    $exeFile = UploadedFile::fake()->create('malware.exe', 100);

    expect(fn () => $service->upload($exeFile, $candidate, DocumentType::CV, $sdm))
        ->toThrow(InvalidArgumentException::class);
});

test('file exceeding size limit is rejected', function () {
    $sdm = makeSdmForDocs();
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(DocumentService::class);

    $bigFile = UploadedFile::fake()->create('big.pdf', 6000); // 6 MB

    expect(fn () => $service->upload($bigFile, $candidate, DocumentType::CV, $sdm))
        ->toThrow(InvalidArgumentException::class);
});

test('user without permission cannot download document', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();
    (new DivisionSeeder)->run();

    $sdm = User::factory()->create();
    $sdm->roles()->attach(Role::where('name', 'sdm')->first()->id, [
        'assigned_by' => $sdm->id, 'assigned_at' => now(),
    ]);

    $finance = User::factory()->create();
    $finance->roles()->attach(Role::where('name', 'finance')->first()->id, [
        'assigned_by' => $finance->id, 'assigned_at' => now(),
    ]);

    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);
    $service = app(DocumentService::class);
    $doc = $service->upload(makePdfFile(), $candidate, DocumentType::CV, $sdm);

    $this->actingAs($finance);
    expect(auth()->user()->can('downloadDocument', $doc))->toBeFalse();
});

test('document can be replaced', function () {
    $sdm = makeSdmForDocs();
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(DocumentService::class);
    $doc = $service->upload(makePdfFile(), $candidate, DocumentType::CV, $sdm);
    $oldPath = $doc->file_path;

    $newFile = UploadedFile::fake()->createWithContent('updated-cv.pdf', makePdfFile()->getContent());
    $updated = $service->replace($doc, $newFile, $sdm);

    expect($updated->file_name)->toBe('updated-cv.pdf');
    expect($updated->file_path)->not->toBe($oldPath);

    // Old file is deleted, new exists
    Storage::disk('private')->assertMissing($oldPath);
    Storage::disk('private')->assertExists($updated->file_path);
});

test('document can be deleted', function () {
    $sdm = makeSdmForDocs();
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(DocumentService::class);
    $doc = $service->upload(makePdfFile(), $candidate, DocumentType::CV, $sdm);

    $service->delete($doc);

    $this->assertDatabaseMissing('candidate_documents', ['id' => $doc->id]);
    Storage::disk('private')->assertMissing($doc->file_path);
});

test('document files are not publicly accessible', function () {
    $sdm = makeSdmForDocs();
    $candidate = Candidate::factory()->create(['created_by' => $sdm->id]);

    $service = app(DocumentService::class);
    $doc = $service->upload(makePdfFile(), $candidate, DocumentType::CV, $sdm);

    // Path must not be in the public directory
    expect($doc->file_path)->not->toContain('public/');
    expect($doc->file_path)->toStartWith('candidates/');
});
