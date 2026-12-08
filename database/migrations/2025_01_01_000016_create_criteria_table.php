<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->enum('criteria_type', ['benefit', 'cost'])->index();
            $table->enum('input_type', [
                'numeric', 'scale_1_to_5', 'scale_1_to_10', 'boolean', 'categorical',
            ]);
            $table->string('unit', 50)->nullable();
            $table->boolean('is_global')->default(false);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
