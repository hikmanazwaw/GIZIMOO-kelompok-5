<?php

namespace Database\Seeders;

use App\Models\Balita;
use Illuminate\Database\Seeder;

class BalitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $balitasToCreate = max(0, 15 - Balita::query()->count());

        if ($balitasToCreate > 0) {
            Balita::factory()->count($balitasToCreate)->create();
        }
    }
}
