<?php

namespace Database\Seeders;

use App\Models\IbuHamil;
use Illuminate\Database\Seeder;

class IbuHamilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ibuHamilsToCreate = max(0, 7 - IbuHamil::query()->count());

        if ($ibuHamilsToCreate > 0) {
            IbuHamil::factory()
                ->count($ibuHamilsToCreate)
                ->state(['status_kehamilan' => 'Hamil'])
                ->create();
        }
    }
}
