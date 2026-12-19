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
        Schema::create('maternal_tetanus_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_hamil_id')->constrained('ibu_hamils')->restrictOnDelete();
            $table->enum('t_status', ['T1', 'T2', 'T3', 'T4', 'T5', 'Belum Diketahui']);
            $table->unsignedTinyInteger('verified_dose_count')->nullable();
            $table->date('last_dose_date')->nullable();
            $table->date('screened_at');
            $table->date('recommended_next_dose_date')->nullable();
            $table->text('verification_note')->nullable();
            $table->foreignId('verified_bidan_id')->nullable()->constrained('bidans')->restrictOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('recorded_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['ibu_hamil_id', 'screened_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maternal_tetanus_statuses');
    }
};
