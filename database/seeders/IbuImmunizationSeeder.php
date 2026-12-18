<?php

namespace Database\Seeders;

use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class IbuImmunizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ibuHamils = IbuHamil::query()->orderBy('id')->limit(7)->get();

        if ($ibuHamils->count() < 7) {
            throw new RuntimeException('Seeder Imunisasi Ibu Hamil memerlukan tujuh data IbuHamil yang sudah tersedia.');
        }

        $records = [
            ['Td1', 'Td', 'Sudah Diberikan', 12 * 7, null, 'Posyandu Melati', 'Data simulasi: riwayat pemberian dicatat berdasarkan data latihan.'],
            ['Td2', 'Td', 'Sudah Diberikan', 20 * 7, null, 'Puskesmas Kecamatan', 'Data simulasi, bukan rekomendasi klinis.'],
            ['Td3', 'Td', 'Terjadwal', null, 1, 'Posyandu Melati', 'Jadwal simulasi untuk kunjungan berikutnya.'],
            ['Td4', 'Td', 'Terlambat', null, -1, 'Puskesmas Kecamatan', 'Jadwal simulasi telah melewati hari ini dan pemberian belum tercatat.'],
            ['Vaksin Influenza', 'Influenza', 'Sudah Diberikan', 28 * 7, null, 'Klinik Ibu dan Anak', 'Data simulasi untuk latihan pencatatan.'],
            ['Vaksin COVID-19', 'COVID-19', 'Terjadwal', null, 2, 'Puskesmas Kota', 'Jadwal simulasi sesuai catatan kader, bukan rekomendasi medis.'],
            ['Td5', 'Td', 'Terjadwal', null, 1, 'Posyandu Melati', 'Jadwal simulasi untuk latihan pencatatan.'],
        ];

        foreach ($ibuHamils as $index => $ibuHamil) {
            if (IbuImmunization::query()->where('ibu_hamil_id', $ibuHamil->id)->exists()) {
                continue;
            }

            [$name, $jenis, $status, $daysAfterHpht, $monthsOffset, $location, $note] = $records[$index];
            $givenDate = null;
            $nextDate = null;

            if ($status === 'Sudah Diberikan') {
                $givenDate = Carbon::parse($ibuHamil->hpht)->addDays((int) $daysAfterHpht);
                if ($givenDate->gt(now())) {
                    $givenDate = now()->copy()->subDays(1);
                }
                if ($givenDate->lt(Carbon::parse($ibuHamil->hpht))) {
                    $givenDate = Carbon::parse($ibuHamil->hpht);
                }
            } elseif ($status === 'Terjadwal') {
                $nextDate = now()->copy()->addMonths((int) $monthsOffset);
            } else {
                $nextDate = now()->copy()->subMonths(abs((int) $monthsOffset));
            }

            $age = $givenDate
                ? $this->formatPregnancyAge(Carbon::parse($ibuHamil->hpht), $givenDate)
                : null;

            IbuImmunization::query()->create([
                'ibu_hamil_id' => $ibuHamil->id,
                'nama_imunisasi' => $name,
                'jenis_imunisasi' => $jenis,
                'tanggal_pemberian' => $givenDate?->toDateString(),
                'usia_kehamilan_saat_imunisasi' => $age,
                'lokasi_pemberian' => $location,
                'tanggal_imunisasi_berikutnya' => $nextDate?->toDateString(),
                'status' => $status,
                'catatan' => $note,
            ]);
        }
    }

    private function formatPregnancyAge(Carbon $hpht, Carbon $givenDate): string
    {
        $days = max(0, $hpht->diffInDays($givenDate, false));

        return sprintf('%d minggu %d hari', intdiv($days, 7), $days % 7);
    }
}
