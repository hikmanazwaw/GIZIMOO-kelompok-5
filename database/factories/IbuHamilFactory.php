<?php

namespace Database\Factories;

use App\Models\IbuHamil;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<IbuHamil>
 */
class IbuHamilFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');
        $hpht = Carbon::instance($faker->dateTimeBetween(now()->subDays(280), now()));
        $hpl = $hpht->copy()->addDays(280);
        $tanggalLahir = $faker->dateTimeBetween(now()->subYears(55), now()->subYears(15))->format('Y-m-d');
        $status = $faker->randomElement(['Hamil', 'Hamil', 'Hamil', 'Melahirkan', 'Selesai']);

        return [
            'nik_ibu' => (string) $faker->unique()->numberBetween(1000000000000000, 9999999999999999),
            'nama_ibu' => $faker->name('female'),
            'tanggal_lahir' => $tanggalLahir,
            'alamat' => $faker->address(),
            'no_hp' => '08'.$faker->numerify('##########'),
            'nama_suami' => $faker->optional()->name('male'),
            'kehamilan_ke' => $faker->numberBetween(1, 3),
            'hpht' => $hpht->format('Y-m-d'),
            'hpl' => $hpl->format('Y-m-d'),
            'golongan_darah' => $faker->optional()->randomElement(['A', 'B', 'AB', 'O']),
            'berat_badan_awal' => $faker->randomFloat(2, 45, 75),
            'tinggi_badan' => $faker->randomFloat(2, 150, 170),
            'status_kehamilan' => $status,
            'catatan' => $faker->randomElement([
                'Ibu rutin meminum tablet tambah darah.',
                'Disarankan kontrol kesehatan secara berkala.',
                'Riwayat kehamilan sebelumnya berjalan baik.',
                'Perlu meningkatkan asupan makanan bergizi.',
                null,
            ]),
        ];
    }
}
