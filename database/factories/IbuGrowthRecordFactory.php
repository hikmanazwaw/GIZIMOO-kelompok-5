<?php

namespace Database\Factories;

use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IbuGrowthRecord>
 */
class IbuGrowthRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lila = fake()->randomFloat(1, 21.0, 28.0);

        return [
            'ibu_hamil_id' => IbuHamil::factory(),
            'tanggal_pemeriksaan' => fake()->dateTimeBetween('-120 days', 'now')->format('Y-m-d'),
            'usia_kehamilan' => fake()->numberBetween(8, 36).' minggu '.fake()->numberBetween(0, 6).' hari',
            'berat_badan' => fake()->randomFloat(2, 45, 95),
            'tinggi_badan' => fake()->optional()->randomFloat(2, 150, 170),
            'lingkar_lengan_atas' => $lila,
            'tekanan_darah' => fake()->randomElement(['110/70', '120/80', '125/85']),
            'kadar_hb' => fake()->randomFloat(1, 10.5, 14.5),
            'pemberian_ttd' => fake()->boolean(),
            'status_gizi' => $lila < 23.5 ? fake()->randomElement(['Risiko KEK', 'KEK']) : 'Normal',
            'catatan' => fake()->randomElement([
                'Disarankan konsumsi makanan beragam dan seimbang.',
                'Kader mengingatkan pola makan teratur dan minum TTD.',
                'Data simulasi untuk latihan pencatatan gizi ibu hamil.',
            ]),
        ];
    }
}
