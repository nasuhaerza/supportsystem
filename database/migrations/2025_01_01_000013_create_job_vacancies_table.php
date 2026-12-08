<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('vacancy_number', 50)->unique();
            $table->foreignId('manpower_request_id')->constrained()->restrictOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('title', 255);
            $table->string('position_name', 200)->nullable();
            $table->enum('job_category', ['dosen', 'staff', 'other'])->nullable();
            $table->enum('employment_type', [
                'full_time', 'part_time', 'contract', 'internship', 'other',
            ])->nullable();
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->string('work_location', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('requirements_summary')->nullable();
            $table->enum('required_education_level', ['sma', 'd3', 's1', 's2', 's3'])->nullable();
            $table->unsignedTinyInteger('required_experience_years')->nullable();
            $table->text('required_skills')->nullable();
            $table->text('notes')->nullable();
            $table->date('open_date')->nullable();
            $table->date('close_date')->nullable();
            $table->unsignedSmallInteger('max_candidates')->nullable();
            $table->enum('status', [
                'draft', 'published', 'closed', 'cancelled',
            ])->default('draft')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('manpower_request_id');
            $table->index('division_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
