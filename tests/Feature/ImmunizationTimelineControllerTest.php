<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\ImmunizationSchedule;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImmunizationTimelineControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_database_backed_immunization_counts(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('immunization-timelines.index'))
            ->assertOk()
            ->assertSeeText('Jadwal Imunisasi')
            ->assertViewHas('statistics', [
                'child_records' => 0,
                'mother_records' => 0,
                'upcoming' => 0,
                'completed' => 0,
                'follow_up' => 0,
            ]);
    }

    public function test_dashboard_lists_public_profiles_and_their_database_records_without_login(): void
    {
        $this->travelTo('2026-12-20 10:00:00');
        $balita = Balita::factory()->create([
            'nama_anak' => 'Nara Publik',
            'is_public' => true,
        ]);
        $ibuHamil = IbuHamil::factory()->create([
            'nama_ibu' => 'Sari Publik',
            'is_public' => true,
        ]);
        Immunization::factory()->for($balita)->create([
            'status' => 'Sudah Diberikan',
            'tanggal_pemberian' => '2026-12-18',
        ]);
        IbuImmunization::factory()->for($ibuHamil)->create([
            'status' => 'Terjadwal',
            'tanggal_pemberian' => null,
            'tanggal_jadwal' => '2026-12-22',
        ]);

        $this->get(route('immunization-timelines.index'))
            ->assertOk()
            ->assertSeeText('Imunisasi Balita')
            ->assertSeeText('Imunisasi Ibu Hamil')
            ->assertSeeText('Nara Publik')
            ->assertSeeText('Data jadwal dan riwayat imunisasi yang ditampilkan merupakan data simulasi untuk keperluan demonstrasi dan pengujian sistem.')
            ->assertViewHas('statistics', function (array $statistics): bool {
                return $statistics['child_records'] === 1
                    && $statistics['mother_records'] === 1
                    && $statistics['completed'] === 1
                    && $statistics['upcoming'] === 1;
            });

        $this->get(route('immunization-timelines.index', [
            'tab' => 'ibu',
            'search' => 'Sari',
        ]))
            ->assertOk()
            ->assertSeeText('Sari Publik')
            ->assertViewHas('ibuProfiles', function ($profiles): bool {
                return $profiles->count() === 1;
            });
    }

    public function test_child_timeline_uses_age_rules_and_marks_missing_past_history_for_verification(): void
    {
        $this->travelTo(today()->startOfDay());
        $admin = User::factory()->admin()->create();
        $balita = Balita::factory()->create([
            'tanggal_lahir' => today()->subYears(2)->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('immunization-timelines.child', $balita))
            ->assertOk()
            ->assertSeeText('Imunisasi Balita')
            ->assertSeeText('BCG')
            ->assertSeeText('Perlu Verifikasi Riwayat');
    }

    public function test_family_cannot_view_a_child_timeline_outside_their_linked_profiles(): void
    {
        $family = User::factory()->create();
        $balita = Balita::factory()->create();

        $this->actingAs($family)
            ->get(route('immunization-timelines.child', $balita))
            ->assertForbidden();
    }

    public function test_kader_cannot_open_another_posyandus_child_timeline(): void
    {
        $assignedPosyandu = Posyandu::create(['name' => 'Posyandu A', 'code' => 'POS-A']);
        $otherPosyandu = Posyandu::create(['name' => 'Posyandu B', 'code' => 'POS-B']);
        $kader = User::factory()->kader($assignedPosyandu->id)->create();
        $balita = Balita::factory()->create(['posyandu_id' => $otherPosyandu->id]);

        $this->actingAs($kader)
            ->get(route('immunization-timelines.child', $balita))
            ->assertForbidden();
    }

    public function test_child_timeline_form_link_contains_an_active_schedule_reference(): void
    {
        $admin = User::factory()->admin()->create();
        $balita = Balita::factory()->create();
        $schedule = ImmunizationSchedule::query()->where('record_name', 'BCG')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('immunization-timelines.child', $balita))
            ->assertOk()
            ->assertSee(route('immunizations.create', [
                'balita_id' => $balita->id,
                'immunization_schedule_id' => $schedule->id,
            ]));
    }

    public function test_monthly_schedule_date_does_not_overflow_into_the_following_month(): void
    {
        $this->travelTo('2025-02-01 12:00:00');
        $admin = User::factory()->admin()->create();
        $balita = Balita::factory()->create(['tanggal_lahir' => '2025-01-31']);

        $this->actingAs($admin)
            ->get(route('immunization-timelines.child', $balita))
            ->assertOk()
            ->assertViewHas('schedules', function ($schedules): bool {
                $bcg = $schedules->first(
                    fn (object $item): bool => $item->schedule->record_name === 'BCG',
                );

                return $bcg?->target_date->toDateString() === '2025-02-28';
            });
    }

    public function test_non_admin_cannot_open_schedule_configuration(): void
    {
        $family = User::factory()->create();

        $this->actingAs($family)
            ->get(route('immunization-schedules.index'))
            ->assertForbidden();
    }
}
