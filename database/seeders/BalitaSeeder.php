<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;

class BalitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = [
            ['Aksa Wening', 'Laki-laki', 6, 'Nirmala Puspasari'],
            ['Laras Sembada', 'Perempuan', 8, 'Ratih Pramesti'],
            ['Bima Arunika', 'Laki-laki', 10, 'Diah Wulandari'],
            ['Kirana Maheswari', 'Perempuan', 12, 'Ratri Kinasih'],
            ['Raka Nawasena', 'Laki-laki', 15, 'Sekar Pertiwi'],
            ['Nara Candrakala', 'Perempuan', 18, 'Larasati Wening'],
            ['Damar Pradipta', 'Laki-laki', 21, 'Ayu Prameswari'],
            ['Tara Kinasih', 'Perempuan', 24, 'Intan Puspaningrum'],
            ['Jati Wiratama', 'Laki-laki', 27, 'Citra Anggraini'],
            ['Sora Anindita', 'Perempuan', 30, 'Maya Kusumadewi'],
            ['Ranu Adikara', 'Laki-laki', 33, 'Puspa Maharani'],
            ['Lumi Prameswari', 'Perempuan', 36, 'Nadia Kurniasih'],
            ['Kavi Satyana', 'Laki-laki', 42, 'Wening Lestari'],
            ['Mira Arunika', 'Perempuan', 48, 'Dara Puspita'],
            ['Raya Mahardika', 'Laki-laki', 59, 'Sari Wulandari'],
        ];
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();

        foreach ($profiles as $index => [$name, $gender, $ageInMonths, $motherName]) {
            $birthDate = now()->startOfDay()->subMonths($ageInMonths)->subDays($index);
            $nik = sprintf(
                '3506%02d%02d%s%04d',
                $index + 1,
                (int) $birthDate->format('d') + ($gender === 'Perempuan' ? 40 : 0),
                $birthDate->format('my'),
                $index + 1,
            );

            Balita::query()->updateOrCreate(
                [
                    'nama_anak' => $name,
                    'posyandu_id' => $simulationPosyandu->getKey(),
                ],
                [
                    'nik_anak' => $nik,
                    'jenis_kelamin' => $gender,
                    'tanggal_lahir' => $birthDate->toDateString(),
                    'nama_ibu' => $motherName,
                    'is_public' => true,
                ],
            );
        }
    }
}
