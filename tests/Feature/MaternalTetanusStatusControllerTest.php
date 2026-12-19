<?php

namespace Tests\Feature;

use App\Models\Bidan;
use App\Models\IbuHamil;
use App\Models\MaternalTetanusStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaternalTetanusStatusControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_recommended_follow_up_date_requires_an_active_bidan_and_saves_verified_screening(): void
    {
        $admin = User::factory()->admin()->create();
        $ibuHamil = IbuHamil::factory()->create();
        $payload = [
            't_status' => 'T2',
            'verified_dose_count' => 2,
            'last_dose_date' => today()->subMonths(6)->toDateString(),
            'screened_at' => today()->toDateString(),
            'recommended_next_dose_date' => today()->addMonth()->toDateString(),
            'verification_note' => 'Tindak lanjut sesuai hasil skrining.',
        ];

        $this->actingAs($admin)
            ->post(route('maternal-tetanus-statuses.store', $ibuHamil->id), $payload)
            ->assertSessionHasErrors('verified_bidan_id');

        $this->assertDatabaseCount('maternal_tetanus_statuses', 0);

        $bidan = Bidan::factory()->create(['status_aktif' => 'Aktif']);

        $this->post(route('maternal-tetanus-statuses.store', $ibuHamil->id), [
            ...$payload,
            'verified_bidan_id' => $bidan->id,
        ])
            ->assertRedirect(route('immunization-timelines.mother', $ibuHamil))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('maternal_tetanus_statuses', [
            'ibu_hamil_id' => $ibuHamil->id,
            't_status' => 'T2',
            'verified_bidan_id' => $bidan->id,
            'recorded_by_user_id' => $admin->id,
        ]);
        $assessment = MaternalTetanusStatus::query()->firstOrFail();
        $this->assertSame(
            today()->addMonth()->toDateString(),
            $assessment->recommended_next_dose_date->toDateString(),
        );
        $this->assertNotNull($assessment->verified_at);
    }

    public function test_family_can_view_but_cannot_submit_maternal_tetanus_screening(): void
    {
        $family = User::factory()->create();
        $ibuHamil = IbuHamil::factory()->create();
        $family->ibuHamils()->attach($ibuHamil);

        $this->actingAs($family)
            ->get(route('immunization-timelines.mother', $ibuHamil))
            ->assertOk()
            ->assertSeeText('Imunisasi Ibu Hamil');

        $this->post(route('maternal-tetanus-statuses.store', $ibuHamil->id), [
            't_status' => 'T1',
            'screened_at' => today()->toDateString(),
        ])->assertForbidden();

        $this->assertDatabaseCount('maternal_tetanus_statuses', 0);
    }

    public function test_profile_cannot_be_deleted_while_tetanus_screening_history_exists(): void
    {
        $admin = User::factory()->admin()->create();
        $ibuHamil = IbuHamil::factory()->create();
        $assessment = MaternalTetanusStatus::query()->create([
            'ibu_hamil_id' => $ibuHamil->id,
            't_status' => 'T1',
            'screened_at' => today()->toDateString(),
            'recorded_by_user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('ibu-hamils.destroy', $ibuHamil))
            ->assertRedirect(route('ibu-hamils.show', $ibuHamil))
            ->assertSessionHas('error', 'Profil tidak dapat dihapus karena masih memiliki riwayat skrining imunisasi.');

        $this->assertModelExists($ibuHamil);
        $this->assertModelExists($assessment);
    }
}
