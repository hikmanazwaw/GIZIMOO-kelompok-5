<?php

namespace Database\Seeders;

use App\Models\IbuHamil;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;

class IbuHamilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = [
            ['Nirmala Puspasari', 22, 12, 50.20, 153.0, 'O'],
            ['Ratih Pramesti', 25, 16, 54.10, 156.0, 'A'],
            ['Diah Wulandari', 27, 20, 58.35, 159.0, 'B'],
            ['Ratri Kinasih', 29, 24, 61.40, 161.0, 'AB'],
            ['Sekar Pertiwi', 31, 28, 55.80, 155.0, 'O'],
            ['Larasati Wening', 33, 32, 63.25, 164.0, 'A'],
            ['Ayu Prameswari', 35, 36, 59.70, 158.0, 'B'],
        ];
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();

        foreach ($profiles as $index => [$name, $age, $gestationalWeeks, $weight, $height, $bloodType]) {
            $hpht = now()->startOfDay()->subWeeks($gestationalWeeks);
            $nik = sprintf('000000000000%04d', $index + 1);

            IbuHamil::query()->updateOrCreate(
                ['nik_ibu' => $nik],
                [
                    'nama_ibu' => $name,
                    'tanggal_lahir' => now()->startOfDay()->subYears($age)->toDateString(),
                    'alamat' => 'Jl. Contoh Simulasi No. '.($index + 1).', Kelurahan Uji, Kecamatan Contoh',
                    'no_hp' => str_pad((string) ($index + 1), 11, '0', STR_PAD_LEFT),
                    'nama_suami' => 'Pasangan Simulasi '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'kehamilan_ke' => ($index % 3) + 1,
                    'hpht' => $hpht->toDateString(),
                    'hpl' => $hpht->copy()->addDays(280)->toDateString(),
                    'golongan_darah' => $bloodType,
                    'berat_badan_awal' => $weight,
                    'tinggi_badan' => $height,
                    'status_kehamilan' => 'Hamil',
                    'catatan' => 'DATA SIMULASI, bukan data pasien dan bukan rekomendasi medis.',
                    'posyandu_id' => $simulationPosyandu->getKey(),
                    'is_public' => true,
                ],
            );
        }
    }
}
