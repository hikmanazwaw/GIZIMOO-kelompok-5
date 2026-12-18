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
        Schema::table('immunizations', function (Blueprint $table) {
            $table->string('dosis', 50)->nullable()->after('jenis_imunisasi');
            $table->date('tanggal_jadwal')->nullable()->after('tanggal_imunisasi_berikutnya');
            $table->unsignedTinyInteger('pengingat_hari')->nullable()->after('tanggal_jadwal');
            $table->unique(['balita_id', 'nama_imunisasi', 'dosis'], 'immunizations_dose_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('immunizations', function (Blueprint $table) {
            $table->dropUnique('immunizations_dose_unique');
            $table->dropColumn(['dosis', 'tanggal_jadwal', 'pengingat_hari']);
        });
    }
};
