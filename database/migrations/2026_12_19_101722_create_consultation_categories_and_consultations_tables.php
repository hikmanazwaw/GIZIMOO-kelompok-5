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
        Schema::create('consultation_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120)->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        DB::table('consultation_categories')->insert([
            [
                'slug' => 'kehamilan',
                'name' => 'Konsultasi Kehamilan',
                'description' => 'Pertanyaan dan tindak lanjut kesehatan selama kehamilan.',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'kesehatan-balita',
                'name' => 'Konsultasi Kesehatan Balita',
                'description' => 'Pertanyaan mengenai kesehatan dan perawatan balita.',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'imunisasi',
                'name' => 'Konsultasi Imunisasi',
                'description' => 'Pertanyaan tentang jadwal dan riwayat imunisasi.',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'gizi',
                'name' => 'Konsultasi Gizi',
                'description' => 'Pertanyaan mengenai gizi ibu dan anak.',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Schema::create('consultations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('family_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('family_name', 255);
            $table->foreignId('bidan_id')->constrained('bidans')->restrictOnDelete();
            $table->foreignId('consultation_category_id')
                ->constrained('consultation_categories')
                ->restrictOnDelete();
            $table->foreignId('balita_id')->nullable()->constrained()->nullOnDelete();
            $table->string('balita_name', 100)->nullable();
            $table->foreignId('ibu_hamil_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ibu_hamil_name', 100)->nullable();
            $table->string('topic', 150);
            $table->text('description');
            $table->string('method', 20)->default('pesan');
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['family_user_id', 'created_at']);
            $table->index(['bidan_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('consultation_categories');
    }
};
