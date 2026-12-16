<?php

namespace Database\Factories;

use App\Models\Balita;
use App\Models\Immunization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Immunization>
 */
class ImmunizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');
        $vaccines = [
            ['Hepatitis B (HB-0)', 'Dasar'],
            ['BCG', 'Dasar'],
            ['Polio', 'Dasar'],
            ['DPT-HB-Hib 1', 'Dasar'],
            ['PCV 1', 'Dasar'],
            ['Rotavirus 1', 'Dasar'],
            ['DPT-HB-Hib 2', 'Dasar'],
            ['Rotavirus 2', 'Dasar'],
            ['PCV 2', 'Dasar'],
            ['Polio 3', 'Dasar'],
            ['DPT-HB-Hib 3', 'Dasar'],
            ['IPV', 'Lanjutan'],
            ['Campak-Rubela (MR)', 'Tambahan'],
            ['DPT-HB-Hib Lanjutan', 'Lanjutan'],
            ['Polio 4', 'Lanjutan'],
        ];
        [$nama, $jenis] = $faker->randomElement($vaccines);
        $status = $faker->randomElement(['Sudah Diberikan', 'Terjadwal', 'Terlambat']);
        $birthDate = Carbon::instance($faker->dateTimeBetween('-5 years', '-2 months'));
        $givenDate = null;
        $nextDate = null;

        if ($status === 'Sudah Diberikan') {
            $givenDate = $faker->dateTimeBetween($birthDate, 'now');
        } elseif ($status === 'Terjadwal') {
            $nextDate = $faker->dateTimeBetween('+1 days', '+6 months');
        } else {
            $nextDate = $faker->dateTimeBetween('-6 months', '-1 day');
        }

        return [
            'balita_id' => Balita::factory(),
            'nama_imunisasi' => $nama,
            'jenis_imunisasi' => $jenis,
            'tanggal_pemberian' => $givenDate,
            'usia_pemberian' => $givenDate ? null : $faker->randomElement(['2 bulan', '4 bulan', '6 bulan', '9 bulan', '12 bulan']),
            'lokasi_pemberian' => $faker->randomElement(['Posyandu Melati', 'Puskesmas Kecamatan', 'Klinik Anak Sejahtera']),
            'tanggal_imunisasi_berikutnya' => $nextDate,
            'status' => $status,
            'catatan' => $faker->randomElement([
                'Balita dalam kondisi sehat dan imunisasi diberikan sesuai jadwal.',
                'Orang tua telah mendapat edukasi mengenai perawatan setelah imunisasi.',
                'Tidak ditemukan reaksi vaksin yang berbahaya.',
                'Jadwal ulang perlu dipantau pada kunjungan berikutnya.',
            ]),
        ];
    }
}
