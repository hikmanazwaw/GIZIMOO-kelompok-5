<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultation_availability_slots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bidan_id')->constrained('bidans')->cascadeOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('status', 20)->default('available');
            $table->timestamps();

            $table->unique(['bidan_id', 'starts_at']);
            $table->index(['bidan_id', 'status', 'starts_at']);
        });

        Schema::create('consultation_schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('consultation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('availability_slot_id')
                ->constrained('consultation_availability_slots')
                ->restrictOnDelete();
            $table->foreignId('requested_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('responded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('method', 20);
            $table->string('status', 20)->default('pending');
            $table->text('response_note')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index(['consultation_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_schedules');
        Schema::dropIfExists('consultation_availability_slots');
    }
};
