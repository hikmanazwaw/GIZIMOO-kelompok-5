<?php

namespace Tests\Feature;

use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\Posyandu;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IbuGrowthRecordControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_searches_filters_and_paginates_maternal_growth_records(): void
    {
        $ibuHamil = IbuHamil::factory()->create([
            'nama_ibu' => 'Siti Aminah',
            'nik_ibu' => '3506014101990001',
        ]);
        $matching = IbuGrowthRecord::factory()->create([
            'ibu_hamil_id' => $ibuHamil->id,
            'status_gizi' => 'Normal',
        ]);
        IbuGrowthRecord::factory()->create([
            'status_gizi' => 'KEK',
        ]);
        IbuGrowthRecord::factory()->count(9)->create();

        $this->get(route('ibu-growth-records.index'))
            ->assertOk()
            ->assertSee('page=2');

        $this->get(route('ibu-growth-records.index', ['search' => 'Siti']))
            ->assertOk()
            ->assertSeeText('Siti Aminah');

        $this->get(route('ibu-growth-records.index', [
            'status' => 'Normal',
            'ibu_hamil_id' => $matching->ibu_hamil_id,
        ]))->assertOk()
            ->assertSeeText('Siti Aminah');
    }

    public function test_store_creates_maternal_growth_record_and_redirects_to_detail(): void
    {
        $ibuHamil = IbuHamil::factory()->create(['hpht' => '2026-10-01']);

        $response = $this->post(route('ibu-growth-records.store'), [
            'ibu_hamil_id' => $ibuHamil->id,
            'tanggal_pemeriksaan' => '2026-12-01',
            'usia_kehamilan' => '20 minggu 3 hari',
            'berat_badan' => 58.50,
            'tinggi_badan' => 160.00,
            'lingkar_lengan_atas' => 24.5,
            'tekanan_darah' => '120/80',
            'kadar_hb' => 12.3,
            'pemberian_ttd' => true,
            'status_gizi' => 'Normal',
            'catatan' => 'Pola makan seimbang dan konsumsi TTD terus dijaga.',
        ]);

        $record = IbuGrowthRecord::query()->firstOrFail();

        $response->assertRedirect(route('ibu-growth-records.show', $record))
            ->assertSessionHas('success', 'Catatan gizi ibu hamil berhasil ditambahkan.');
        $this->assertDatabaseHas('ibu_growth_records', [
            'id' => $record->id,
            'ibu_hamil_id' => $ibuHamil->id,
            'status_gizi' => 'Normal',
            'lingkar_lengan_atas' => 24.5,
        ]);
    }

    public function test_store_rejects_required_fields_and_date_before_hpht(): void
    {
        $ibuHamil = IbuHamil::factory()->create(['hpht' => '2026-10-01']);

        $this->from(route('ibu-growth-records.create'))
            ->post(route('ibu-growth-records.store'), [])
            ->assertRedirect(route('ibu-growth-records.create'))
            ->assertSessionHasErrors([
                'ibu_hamil_id',
                'tanggal_pemeriksaan',
                'berat_badan',
                'lingkar_lengan_atas',
                'status_gizi',
            ]);

        $this->from(route('ibu-growth-records.create'))
            ->post(route('ibu-growth-records.store'), array_merge($this->validRecordData($ibuHamil), [
                'tanggal_pemeriksaan' => '2026-09-30',
            ]))
            ->assertRedirect(route('ibu-growth-records.create'))
            ->assertSessionHasErrors([
                'tanggal_pemeriksaan' => 'Tanggal pemeriksaan tidak boleh lebih awal daripada HPHT ibu.',
            ]);
    }

    public function test_update_changes_record_and_preserves_maternal_relationship(): void
    {
        $ibuHamil = IbuHamil::factory()->create(['hpht' => '2026-10-01']);
        $record = IbuGrowthRecord::factory()->create([
            'ibu_hamil_id' => $ibuHamil->id,
            'status_gizi' => 'Normal',
        ]);

        $this->put(route('ibu-growth-records.update', $record), array_merge(
            $this->validRecordData($ibuHamil),
            [
                'berat_badan' => 60.25,
                'status_gizi' => 'Risiko KEK',
                'lingkar_lengan_atas' => 22.8,
            ],
        ))->assertRedirect(route('ibu-growth-records.show', $record))
            ->assertSessionHas('success', 'Catatan gizi ibu hamil berhasil diperbarui.');

        $this->assertDatabaseHas('ibu_growth_records', [
            'id' => $record->id,
            'ibu_hamil_id' => $ibuHamil->id,
            'berat_badan' => 60.25,
            'status_gizi' => 'Risiko KEK',
        ]);
    }

    public function test_destroy_deletes_maternal_growth_record(): void
    {
        $record = IbuGrowthRecord::factory()->create();

        $this->delete(route('ibu-growth-records.destroy', $record))
            ->assertRedirect(route('ibu-growth-records.index'))
            ->assertSessionHas('success', 'Catatan gizi ibu hamil berhasil dihapus.');

        $this->assertModelMissing($record);
    }

    public function test_database_seeder_creates_four_maternal_growth_records_for_each_profile(): void
    {
        $this->seed(DatabaseSeeder::class);
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $ibuHamils = $simulationPosyandu->ibuHamils()->get();

        $this->assertCount(7, $ibuHamils);
        $this->assertSame(28, IbuGrowthRecord::query()->whereIn('ibu_hamil_id', $ibuHamils->modelKeys())->count());

        foreach (IbuGrowthRecord::query()->get() as $record) {
            $this->assertNotNull(IbuHamil::query()->find($record->ibu_hamil_id));

            $expectedStatus = (float) $record->lingkar_lengan_atas < 23.5
                ? $record->status_gizi !== 'Normal'
                : $record->status_gizi === 'Normal';
            $this->assertTrue((bool) $expectedStatus);
        }
    }

    private function validRecordData(IbuHamil $ibuHamil): array
    {
        return [
            'ibu_hamil_id' => $ibuHamil->id,
            'tanggal_pemeriksaan' => '2026-12-01',
            'usia_kehamilan' => '20 minggu 3 hari',
            'berat_badan' => 58.50,
            'tinggi_badan' => 160.00,
            'lingkar_lengan_atas' => 24.5,
            'tekanan_darah' => '120/80',
            'kadar_hb' => 12.3,
            'pemberian_ttd' => true,
            'status_gizi' => 'Normal',
            'catatan' => 'Pola makan seimbang dan konsumsi TTD terus dijaga.',
        ];
    }
}
