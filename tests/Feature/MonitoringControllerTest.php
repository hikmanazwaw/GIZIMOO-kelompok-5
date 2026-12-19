<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\GrowthRecord;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Tinggi/panjang badan', false);
    }

    public function test_database_seeder_creates_exact_relational_demo_data_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('balitas', 15);
        $this->assertDatabaseCount('ibu_hamils', 7);
        $this->assertDatabaseCount('growth_records', 15);
        $this->assertDatabaseCount('ibu_growth_records', 7);
        $this->assertDatabaseCount('immunizations', 15);
        $this->assertDatabaseCount('ibu_immunizations', 7);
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
        $this->assertDatabaseCount('growth_records', 15);
        $this->assertDatabaseCount('ibu_growth_records', 7);
        $this->assertDatabaseCount('immunizations', 15);
        $this->assertDatabaseCount('ibu_immunizations', 7);
        $this->assertDatabaseCount('bidans', 2);
    }
}
