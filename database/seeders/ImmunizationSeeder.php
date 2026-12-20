<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Immunization;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;
use RuntimeException;

class ImmunizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $balitas = $simulationPosyandu->balitas()
            ->orderBy('nik_anak')
            ->get();

        if ($balitas->count() !== 15) {
            throw new RuntimeException('Seeder imunisasi balita memerlukan 15 profil simulasi balita.');
        }

        foreach ($balitas as $index => $balita) {
            $birthDate = $balita->tanggal_lahir;
            $immunizations = [
                [
                    'name' => 'Hepatitis B (HB-0)',
                    'type' => 'Dasar',
                    'dose' => 'HB-0',
                    'scheduledDate' => $birthDate->copy(),
                    'status' => 'Sudah Diberikan',
                    'givenDate' => $birthDate->copy(),
                ],
                [
                    'name' => 'BCG',
                    'type' => 'Dasar',
                    'dose' => 'BCG-1',
                    'scheduledDate' => $birthDate->copy()->addMonth(),
                    'status' => 'Sudah Diberikan',
                    'givenDate' => $birthDate->copy()->addMonth(),
                ],
            ];
            $age = $birthDate->diff(now());
            $ageInMonths = ($age->y * 12) + $age->m;
            $mrDate = $birthDate->copy()->addMonths(9);
            $mrStatus = $ageInMonths < 9
                ? 'Terjadwal'
                : ($index % 2 === 0 ? 'Sudah Diberikan' : 'Terlambat');

            $immunizations[] = [
                'name' => 'Campak-Rubela (MR)',
                'type' => 'Tambahan',
                'dose' => 'MR-1',
                'scheduledDate' => $mrDate,
                'status' => $mrStatus,
                'givenDate' => $mrStatus === 'Sudah Diberikan' ? $mrDate->copy() : null,
            ];

            foreach ($immunizations as $immunization) {
                $scheduledDate = $immunization['scheduledDate'];
                $givenDate = $immunization['givenDate'];

                Immunization::query()->updateOrCreate(
                    [
                        'balita_id' => $balita->getKey(),
                        'nama_imunisasi' => $immunization['name'],
                        'dosis' => $immunization['dose'],
                    ],
                    [
                        'jenis_imunisasi' => $immunization['type'],
                        'tanggal_jadwal' => $scheduledDate->toDateString(),
                        'tanggal_pemberian' => $givenDate?->toDateString(),
                        'usia_pemberian' => $givenDate === null
                            ? null
                            : $birthDate->diff($givenDate)->m.' bulan',
                        'lokasi_pemberian' => 'Posyandu Simulasi GIZIMOO',
                        'tanggal_imunisasi_berikutnya' => $givenDate === null
                            ? $scheduledDate->toDateString()
                            : null,
                        'pengingat_hari' => $immunization['status'] === 'Terjadwal' ? 7 : null,
                        'status' => $immunization['status'],
                        'catatan' => 'DATA SIMULASI untuk pengujian jadwal, bukan catatan pemberian nyata.',
                    ],
                );
            }
        }
    }
}
