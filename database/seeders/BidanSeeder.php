<?php

namespace Database\Seeders;

use App\Models\Bidan;
use App\Models\User;
use App\Services\BidanAvatarGenerator;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class BidanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = [
            [
                'nama_bidan' => 'Nirmala Puspasari, A.Md.Keb.',
                'email' => 'bidan.nirmala@example.test',
                'nomor_str' => 'STR-SIM-2026001',
                'nomor_sipb' => 'SIPB-SIM-2026001',
                'no_telepon' => '00000000001',
                'tempat_praktik' => 'Posyandu Contoh Melati',
                'alamat' => 'Jl. Layanan Simulasi No. 1, Kecamatan Contoh',
                'jadwal_praktik' => 'Senin - Rabu, 08.00 - 12.00 WIB',
            ],
            [
                'nama_bidan' => 'Kirani Pramesti, S.Tr.Keb.',
                'email' => 'bidan.kirani@example.test',
                'nomor_str' => 'STR-SIM-2026002',
                'nomor_sipb' => 'SIPB-SIM-2026002',
                'no_telepon' => '00000000002',
                'tempat_praktik' => 'Klinik Simulasi Sehat',
                'alamat' => 'Jl. Praktik Contoh No. 2, Kecamatan Uji',
                'jadwal_praktik' => 'Kamis - Sabtu, 09.00 - 13.00 WIB',
            ],
        ];

        foreach ($profiles as $profile) {
            $user = User::query()->firstOrCreate(
                ['email' => $profile['email']],
                [
                    'name' => $profile['nama_bidan'],
                    'password' => Hash::make(Str::random(64)),
                    'role' => UserRole::Bidan->value,
                ],
            );
            $user->forceFill([
                'name' => $profile['nama_bidan'],
                'role' => UserRole::Bidan->value,
            ])->save();

            $bidan = Bidan::query()->updateOrCreate(
                ['nomor_str' => $profile['nomor_str']],
                [
                    'user_id' => $user->getKey(),
                    'nama_bidan' => $profile['nama_bidan'],
                    'nomor_sipb' => $profile['nomor_sipb'],
                    'no_telepon' => $profile['no_telepon'],
                    'email' => $profile['email'],
                    'tempat_praktik' => $profile['tempat_praktik'],
                    'alamat' => $profile['alamat'],
                    'jadwal_praktik' => $profile['jadwal_praktik'],
                    'status_aktif' => 'Aktif',
                    'catatan' => 'DATA SIMULASI. Identitas, registrasi, kontak, dan tempat praktik bukan data nyata.',
                ],
            );

            $avatar = app(BidanAvatarGenerator::class)->generate($bidan);

            if (! $avatar['success'] || $avatar['path'] === null) {
                throw new RuntimeException('Avatar bidan simulasi gagal dibuat: '.($avatar['error'] ?? 'alasan tidak diketahui'));
            }

            $bidan->forceFill(['foto' => $avatar['path']])->save();
        }
    }
}
