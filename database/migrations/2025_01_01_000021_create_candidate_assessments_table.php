<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained()->restrictOnDelete();
            $table->decimal('raw_value', 15, 4);
            $table->decimal('normalized_value', 15, 8)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('assessed_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(
                ['candidate_id', 'job_vacancy_id', 'criteria_id'],
                'candidate_assessments_unique'
            );
            $table->index('job_vacancy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_assessments');
    }
};
