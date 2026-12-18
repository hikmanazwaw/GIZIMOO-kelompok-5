<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_combines_child_and_maternal_reminders_with_live_statistics(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        $balita = Balita::factory()->create([
            'nama_anak' => 'Nara Balita',
            'tanggal_lahir' => '2024-01-15',
        ]);
        $ibuHamil = IbuHamil::factory()->create([
            'nama_ibu' => 'Sari Ibu',
            'status_kehamilan' => 'Hamil',
            'hpht' => now()->subWeeks(20)->toDateString(),
        ]);
        Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'BCG',
            'dosis' => '1',
            'status' => 'Terjadwal',
            'tanggal_pemberian' => null,
            'tanggal_imunisasi_berikutnya' => null,
            'tanggal_jadwal' => '2026-12-20',
            'pengingat_hari' => 3,
        ]);
        Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'Polio',
            'dosis' => '1',
            'status' => 'Sudah Diberikan',
            'tanggal_pemberian' => '2026-12-17',
            'tanggal_jadwal' => null,
        ]);
        IbuImmunization::factory()->for($ibuHamil)->create([
            'nama_imunisasi' => 'Td/Tetanus',
            'dosis' => 'Td 1',
            'status' => 'Terlambat',
            'tanggal_pemberian' => null,
            'tanggal_imunisasi_berikutnya' => null,
            'tanggal_jadwal' => '2026-12-17',
        ]);

        $this->get(route('reminders.index'))
            ->assertOk()
            ->assertSeeText('Nara Balita')
            ->assertSeeText('Sari Ibu')
            ->assertSeeText('Jadwal Akan Datang')
            ->assertSeeText('Terlewat')
            ->assertViewHas('statistics', function (array $statistics): bool {
                return array_column($statistics, 'count', 'label') === [
                    'Total jadwal imunisasi balita' => 1,
                    'Total jadwal imunisasi ibu' => 1,
                    'Jadwal akan datang' => 1,
                    'Sudah diberikan' => 1,
                    'Jadwal terlewat' => 1,
                ];
            })
            ->assertViewHas('upcomingNotifications', fn ($notifications): bool => $notifications->count() === 1)
            ->assertViewHas('overdueNotifications', fn ($notifications): bool => $notifications->count() === 1);
    }

    public function test_dashboard_searches_and_filters_by_category_status_and_date(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        $balita = Balita::factory()->create(['nama_anak' => 'Nara Balita']);
        $ibuHamil = IbuHamil::factory()->create(['nama_ibu' => 'Sari Ibu']);
        Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'BCG',
            'dosis' => '1',
            'status' => 'Terjadwal',
            'tanggal_pemberian' => null,
            'tanggal_imunisasi_berikutnya' => null,
            'tanggal_jadwal' => '2026-12-20',
        ]);
        IbuImmunization::factory()->for($ibuHamil)->create([
            'nama_imunisasi' => 'Td/Tetanus',
            'dosis' => 'Td 1',
            'status' => 'Terjadwal',
            'tanggal_pemberian' => null,
            'tanggal_imunisasi_berikutnya' => null,
            'tanggal_jadwal' => '2026-12-22',
        ]);
        Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'Polio',
            'dosis' => '1',
            'status' => 'Sudah Diberikan',
            'tanggal_pemberian' => '2026-12-17',
            'tanggal_imunisasi_berikutnya' => '2027-01-20',
            'tanggal_jadwal' => null,
        ]);

        $this->get(route('reminders.index', [
            'tab' => 'ibu',
            'search' => 'Td',
            'status' => 'Jadwal Akan Datang',
            'start_date' => '2026-12-21',
            'end_date' => '2026-12-23',
        ]))
            ->assertOk()
            ->assertSeeText('Sari Ibu')
            ->assertDontSeeText('Nara Balita');

        $this->get(route('reminders.index', [
            'tab' => 'history',
            'search' => 'Polio',
            'status' => 'Sudah Diberikan',
            'start_date' => '2026-12-16',
            'end_date' => '2026-12-18',
        ]))
            ->assertOk()
            ->assertSeeText('Polio')
            ->assertSeeText('Nara Balita')
            ->assertDontSeeText('Sari Ibu');
    }

    public function test_marking_a_child_schedule_as_given_preserves_the_schedule_and_records_the_date(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        $balita = Balita::factory()->create();
        $immunization = Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'PCV',
            'dosis' => '1',
            'status' => 'Terjadwal',
            'tanggal_pemberian' => null,
            'tanggal_imunisasi_berikutnya' => null,
            'tanggal_jadwal' => '2026-12-20',
        ]);

        $this->post(route('immunizations.mark-given', $immunization))
            ->assertRedirect(route('reminders.index', ['tab' => 'balita']))
            ->assertSessionHas('success', 'Imunisasi balita ditandai sudah diberikan.');

        $updatedImmunization = $immunization->fresh();

        $this->assertSame('Sudah Diberikan', $updatedImmunization->status);
        $this->assertSame('2026-12-18', $updatedImmunization->tanggal_pemberian->toDateString());
        $this->assertSame('2026-12-20', $updatedImmunization->tanggal_jadwal->toDateString());
        $this->assertNotNull($updatedImmunization->usia_pemberian);
    }

    public function test_marking_a_maternal_schedule_as_given_records_her_current_pregnancy_age(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        $ibuHamil = IbuHamil::factory()->create([
            'status_kehamilan' => 'Hamil',
            'hpht' => now()->subWeeks(20)->toDateString(),
        ]);
        $immunization = IbuImmunization::factory()->for($ibuHamil)->create([
            'nama_imunisasi' => 'Td/Tetanus',
            'dosis' => 'Td 1',
            'status' => 'Terjadwal',
            'tanggal_pemberian' => null,
            'tanggal_imunisasi_berikutnya' => null,
            'tanggal_jadwal' => '2026-12-20',
            'usia_kehamilan_saat_imunisasi' => null,
        ]);

        $this->post(route('ibu-immunizations.mark-given', $immunization))
            ->assertRedirect(route('reminders.index', ['tab' => 'ibu']))
            ->assertSessionHas('success', 'Imunisasi atau vaksinasi ibu ditandai sudah diberikan.');

        $updatedImmunization = $immunization->fresh();

        $this->assertSame('Sudah Diberikan', $updatedImmunization->status);
        $this->assertSame('2026-12-18', $updatedImmunization->tanggal_pemberian->toDateString());
        $this->assertSame('20 minggu 0 hari', $updatedImmunization->usia_kehamilan_saat_imunisasi);
    }

    public function test_duplicate_vaccine_dose_is_rejected_without_creating_another_history_record(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        $balita = Balita::factory()->create();
        Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'BCG',
            'dosis' => '1',
            'status' => 'Sudah Diberikan',
        ]);

        $this->post(route('immunizations.store'), [
            'balita_id' => $balita->id,
            'nama_imunisasi' => 'BCG',
            'jenis_imunisasi' => 'Dasar',
            'dosis' => '1',
            'tanggal_jadwal' => '2026-12-20',
            'pengingat_hari' => 3,
            'status' => 'Terjadwal',
        ])
            ->assertSessionHasErrors([
                'dosis' => 'Dosis imunisasi ini sudah tercatat untuk balita tersebut.',
            ]);

        $this->assertDatabaseCount('immunizations', 1);
    }

    public function test_maternal_vaccination_schedules_are_not_generated_without_a_provider_entered_record(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        IbuHamil::factory()->create([
            'status_kehamilan' => 'Hamil',
            'hpht' => now()->subWeeks(20)->toDateString(),
        ]);

        $this->get(route('reminders.index'))
            ->assertOk()
            ->assertViewHas('statistics', function (array $statistics): bool {
                return $statistics[1]['count'] === 0;
            })
            ->assertSeeText('Jadwal imunisasi ibu dan vaksinasi lain harus ditetapkan berdasarkan riwayat pelayanan serta rekomendasi tenaga kesehatan.');
    }

    public function test_maternal_immunization_history_before_the_current_hpht_can_be_recorded(): void
    {
        $this->travelTo('2026-12-18 10:00:00');
        $ibuHamil = IbuHamil::factory()->create([
            'hpht' => '2026-10-01',
            'status_kehamilan' => 'Hamil',
        ]);

        $this->post(route('ibu-immunizations.store'), [
            'ibu_hamil_id' => $ibuHamil->id,
            'nama_imunisasi' => 'Td/Tetanus',
            'jenis_imunisasi' => 'Td',
            'dosis' => 'Td 1',
            'tanggal_pemberian' => '2026-08-01',
            'status' => 'Sudah Diberikan',
        ])
            ->assertRedirect();

        $this->assertDatabaseHas('ibu_immunizations', [
            'ibu_hamil_id' => $ibuHamil->id,
            'nama_imunisasi' => 'Td/Tetanus',
            'dosis' => 'Td 1',
            'tanggal_pemberian' => '2026-08-01 00:00:00',
            'status' => 'Sudah Diberikan',
        ]);
    }

    public function test_services_page_links_to_the_reminder_dashboard_with_updated_copy(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Jadwal Imunisasi Balita dan Ibu Hamil')
            ->assertSeeText('Bantu orang tua dan ibu hamil memantau jadwal imunisasi, vaksinasi, serta pengingat layanan kesehatan agar tidak melewatkan jadwal penting.')
            ->assertSee('href="'.route('reminders.index').'"', false);
    }
}
