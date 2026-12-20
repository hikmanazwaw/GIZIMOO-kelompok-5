<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\GrowthRecord;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_public_pages_but_not_administrative_pages(): void
    {
        Auth::logout();

        foreach ([
            route('home'),
            route('about'),
            route('features'),
            route('services'),
            route('monitoring.index'),
            route('immunization-timelines.index'),
            route('reminders.index'),
            route('consultations.index'),
            route('balita.index'),
            route('ibu-hamils.index'),
            route('bidans.index'),
            route('growth-records.index'),
            route('immunizations.index'),
            route('ibu-growth-records.index'),
            route('ibu-immunizations.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('users.index'))->assertRedirect(route('login'));
        $this->get(route('balita.create'))->assertRedirect(route('login'));
        $this->get(route('consultation-availability.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_sign_in_and_sign_out(): void
    {
        Auth::logout();
        $admin = User::factory()->admin()->create(['password' => 'correct-horse-battery']);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'correct-horse-battery',
        ])->assertRedirect(route('monitoring.index'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_kader_only_sees_and_manages_profiles_in_their_assigned_posyandu(): void
    {
        $assignedPosyandu = Posyandu::create(['name' => 'Posyandu A', 'code' => 'POS-A']);
        $otherPosyandu = Posyandu::create(['name' => 'Posyandu B', 'code' => 'POS-B']);
        $kader = User::factory()->kader($assignedPosyandu->id)->create();
        $assignedBalita = Balita::factory()->create(['posyandu_id' => $assignedPosyandu->id]);
        $otherBalita = Balita::factory()->create(['posyandu_id' => $otherPosyandu->id]);
        $unassignedBalita = Balita::factory()->create(['posyandu_id' => null]);

        $this->actingAs($kader)
            ->get(route('balita.index'))
            ->assertOk()
            ->assertSee($assignedBalita->nama_anak)
            ->assertDontSee($otherBalita->nama_anak)
            ->assertDontSee($unassignedBalita->nama_anak);

        $this->get(route('balita.show', $otherBalita))->assertForbidden();
        $this->get(route('balita.show', $unassignedBalita))->assertForbidden();
    }

    public function test_family_can_only_view_linked_profiles_and_cannot_change_health_data(): void
    {
        $family = User::factory()->create();
        $linkedBalita = Balita::factory()->create();
        $unlinkedBalita = Balita::factory()->create();
        $record = GrowthRecord::factory()->create(['balita_id' => $linkedBalita->id]);
        $family->balitas()->attach($linkedBalita);

        $this->actingAs($family)
            ->get(route('balita.index'))
            ->assertOk()
            ->assertSee($linkedBalita->nama_anak)
            ->assertDontSee($unlinkedBalita->nama_anak);

        $this->get(route('balita.show', $linkedBalita))->assertOk();
        $this->get(route('balita.show', $unlinkedBalita))->assertForbidden();
        $this->get(route('growth-records.show', $record))->assertOk();
        $this->put(route('balita.update', $linkedBalita), [])->assertForbidden();
        $this->delete(route('growth-records.destroy', $record))->assertForbidden();
    }

    public function test_kader_cannot_move_a_growth_record_outside_their_posyandu(): void
    {
        $assignedPosyandu = Posyandu::create(['name' => 'Posyandu C', 'code' => 'POS-C']);
        $otherPosyandu = Posyandu::create(['name' => 'Posyandu D', 'code' => 'POS-D']);
        $kader = User::factory()->kader($assignedPosyandu->id)->create();
        $assignedBalita = Balita::factory()->create(['posyandu_id' => $assignedPosyandu->id]);
        $otherBalita = Balita::factory()->create(['posyandu_id' => $otherPosyandu->id]);
        $record = GrowthRecord::factory()->create(['balita_id' => $assignedBalita->id]);

        $this->actingAs($kader)
            ->put(route('growth-records.update', $record), [
                'balita_id' => $otherBalita->id,
                'tanggal_pemeriksaan' => today()->toDateString(),
                'berat_badan' => '8.5',
                'tinggi_badan' => '72',
                'lingkar_kepala' => '44',
                'status_gizi' => GrowthRecord::STATUS_OPTIONS[0],
                'catatan' => 'Pemeriksaan rutin',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('growth_records', [
            'id' => $record->id,
            'balita_id' => $assignedBalita->id,
        ]);
    }

    public function test_non_admin_cannot_manage_user_accounts(): void
    {
        $kader = User::factory()->create(['role' => 'kader']);

        $this->actingAs($kader)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_kader_cannot_publish_a_profile_by_forging_the_publication_field(): void
    {
        $posyandu = Posyandu::create(['name' => 'Posyandu Publik', 'code' => 'POS-PUB']);
        $kader = User::factory()->kader($posyandu->id)->create();

        $this->actingAs($kader)
            ->from(route('balita.index'))
            ->post(route('balita.store'), [
                'nik_anak' => '3506014101240055',
                'nama_anak' => 'Balita Uji',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => today()->subYear()->toDateString(),
                'nama_ibu' => 'Ibu Uji',
                'posyandu_id' => $posyandu->id,
                'is_public' => true,
            ])
            ->assertRedirect(route('balita.index'))
            ->assertInvalid(['is_public']);

        $this->assertDatabaseMissing('balitas', [
            'nik_anak' => '3506014101240055',
        ]);
    }

    public function test_admin_can_assign_posyandu_and_family_profiles_to_accounts(): void
    {
        $posyandu = Posyandu::create(['name' => 'Posyandu E', 'code' => 'POS-E']);
        $balita = Balita::factory()->create();

        $this->post(route('users.store'), [
            'name' => 'Kader Baru',
            'email' => 'kader@example.test',
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'kader@example.test',
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
        ]);

        $this->post(route('users.store'), [
            'name' => 'Keluarga Baru',
            'email' => 'family@example.test',
            'role' => 'keluarga',
            'balita_ids' => [$balita->id],
            'password' => 'strong-password-456',
            'password_confirmation' => 'strong-password-456',
        ])->assertRedirect(route('users.index'));

        $family = User::query()->where('email', 'family@example.test')->firstOrFail();
        $this->assertDatabaseHas('balita_user', [
            'user_id' => $family->id,
            'balita_id' => $balita->id,
        ]);
    }
}
