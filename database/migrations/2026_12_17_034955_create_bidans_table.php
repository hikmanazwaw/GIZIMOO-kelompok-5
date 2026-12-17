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
        Schema::create('bidans', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_bidan', 100);
            $table->string('nomor_str', 30)->nullable()->unique();
            $table->string('nomor_sipb', 30)->nullable()->unique();
            $table->string('no_telepon', 20);
            $table->string('email', 100)->nullable()->unique();
            $table->string('tempat_praktik', 100);
            $table->text('alamat')->nullable();
            $table->string('jadwal_praktik', 150)->nullable();
            $table->enum('status_aktif', ['Aktif', 'Nonaktif', 'Cuti'])->default('Aktif');
            $table->string('foto', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bidans');
    }
};
