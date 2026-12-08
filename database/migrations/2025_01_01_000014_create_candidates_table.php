<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->string('full_name', 255);
            $table->string('email', 255)->index();
            $table->string('phone', 30)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->text('address')->nullable();
            $table->enum('last_education', ['sma', 'd3', 's1', 's2', 's3'])->nullable();
            $table->string('education_major', 200)->nullable();
            $table->string('education_institution', 255)->nullable();
            $table->year('graduation_year')->nullable();
            $table->decimal('gpa', 4, 2)->nullable();
            $table->unsignedTinyInteger('years_of_experience')->nullable();
            $table->enum('current_employment_status', [
                'employed', 'unemployed', 'freelance',
            ])->nullable();
            $table->enum('status', [
                'active', 'withdrawn', 'disqualified', 'accepted', 'rejected',
            ])->default('active')->index();
            $table->text('notes')->nullable();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamps();
            $table->softDeletes();

            $table->index('job_vacancy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
