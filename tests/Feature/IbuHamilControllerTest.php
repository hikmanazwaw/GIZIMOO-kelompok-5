<?php

namespace Tests\Feature;

use App\Models\IbuHamil;
use App\Models\Posyandu;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IbuHamilControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_searches_filters_and_paginates_ibu_hamil(): void
    {
        $matching = IbuHamil::factory()->create([
            'nik_ibu' => '3506014101990001',
            'nama_ibu' => 'Siti Aminah',
            'status_kehamilan' => 'Hamil',
            'kehamilan_ke' => 2,
        ]);
        IbuHamil::factory()->create([
            'nama_ibu' => 'Rina Kartika',
            'status_kehamilan' => 'Selesai',
            'kehamilan_ke' => 1,
        ]);
        IbuHamil::factory()->count(9)->create();

        $this->get(route('ibu-hamils.index'))
            ->assertOk()
            ->assertSee('page=2');

        $this->get(route('ibu-hamils.index', ['search' => 'Siti']))
            ->assertOk()
            ->assertSeeText('Siti Aminah')
            ->assertDontSeeText('Rina Kartika');

        $this->get(route('ibu-hamils.index', ['status' => 'Hamil', 'kehamilan_ke' => 2]))
            ->assertOk()
            ->assertSeeText('Siti Aminah');
    }

    public function test_store_creates_ibu_hamil_and_redirects_to_detail(): void
    {
        $response = $this->post(route('ibu-hamils.store'), $this->validIbuHamilData());

        $ibuHamil = IbuHamil::query()->firstOrFail();

        $response->assertRedirect(route('ibu-hamils.show', $ibuHamil))
            ->assertSessionHas('success', 'Data ibu hamil berhasil ditambahkan.');
        $this->assertDatabaseHas('ibu_hamils', [
            'nik_ibu' => '3506014101990001',
            'nama_ibu' => 'Siti Aminah',
        ]);
    }

    public function test_store_rejects_invalid_required_and_cross_field_values(): void
    {
        $this->from(route('ibu-hamils.create'))
            ->post(route('ibu-hamils.store'), [])
            ->assertRedirect(route('ibu-hamils.create'))
            ->assertSessionHasErrors([
                'nik_ibu',
                'nama_ibu',
                'tanggal_lahir',
                'alamat',
                'no_hp',
                'kehamilan_ke',
                'hpht',
                'hpl',
                'status_kehamilan',
            ]);

        $this->from(route('ibu-hamils.create'))
            ->post(route('ibu-hamils.store'), array_merge($this->validIbuHamilData(), [
                'tanggal_lahir' => '2026-11-01',
            ]))
            ->assertRedirect(route('ibu-hamils.create'))
            ->assertInvalid([
                'tanggal_lahir' => 'Tanggal lahir ibu harus lebih awal daripada HPHT.',
            ]);
    }

    public function test_update_allows_current_nik_and_updates_ibu_hamil(): void
    {
        $ibuHamil = IbuHamil::factory()->create(['nik_ibu' => '3506014101990001']);

        $this->put(route('ibu-hamils.update', $ibuHamil), array_merge(
            $this->validIbuHamilData(),
            ['nama_ibu' => 'Siti Aminah Baru'],
        ))
            ->assertRedirect(route('ibu-hamils.show', $ibuHamil))
            ->assertSessionHas('success', 'Data ibu hamil berhasil diperbarui.');

        $this->assertDatabaseHas('ibu_hamils', [
            'id' => $ibuHamil->id,
            'nik_ibu' => '3506014101990001',
            'nama_ibu' => 'Siti Aminah Baru',
        ]);
    }

    public function test_destroy_deletes_ibu_hamil(): void
    {
        $ibuHamil = IbuHamil::factory()->create();

        $this->delete(route('ibu-hamils.destroy', $ibuHamil))
            ->assertRedirect(route('ibu-hamils.index'))
            ->assertSessionHas('success', 'Data ibu hamil berhasil dihapus.');

        $this->assertModelMissing($ibuHamil);
    }

    public function test_database_seeder_creates_exactly_seven_ibu_hamil_with_consistent_dates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $ibuHamils = $simulationPosyandu->ibuHamils()->get();

        $this->assertCount(7, $ibuHamils);

        foreach ($ibuHamils as $ibuHamil) {
            $this->assertMatchesRegularExpression('/^\d{16}$/', $ibuHamil->nik_ibu);
            $this->assertSame(
                $ibuHamil->hpht->copy()->addDays(280)->toDateString(),
                $ibuHamil->hpl->toDateString(),
            );
        }
    }

    private function validIbuHamilData(): array
    {
        return [
            'nik_ibu' => '3506014101990001',
            'nama_ibu' => 'Siti Aminah',
            'tanggal_lahir' => '1995-01-01',
            'alamat' => 'Jl. Melati No. 10, Kediri',
            'no_hp' => '081234567890',
            'nama_suami' => 'Ahmad Santoso',
            'kehamilan_ke' => 2,
            'hpht' => '2026-10-01',
            'hpl' => '2027-07-08',
            'golongan_darah' => 'A',
            'berat_badan_awal' => 58.50,
            'tinggi_badan' => 160.00,
            'status_kehamilan' => 'Hamil',
            'catatan' => 'Rutin meminum tablet tambah darah.',
        ];
    }
}
