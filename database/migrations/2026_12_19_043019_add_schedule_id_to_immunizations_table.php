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
            $table->unsignedBigInteger('immunization_schedule_id')->nullable();
            $table->unique(
                ['balita_id', 'immunization_schedule_id'],
                'immunizations_schedule_rule_unique',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('immunizations', function (Blueprint $table) {
            $table->dropUnique('immunizations_schedule_rule_unique');
            $table->dropColumn('immunization_schedule_id');
        });
    }
};
