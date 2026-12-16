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
        Schema::create('immunizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balitas')->cascadeOnDelete();
            $table->string('nama_imunisasi', 100);
            $table->string('jenis_imunisasi', 50);
            $table->date('tanggal_pemberian')->nullable();
            $table->string('usia_pemberian', 50)->nullable();
            $table->string('lokasi_pemberian', 100)->nullable();
            $table->date('tanggal_imunisasi_berikutnya')->nullable();
            $table->enum('status', ['Sudah Diberikan', 'Terjadwal', 'Terlambat']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('immunizations');
    }
};
