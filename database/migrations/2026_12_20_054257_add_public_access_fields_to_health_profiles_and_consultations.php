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
        Schema::table('balitas', function (Blueprint $table): void {
            $table->boolean('is_public')->default(false)->index();
        });

        Schema::table('ibu_hamils', function (Blueprint $table): void {
            $table->boolean('is_public')->default(false)->index();
        });

        Schema::table('consultations', function (Blueprint $table): void {
            $table->string('family_contact', 30)->nullable()->after('family_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table): void {
            $table->dropColumn('family_contact');
        });

        Schema::table('ibu_hamils', function (Blueprint $table): void {
            $table->dropIndex(['is_public']);
            $table->dropColumn('is_public');
        });

        Schema::table('balitas', function (Blueprint $table): void {
            $table->dropIndex(['is_public']);
            $table->dropColumn('is_public');
        });
    }
};
