<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Immunization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class ImmunizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recordsToCreate = max(0, 15 - Immunization::query()->count());

        if ($recordsToCreate === 0) {
            return;
        }

        $balitas = Balita::query()->orderBy('id')->get();

        if ($balitas->isEmpty()) {
            throw new RuntimeException('Seeder Riwayat Imunisasi memerlukan data Balita yang sudah tersedia.');
        }

        $vaccines = [
            ['Hepatitis B (HB-0)', 'Dasar', 0],
            ['BCG', 'Dasar', 1],
            ['Polio 1', 'Dasar', 1],
            ['DPT-HB-Hib 1', 'Dasar', 2],
            ['Rotavirus 1', 'Dasar', 2],
            ['PCV 1', 'Dasar', 2],
            ['DPT-HB-Hib 2', 'Dasar', 4],
            ['Polio 2', 'Dasar', 4],
            ['PCV 2', 'Dasar', 4],
            ['DPT-HB-Hib 3', 'Dasar', 6],
            ['Polio 3', 'Dasar', 6],
            ['IPV', 'Lanjutan', 8],
            ['Campak-Rubela (MR)', 'Tambahan', 9],
            ['DPT-HB-Hib Lanjutan', 'Lanjutan', 18],
            ['Polio 4', 'Lanjutan', 24],
        ];
        $locations = ['Posyandu Melati', 'Puskesmas Kecamatan', 'Klinik Anak Sejahtera'];
        $statuses = ['Sudah Diberikan', 'Sudah Diberikan', 'Sudah Diberikan', 'Terjadwal', 'Terlambat'];

        foreach ($balitas as $index => $balita) {
            if ($recordsToCreate === 0) {
                break;
            }

            if ($balita->immunizations()->exists()) {
                continue;
            }

            [$name, $type, $ageMonths] = $vaccines[$index];
            $status = $statuses[$index % count($statuses)];
            $birthDate = Carbon::parse($balita->tanggal_lahir);
            $givenDate = null;
            $nextDate = null;

            if ($status === 'Sudah Diberikan') {
                $givenDate = $birthDate->copy()->addMonths($ageMonths);
                if ($givenDate->gt(now())) {
                    $givenDate = now()->copy();
                }
            } elseif ($status === 'Terjadwal') {
                $nextDate = now()->copy()->addMonths(1 + ($index % 4));
            } else {
                $nextDate = now()->copy()->subMonths(1 + ($index % 3));
            }

            Immunization::query()->create([
                'balita_id' => $balita->id,
                'nama_imunisasi' => $name,
                'jenis_imunisasi' => $type,
                'tanggal_pemberian' => $givenDate?->toDateString(),
                'usia_pemberian' => $givenDate ? $this->formatAge($birthDate, $givenDate) : $ageMonths.' bulan',
                'lokasi_pemberian' => $locations[$index % count($locations)],
                'tanggal_imunisasi_berikutnya' => $nextDate?->toDateString(),
                'status' => $status,
                'catatan' => [
                    'Balita dalam kondisi sehat dan imunisasi diberikan sesuai jadwal.',
                    'Orang tua telah mendapat edukasi mengenai perawatan setelah imunisasi.',
                    'Tidak ditemukan reaksi vaksin yang berbahaya.',
                    'Jadwal imunisasi berikutnya perlu dipantau pada kunjungan posyandu.',
                ][$index % 4],
            ]);
            $recordsToCreate--;
        }
    }

    private function formatAge(Carbon $birthDate, Carbon $date): string
    {
        $age = $birthDate->diff($date);
        $months = ($age->y * 12) + $age->m;

        return $months.' bulan';
    }
}
