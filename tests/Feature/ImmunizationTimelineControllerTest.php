<?php

namespace Tests\Feature;

use App\Models\Balita;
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
