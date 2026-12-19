<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationCategory;
use App\Models\ConsultationSchedule;
use App\Models\User;
use App\Notifications\ConsultationActivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultationWorkflowTest extends TestCase
{
    use RefreshDatabase;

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
}
