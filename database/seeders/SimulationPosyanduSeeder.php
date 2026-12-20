<?php

namespace Database\Seeders;

use App\Models\Posyandu;
use Illuminate\Database\Seeder;

class SimulationPosyanduSeeder extends Seeder
{
    public function run(): void
    {
        Posyandu::query()->updateOrCreate(
            ['code' => Posyandu::SIMULATION_CODE],
            [
                'name' => 'Posyandu Simulasi GIZIMOO',
                'address' => 'Alamat fiktif untuk pengujian aplikasi, Kecamatan Contoh',
            ],
        );
    }
}
