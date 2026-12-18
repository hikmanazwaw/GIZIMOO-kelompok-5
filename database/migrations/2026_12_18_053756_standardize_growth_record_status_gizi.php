<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('growth_records')
            ->whereIn('status_gizi_sumber', ['Gizi baik', 'Gizi buruk', 'Gizi kurang', 'Gizi lebih'])
            ->get(['id', 'status_gizi_sumber'])
            ->each(function (object $record): void {
                $statuses = [
                    'Gizi baik' => 'Gizi Baik',
                    'Gizi buruk' => 'Gizi Buruk',
                    'Gizi kurang' => 'Gizi Kurang',
                    'Gizi lebih' => 'Gizi Lebih',
                ];

                DB::table('growth_records')
                    ->where('id', $record->id)
                    ->update(['status_gizi' => $statuses[$record->status_gizi_sumber]]);
            });

        DB::table('growth_records')
            ->whereNotIn('status_gizi', ['Gizi Baik', 'Gizi Buruk', 'Gizi Kurang', 'Gizi Lebih'])
            ->update(['status_gizi' => 'Gizi Baik']);

        Schema::table('growth_records', function (Blueprint $table) {
            $table->enum('status_gizi', ['Gizi Baik', 'Gizi Buruk', 'Gizi Kurang', 'Gizi Lebih'])
                ->nullable(false)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('growth_records', function (Blueprint $table) {
            $table->string('status_gizi')->nullable(false)->change();
        });
    }
};
