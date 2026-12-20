<?php

namespace Database\Seeders;

use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;
use RuntimeException;

class IbuImmunizationSeeder extends Seeder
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
            throw new RuntimeException('Seeder imunisasi ibu hamil memerlukan tujuh profil simulasi.');
        }

        foreach ($ibuHamils as $index => $ibuHamil) {
            $elapsedDays = (int) $ibuHamil->hpht->diffInDays(now());
            $currentGestationalWeeks = intdiv($elapsedDays, 7);
            $doses = [
                ['Td1', 8, 'Sudah Diberikan'],
                [
                    'Td2',
                    14,
                    $currentGestationalWeeks < 16
                        ? 'Terjadwal'
                        : ($index % 2 === 0 ? 'Sudah Diberikan' : 'Terlambat'),
                ],
                [
                    'Td3',
                    22,
                    $currentGestationalWeeks < 24
                        ? 'Terjadwal'
                        : ($index % 2 === 0 ? 'Sudah Diberikan' : 'Terlambat'),
                ],
            ];

            foreach ($doses as [$dose, $gestationalWeek, $status]) {
                $scheduledDate = $ibuHamil->hpht->copy()->addWeeks($gestationalWeek);
                $givenDate = $status === 'Sudah Diberikan' ? $scheduledDate->copy() : null;

                IbuImmunization::query()->updateOrCreate(
                    [
                        'ibu_hamil_id' => $ibuHamil->getKey(),
                        'nama_imunisasi' => 'Imunisasi Td Simulasi',
                        'dosis' => $dose,
                    ],
                    [
                        'jenis_imunisasi' => 'Td',
                        'tanggal_jadwal' => $scheduledDate->toDateString(),
                        'tanggal_pemberian' => $givenDate?->toDateString(),
                        'usia_kehamilan_saat_imunisasi' => $givenDate === null
                            ? null
                            : $gestationalWeek.' minggu 0 hari',
                        'lokasi_pemberian' => 'Posyandu Simulasi GIZIMOO',
                        'tanggal_imunisasi_berikutnya' => $givenDate === null
                            ? $scheduledDate->toDateString()
                            : null,
                        'pengingat_hari' => $status === 'Terjadwal' ? 7 : null,
                        'status' => $status,
                        'catatan' => 'DATA SIMULASI untuk uji pencatatan, bukan rekomendasi imunisasi klinis.',
                    ],
                );
            }
        }
    }
}
