<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Immunization;
use App\Models\ImmunizationSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImmunizationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_reference_is_saved_with_canonical_vaccine_and_dose_values(): void
    {
        $this->travelTo(today()->startOfDay());
        $admin = User::factory()->admin()->create();
        $balita = Balita::factory()->create([
            'tanggal_lahir' => today()->subMonths(2)->toDateString(),
        ]);
        $schedule = ImmunizationSchedule::query()->where('record_name', 'BCG')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('immunizations.store'), [
                'balita_id' => $balita->id,
                'immunization_schedule_id' => $schedule->id,
                'nama_imunisasi' => 'Nilai dari browser',
                'jenis_imunisasi' => 'Nilai dari browser',
                'dosis' => 'Nilai dari browser',
                'tanggal_pemberian' => today()->toDateString(),
                'status' => 'Sudah Diberikan',
            ])
            ->assertRedirect();

        $immunization = Immunization::query()->firstOrFail();
        $this->assertSame($schedule->id, $immunization->immunization_schedule_id);
        $this->assertSame($schedule->record_name, $immunization->nama_imunisasi);
        $this->assertSame($schedule->record_type, $immunization->jenis_imunisasi);
        $this->assertSame($schedule->dose, $immunization->dosis);
        $this->assertDatabaseCount('immunizations', 1);
    }

    public function test_same_schedule_dose_cannot_be_recorded_twice_for_one_child(): void
    {
        $this->travelTo(today()->startOfDay());
        $admin = User::factory()->admin()->create();
        $balita = Balita::factory()->create();
        $schedule = ImmunizationSchedule::query()->where('record_name', 'BCG')->firstOrFail();
        $payload = [
            'balita_id' => $balita->id,
            'immunization_schedule_id' => $schedule->id,
            'nama_imunisasi' => $schedule->record_name,
            'jenis_imunisasi' => $schedule->record_type,
            'dosis' => $schedule->dose,
            'tanggal_pemberian' => today()->toDateString(),
            'status' => 'Sudah Diberikan',
        ];

        $this->actingAs($admin)
            ->post(route('immunizations.store'), $payload)
            ->assertRedirect();

        $this->post(route('immunizations.store'), $payload)
            ->assertSessionHasErrors('immunization_schedule_id');

        $this->assertDatabaseCount('immunizations', 1);
    }
}
