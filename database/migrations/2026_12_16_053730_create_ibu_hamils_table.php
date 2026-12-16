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
        Schema::create('ibu_hamils', function (Blueprint $table) {
            $table->id();
            $table->string('nik_ibu', 16)->unique();
            $table->string('nama_ibu', 100);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->string('nama_suami', 100)->nullable();
            $table->unsignedTinyInteger('kehamilan_ke');
            $table->date('hpht');
            $table->date('hpl');
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O'])->nullable();
            $table->decimal('berat_badan_awal', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->enum('status_kehamilan', ['Hamil', 'Melahirkan', 'Selesai']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ibu_hamils');
    }
};
