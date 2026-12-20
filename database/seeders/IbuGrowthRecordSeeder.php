<?php

namespace Database\Seeders;

use App\Models\IbuGrowthRecord;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;
use RuntimeException;

class IbuGrowthRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $ibuHamils = $simulationPosyandu->ibuHamils()
            ->orderBy('nik_ibu')
            ->get();

        if ($ibuHamils->count() !== 7) {
            throw new RuntimeException('Seeder pemeriksaan ibu hamil memerlukan tujuh profil simulasi.');
        }

        foreach ($ibuHamils as $index => $ibuHamil) {
            $elapsedDays = (int) $ibuHamil->hpht->diffInDays(now());
            $currentGestationalWeeks = intdiv($elapsedDays, 7);

            for ($period = 0; $period < 4; $period++) {
                $gestationalWeeks = $currentGestationalWeeks - 6 + ($period * 2);
                $checkDate = $ibuHamil->hpht->copy()->addWeeks($gestationalWeeks);
                $weight = (float) $ibuHamil->berat_badan_awal + (($period * 0.3) + (($index % 3) * 0.1));

                IbuGrowthRecord::query()->updateOrCreate(
                    [
                        'ibu_hamil_id' => $ibuHamil->getKey(),
                        'tanggal_pemeriksaan' => $checkDate,
                    ],
                    [
                        'usia_kehamilan' => $gestationalWeeks.' minggu 0 hari',
                        'berat_badan' => round($weight, 2),
                        'tinggi_badan' => $ibuHamil->tinggi_badan,
                        'lingkar_lengan_atas' => 24.0 + (($index % 4) * 0.4),
                        'tekanan_darah' => ['110/70', '112/72', '114/74', '116/76'][$period],
                        'kadar_hb' => 11.5 + (($index % 3) * 0.2),
                        'pemberian_ttd' => true,
                        'status_gizi' => 'Normal',
                        'catatan' => 'DATA SIMULASI untuk uji pencatatan, bukan diagnosis atau arahan medis.',
                    ],
                );
            }
        }
    }
}
