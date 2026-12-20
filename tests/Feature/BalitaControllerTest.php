<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Posyandu;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BalitaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_searches_balitas_by_name_or_nik_and_paginates(): void
    {
        $matchingBalita = Balita::factory()->create([
            'nik_anak' => '3506014101240001',
            'nama_anak' => 'Alya Melati',
        ]);
        $nonmatchingBalita = Balita::factory()->create(['nama_anak' => 'Rizky Pratama']);
        Balita::factory()->count(9)->create();

        $firstPage = $this->get(route('balita.index'));
        $secondPage = $this->get(route('balita.index', ['page' => 2]));
        $searchByName = $this->get(route('balita.index', ['search' => 'Alya']));
        $searchByNik = $this->get(route('balita.index', ['search' => '3506014101240001']));

        $firstPage->assertOk()->assertSee('page=2');
        $secondPage->assertOk()->assertSeeText($matchingBalita->nama_anak);
        $searchByName->assertOk()->assertSeeText($matchingBalita->nama_anak);
        $searchByNik->assertOk()->assertSeeText($matchingBalita->nik_anak);
        $searchByName->assertDontSeeText($nonmatchingBalita->nama_anak);
    }

    public function test_store_creates_a_balita_and_redirects_to_its_profile(): void
    {
        $response = $this->post(route('balita.store'), $this->validBalitaData());

        $balita = Balita::query()->firstOrFail();

        $response->assertRedirect(route('balita.show', $balita))
            ->assertSessionHas('success', 'Profil balita berhasil ditambahkan.');
        $this->assertDatabaseHas('balitas', [
            'nik_anak' => '3506014101240001',
            'nama_anak' => 'Alya Melati',
        ]);
    }

    public function test_create_and_edit_forms_render_with_profile_fields(): void
    {
        $balita = Balita::factory()->create();

        $this->get(route('balita.create'))
            ->assertOk()
            ->assertSee('name="nik_anak"', false)
            ->assertSee('name="nama_ibu"', false);

        $this->get(route('balita.edit', $balita))
            ->assertOk()
            ->assertSee($balita->nik_anak)
            ->assertSee($balita->nama_ibu);
    }

    public function test_store_displays_required_field_messages_in_indonesian(): void
    {
        $response = $this->from(route('balita.create'))
            ->post(route('balita.store'), []);

        $response->assertRedirect(route('balita.create'))
            ->assertSessionHasErrors([
                'nik_anak',
                'nama_anak',
                'jenis_kelamin',
                'tanggal_lahir',
                'nama_ibu',
            ])
            ->assertInvalid(['nik_anak' => 'NIK anak wajib diisi.']);
    }

    #[DataProvider('invalidBalitaInputs')]
    public function test_store_rejects_invalid_field_values(
        string $field,
        mixed $value,
        string $message,
    ): void {
        $response = $this->from(route('balita.create'))
            ->post(route('balita.store'), array_merge($this->validBalitaData(), [$field => $value]));

        $response->assertRedirect(route('balita.create'))
            ->assertInvalid([$field => $message]);
        $this->assertDatabaseCount('balitas', 0);
    }

    public static function invalidBalitaInputs(): array
    {
        return [
            'NIK must have 16 digits' => ['nik_anak', '123', 'NIK anak harus terdiri dari tepat 16 angka.'],
            'name cannot exceed 100 characters' => ['nama_anak', str_repeat('A', 101), 'Nama anak maksimal 100 karakter.'],
            'gender must be supported' => ['jenis_kelamin', 'Tidak diketahui', 'Jenis kelamin harus Laki-laki atau Perempuan.'],
            'birth date must be valid' => ['tanggal_lahir', 'bukan tanggal', 'Tanggal lahir harus berupa tanggal yang valid.'],
            'birth date cannot be in the future' => [
                'tanggal_lahir',
                now()->addDay()->toDateString(),
                'Tanggal lahir tidak boleh melebihi hari ini.',
            ],
            'birth date cannot be over five years ago' => [
                'tanggal_lahir',
                now()->subYears(5)->subDay()->toDateString(),
                'Usia balita tidak boleh lebih dari 5 tahun.',
            ],
            'mother name cannot exceed 100 characters' => ['nama_ibu', str_repeat('B', 101), 'Nama ibu maksimal 100 karakter.'],
        ];
    }

    public function test_store_rejects_non_string_names_from_json_requests(): void
    {
        $response = $this->postJson(route('balita.store'), array_merge(
            $this->validBalitaData(),
            ['nama_anak' => 123, 'nama_ibu' => 123],
        ));

        $response->assertInvalid([
            'nama_anak' => 'Nama anak harus berupa teks.',
            'nama_ibu' => 'Nama ibu harus berupa teks.',
        ]);
        $this->assertDatabaseCount('balitas', 0);
    }

    public function test_store_rejects_a_nik_that_is_already_registered(): void
    {
        Balita::factory()->create(['nik_anak' => '3506014101240001']);

        $response = $this->from(route('balita.create'))
            ->post(route('balita.store'), $this->validBalitaData());

        $response->assertRedirect(route('balita.create'))
            ->assertInvalid(['nik_anak' => 'NIK anak ini sudah terdaftar.']);
        $this->assertDatabaseCount('balitas', 1);
    }

    public function test_update_allows_the_current_nik_and_updates_the_profile(): void
    {
        $balita = Balita::factory()->create(['nik_anak' => '3506014101240001']);

        $response = $this->put(route('balita.update', $balita), array_merge(
            $this->validBalitaData(),
            ['nik_anak' => $balita->nik_anak, 'nama_anak' => 'Nama Diperbarui'],
        ));

        $response->assertRedirect(route('balita.show', $balita))
            ->assertSessionHas('success', 'Profil balita berhasil diperbarui.');
        $this->assertDatabaseHas('balitas', [
            'id' => $balita->id,
            'nik_anak' => $balita->nik_anak,
            'nama_anak' => 'Nama Diperbarui',
        ]);
    }

    public function test_update_rejects_a_nik_assigned_to_another_profile(): void
    {
        $balita = Balita::factory()->create();
        $anotherBalita = Balita::factory()->create();

        $response = $this->from(route('balita.edit', $balita))
            ->put(route('balita.update', $balita), array_merge(
                $this->validBalitaData(),
                ['nik_anak' => $anotherBalita->nik_anak],
            ));

        $response->assertRedirect(route('balita.edit', $balita))
            ->assertInvalid(['nik_anak' => 'NIK anak ini sudah terdaftar.']);
        $this->assertDatabaseHas('balitas', [
            'id' => $balita->id,
            'nik_anak' => $balita->nik_anak,
        ]);
    }

    public function test_show_displays_the_profile_and_calculated_age(): void
    {
        $this->travelTo('2026-12-15 12:00:00');
        $balita = Balita::factory()->create(['tanggal_lahir' => '2024-09-15']);

        $this->get(route('balita.show', $balita))
            ->assertOk()
            ->assertSeeText($balita->nama_anak)
            ->assertSeeText('2 tahun 3 bulan');
    }

    public function test_destroy_deletes_the_profile_and_sets_a_success_message(): void
    {
        $balita = Balita::factory()->create();

        $this->delete(route('balita.destroy', $balita))
            ->assertRedirect(route('balita.index'))
            ->assertSessionHas('success', 'Profil balita berhasil dihapus.');

        $this->assertDatabaseMissing('balitas', ['id' => $balita->id]);
    }

    public function test_database_seeder_creates_fifteen_balitas_with_sixteen_digit_niks(): void
    {
        $this->seed(DatabaseSeeder::class);
        $simulationPosyandu = Posyandu::query()
            ->where('code', Posyandu::SIMULATION_CODE)
            ->firstOrFail();
        $balitas = $simulationPosyandu->balitas()->get();

        $this->assertCount(15, $balitas);

        foreach ($balitas as $balita) {
            $this->assertMatchesRegularExpression('/^(3506|3571)\d{12}$/', $balita->nik_anak);
            $tanggalLahirDiNik = substr($balita->nik_anak, 6, 6);
            $hariLahir = (int) $balita->tanggal_lahir->format('d');
            $hariNIK = $hariLahir + ($balita->jenis_kelamin === 'Perempuan' ? 40 : 0);

            $this->assertGreaterThanOrEqual(now()->subYears(5)->toDateString(), $balita->tanggal_lahir->toDateString());
            $this->assertLessThanOrEqual(now()->toDateString(), $balita->tanggal_lahir->toDateString());
            $this->assertSame(
                sprintf('%02d%s', $hariNIK, $balita->tanggal_lahir->format('my')),
                $tanggalLahirDiNik,
            );
        }
    }

    /**
     * @return array<string, string>
     */
    private function validBalitaData(): array
    {
        return [
            'nik_anak' => '3506014101240001',
            'nama_anak' => 'Alya Melati',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2024-01-01',
            'nama_ibu' => 'Siti Aminah',
        ];
    }
}
