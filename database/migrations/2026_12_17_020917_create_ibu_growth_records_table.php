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
        if (Schema::hasTable('ibu_growth_records')) {
            return;
        }

        Schema::create('ibu_growth_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ibu_hamil_id')->constrained('ibu_hamils')->cascadeOnDelete();
            $table->date('tanggal_pemeriksaan');
            $table->string('usia_kehamilan', 50)->nullable();
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->decimal('lingkar_lengan_atas', 4, 1);
            $table->string('tekanan_darah', 20)->nullable();
            $table->decimal('kadar_hb', 4, 1)->nullable();
            $table->boolean('pemberian_ttd')->default(false);
            $table->enum('status_gizi', ['Normal', 'Risiko KEK', 'KEK']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ibu_growth_records');
    }
};
