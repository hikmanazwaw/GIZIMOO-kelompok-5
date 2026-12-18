<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\GrowthRecord;
use Illuminate\Database\Seeder;
use RuntimeException;

class GrowthRecordSeeder extends Seeder
{
    public function run(): void
    {
        $recordsToCreate = max(0, 15 - GrowthRecord::query()->count());

        if ($recordsToCreate === 0) {
            return;
        }

        $balitas = Balita::query()->orderBy('id')->get();

        if ($balitas->isEmpty()) {
            throw new RuntimeException('Seeder Catatan Gizi memerlukan data Balita yang sudah tersedia.');
        }

        foreach ($balitas as $balita) {
            if ($recordsToCreate === 0) {
                break;
            }

            if ($balita->growthRecords()->exists()) {
                continue;
            }

            GrowthRecord::factory()->for($balita)->create();
            $recordsToCreate--;
        }
    }
}
