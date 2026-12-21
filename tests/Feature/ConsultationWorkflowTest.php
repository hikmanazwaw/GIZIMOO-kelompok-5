<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationCategory;
use App\Models\ConsultationSchedule;
use App\Models\IbuHamil;
use App\Models\User;
use App\Notifications\ConsultationActivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ConsultationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_consultation_form_lists_all_saved_profile_names(): void
    {
        Auth::logout();
        $balita = Balita::factory()->create([
            'nama_anak' => 'Nama Balita Uji',
            'is_public' => false,
        ]);
        $ibuHamil = IbuHamil::factory()->create([
            'nama_ibu' => 'Nama Ibu Hamil Uji',
            'is_public' => false,
        ]);

        $this->get(route('consultations.create'))
            ->assertOk()
            ->assertSeeText('Nama Balita Uji')
            ->assertSeeText('Nama Ibu Hamil Uji');
    }

    public function test_family_creates_consultation_for_linked_child_and_notifies_the_bidan(): void
    {
        $family = User::factory()->create();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $balita = Balita::factory()->create();
        $family->balitas()->attach($balita);
        $category = ConsultationCategory::query()->where('slug', 'kesehatan-balita')->firstOrFail();

        $response = $this->actingAs($family)
            ->post(route('consultations.store'), [
                'consultation_category_id' => $category->getKey(),
                'bidan_id' => $bidan->getKey(),
                'balita_id' => $balita->getKey(),
                'topic' => 'Pertanyaan kesehatan anak',
                'description' => 'Mohon arahan untuk pemeriksaan rutin.',
                'method' => 'pesan',
            ]);

        $consultation = Consultation::query()->firstOrFail();
        $response->assertRedirect(route('consultations.show', $consultation));
        $this->assertDatabaseHas('consultations', [
            'id' => $consultation->getKey(),
            'family_user_id' => $family->getKey(),
            'bidan_id' => $bidan->getKey(),
            'balita_id' => $balita->getKey(),
            'status' => Consultation::STATUS_PENDING,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $bidanUser->getKey(),
            'type' => ConsultationActivityNotification::class,
        ]);

        $this->get(route('consultations.show', $consultation))
            ->assertOk()
            ->assertSeeText('Pertanyaan kesehatan anak')
            ->assertSeeText($balita->nama_anak);
    }

    public function test_family_cannot_request_consultation_about_an_unlinked_child(): void
    {
        $family = User::factory()->create();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $balita = Balita::factory()->create();
        $category = ConsultationCategory::query()->where('slug', 'kesehatan-balita')->firstOrFail();

        $this->actingAs($family)
            ->from(route('consultations.create'))
            ->post(route('consultations.store'), [
                'consultation_category_id' => $category->getKey(),
                'bidan_id' => $bidan->getKey(),
                'balita_id' => $balita->getKey(),
                'topic' => 'Pertanyaan kesehatan anak',
                'description' => 'Mohon arahan untuk pemeriksaan rutin.',
                'method' => 'pesan',
            ])
            ->assertRedirect(route('consultations.create'))
            ->assertInvalid([
                'balita_id' => 'Balita tersebut tidak tertaut ke akun keluarga ini.',
            ]);

        $this->assertDatabaseMissing('consultations', [
            'family_user_id' => $family->getKey(),
            'topic' => 'Pertanyaan kesehatan anak',
        ]);
    }

    public function test_bidan_cannot_view_another_bidan_consultation(): void
    {
        $assignedUser = User::factory()->bidan()->create();
        Bidan::factory()->create([
            'user_id' => $assignedUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $otherBidan = Bidan::factory()->create(['status_aktif' => 'Aktif']);
        $category = ConsultationCategory::query()->where('slug', 'kehamilan')->firstOrFail();
        $consultation = Consultation::query()->create([
            'family_name' => 'Keluarga Uji',
            'bidan_id' => $otherBidan->getKey(),
            'consultation_category_id' => $category->getKey(),
            'topic' => 'Konsultasi privat',
            'description' => 'Catatan kesehatan privat.',
            'method' => 'pesan',
            'status' => Consultation::STATUS_PENDING,
        ]);

        $this->actingAs($assignedUser)
            ->get(route('consultations.show', $consultation))
            ->assertForbidden();

        $this->get(route('consultations.index'))
            ->assertOk()
            ->assertDontSeeText('Konsultasi privat');
    }

    public function test_bidan_cannot_access_existing_health_monitoring_or_reminder_pages(): void
    {
        $bidanUser = User::factory()->bidan()->create();
        Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);

        $this->actingAs($bidanUser)
            ->get(route('monitoring.index'))
            ->assertForbidden();

        $this->get(route('reminders.index'))->assertForbidden();
    }

    public function test_family_schedule_request_is_confirmed_and_claims_its_slot(): void
    {
        $this->travelTo(now()->startOfMinute());
        $family = User::factory()->create();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $category = ConsultationCategory::query()->where('slug', 'kehamilan')->firstOrFail();
        $slot = ConsultationAvailabilitySlot::query()->create([
            'bidan_id' => $bidan->getKey(),
            'created_by_user_id' => $bidanUser->getKey(),
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHour(),
            'status' => ConsultationAvailabilitySlot::STATUS_AVAILABLE,
        ]);

        $this->actingAs($family)
            ->post(route('consultations.store'), [
                'consultation_category_id' => $category->getKey(),
                'bidan_id' => $bidan->getKey(),
                'topic' => 'Konsultasi kehamilan',
                'description' => 'Permintaan konsultasi terjadwal.',
                'method' => 'telepon',
                'availability_slot_id' => $slot->getKey(),
            ])
            ->assertRedirect();

        $consultation = Consultation::query()->firstOrFail();
        $schedule = ConsultationSchedule::query()->firstOrFail();
        $this->assertDatabaseHas('consultation_schedules', [
            'id' => $schedule->getKey(),
            'consultation_id' => $consultation->getKey(),
            'status' => ConsultationSchedule::STATUS_PENDING,
        ]);
        $this->assertDatabaseHas('consultation_availability_slots', [
            'id' => $slot->getKey(),
            'status' => ConsultationAvailabilitySlot::STATUS_REQUESTED,
        ]);

        $this->actingAs($bidanUser)
            ->patch(route('consultation-schedules.respond', $schedule), ['action' => 'confirm'])
            ->assertRedirect();

        $this->assertDatabaseHas('consultation_schedules', [
            'id' => $schedule->getKey(),
            'status' => ConsultationSchedule::STATUS_CONFIRMED,
        ]);
        $this->assertDatabaseHas('consultation_availability_slots', [
            'id' => $slot->getKey(),
            'status' => ConsultationAvailabilitySlot::STATUS_BOOKED,
        ]);
        $this->assertDatabaseHas('consultations', [
            'id' => $consultation->getKey(),
            'status' => Consultation::STATUS_SCHEDULED,
        ]);
    }

    public function test_family_messages_are_persisted_notified_and_escaped_in_the_conversation(): void
    {
        $family = User::factory()->create();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $category = ConsultationCategory::query()->where('slug', 'kehamilan')->firstOrFail();
        $consultation = Consultation::query()->create([
            'family_user_id' => $family->getKey(),
            'family_name' => $family->name,
            'bidan_id' => $bidan->getKey(),
            'consultation_category_id' => $category->getKey(),
            'topic' => 'Konsultasi kehamilan',
            'description' => 'Pertanyaan awal.',
            'method' => 'pesan',
            'status' => Consultation::STATUS_PENDING,
        ]);
        $messageBody = '<script>alert(1)</script>';

        $this->actingAs($family)
            ->post(route('consultations.messages.store', $consultation), ['body' => $messageBody])
            ->assertRedirect(route('consultations.show', $consultation));

        $this->assertDatabaseHas('consultation_messages', [
            'consultation_id' => $consultation->getKey(),
            'sender_user_id' => $family->getKey(),
            'recipient_user_id' => $bidanUser->getKey(),
            'body' => $messageBody,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $bidanUser->getKey(),
            'type' => ConsultationActivityNotification::class,
        ]);

        $this->actingAs($bidanUser)
            ->get(route('consultations.index'))
            ->assertOk()
            ->assertSeeText('Pesan baru dalam konsultasi')
            ->assertSee(route('consultations.show', $consultation), false);

        $this->get(route('consultations.show', $consultation))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->assertSame(0, $bidanUser->unreadNotifications()->count());
    }

    public function test_guest_can_create_a_session_owned_consultation_and_send_messages(): void
    {
        Auth::logout();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $category = ConsultationCategory::query()->where('slug', 'kehamilan')->firstOrFail();

        $this->post(route('consultations.store'), [
            'consultation_category_id' => $category->getKey(),
            'bidan_id' => $bidan->getKey(),
            'family_name' => 'Pengunjung Uji',
            'family_contact' => '+62 812-3456-7890',
            'topic' => 'Konsultasi pengunjung',
            'description' => 'Pertanyaan awal dari pengunjung.',
            'method' => 'pesan',
        ])->assertRedirect();

        $consultation = Consultation::query()->firstOrFail();
        $this->assertDatabaseHas('consultations', [
            'id' => $consultation->getKey(),
            'family_user_id' => null,
            'family_name' => 'Pengunjung Uji',
            'family_contact' => '+62 812-3456-7890',
        ]);

        $this->get(route('consultations.show', $consultation))
            ->assertOk()
            ->assertSeeText('Konsultasi pengunjung')
            ->assertSeeText('Pengunjung Uji')
            ->assertDontSeeText('+62 812-3456-7890');

        $messageBody = '<script>alert(1)</script>';
        $this->post(route('consultations.messages.store', $consultation), ['body' => $messageBody])
            ->assertRedirect(route('consultations.show', $consultation));

        $this->assertDatabaseHas('consultation_messages', [
            'consultation_id' => $consultation->getKey(),
            'sender_user_id' => null,
            'recipient_user_id' => $bidanUser->getKey(),
            'sender_name' => 'Pengunjung Uji',
            'body' => $messageBody,
        ]);
        $this->get(route('consultations.show', $consultation))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($messageBody, false);

        $otherConsultation = Consultation::query()->create([
            'family_name' => 'Pengunjung Lain',
            'bidan_id' => $bidan->getKey(),
            'consultation_category_id' => $category->getKey(),
            'topic' => 'Percakapan privat',
            'description' => 'Tidak boleh terlihat dalam sesi ini.',
            'method' => 'pesan',
            'status' => Consultation::STATUS_PENDING,
        ]);

        $this->get(route('consultations.show', $otherConsultation))->assertNotFound();
    }

    public function test_online_and_offline_routes_are_separate_and_navbar_remains_four_items(): void
    {
        $this->get(route('consultations.index'))
            ->assertOk()
            ->assertSeeText('Konsultasi Offline')
            ->assertSeeText('Konsultasi Online');

        $this->get(route('consultations.offline'))
            ->assertOk()
            ->assertSeeText('Ajukan Jadwal')
            ->assertDontSeeText('Ruangan Chat');

        $this->get(route('consultations.online'))
            ->assertOk()
            ->assertSeeText('Konsultasi Online')
            ->assertSeeText('Beranda Chat')
            ->assertSeeText('Daftar Bidan')
            ->assertSeeText('Pesan')
            ->assertSeeText('Riwayat Chat');

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Home')
            ->assertSeeText('About')
            ->assertSeeText('Features')
            ->assertSeeText('Services');
    }

    public function test_guest_can_start_and_return_to_session_owned_online_chat(): void
    {
        Auth::logout();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);

        $this->post(route('consultations.online.start'), [
            'bidan_id' => $bidan->getKey(),
        ])->assertRedirect();

        $consultation = Consultation::query()->firstOrFail();
        $this->assertSame('pesan', $consultation->method);
        $this->assertDatabaseHas('consultations', [
            'id' => $consultation->getKey(),
            'bidan_id' => $bidan->getKey(),
            'family_user_id' => null,
            'method' => 'pesan',
        ]);

        $this->get(route('consultations.online.chat', $consultation))
            ->assertOk()
            ->assertSeeText($bidan->nama_bidan)
            ->assertSeeText('Belum ada pesan');
    }

    public function test_guest_cannot_open_another_visitor_online_chat(): void
    {
        Auth::logout();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $category = ConsultationCategory::query()->where('slug', 'gizi')->firstOrFail();
        $otherConversation = Consultation::query()->create([
            'family_name' => 'Pengunjung Lain',
            'bidan_id' => $bidan->getKey(),
            'consultation_category_id' => $category->getKey(),
            'topic' => 'Percakapan privat',
            'description' => 'Tidak boleh terlihat.',
            'method' => 'pesan',
            'status' => Consultation::STATUS_PENDING,
        ]);

        $this->get(route('consultations.online.chat', $otherConversation))
            ->assertNotFound();
    }

    public function test_guest_can_request_an_offline_consultation_slot(): void
    {
        Auth::logout();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $category = ConsultationCategory::query()->where('slug', 'kehamilan')->firstOrFail();
        $slot = ConsultationAvailabilitySlot::query()->create([
            'bidan_id' => $bidan->getKey(),
            'created_by_user_id' => $bidanUser->getKey(),
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHour(),
            'status' => ConsultationAvailabilitySlot::STATUS_AVAILABLE,
        ]);

        $this->post(route('consultations.store'), [
            'consultation_category_id' => $category->getKey(),
            'bidan_id' => $bidan->getKey(),
            'family_name' => 'Pengunjung Jadwal',
            'family_contact' => '081234567890',
            'topic' => 'Pemesanan konsultasi',
            'description' => 'Mohon jadwal konsultasi.',
            'method' => 'telepon',
            'availability_slot_id' => $slot->getKey(),
        ])->assertRedirect();

        $consultation = Consultation::query()->firstOrFail();
        $this->assertDatabaseHas('consultation_schedules', [
            'consultation_id' => $consultation->getKey(),
            'requested_by_user_id' => null,
            'status' => ConsultationSchedule::STATUS_PENDING,
        ]);
        $this->assertDatabaseHas('consultation_availability_slots', [
            'id' => $slot->getKey(),
            'status' => ConsultationAvailabilitySlot::STATUS_REQUESTED,
        ]);
    }

    public function test_guest_consultation_bookings_are_rate_limited(): void
    {
        Auth::logout();
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.101']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('consultations.create'))
                ->post(route('consultations.store'), [])
                ->assertSessionHasErrors();
        }

        $this->post(route('consultations.store'), [])->assertTooManyRequests();
        $this->assertDatabaseCount('consultations', 0);
    }

    public function test_guest_messages_are_rate_limited(): void
    {
        Auth::logout();
        $bidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $bidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);
        $category = ConsultationCategory::query()->where('slug', 'kehamilan')->firstOrFail();
        $consultation = Consultation::query()->create([
            'family_name' => 'Pengunjung Batas',
            'bidan_id' => $bidan->getKey(),
            'consultation_category_id' => $category->getKey(),
            'topic' => 'Uji batas pesan',
            'description' => 'Percakapan uji.',
            'method' => 'pesan',
            'status' => Consultation::STATUS_PENDING,
        ]);
        $this->withSession([Consultation::VISITOR_SESSION_KEY => [$consultation->getKey()]]);
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.102']);

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $this->from(route('consultations.show', $consultation))
                ->post(route('consultations.messages.store', $consultation), [])
                ->assertSessionHasErrors(['body']);
        }

        $this->post(route('consultations.messages.store', $consultation), [])
            ->assertTooManyRequests();
        $this->assertDatabaseCount('consultation_messages', 0);
    }
}
