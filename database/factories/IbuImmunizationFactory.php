<?php

namespace Database\Factories;

use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IbuImmunization>
 */
class IbuImmunizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');
        $status = $faker->randomElement(['Sudah Diberikan', 'Terjadwal', 'Terlambat']);
        $givenDate = null;
        $nextDate = null;

        if ($status === 'Sudah Diberikan') {
            $givenDate = $faker->dateTimeBetween('-8 months', 'now');
        } elseif ($status === 'Terjadwal') {
            $nextDate = $faker->dateTimeBetween('+1 day', '+6 months');
        } else {
            $nextDate = $faker->dateTimeBetween('-6 months', '-1 day');
        }

        return [
            'ibu_hamil_id' => IbuHamil::factory(),
            'nama_imunisasi' => $faker->randomElement(['Td1', 'Td2', 'Td3', 'Td4', 'Td5', 'Vaksin Influenza', 'Vaksin COVID-19']),
            'jenis_imunisasi' => $faker->randomElement(['Td', 'Influenza', 'COVID-19']),
            'tanggal_pemberian' => $givenDate,
            'usia_kehamilan_saat_imunisasi' => $givenDate
                ? $faker->randomElement(['12 minggu', '20 minggu', '24 minggu', '28 minggu', '32 minggu'])
                : null,
            'lokasi_pemberian' => $faker->randomElement(['Posyandu Melati', 'Puskesmas Kecamatan', 'Klinik Ibu dan Anak']),
            'tanggal_imunisasi_berikutnya' => $nextDate,
            'status' => $status,
            'catatan' => 'Data simulasi; catatan ini bukan rekomendasi klinis.',
        ];
    }
}
