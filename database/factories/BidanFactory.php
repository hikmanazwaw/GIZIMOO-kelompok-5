<?php

namespace Database\Factories;

use App\Models\Bidan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bidan>
 */
class BidanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');

        // Seluruh data identitas, nomor STR/SIPB, dan kontak di factory ini adalah simulasi.
        return [
            'user_id' => null,
            'nama_bidan' => $faker->randomElement([
                'Dewi Anggraini, A.Md.Keb.',
                'Siti Nurhaliza, S.Tr.Keb.',
                'Rina Puspitasari, A.Md.Keb.',
                'Nadia Fitriani, S.Tr.Keb.',
                'Yuni Lestari, A.Md.Keb.',
            ]),
            'nomor_str' => 'STR-SIM-'.$faker->unique()->numerify('######'),
            'nomor_sipb' => 'SIPB-SIM-'.$faker->unique()->numerify('######'),
            'no_telepon' => '08'.$faker->numerify('##########'),
            'email' => $faker->unique()->safeEmail(),
            'tempat_praktik' => $faker->randomElement([
                'Posyandu Melati',
                'Puskesmas Kecamatan',
                'Klinik Ibu dan Anak',
            ]),
            'alamat' => $faker->address(),
            'jadwal_praktik' => $faker->randomElement([
                'Senin - Jumat, 08.00 - 14.00 WIB',
                'Senin, Rabu, Jumat, 08.00 - 12.00 WIB',
                'Selasa - Sabtu, 09.00 - 15.00 WIB',
            ]),
            'status_aktif' => $faker->randomElement(['Aktif', 'Aktif', 'Aktif', 'Cuti', 'Nonaktif']),
            'foto' => null,
            'catatan' => $faker->optional()->sentence(),
        ];
    }
}
