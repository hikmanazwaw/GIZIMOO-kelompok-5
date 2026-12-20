<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\GrowthRecord;
use App\Models\Posyandu;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\GrowthRecordSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GrowthRecordControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_searches_by_child_name_nik_and_exam_date_and_paginates(): void
    {
        $this->travelTo('2026-12-16 12:00:00');
        $balita = Balita::factory()->create([
            'nama_anak' => 'Alya Melati',
            'nik_anak' => '3506014101240001',
            'tanggal_lahir' => '2024-01-01',
        ]);
        $growthRecord = GrowthRecord::factory()->for($balita)->create([
            'tanggal_pemeriksaan' => '2026-10-20',
        ]);
        GrowthRecord::factory()->count(10)->for($balita)->create();

        $index = $this->get(route('growth-records.index'));
        $searchByName = $this->get(route('growth-records.index', ['search' => 'Alya']));
        $searchByNik = $this->get(route('growth-records.index', ['search' => '3506014101240001']));
        $searchByDate = $this->get(route('growth-records.index', ['search' => '2026-10-20']));

        $index->assertOk()->assertSee('page=2');
        $searchByName->assertOk()->assertSeeText($balita->nama_anak);
        $searchByNik->assertOk()->assertSeeText($balita->nik_anak);
        $searchByDate->assertOk()->assertSeeText($growthRecord->status_gizi);
    }

    public function test_index_filters_growth_records_by_gizi_status(): void
    {
        $balita = Balita::factory()->create();
        GrowthRecord::factory()->for($balita)->create([
            'status_gizi' => 'Gizi Kurang',
            'catatan' => 'Catatan status terpilih.',
        ]);
        GrowthRecord::factory()->for($balita)->create([
            'status_gizi' => 'Gizi Baik',
            'catatan' => 'Catatan status lain.',
        ]);

        $this->get(route('growth-records.index', ['status' => 'Gizi Kurang']))
            ->assertOk()
            ->assertSeeText('Catatan status terpilih.')
            ->assertDontSeeText('Catatan status lain.');
    }

    public function test_store_rejects_an_exam_before_birth_then_creates_and_updates_record(): void
    {
        $balita = Balita::factory()->create([
            'tanggal_lahir' => '2024-01-15',
        ]);

        $invalidResponse = $this->from(route('growth-records.create'))
            ->post(route('growth-records.store'), $this->validGrowthRecordData($balita, [
                'tanggal_pemeriksaan' => '2024-01-14',
            ]));

        $invalidResponse->assertRedirect(route('growth-records.create'))
            ->assertInvalid([
                'tanggal_pemeriksaan' => 'Tanggal pemeriksaan tidak boleh sebelum tanggal lahir balita.',
            ]);
        $this->assertDatabaseCount('growth_records', 0);

        $storeResponse = $this->post(route('growth-records.store'), $this->validGrowthRecordData($balita));
        $growthRecord = GrowthRecord::query()->firstOrFail();

        $storeResponse->assertRedirect(route('growth-records.show', $growthRecord))
            ->assertSessionHas('success', 'Catatan gizi berhasil ditambahkan.');
        $this->assertSame((int) $balita->id, (int) $growthRecord->balita_id);
        $this->assertSame('10.25', $growthRecord->berat_badan);

        $updateResponse = $this->put(route('growth-records.update', $growthRecord), $this->validGrowthRecordData($balita, [
            'berat_badan' => '11.50',
            'catatan' => 'Berat badan meningkat.',
        ]));

        $updateResponse->assertRedirect(route('growth-records.show', $growthRecord))
            ->assertSessionHas('success', 'Catatan gizi berhasil diperbarui.');
        $this->assertDatabaseHas('growth_records', [
            'id' => $growthRecord->id,
            'balita_id' => $balita->id,
            'berat_badan' => 11.50,
            'catatan' => 'Berat badan meningkat.',
        ]);
    }

    public function test_create_and_edit_forms_show_balita_identity_and_existing_values(): void
    {
        $balita = Balita::factory()->create([
            'nama_anak' => 'Alya Melati',
            'nik_anak' => '3506014101240001',
            'tanggal_lahir' => '2024-01-15',
        ]);
        $growthRecord = GrowthRecord::factory()->for($balita)->create([
            'tanggal_pemeriksaan' => '2024-06-15',
            'berat_badan' => '10.25',
            'status_gizi' => 'Gizi Baik',
        ]);

        $this->get(route('growth-records.create', ['balita_id' => $balita->id]))
            ->assertOk()
            ->assertSeeText('Alya Melati')
            ->assertSeeText('3506014101240001')
            ->assertSee('name="tanggal_pemeriksaan"', false);

        $this->get(route('growth-records.edit', $growthRecord))
            ->assertOk()
            ->assertSeeText('Alya Melati')
            ->assertSee('value="10.25"', false)
            ->assertSee('name="status_gizi"', false);
    }

    #[DataProvider('invalidGrowthRecordInputs')]
    public function test_store_rejects_invalid_growth_record_values(
        string $field,
        mixed $value,
        string $message,
    ): void {
        $balita = Balita::factory()->create(['tanggal_lahir' => '2024-01-01']);

        $response = $this->from(route('growth-records.create'))
            ->post(route('growth-records.store'), $this->validGrowthRecordData($balita, [$field => $value]));

        $response->assertRedirect(route('growth-records.create'))
            ->assertInvalid([$field => $message]);
        $this->assertDatabaseCount('growth_records', 0);
    }

    public static function invalidGrowthRecordInputs(): array
    {
        return [
            'balita must exist' => ['balita_id', 99999, 'Balita yang dipilih tidak ditemukan.'],
            'date cannot be in the future' => [
                'tanggal_pemeriksaan',
                now()->addDay()->toDateString(),
                'Tanggal pemeriksaan tidak boleh melebihi hari ini.',
            ],
            'weight must meet minimum' => ['berat_badan', 0.49, 'Berat badan minimal 0,5 kg.'],
            'height must meet maximum' => ['tinggi_badan', 150.01, 'Tinggi badan maksimal 150 cm.'],
            'head circumference must meet minimum' => ['lingkar_kepala', 19.99, 'Lingkar kepala minimal 20 cm.'],
            'nutrition status is required' => ['status_gizi', '', 'Status gizi wajib diisi.'],
            'nutrition status must be a supported category' => [
                'status_gizi',
                'Status lain',
                'Status gizi harus dipilih dari kategori yang tersedia.',
            ],
        ];
    }

    public function test_detail_displays_child_identity_age_and_profile_history(): void
    {
        $balita = Balita::factory()->create([
            'nik_anak' => '3506014101240001',
            'nama_anak' => 'Alya Melati',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2024-09-15',
        ]);
        $growthRecord = GrowthRecord::factory()->for($balita)->create([
            'tanggal_pemeriksaan' => '2026-12-15',
            'status_gizi' => 'Gizi Baik',
        ]);

        $this->get(route('growth-records.show', $growthRecord))
            ->assertOk()
            ->assertSeeText('Alya Melati')
            ->assertSeeText('3506014101240001')
            ->assertSeeText('Perempuan')
            ->assertSeeText('27 bulan');

        $this->get(route('balita.show', $balita))
            ->assertOk()
            ->assertSeeText('Riwayat Catatan Gizi')
            ->assertSeeText('Gizi Baik');
    }

    public function test_database_seeder_creates_five_records_for_each_simulated_balita_and_preserves_existing_profiles(): void
    {
        $balitas = Balita::factory()->count(15)->create();

        $this->seed(DatabaseSeeder::class);
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $simulationBalitas = $simulationPosyandu->balitas()->get();
        $simulationBalitaIds = $simulationBalitas->modelKeys();

        $this->assertDatabaseCount('balitas', 30);
        $this->assertCount(15, $simulationBalitas);
        $this->assertSame(75, GrowthRecord::query()->whereIn('balita_id', $simulationBalitaIds)->count());
        $this->assertSame(0, GrowthRecord::query()->whereIn('balita_id', $balitas->modelKeys())->count());

        foreach (GrowthRecord::query()->whereIn('balita_id', $simulationBalitaIds)->with('balita')->get() as $growthRecord) {
            $this->assertGreaterThanOrEqual(2.5, (float) $growthRecord->berat_badan);
            $this->assertLessThanOrEqual(22, (float) $growthRecord->berat_badan);
            $this->assertGreaterThanOrEqual(45, (float) $growthRecord->tinggi_badan);
            $this->assertLessThanOrEqual(115, (float) $growthRecord->tinggi_badan);
            $this->assertGreaterThanOrEqual(
                $growthRecord->balita->tanggal_lahir->toDateString(),
                $growthRecord->tanggal_pemeriksaan->toDateString(),
            );
        }

        $this->seed(GrowthRecordSeeder::class);
        $this->assertSame(75, GrowthRecord::query()->whereIn('balita_id', $simulationBalitaIds)->count());

        $growthRecord = GrowthRecord::query()
            ->whereIn('balita_id', $simulationBalitaIds)
            ->firstOrFail();
        $this->delete(route('growth-records.destroy', $growthRecord))
            ->assertRedirect(route('growth-records.index'))
            ->assertSessionHas('success', 'Catatan gizi berhasil dihapus.');
        $this->assertDatabaseMissing('growth_records', ['id' => $growthRecord->id]);

        $balita = $growthRecord->balita;
        $remainingRecord = GrowthRecord::factory()->for($balita)->create();
        $this->delete(route('balita.destroy', $balita));
        $this->assertDatabaseMissing('growth_records', ['id' => $remainingRecord->id]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validGrowthRecordData(Balita $balita, array $overrides = []): array
    {
        return array_merge([
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => '2024-01-15',
            'berat_badan' => '10.25',
            'tinggi_badan' => '80.50',
            'lingkar_kepala' => '45.00',
            'status_gizi' => 'Gizi Baik',
            'catatan' => 'Anak aktif.',
        ], $overrides);
    }
}
