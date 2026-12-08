<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manpower_request_id')->constrained()->cascadeOnDelete();
            $table->enum('requirement_type', [
                'education', 'experience', 'competency', 'certification', 'other',
            ]);
            $table->text('description');
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('manpower_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_requirements');
    }
};
