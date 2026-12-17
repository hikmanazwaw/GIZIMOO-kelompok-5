<?php

namespace Database\Seeders;

use App\Models\Bidan;
use Illuminate\Database\Seeder;

class BidanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seluruh identitas, nomor STR/SIPB, dan kontak berikut adalah data simulasi pengembangan.
        Bidan::query()->delete();

        Bidan::factory()->count(6)->sequence(
            [
                'nama_bidan' => 'Dewi Anggraini, A.Md.Keb.',
                'nomor_str' => 'STR-SIM-2026001',
                'nomor_sipb' => 'SIPB-SIM-2026001',
                'no_telepon' => '081234560001',
                'email' => 'dewi.anggraini@example.test',
                'tempat_praktik' => 'Posyandu Melati',
                'jadwal_praktik' => 'Senin - Jumat, 08.00 - 14.00 WIB',
                'status_aktif' => 'Aktif',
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
            ],
            [
                'nama_bidan' => 'Rina Puspitasari, A.Md.Keb.',
                'nomor_str' => 'STR-SIM-2026003',
                'nomor_sipb' => 'SIPB-SIM-2026003',
                'no_telepon' => '081234560003',
                'email' => 'rina.puspitasari@example.test',
                'tempat_praktik' => 'Klinik Ibu dan Anak Sehat',
                'jadwal_praktik' => 'Selasa - Sabtu, 09.00 - 15.00 WIB',
                'status_aktif' => 'Aktif',
            ],
            [
                'nama_bidan' => 'Nadia Fitriani, S.Tr.Keb.',
                'nomor_str' => 'STR-SIM-2026004',
                'nomor_sipb' => 'SIPB-SIM-2026004',
                'no_telepon' => '081234560004',
                'email' => 'nadia.fitriani@example.test',
                'tempat_praktik' => 'Posyandu Mawar',
                'jadwal_praktik' => 'Senin, Rabu, Jumat, 08.00 - 12.00 WIB',
                'status_aktif' => 'Aktif',
            ],
            [
                'nama_bidan' => 'Yuni Lestari, A.Md.Keb.',
                'nomor_str' => 'STR-SIM-2026005',
                'nomor_sipb' => 'SIPB-SIM-2026005',
                'no_telepon' => '081234560005',
                'email' => 'yuni.lestari@example.test',
                'tempat_praktik' => 'Puskesmas Kota',
                'jadwal_praktik' => 'Senin - Jumat, 08.00 - 12.00 WIB',
                'status_aktif' => 'Cuti',
            ],
            [
                'nama_bidan' => 'Ratna Wulandari, S.Tr.Keb.',
                'nomor_str' => 'STR-SIM-2026006',
                'nomor_sipb' => 'SIPB-SIM-2026006',
                'no_telepon' => '081234560006',
                'email' => 'ratna.wulandari@example.test',
                'tempat_praktik' => 'Klinik Pratama Sejahtera',
                'jadwal_praktik' => 'Senin - Sabtu, 10.00 - 16.00 WIB',
                'status_aktif' => 'Nonaktif',
            ],
        )->create();
    }
}
