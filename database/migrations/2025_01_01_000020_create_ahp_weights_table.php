<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained()->restrictOnDelete();
            $table->decimal('weight', 10, 8);
            $table->decimal('lambda_max', 12, 8)->nullable();
            $table->decimal('consistency_index', 12, 8)->nullable();
            $table->decimal('consistency_ratio', 12, 8)->nullable();
            $table->unsignedTinyInteger('version')->default(1);
            $table->boolean('is_active')->default(true);
            $table->foreignId('calculated_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('calculated_at')->useCurrent();
            $table->timestamps();

            $table->unique(
                ['job_vacancy_id', 'criteria_id', 'version'],
                'ahp_weights_unique'
            );
            $table->index('job_vacancy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_weights');
    }
};
