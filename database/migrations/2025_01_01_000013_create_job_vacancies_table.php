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
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->text('requirements_summary')->nullable();
            $table->date('open_date');
            $table->date('close_date')->nullable();
            $table->unsignedSmallInteger('max_candidates')->nullable();
            $table->enum('status', [
                'open', 'selection_in_progress', 'closed', 'cancelled',
            ])->default('open')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('manpower_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
