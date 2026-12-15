<?php

namespace Database\Factories;

use App\Models\Balita;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Balita>
 */
class BalitaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');

        return [
            'nama_anak' => $faker->name(),
            'jenis_kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
            'tanggal_lahir' => $faker->dateTimeBetween(now()->subYears(5), now())->format('Y-m-d'),
            'nama_ibu' => $faker->name('female'),
            'nik_anak' => function (array $attributes) use ($faker): string {
                $tanggalLahir = Carbon::parse($attributes['tanggal_lahir']);
                $hariLahir = (int) $tanggalLahir->format('d');

                if ($attributes['jenis_kelamin'] === 'Perempuan') {
                    $hariLahir += 40;
                }

                $kodeWilayah = $faker->randomElement([
                    '350601',
                    '350602',
                    '357101',
                    '357102',
                    '357103',
                ]);
                $nomorUrut = $faker->unique()->numberBetween(0, 9999);

                return $kodeWilayah
                    .sprintf('%02d', $hariLahir)
                    .$tanggalLahir->format('my')
                    .sprintf('%04d', $nomorUrut);
            },
        ];
    }
}
