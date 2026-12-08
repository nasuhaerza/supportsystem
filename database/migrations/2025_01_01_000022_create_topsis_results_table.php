<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topsis_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('ahp_weight_version');
            $table->decimal('distance_positive', 15, 8);
            $table->decimal('distance_negative', 15, 8);
            $table->decimal('preference_score', 15, 8);
            $table->unsignedSmallInteger('rank');
            $table->json('calculation_snapshot');
            $table->unsignedTinyInteger('version')->default(1);
            $table->foreignId('calculated_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('calculated_at')->useCurrent();
            $table->timestamps();

            $table->unique(
                ['job_vacancy_id', 'candidate_id', 'version'],
                'topsis_results_unique'
            );
            $table->index(['job_vacancy_id', 'rank']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topsis_results');
    }
};
