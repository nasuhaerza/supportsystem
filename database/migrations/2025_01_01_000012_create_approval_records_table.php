<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manpower_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approval_step_id')->constrained()->restrictOnDelete();
            $table->foreignId('decided_by')->constrained('users')->restrictOnDelete();
            $table->enum('decision', ['approved', 'rejected', 'revision_required']);
            $table->text('notes')->nullable();
            $table->timestamp('decided_at')->useCurrent();
            $table->timestamps();

            $table->index('manpower_request_id');
            $table->index('decided_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_records');
    }
};
