<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('application_id')
                ->nullable()
                ->constrained('candidate_applications')
                ->nullOnDelete();
            $table->enum('document_type', [
                'cv', 'cover_letter', 'transcript', 'diploma',
                'certificate', 'portfolio', 'other',
            ]);
            $table->string('file_name', 255);
            $table->string('file_path', 500);
            $table->unsignedInteger('file_size');
            $table->string('mime_type', 100);
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();

            $table->index('candidate_id');
            $table->index('application_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_documents');
    }
};
