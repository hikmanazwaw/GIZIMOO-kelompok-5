<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Seeder data simulasi hanya dapat dijalankan pada lingkungan lokal atau pengujian.');
        }

        DB::transaction(function (): void {
            if (! User::query()->where('email', 'test@example.com')->exists()) {
                User::factory()->create([
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                ]);
            }

            $this->call([
                SimulationPosyanduSeeder::class,
                BalitaSeeder::class,
                IbuHamilSeeder::class,
                BidanSeeder::class,
                GrowthRecordSeeder::class,
                ImmunizationSeeder::class,
                IbuGrowthRecordSeeder::class,
                IbuImmunizationSeeder::class,
                ConsultationSeeder::class,
            ]);
        });
    }
}
