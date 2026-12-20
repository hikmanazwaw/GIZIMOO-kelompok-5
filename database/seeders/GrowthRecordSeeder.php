<?php

namespace Database\Seeders;

use App\Models\GrowthRecord;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;
use RuntimeException;

class GrowthRecordSeeder extends Seeder
{
    public function run(): void
    {
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $balitas = $simulationPosyandu->balitas()
            ->orderBy('nik_anak')
            ->get();

        if ($balitas->count() !== 15) {
            throw new RuntimeException('Seeder pengukuran balita memerlukan 15 profil simulasi balita.');
        }

        foreach ($balitas as $index => $balita) {
            $birthDate = $balita->tanggal_lahir;

            for ($period = 0; $period < 5; $period++) {
                $checkDate = now()->startOfMonth()->subMonths(4 - $period)->addDays(14);
                $age = $birthDate->diff($checkDate);
                $ageInMonths = ($age->y * 12) + $age->m;
                $weight = 3.2
                    + (min($ageInMonths, 12) * 0.45)
                    + (min(max($ageInMonths - 12, 0), 12) * 0.25)
                    + (max($ageInMonths - 24, 0) * 0.17)
                    + (($index % 4) * 0.15);
                $height = 50
                    + (min($ageInMonths, 12) * 2.1)
                    + min(max($ageInMonths - 12, 0), 12)
                    + (max($ageInMonths - 24, 0) * 0.65)
                    + (($index % 3) * 0.4);
                $headCircumference = 34
                    + (min($ageInMonths, 12) * 0.8)
                    + (min(max($ageInMonths - 12, 0), 12) * 0.2)
                    + (max($ageInMonths - 24, 0) * 0.05)
                    + (($index % 5) * 0.1);

                GrowthRecord::query()->updateOrCreate(
                    [
                        'balita_id' => $balita->getKey(),
                        'tanggal_pemeriksaan' => $checkDate,
                    ],
                    [
                        'berat_badan' => round($weight, 2),
                        'tinggi_badan' => round($height, 2),
                        'lingkar_kepala' => round($headCircumference, 2),
                        'status_gizi' => 'Gizi Baik',
                        'catatan' => 'DATA SIMULASI untuk uji pemantauan, bukan penilaian klinis.',
                    ],
                );
            }
        }
    }
}
