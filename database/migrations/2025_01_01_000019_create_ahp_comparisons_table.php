<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criteria_i_id')->constrained('criteria')->restrictOnDelete();
            $table->foreignId('criteria_j_id')->constrained('criteria')->restrictOnDelete();
            $table->decimal('value', 10, 4);
            $table->unsignedTinyInteger('version')->default(1);
            $table->timestamps();

            $table->unique(
                ['job_vacancy_id', 'criteria_i_id', 'criteria_j_id', 'version'],
                'ahp_comparisons_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_comparisons');
    }
};
