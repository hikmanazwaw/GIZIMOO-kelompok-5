<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            if (! User::query()->where('email', 'test@example.com')->exists()) {
                User::factory()->create([
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                ]);
            }

            $this->call([
                BalitaSeeder::class,
                GrowthRecordSeeder::class,
                ImmunizationSeeder::class,
                IbuHamilSeeder::class,
                IbuGrowthRecordSeeder::class,
                IbuImmunizationSeeder::class,
                BidanSeeder::class,
            ]);
        });
    }
}
