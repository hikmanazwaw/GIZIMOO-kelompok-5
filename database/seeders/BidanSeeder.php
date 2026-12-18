<?php

namespace Database\Seeders;

use App\Models\Bidan;
use App\Services\BidanAvatarGenerator;
use Illuminate\Database\Seeder;

class BidanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidans = [
            [
                'nama_bidan' => 'Dewi Anggraini, A.Md.Keb.',
                'nomor_str' => 'STR-SIM-2026001',
                'nomor_sipb' => 'SIPB-SIM-2026001',
                'no_telepon' => '081234560001',
                'email' => 'dewi.anggraini@example.test',
                'tempat_praktik' => 'Posyandu Melati',
                'jadwal_praktik' => 'Senin - Jumat, 08.00 - 14.00 WIB',
                'status_aktif' => 'Aktif',
                'catatan' => 'Data simulasi untuk pengembangan, bukan identitas nyata.',
            ],
            [
                'nama_bidan' => 'Siti Nurhaliza, S.Tr.Keb.',
                'nomor_str' => 'STR-SIM-2026002',
                'nomor_sipb' => 'SIPB-SIM-2026002',
                'no_telepon' => '081234560002',
                'email' => 'siti.nurhaliza@example.test',
                'tempat_praktik' => 'Puskesmas Kecamatan',
                'jadwal_praktik' => 'Senin - Kamis, 07.30 - 13.00 WIB',
                'status_aktif' => 'Aktif',
                'catatan' => 'Data simulasi untuk pengembangan, bukan identitas nyata.',
            ],
        ];

        foreach ($bidans as $bidan) {
            $record = Bidan::query()->updateOrCreate(
                ['nomor_str' => $bidan['nomor_str']],
                $bidan,
            );

            $avatar = app(BidanAvatarGenerator::class)->generate($record);

            if ($avatar['success'] && $avatar['path'] !== null) {
                $record->forceFill(['foto' => $avatar['path']])->save();
            }
        }
    }
}
