<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('availability_slot_id')->constrained('availability_slots')->restrictOnDelete();
            $table->foreignId('original_slot_id')->nullable()->constrained('availability_slots')->nullOnDelete();
            $table->foreignId('mentor_profile_id')->constrained('mentor_profiles')->restrictOnDelete();
            $table->foreignId('murid_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();

            $table->string('status', 20)->index();
            $table->string('murid_note', 500)->nullable();
            $table->string('mentor_note', 500)->nullable();

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
            $table->index(['murid_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_requests');
    }
};
