<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationCategory;
use App\Models\ConsultationSchedule;
use App\Models\IbuHamil;
use App\Models\Posyandu;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class ConsultationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidans = Bidan::query()
            ->whereIn('nomor_str', ['STR-SIM-2026001', 'STR-SIM-2026002'])
            ->orderBy('nomor_str')
            ->get();
        $categories = ConsultationCategory::query()
            ->whereIn('slug', ['kehamilan', 'kesehatan-balita', 'imunisasi'])
            ->get()
            ->keyBy('slug');
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $balitas = $simulationPosyandu->balitas()->orderBy('nik_anak')->get();
        $ibuHamils = $simulationPosyandu->ibuHamils()->orderBy('nik_ibu')->get();

        if ($bidans->count() !== 2 || $categories->count() !== 3 || $balitas->count() !== 15 || $ibuHamils->count() !== 7) {
            throw new RuntimeException('Seeder konsultasi memerlukan profil simulasi dan kategori konsultasi yang sudah tersedia.');
        }

        $visitor = User::query()->firstOrCreate(
            ['email' => 'pengunjung.simulasi@example.test'],
            [
                'name' => 'Pengunjung Simulasi GIZIMOO',
                'password' => Hash::make(Str::random(64)),
                'role' => UserRole::Keluarga->value,
            ],
        );
        $visitor->forceFill([
            'name' => 'Pengunjung Simulasi GIZIMOO',
            'role' => UserRole::Keluarga->value,
        ])->save();

        foreach ($balitas as $balita) {
            $visitor->balitas()->syncWithoutDetaching([$balita->getKey()]);
        }

        foreach ($ibuHamils as $ibuHamil) {
            $visitor->ibuHamils()->syncWithoutDetaching([$ibuHamil->getKey()]);
        }

        $onlineConsultations = [
            [
                'family_name' => 'Pengunjung Simulasi 01',
                'topic' => 'SIMULASI: Informasi konsultasi kehamilan 01',
                'bidan' => $bidans[0],
                'category' => $categories['kehamilan'],
                'ibu_hamil' => $ibuHamils[0],
                'balita' => null,
                'status' => Consultation::STATUS_PENDING,
                'messages' => [
                    ['visitor', '[SIMULASI] Halo, saya ingin mengetahui alur konsultasi melalui pesan.'],
                    ['bidan', '[SIMULASI] Halo, informasi layanan dan jadwal tersedia pada halaman GIZIMOO.'],
                    ['visitor', '[SIMULASI] Terima kasih. Saya sedang mencoba fitur percakapan pada situs.'],
                    ['bidan', '[SIMULASI] Baik, percakapan ini hanya contoh dan bukan diagnosis atau arahan medis.'],
                ],
            ],
            [
                'family_name' => 'Pengunjung Simulasi 02',
                'topic' => 'SIMULASI: Pertanyaan jadwal layanan balita 02',
                'bidan' => $bidans[1],
                'category' => $categories['kesehatan-balita'],
                'ibu_hamil' => null,
                'balita' => $balitas[0],
                'status' => Consultation::STATUS_SCHEDULED,
                'messages' => [
                    ['visitor', '[SIMULASI] Halo, di mana saya dapat melihat jadwal layanan untuk balita?'],
                    ['bidan', '[SIMULASI] Halo, jadwal praktik dan pilihan konsultasi ditampilkan pada halaman layanan.'],
                    ['visitor', '[SIMULASI] Terima kasih, saya sedang menguji tampilan riwayat konsultasi.'],
                    ['bidan', '[SIMULASI] Sama-sama. Isi percakapan ini hanya data latihan, bukan saran medis.'],
                ],
            ],
            [
                'family_name' => 'Pengunjung Simulasi 03',
                'topic' => 'SIMULASI: Konfirmasi riwayat imunisasi 03',
                'bidan' => $bidans[0],
                'category' => $categories['imunisasi'],
                'ibu_hamil' => $ibuHamils[1],
                'balita' => null,
                'status' => Consultation::STATUS_COMPLETED,
                'messages' => [
                    ['visitor', '[SIMULASI] Halo, saya ingin mencoba melihat riwayat pesan konsultasi.'],
                    ['bidan', '[SIMULASI] Halo, riwayat pesan tersimpan pada detail konsultasi terkait.'],
                    ['visitor', '[SIMULASI] Baik, informasi yang saya lihat merupakan data contoh.'],
                    ['bidan', '[SIMULASI] Betul. Data dan percakapan ini bukan catatan pasien atau rekomendasi klinis.'],
                ],
            ],
        ];

        foreach ($onlineConsultations as $data) {
            $bidan = $data['bidan'];
            $ibuHamil = $data['ibu_hamil'];
            $balita = $data['balita'];
            $consultation = Consultation::query()->updateOrCreate(
                [
                    'family_name' => $data['family_name'],
                    'topic' => $data['topic'],
                ],
                [
                    'family_contact' => '000000000000',
                    'family_user_id' => $visitor->getKey(),
                    'bidan_id' => $bidan->getKey(),
                    'consultation_category_id' => $data['category']->getKey(),
                    'balita_id' => $balita?->getKey(),
                    'balita_name' => $balita?->nama_anak,
                    'ibu_hamil_id' => $ibuHamil?->getKey(),
                    'ibu_hamil_name' => $ibuHamil?->nama_ibu,
                    'description' => 'DATA SIMULASI untuk pengujian konsultasi online. Tidak berisi diagnosis atau rekomendasi medis.',
                    'method' => 'pesan',
                    'status' => $data['status'],
                ],
            );

            $this->seedMessages($consultation, $bidan, $visitor, $data['family_name'], $data['messages']);
        }

        $this->seedOfflineConsultation(
            'Pengunjung Simulasi Offline 01',
            'SIMULASI: Permintaan tatap muka ibu 01',
            'DATA SIMULASI untuk uji pemesanan tatap muka; bukan janji temu nyata.',
            $visitor,
            $bidans[0],
            $categories['kehamilan'],
            $ibuHamils[0],
            null,
            2,
            9,
            Consultation::STATUS_PENDING,
            ConsultationSchedule::STATUS_PENDING,
            ConsultationAvailabilitySlot::STATUS_REQUESTED,
        );
        $this->seedOfflineConsultation(
            'Pengunjung Simulasi Offline 02',
            'SIMULASI: Jadwal tatap muka balita 02',
            'DATA SIMULASI untuk uji jadwal balita; bukan janji temu nyata.',
            $visitor,
            $bidans[1],
            $categories['kesehatan-balita'],
            null,
            $balitas[1],
            3,
            10,
            Consultation::STATUS_SCHEDULED,
            ConsultationSchedule::STATUS_CONFIRMED,
            ConsultationAvailabilitySlot::STATUS_BOOKED,
        );
        $this->seedOfflineConsultation(
            'Pengunjung Simulasi Offline 03',
            'SIMULASI: Riwayat tatap muka ibu 03',
            'DATA SIMULASI untuk uji riwayat konsultasi; bukan catatan pasien.',
            $visitor,
            $bidans[0],
            $categories['kehamilan'],
            $ibuHamils[2],
            null,
            -3,
            11,
            Consultation::STATUS_COMPLETED,
            ConsultationSchedule::STATUS_CONFIRMED,
            ConsultationAvailabilitySlot::STATUS_BOOKED,
        );
        $this->seedOfflineConsultation(
            'Pengunjung Simulasi Offline 04',
            'SIMULASI: Permintaan tatap muka imunisasi 04',
            'DATA SIMULASI untuk uji status penolakan jadwal; bukan janji temu nyata.',
            $visitor,
            $bidans[1],
            $categories['imunisasi'],
            null,
            $balitas[2],
            4,
            13,
            Consultation::STATUS_DECLINED,
            ConsultationSchedule::STATUS_DECLINED,
            ConsultationAvailabilitySlot::STATUS_AVAILABLE,
        );
    }

    /**
     * @param  list<array{0: string, 1: string}>  $messages
     */
    private function seedMessages(
        Consultation $consultation,
        Bidan $bidan,
        User $visitor,
        string $visitorName,
        array $messages,
    ): void {
        if ($bidan->user_id === null) {
            throw new RuntimeException('Bidan simulasi harus memiliki akun untuk relasi pesan konsultasi.');
        }

        foreach ($messages as [$sender, $body]) {
            $isBidan = $sender === 'bidan';
            $consultation->messages()->updateOrCreate(
                [
                    'sender_name' => $isBidan ? $bidan->nama_bidan : $visitorName,
                    'body' => $body,
                ],
                [
                    'sender_user_id' => $isBidan ? $bidan->user_id : $visitor->getKey(),
                    'recipient_user_id' => $isBidan ? $visitor->getKey() : $bidan->user_id,
                    'read_at' => now(),
                ],
            );
        }
    }

    private function seedOfflineConsultation(
        string $familyName,
        string $topic,
        string $description,
        User $visitor,
        Bidan $bidan,
        ConsultationCategory $category,
        ?IbuHamil $ibuHamil,
        ?Balita $balita,
        int $daysFromToday,
        int $hour,
        string $consultationStatus,
        string $scheduleStatus,
        string $slotStatus,
    ): void {
        if ($bidan->user_id === null) {
            throw new RuntimeException('Bidan simulasi harus memiliki akun untuk relasi jadwal konsultasi.');
        }

        $startsAt = now()->startOfDay()->addDays($daysFromToday)->setTime($hour, 0);
        $endsAt = $startsAt->copy()->addHour();
        $slot = ConsultationAvailabilitySlot::query()->updateOrCreate(
            [
                'bidan_id' => $bidan->getKey(),
                'starts_at' => $startsAt->toDateTimeString(),
            ],
            [
                'created_by_user_id' => $bidan->user_id,
                'ends_at' => $endsAt->toDateTimeString(),
                'status' => $slotStatus,
            ],
        );
        $consultation = Consultation::query()->updateOrCreate(
            [
                'family_name' => $familyName,
                'topic' => $topic,
            ],
            [
                'family_contact' => '000000000000',
                'family_user_id' => $visitor->getKey(),
                'bidan_id' => $bidan->getKey(),
                'consultation_category_id' => $category->getKey(),
                'balita_id' => $balita?->getKey(),
                'balita_name' => $balita?->nama_anak,
                'ibu_hamil_id' => $ibuHamil?->getKey(),
                'ibu_hamil_name' => $ibuHamil?->nama_ibu,
                'description' => $description,
                'method' => 'tatap_muka',
                'status' => $consultationStatus,
            ],
        );
        $hasResponded = $scheduleStatus !== ConsultationSchedule::STATUS_PENDING;
        $respondedAt = $hasResponded
            ? ($startsAt->isPast() ? $startsAt->copy()->addHour() : now())
            : null;

        $consultation->schedules()->updateOrCreate(
            ['availability_slot_id' => $slot->getKey()],
            [
                'requested_by_user_id' => $visitor->getKey(),
                'responded_by_user_id' => $hasResponded ? $bidan->user_id : null,
                'starts_at' => $startsAt->toDateTimeString(),
                'ends_at' => $endsAt->toDateTimeString(),
                'method' => 'tatap_muka',
                'status' => $scheduleStatus,
                'response_note' => $hasResponded ? 'Respons dan slot ini hanya data simulasi.' : null,
                'responded_at' => $respondedAt,
            ],
        );
    }
}
