<?php

namespace Database\Factories;

use App\Models\Balita;
use App\Models\GrowthRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * @extends Factory<GrowthRecord>
 */
class GrowthRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');
        $balita = Balita::query()->inRandomOrder()->first();

        if ($balita === null) {
            throw new RuntimeException('Buat data Balita terlebih dahulu sebelum membuat catatan gizi.');
        }

        $ageInMonths = static function (array $attributes): int {
            $balita = Balita::query()->findOrFail($attributes['balita_id']);
            $age = $balita->tanggal_lahir->diff(Carbon::parse($attributes['tanggal_pemeriksaan']));

            return ($age->y * 12) + $age->m;
        };

        return [
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => function (array $attributes) use ($faker): string {
                $balita = Balita::query()->findOrFail($attributes['balita_id']);

                return Carbon::instance(
                    $faker->dateTimeBetween($balita->tanggal_lahir->toDateString(), now()->toDateString()),
                )->toDateString();
            },
            'berat_badan' => function (array $attributes) use ($faker, $ageInMonths): float {
                $months = $ageInMonths($attributes);
                $weightAtAge = 3.3
                    + (min($months, 12) * 0.55)
                    + (min(max($months - 12, 0), 12) * 0.25)
                    + (max($months - 24, 0) * 0.15);

                return $faker->randomFloat(2, max(0.5, $weightAtAge - 0.5), $weightAtAge + 1.5);
            },
            'tinggi_badan' => function (array $attributes) use ($faker, $ageInMonths): float {
                $months = $ageInMonths($attributes);
                $heightAtAge = 50
                    + (min($months, 12) * 2.1)
                    + (min(max($months - 12, 0), 12))
                    + (max($months - 24, 0) * 0.65);

                return $faker->randomFloat(2, max(20, $heightAtAge - 2.5), $heightAtAge + 3.5);
            },
            'lingkar_kepala' => function (array $attributes) use ($faker, $ageInMonths): ?float {
                if (! $faker->boolean(80)) {
                    return null;
                }

                $months = $ageInMonths($attributes);
                $headCircumferenceAtAge = 34
                    + (min($months, 12) * 0.9)
                    + (min(max($months - 12, 0), 12) * 0.25)
                    + (max($months - 24, 0) * 0.05);

                return $faker->randomFloat(
                    2,
                    max(20, $headCircumferenceAtAge - 1),
                    min(60, $headCircumferenceAtAge + 1),
                );
            },
            'status_gizi' => $faker->randomElement(['Gizi baik', 'Gizi kurang', 'Gizi buruk', 'Gizi lebih']),
            'catatan' => $faker->randomElement([
                'Anak aktif dan nafsu makan baik.',
                'Disarankan menjaga variasi menu makanan.',
                'Pemantauan pertumbuhan dilanjutkan bulan depan.',
                'Kondisi umum baik, tidak ada keluhan.',
                'Kader menyarankan konsultasi bila keluhan berlanjut.',
            ]),
        ];
    }
}
