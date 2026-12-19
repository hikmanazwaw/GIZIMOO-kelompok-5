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
        Schema::create('immunization_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 100);
            $table->enum('category', ['balita', 'ibu']);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('immunization_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('immunization_type_id')->constrained()->restrictOnDelete();
            $table->string('dose', 50);
            $table->string('record_name', 100);
            $table->string('record_type', 50);
            $table->unsignedSmallInteger('age_value');
            $table->enum('age_unit', ['jam', 'hari', 'minggu', 'bulan', 'tahun']);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('region', 120)->default('Nasional');
            $table->text('condition_note')->nullable();
            $table->string('guideline_version', 160);
            $table->string('source_title', 255);
            $table->string('source_url', 2048);
            $table->date('source_checked_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(
                ['immunization_type_id', 'dose', 'region', 'guideline_version'],
                'immunization_schedules_rule_unique',
            );
            $table->index(['is_active', 'sort_order']);
        });

        if (DB::connection()->pretending()) {
            return;
        }

        $sourceTitle = 'Jadwal Pemberian Imunisasi Rutin Lengkap - Seputar Imunisasi, Ayo Sehat Kementerian Kesehatan RI';
        $sourceUrl = 'https://ayosehat.kemkes.go.id/1000-hari-pertama-kehidupan/seputar-imunisasi';
        $checkedAt = '2026-12-19';
        $guidelineVersion = 'Ayo Sehat Kemenkes (diperiksa 19 Desember 2026)';

        $types = [
            ['code' => 'HB0', 'name' => 'Hepatitis B (HB0)', 'category' => 'balita', 'description' => 'Imunisasi hepatitis B dosis lahir.'],
            ['code' => 'BCG', 'name' => 'BCG', 'category' => 'balita', 'description' => 'Imunisasi BCG.'],
            ['code' => 'OPV', 'name' => 'Polio Tetes (OPV)', 'category' => 'balita', 'description' => 'Imunisasi polio oral bOPV.'],
            ['code' => 'DPT_HB_HIB', 'name' => 'DPT-HB-Hib', 'category' => 'balita', 'description' => 'Imunisasi DPT-HB-Hib.'],
            ['code' => 'PCV', 'name' => 'PCV', 'category' => 'balita', 'description' => 'Imunisasi pneumokokus konjugat.'],
            ['code' => 'ROTAVIRUS', 'name' => 'Rotavirus', 'category' => 'balita', 'description' => 'Imunisasi rotavirus.'],
            ['code' => 'IPV', 'name' => 'Polio Suntik (IPV)', 'category' => 'balita', 'description' => 'Imunisasi polio suntik.'],
            ['code' => 'MR', 'name' => 'Campak Rubela (MR)', 'category' => 'balita', 'description' => 'Imunisasi campak rubela.'],
            ['code' => 'JE', 'name' => 'Japanese Encephalitis (JE)', 'category' => 'balita', 'description' => 'Hanya untuk wilayah endemis sesuai kebijakan daerah dan tenaga kesehatan.'],
            ['code' => 'TD', 'name' => 'Td/Tetanus', 'category' => 'ibu', 'description' => 'Status dan tindak lanjut harus ditentukan melalui skrining serta verifikasi tenaga kesehatan.'],
        ];

        foreach ($types as $type) {
            DB::table('immunization_types')->insertOrIgnore([
                ...$type,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $typeIds = DB::table('immunization_types')->pluck('id', 'code');
        $rules = [
            ['HB0', 'HB0', 'Hepatitis B (HB-0)', 'Dasar', 24, 'jam', 0],
            ['BCG', '1', 'BCG', 'Dasar', 1, 'bulan', 10],
            ['OPV', '1', 'Polio 1', 'Dasar', 1, 'bulan', 20],
            ['OPV', '2', 'Polio 2', 'Dasar', 2, 'bulan', 21],
            ['OPV', '3', 'Polio 3', 'Dasar', 3, 'bulan', 22],
            ['OPV', '4', 'Polio 4', 'Dasar', 4, 'bulan', 23],
            ['DPT_HB_HIB', '1', 'DPT-HB-Hib 1', 'Dasar', 2, 'bulan', 30],
            ['DPT_HB_HIB', '2', 'DPT-HB-Hib 2', 'Dasar', 3, 'bulan', 31],
            ['DPT_HB_HIB', '3', 'DPT-HB-Hib 3', 'Dasar', 4, 'bulan', 32],
            ['DPT_HB_HIB', '4', 'DPT-HB-Hib Lanjutan', 'Lanjutan', 18, 'bulan', 33],
            ['PCV', '1', 'PCV 1', 'Dasar', 2, 'bulan', 40],
            ['PCV', '2', 'PCV 2', 'Dasar', 3, 'bulan', 41],
            ['PCV', '3', 'PCV 3', 'Lanjutan', 12, 'bulan', 42],
            ['ROTAVIRUS', '1', 'Rotavirus 1', 'Dasar', 2, 'bulan', 50],
            ['ROTAVIRUS', '2', 'Rotavirus 2', 'Dasar', 3, 'bulan', 51],
            ['ROTAVIRUS', '3', 'Rotavirus 3', 'Dasar', 4, 'bulan', 52],
            ['IPV', '1', 'IPV', 'Dasar', 4, 'bulan', 60],
            ['IPV', '2', 'IPV 2', 'Lanjutan', 9, 'bulan', 61],
            ['MR', '1', 'Campak-Rubela (MR)', 'Dasar', 9, 'bulan', 70],
            ['MR', '2', 'Campak-Rubela (MR) Lanjutan', 'Lanjutan', 18, 'bulan', 71],
            ['JE', '1', 'Japanese Encephalitis (JE)', 'Tambahan', 10, 'bulan', 80],
        ];

        foreach ($rules as [$typeCode, $dose, $recordName, $recordType, $ageValue, $ageUnit, $sortOrder]) {
            $isRegionalRule = $typeCode === 'JE';

            DB::table('immunization_schedules')->insertOrIgnore([
                'immunization_type_id' => $typeIds[$typeCode],
                'dose' => $dose,
                'record_name' => $recordName,
                'record_type' => $recordType,
                'age_value' => $ageValue,
                'age_unit' => $ageUnit,
                'sort_order' => $sortOrder,
                'region' => $isRegionalRule ? 'Wilayah endemis JE' : 'Nasional',
                'condition_note' => $isRegionalRule
                    ? 'Hanya di wilayah endemis JE dan setelah dikonfirmasi tenaga kesehatan.'
                    : null,
                'guideline_version' => $guidelineVersion,
                'source_title' => $sourceTitle,
                'source_url' => $sourceUrl,
                'source_checked_at' => $checkedAt,
                'is_active' => ! $isRegionalRule,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('immunization_schedules');
        Schema::dropIfExists('immunization_types');
    }
};
