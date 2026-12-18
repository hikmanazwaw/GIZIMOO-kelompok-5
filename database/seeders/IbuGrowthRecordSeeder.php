<?php

namespace Database\Seeders;

use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class IbuGrowthRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ibuHamils = IbuHamil::query()->orderBy('id')->limit(7)->get();

        if ($ibuHamils->count() < 7) {
            throw new RuntimeException('Seeder catatan gizi ibu hamil memerlukan tujuh data IbuHamil yang sudah tersedia.');
        }

        $records = [
            [24 * 7, 58.20, 158.00, 24.5, '110/70', 12.3, true, 'Normal', 'Pola makan seimbang dan konsumsi TTD terus dijaga.'],
            [28 * 7, 62.50, 160.00, 22.8, '115/75', 11.2, true, 'Risiko KEK', 'Perlu peningkatan asupan protein dan kontrol berkelanjutan.'],
            [16 * 7 + 2, 52.10, 155.00, 21.5, '118/76', 10.8, false, 'KEK', 'Disarankan memperbaiki frekuensi dan keragaman makanan.'],
            [20 * 7, 55.75, 162.00, 25.0, '120/80', 12.8, true, 'Normal', 'Konsumsi sayur, buah, dan sumber protein diperhatikan.'],
            [32 * 7, 68.40, 157.00, 23.7, '125/82', 12.1, true, 'Normal', 'Tetap menerapkan pola makan teratur dan minum TTD sesuai anjuran.'],
            [12 * 7, 49.90, 153.00, 22.9, '108/68', 11.0, true, 'Risiko KEK', 'Disarankan memperbanyak makanan bergizi dan melakukan kontrol lanjutan.'],
            [18 * 7, 57.30, 159.00, 24.1, '112/72', 12.0, true, 'Normal', 'Catatan simulasi untuk pemantauan rutin.'],
        ];

        foreach ($ibuHamils as $index => $ibuHamil) {
            if (IbuGrowthRecord::query()->where('ibu_hamil_id', $ibuHamil->id)->exists()) {
                continue;
            }

            [$daysAfterHpht, $weight, $height, $lila, $bloodPressure, $hb, $ttd, $status, $note] = $records[$index];
            $checkDate = Carbon::parse($ibuHamil->hpht)->addDays($daysAfterHpht);
            $checkDate = $checkDate->gt(now()) ? now()->copy()->subDay() : $checkDate;
            $checkDate = $checkDate->lt(Carbon::parse($ibuHamil->hpht))
                ? Carbon::parse($ibuHamil->hpht)
                : $checkDate;

            $days = max(0, Carbon::parse($ibuHamil->hpht)->diffInDays($checkDate, false));

            // Seluruh data berikut merupakan data simulasi, bukan diagnosis medis nyata.
            IbuGrowthRecord::query()->create([
                'ibu_hamil_id' => $ibuHamil->id,
                'tanggal_pemeriksaan' => $checkDate->toDateString(),
                'usia_kehamilan' => sprintf('%d minggu %d hari', intdiv($days, 7), $days % 7),
                'berat_badan' => $weight,
                'tinggi_badan' => $height,
                'lingkar_lengan_atas' => $lila,
                'tekanan_darah' => $bloodPressure,
                'kadar_hb' => $hb,
                'pemberian_ttd' => $ttd,
                'status_gizi' => $status,
                'catatan' => $note,
            ]);
        }
    }
}
