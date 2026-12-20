<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\GrowthRecord;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\Posyandu;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class MonitoringControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_live_counts_and_links_to_existing_management_pages(): void
    {
        $balita = Balita::factory()->create();
        $ibuHamil = IbuHamil::factory()->create();
        GrowthRecord::factory()->for($balita)->create();
        IbuGrowthRecord::factory()->for($ibuHamil)->create();
        Immunization::factory()->for($balita)->create();
        IbuImmunization::factory()->for($ibuHamil)->create();
        Bidan::factory()->create();

        $expectedCounts = [
            'Balita terdaftar' => 1,
            'Ibu hamil terdaftar' => 1,
            'Catatan gizi balita' => 1,
            'Catatan gizi ibu' => 1,
            'Imunisasi balita' => 1,
            'Imunisasi ibu' => 1,
            'Bidan terdaftar' => 1,
        ];

        $this->get(route('monitoring.index'))
            ->assertOk()
            ->assertSeeText('Pemantauan Kesehatan Ibu dan Anak')
            ->assertSeeText('Pemantauan Ibu Hamil')
            ->assertSeeText('Pemantauan Balita')
            ->assertSeeText('Catatan gizi balita')
            ->assertSee(route('balita.index'), false)
            ->assertViewHas('statistics', function (array $statistics) use ($expectedCounts): bool {
                return array_column($statistics, 'count', 'label') === $expectedCounts;
            });
    }

    public function test_combined_immunization_history_keeps_participant_types_separate_and_filters_records(): void
    {
        $this->travelTo(today()->startOfDay());
        $balita = Balita::factory()->create([
            'nik_anak' => '3506014101240001',
            'nama_anak' => 'Nara Balita',
        ]);
        $ibuHamil = IbuHamil::factory()->create([
            'nik_ibu' => '3506014101990001',
            'nama_ibu' => 'Sari Ibu',
        ]);
        Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'BCG',
            'status' => 'Sudah Diberikan',
            'tanggal_pemberian' => today()->subDays(7)->toDateString(),
        ]);
        IbuImmunization::factory()->for($ibuHamil)->create([
            'nama_imunisasi' => 'Td1',
            'status' => 'Terjadwal',
            'tanggal_pemberian' => today()->subDays(30)->toDateString(),
        ]);

        $this->get(route('monitoring.immunizations', ['search' => 'BCG']))
            ->assertOk()
            ->assertSeeText('Riwayat Imunisasi Balita')
            ->assertSeeText('Nara Balita')
            ->assertSeeText('BCG')
            ->assertDontSeeText('Sari Ibu');

        $this->get(route('monitoring.immunizations', ['search' => 'Td1']))
            ->assertOk()
            ->assertSeeText('Riwayat Imunisasi Ibu Hamil')
            ->assertSeeText('Sari Ibu')
            ->assertSeeText('Td1')
            ->assertDontSeeText('Nara Balita');

        $this->get(route('monitoring.immunizations', ['status' => 'Terjadwal']))
            ->assertOk()
            ->assertSeeText('Sari Ibu')
            ->assertDontSeeText('Nara Balita');

        $this->get(route('monitoring.immunizations', ['category' => 'balita']))
            ->assertOk()
            ->assertSeeText('Nara Balita')
            ->assertDontSeeText('Sari Ibu');

        $this->get(route('monitoring.immunizations', [
            'from' => today()->subDays(14)->toDateString(),
            'to' => today()->toDateString(),
        ]))
            ->assertOk()
            ->assertSeeText('Nara Balita')
            ->assertDontSeeText('Sari Ibu');
    }

    public function test_guest_sees_only_published_immunization_history_without_personal_identifiers(): void
    {
        Auth::logout();
        $publishedBalita = Balita::factory()->create([
            'is_public' => true,
            'nik_anak' => '3506014101240001',
            'nama_anak' => 'Nama Rahasia Anak',
        ]);
        $privateBalita = Balita::factory()->create([
            'nik_anak' => '3506014101240002',
            'nama_anak' => 'Anak Privat',
        ]);
        Immunization::factory()->for($publishedBalita)->create(['nama_imunisasi' => 'BCG']);
        Immunization::factory()->for($privateBalita)->create(['nama_imunisasi' => 'MMR Privat']);

        $this->get(route('monitoring.immunizations'))
            ->assertOk()
            ->assertSeeText('BCG')
            ->assertSeeText('Profil balita terpublikasi')
            ->assertDontSeeText('Nama Rahasia Anak')
            ->assertDontSeeText('3506014101240001')
            ->assertDontSeeText('Anak Privat')
            ->assertDontSeeText('MMR Privat');
    }

    public function test_guest_can_view_published_child_measurements_and_immunization_without_identifiers(): void
    {
        Auth::logout();
        $simulationPosyandu = Posyandu::query()->create([
            'name' => 'Posyandu Simulasi',
            'code' => Posyandu::SIMULATION_CODE,
        ]);
        $balita = Balita::factory()->create([
            'is_public' => true,
            'nama_anak' => 'Nama Anak Privat',
            'nik_anak' => '3506014101240001',
        ]);
        Balita::factory()->for($simulationPosyandu)->create([
            'is_public' => true,
            'nama_anak' => 'Nama Simulasi Balita',
        ]);
        $growthRecord = GrowthRecord::factory()->for($balita)->create([
            'catatan' => 'Catatan pemeriksaan privat.',
        ]);
        $immunization = Immunization::factory()->for($balita)->create([
            'lokasi_pemberian' => 'Lokasi rahasia',
        ]);
        $privateBalita = Balita::factory()->create();

        $this->get(route('balita.show', $balita))
            ->assertOk()
            ->assertSeeText('Grafik Perkembangan')
            ->assertDontSee('Nama Anak Privat', false)
            ->assertDontSeeText('3506014101240001');
        $this->get(route('balita.index'))
            ->assertOk()
            ->assertSeeText('Profil balita terpublikasi')
            ->assertSeeText('Nama Simulasi Balita')
            ->assertDontSee('Nama Anak Privat', false);
        $this->get(route('growth-records.show', $growthRecord))
            ->assertOk()
            ->assertSeeText('Berat Badan')
            ->assertDontSeeText('Catatan pemeriksaan privat.')
            ->assertDontSee('Nama Anak Privat', false)
            ->assertDontSeeText('3506014101240001');
        $this->get(route('growth-records.index'))
            ->assertOk()
            ->assertDontSee('Nama Anak Privat', false);
        $this->get(route('immunizations.show', $immunization))
            ->assertOk()
            ->assertDontSee('Nama Anak Privat', false)
            ->assertDontSeeText('Lokasi rahasia')
            ->assertDontSeeText('3506014101240001');
        $this->get(route('immunization-timelines.child', $balita))
            ->assertOk()
            ->assertSeeText('Riwayat Imunisasi')
            ->assertDontSee('Nama Anak Privat', false)
            ->assertDontSeeText('Lokasi rahasia');
        $this->get(route('balita.show', $privateBalita))->assertNotFound();
    }

    public function test_guest_can_view_published_maternal_health_records_without_identifiers(): void
    {
        Auth::logout();
        $simulationPosyandu = Posyandu::query()->create([
            'name' => 'Posyandu Simulasi',
            'code' => Posyandu::SIMULATION_CODE,
        ]);
        $ibuHamil = IbuHamil::factory()->create([
            'is_public' => true,
            'nama_ibu' => 'Nama Ibu Privat',
            'nik_ibu' => '3506014101990001',
            'hpht' => '2025-01-01',
            'hpl' => '2025-10-08',
        ]);
        IbuHamil::factory()->for($simulationPosyandu)->create([
            'is_public' => true,
            'nama_ibu' => 'Nama Simulasi Ibu',
        ]);
        $growthRecord = IbuGrowthRecord::factory()->for($ibuHamil)->create([
            'catatan' => 'Catatan pemeriksaan privat.',
        ]);
        $immunization = IbuImmunization::factory()->for($ibuHamil)->create([
            'lokasi_pemberian' => 'Lokasi rahasia',
        ]);

        $this->get(route('ibu-hamils.show', $ibuHamil))
            ->assertOk()
            ->assertDontSee('Nama Ibu Privat', false)
            ->assertDontSeeText('3506014101990001');
        $this->get(route('ibu-hamils.index'))
            ->assertOk()
            ->assertSeeText('Nama Simulasi Ibu')
            ->assertDontSee('Nama Ibu Privat', false);
        $this->get(route('ibu-growth-records.show', $growthRecord))
            ->assertOk()
            ->assertSeeText('Hasil Pemeriksaan')
            ->assertDontSeeText('Catatan pemeriksaan privat.')
            ->assertDontSee('Nama Ibu Privat', false)
            ->assertDontSeeText('3506014101990001');
        $this->get(route('ibu-growth-records.index'))
            ->assertOk()
            ->assertDontSee('Nama Ibu Privat', false);
        $this->get(route('ibu-immunizations.show', $immunization))
            ->assertOk()
            ->assertDontSee('Nama Ibu Privat', false)
            ->assertDontSeeText('3506014101990001')
            ->assertDontSeeText('Lokasi rahasia');
        $this->get(route('immunization-timelines.mother', $ibuHamil))
            ->assertOk()
            ->assertSeeText('Riwayat Imunisasi')
            ->assertDontSee('Nama Ibu Privat', false)
            ->assertDontSeeText('3506014101990001')
            ->assertDontSeeText('2025-01-01');
    }

    public function test_guest_cannot_see_mutation_actions_on_public_reminders(): void
    {
        Auth::logout();
        $balita = Balita::factory()->create(['is_public' => true]);
        $immunization = Immunization::factory()->for($balita)->create([
            'nama_imunisasi' => 'BCG',
        ]);

        $this->get(route('reminders.index'))
            ->assertOk()
            ->assertSeeText('BCG')
            ->assertDontSee(route('immunizations.destroy', $immunization), false);
    }

    public function test_homepage_monitoring_service_links_to_the_dashboard(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('monitoring.index').'"', false);
    }

    public function test_maternal_profile_displays_its_gizi_and_immunization_history(): void
    {
        $ibuHamil = IbuHamil::factory()->create(['nama_ibu' => 'Sari Ibu']);
        IbuGrowthRecord::factory()->for($ibuHamil)->create([
            'status_gizi' => 'Normal',
            'catatan' => 'Catatan simulasi pemeriksaan.',
        ]);
        IbuImmunization::factory()->for($ibuHamil)->create([
            'nama_imunisasi' => 'Td1',
        ]);

        $this->get(route('ibu-hamils.show', $ibuHamil))
            ->assertOk()
            ->assertSeeText('Riwayat Pemantauan Gizi')
            ->assertSeeText('Catatan simulasi pemeriksaan.')
            ->assertSeeText('Riwayat Imunisasi Ibu')
            ->assertSeeText('Td1');
    }

    public function test_child_profile_displays_database_measurements_and_time_series_graphs(): void
    {
        $balita = Balita::factory()->create([
            'tanggal_lahir' => today()->subYears(2)->toDateString(),
        ]);
        GrowthRecord::factory()->for($balita)->create([
            'tanggal_pemeriksaan' => today()->subMonth()->toDateString(),
            'berat_badan' => 8.0,
            'tinggi_badan' => 70.0,
            'status_gizi' => 'Gizi Baik',
        ]);
        GrowthRecord::factory()->for($balita)->create([
            'tanggal_pemeriksaan' => today()->toDateString(),
            'berat_badan' => 8.6,
            'tinggi_badan' => 72.0,
            'status_gizi' => 'Gizi Baik',
        ]);

        $this->get(route('balita.show', $balita))
            ->assertOk()
            ->assertSeeText('Ringkasan Pemantauan Terbaru')
            ->assertSeeText('8,60 kg')
            ->assertSeeText('Perubahan dari pemeriksaan sebelumnya')
            ->assertSeeText('Grafik Perkembangan')
            ->assertSee('polyline', false)
            ->assertSee('Berat badan', false)
            ->assertSee('Tinggi badan', false);
    }

    public function test_nutrition_chart_page_filters_public_profiles_by_category_and_date_range(): void
    {
        Auth::logout();
        $simulationPosyandu = Posyandu::query()->create([
            'name' => 'Posyandu Simulasi',
            'code' => Posyandu::SIMULATION_CODE,
        ]);
        $childOne = Balita::factory()->for($simulationPosyandu)->create([
            'is_public' => true,
            'nama_anak' => 'Balita Satu',
        ]);
        $childTwo = Balita::factory()->for($simulationPosyandu)->create([
            'is_public' => true,
            'nama_anak' => 'Balita Dua',
        ]);
        GrowthRecord::factory()->for($childOne)->create([
            'tanggal_pemeriksaan' => today()->subDays(5)->toDateString(),
            'berat_badan' => 8.25,
            'tinggi_badan' => 71.50,
        ]);
        GrowthRecord::factory()->for($childTwo)->create([
            'tanggal_pemeriksaan' => today()->subDays(3)->toDateString(),
            'berat_badan' => 10.75,
            'tinggi_badan' => 76.25,
        ]);

        $this->get(route('monitoring.nutrition-charts', [
            'category' => 'balita',
            'profile' => $childOne->getKey(),
            'range' => 'custom',
            'from' => today()->subDays(10)->toDateString(),
            'to' => today()->toDateString(),
        ]))
            ->assertOk()
            ->assertSeeText('Grafik Pemantauan Gizi')
            ->assertSeeText('Balita Satu')
            ->assertSeeText('8,25 kg')
            ->assertSeeText('71,50 cm')
            ->assertDontSeeText('10,75 kg')
            ->assertSee('Perkembangan Berat Badan Balita', false)
            ->assertSee('Perkembangan Tinggi Badan Balita', false);

        $mother = IbuHamil::factory()->for($simulationPosyandu)->create([
            'is_public' => true,
            'nama_ibu' => 'Ibu Satu',
        ]);
        IbuGrowthRecord::factory()->for($mother)->create([
            'tanggal_pemeriksaan' => today()->subMonth()->toDateString(),
            'berat_badan' => 55.40,
        ]);

        $this->get(route('monitoring.nutrition-charts', [
            'category' => 'ibu',
            'profile' => $mother->getKey(),
            'range' => 'all',
        ]))
            ->assertOk()
            ->assertSeeText('Ibu Satu')
            ->assertSeeText('55,40 kg')
            ->assertSee('Perkembangan Berat Badan Ibu Hamil', false)
            ->assertDontSee('Perkembangan Tinggi Badan Balita', false)
            ->assertSee('href="'.htmlspecialchars(route('monitoring.nutrition-charts', ['category' => 'balita', 'range' => 'all']), ENT_QUOTES).'"', false)
            ->assertSee('href="'.htmlspecialchars(route('monitoring.nutrition-charts', ['category' => 'ibu', 'range' => 'all']), ENT_QUOTES).'"', false);
    }

    public function test_nutrition_chart_handles_empty_measurements_and_rejects_invalid_custom_dates(): void
    {
        Auth::logout();
        $balita = Balita::factory()->create([
            'is_public' => true,
            'nama_anak' => 'Balita Kosong',
        ]);

        $this->get(route('monitoring.nutrition-charts', [
            'category' => 'balita',
            'profile' => $balita->getKey(),
            'range' => 'custom',
            'from' => '2026-12-20',
            'to' => '2026-12-01',
        ]))
            ->assertSessionHasErrors(['to']);

        $this->get(route('monitoring.nutrition-charts', [
            'category' => 'balita',
            'profile' => $balita->getKey(),
            'range' => 'all',
        ]))
            ->assertOk()
            ->assertSeeText('Belum tersedia data pengukuran untuk profil dan rentang waktu yang dipilih.');
    }

    public function test_database_seeder_creates_exact_relational_demo_data_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('balitas', 15);
        $this->assertDatabaseCount('ibu_hamils', 7);
        $this->assertDatabaseCount('growth_records', 75);
        $this->assertDatabaseCount('ibu_growth_records', 28);
        $this->assertDatabaseCount('immunizations', 45);
        $this->assertDatabaseCount('ibu_immunizations', 21);
        $this->assertDatabaseCount('bidans', 2);

        $this->assertSame(15, GrowthRecord::query()->distinct()->count('balita_id'));
        $this->assertSame(15, Immunization::query()->distinct()->count('balita_id'));
        $this->assertSame(7, IbuGrowthRecord::query()->distinct()->count('ibu_hamil_id'));
        $this->assertSame(7, IbuImmunization::query()->distinct()->count('ibu_hamil_id'));

        foreach (GrowthRecord::query()->with('balita')->get() as $record) {
            $this->assertNotNull($record->balita);
        }

        foreach (IbuGrowthRecord::query()->with('ibuHamil')->get() as $record) {
            $this->assertNotNull($record->ibuHamil);
        }

        foreach (Immunization::query()->with('balita')->get() as $record) {
            $this->assertNotNull($record->balita);
        }

        foreach (IbuImmunization::query()->with('ibuHamil')->get() as $record) {
            $this->assertNotNull($record->ibuHamil);
        }

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('balitas', 15);
        $this->assertDatabaseCount('ibu_hamils', 7);
        $this->assertDatabaseCount('growth_records', 75);
        $this->assertDatabaseCount('ibu_growth_records', 28);
        $this->assertDatabaseCount('immunizations', 45);
        $this->assertDatabaseCount('ibu_immunizations', 21);
        $this->assertDatabaseCount('bidans', 2);
    }
}
