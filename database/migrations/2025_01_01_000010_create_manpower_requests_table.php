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
            $table->string('position_name', 200);
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship']);
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->text('reason');
            $table->decimal('estimated_budget', 15, 2)->nullable();
            $table->date('target_start_date')->nullable();
            $table->enum('status', [
                'draft', 'submitted',
                'under_sdm_review', 'sdm_approved',
                'under_finance_review', 'finance_approved',
                'under_pimpinan_review', 'fully_approved',
                'rejected', 'revision_required',
            ])->default('draft')->index();
            $table->unsignedTinyInteger('current_approval_step')->default(0);
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('division_id');
            $table->index('requested_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manpower_requests');
    }
};
