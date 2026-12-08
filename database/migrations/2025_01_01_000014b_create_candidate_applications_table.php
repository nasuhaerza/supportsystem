<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->enum('status', [
                'registered',
                'document_review',
                'incomplete_documents',
                'administrative_eligible',
                'administrative_ineligible',
                'shortlisted',
                'interview',
                'final_review',
                'accepted',
                'rejected',
                'withdrawn',
            ])->default('registered')->index();
            $table->text('notes')->nullable();
            $table->foreignId('status_changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('status_changed_at')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamps();
            $table->softDeletes();

            // A candidate can apply to same vacancy only once
            $table->unique(['candidate_id', 'job_vacancy_id'], 'unique_candidate_vacancy');
            $table->index('job_vacancy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_applications');
    }
};
