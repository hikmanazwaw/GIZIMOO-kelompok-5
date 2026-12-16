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
        IbuHamil::query()->delete();
        IbuHamil::factory()->count(6)->create();
    }
}
