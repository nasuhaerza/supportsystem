<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manpower_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 50)->unique();
            $table->foreignId('division_id')->constrained()->restrictOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('title', 255);
            $table->string('position_name', 200);
            $table->enum('job_category', ['dosen', 'staff', 'other']);
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship', 'other']);
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->string('work_location', 255)->nullable();
            $table->text('reason');
            $table->text('job_description')->nullable();
            $table->enum('required_education_level', ['sma', 'd3', 's1', 's2', 's3'])->nullable();
            $table->unsignedTinyInteger('required_experience_years')->nullable();
            $table->text('required_skills')->nullable();
            $table->decimal('estimated_salary', 15, 2)->nullable();
            $table->decimal('estimated_budget', 15, 2)->nullable();
            $table->date('target_start_date')->nullable();
            $table->enum('status', [
                'draft', 'submitted',
                'under_sdm_review', 'under_finance_review', 'under_pimpinan_review',
                'fully_approved', 'rejected', 'revision_required', 'cancelled',
            ])->default('draft')->index();
            $table->unsignedTinyInteger('current_approval_step')->default(0);
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('resubmitted_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('division_id');
            $table->index('requested_by');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manpower_requests');
    }
};
