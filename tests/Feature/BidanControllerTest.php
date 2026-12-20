<?php

namespace Tests\Feature;

use App\Models\Bidan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BidanControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_searches_filters_and_orders_bidan_data(): void
    {
        Bidan::factory()->create([
            'nama_bidan' => 'Zahra Puspita, A.Md.Keb.',
            'nomor_str' => 'STR-ZAHRA-001',
            'tempat_praktik' => 'Posyandu Melati',
            'status_aktif' => 'Aktif',
        ]);
        Bidan::factory()->create([
            'nama_bidan' => 'Dewi Anggraini, A.Md.Keb.',
            'nomor_str' => 'STR-DEWI-002',
            'tempat_praktik' => 'Puskesmas Kecamatan',
            'status_aktif' => 'Cuti',
        ]);
        Bidan::factory()->create([
            'nama_bidan' => 'Ayu Lestari, S.Tr.Keb.',
            'nomor_str' => 'STR-AYU-003',
            'tempat_praktik' => 'Posyandu Melati',
            'status_aktif' => 'Aktif',
        ]);

        $this->get(route('bidans.index', ['search' => 'STR-ZAHRA']))
            ->assertOk()
            ->assertSeeText('Zahra Puspita, A.Md.Keb.')
            ->assertDontSeeText('Dewi Anggraini, A.Md.Keb.');

        $this->get(route('bidans.index', ['search' => 'Dewi Anggraini']))
            ->assertOk()
            ->assertSeeText('Dewi Anggraini, A.Md.Keb.')
            ->assertDontSeeText('Zahra Puspita, A.Md.Keb.');

        $this->get(route('bidans.index', ['search' => 'Puskesmas Kecamatan']))
            ->assertOk()
            ->assertSeeText('Dewi Anggraini, A.Md.Keb.')
            ->assertDontSeeText('Zahra Puspita, A.Md.Keb.');

        $this->get(route('bidans.index', [
            'status' => 'Aktif',
            'tempat_praktik' => 'Posyandu Melati',
            'sort' => 'nama_bidan',
            'direction' => 'asc',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Ayu Lestari, S.Tr.Keb.', 'Zahra Puspita, A.Md.Keb.'])
            ->assertDontSeeText('Dewi Anggraini, A.Md.Keb.');

        $this->get(route('bidans.index', ['sort' => 'nama_bidan desc; DROP TABLE bidans']))
            ->assertOk()
            ->assertSeeText('Zahra Puspita, A.Md.Keb.');

        $this->assertDatabaseCount('bidans', 3);
    }

    public function test_index_paginates_bidan_data_and_preserves_filters(): void
    {
        Bidan::factory()->count(11)->create(['status_aktif' => 'Aktif']);

        $this->get(route('bidans.index', ['status' => 'Aktif']))
            ->assertOk()
            ->assertSee('page=2')
            ->assertSee('status=Aktif');
    }

    public function test_create_store_and_show_render_and_persist_a_bidan_with_photo(): void
    {
        Storage::fake('public');

        $this->get(route('bidans.create'))->assertOk();

        $this->post(route('bidans.store'), array_merge($this->validBidanData(), [
            'foto' => UploadedFile::fake()->create('bidan.jpg', 10, 'image/jpeg'),
        ]))
            ->assertRedirect(route('bidans.show', Bidan::query()->firstOrFail()))
            ->assertSessionHas('success', 'Data bidan berhasil ditambahkan.');

        $bidan = Bidan::query()->firstOrFail();

        $this->assertDatabaseHas('bidans', [
            'id' => $bidan->id,
            'nama_bidan' => 'Dewi Anggraini, A.Md.Keb.',
            'tempat_praktik' => 'Posyandu Melati',
        ]);
        Storage::disk('public')->assertExists($bidan->foto);

        $this->get(route('bidans.show', $bidan))
            ->assertOk()
            ->assertSeeText('Hubungi via WhatsApp')
            ->assertSee('https://wa.me/6281234567890');
    }

    public function test_guest_sees_practice_information_without_private_contact_or_licence_numbers(): void
    {
        Auth::logout();
        Storage::fake('public');
        $bidan = Bidan::factory()->create([
            'nama_bidan' => 'Bidan Publik',
            'nomor_str' => 'STR-PRIVATE-001',
            'nomor_sipb' => 'SIPB-PRIVATE-001',
            'no_telepon' => '081234567890',
            'email' => 'private-bidan@example.test',
            'alamat' => 'Alamat Pribadi 123',
            'tempat_praktik' => 'Klinik Publik',
            'jadwal_praktik' => 'Senin 08.00-12.00',
            'catatan' => 'Catatan internal bidan',
            'status_aktif' => 'Aktif',
        ]);

        $this->get(route('bidans.show', $bidan))
            ->assertOk()
            ->assertSeeText('Klinik Publik')
            ->assertSeeText('Senin 08.00-12.00')
            ->assertSeeText('Ajukan Konsultasi')
            ->assertDontSeeText('STR-PRIVATE-001')
            ->assertDontSeeText('SIPB-PRIVATE-001')
            ->assertDontSeeText('081234567890')
            ->assertDontSeeText('private-bidan@example.test')
            ->assertDontSeeText('Alamat Pribadi 123')
            ->assertDontSeeText('Catatan internal bidan');
    }

    public function test_store_generates_a_persistent_unique_avatar_when_photo_is_not_uploaded(): void
    {
        Storage::fake('public');

        $this->post(route('bidans.store'), $this->validBidanData())
            ->assertRedirect();

        $first = Bidan::query()->firstOrFail();
        $this->assertNotNull($first->foto);
        Storage::disk('public')->assertExists($first->foto);

        $secondData = array_merge($this->validBidanData(), [
            'nama_bidan' => 'Siti Nurhaliza, S.Tr.Keb.',
            'nomor_str' => 'STR-VALID-0002',
            'nomor_sipb' => 'SIPB-VALID-0002',
            'email' => 'siti.valid@example.test',
        ]);

        $this->post(route('bidans.store'), $secondData)->assertRedirect();

        $second = Bidan::query()->where('nomor_str', 'STR-VALID-0002')->firstOrFail();
        $this->assertNotNull($second->foto);
        $this->assertNotSame($first->foto, $second->foto);
        Storage::disk('public')->assertExists($second->foto);

        $this->get(route('bidans.index'))->assertOk()->assertSeeText($first->nama_bidan);
        $this->get(route('bidans.show', $first))->assertOk()->assertSee($first->avatar_url, false);
    }

    public function test_detail_escapes_user_supplied_bidan_content(): void
    {
        $bidan = Bidan::factory()->create([
            'nama_bidan' => '<script>alert("nama")</script>',
            'catatan' => '<script>alert("catatan")</script>',
        ]);

        $this->get(route('bidans.show', $bidan))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert', false);
    }

    public function test_store_rejects_missing_required_fields_and_duplicate_legal_contact_values(): void
    {
        $this->from(route('bidans.create'))
            ->post(route('bidans.store'), [])
            ->assertRedirect(route('bidans.create'))
            ->assertInvalid([
                'nama_bidan' => 'Nama bidan wajib diisi.',
                'no_telepon' => 'Nomor telepon/WhatsApp wajib diisi.',
                'tempat_praktik' => 'Tempat praktik wajib diisi.',
            ]);

        $existing = Bidan::factory()->create();

        $this->from(route('bidans.create'))
            ->post(route('bidans.store'), array_merge($this->validBidanData(), [
                'nomor_str' => $existing->nomor_str,
                'nomor_sipb' => $existing->nomor_sipb,
                'email' => $existing->email,
            ]))
            ->assertRedirect(route('bidans.create'))
            ->assertInvalid([
                'nomor_str' => 'Nomor STR ini sudah terdaftar.',
                'nomor_sipb' => 'Nomor SIPB ini sudah terdaftar.',
                'email' => 'Email ini sudah terdaftar.',
            ]);

        $this->from(route('bidans.create'))
            ->post(route('bidans.store'), array_merge($this->validBidanData(), [
                'foto' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
            ]))
            ->assertRedirect(route('bidans.create'))
            ->assertInvalid(['foto']);

        $this->assertDatabaseCount('bidans', 1);
    }

    public function test_update_allows_own_unique_values_and_replaces_the_old_photo(): void
    {
        Storage::fake('public');
        $fotoLama = 'bidans/foto-lama.jpg';
        Storage::disk('public')->put($fotoLama, 'foto lama');
        $bidan = Bidan::factory()->create(['foto' => $fotoLama]);

        $this->get(route('bidans.edit', $bidan))->assertOk();

        $this->put(route('bidans.update', $bidan), array_merge($this->validBidanData(), [
            'nama_bidan' => 'Dewi Anggraini Baru, A.Md.Keb.',
            'nomor_str' => $bidan->nomor_str,
            'nomor_sipb' => $bidan->nomor_sipb,
            'email' => $bidan->email,
            'foto' => UploadedFile::fake()->create('bidan-baru.png', 10, 'image/png'),
        ]))
            ->assertRedirect(route('bidans.show', $bidan))
            ->assertSessionHas('success', 'Data bidan berhasil diperbarui.');

        $bidan->refresh();

        $this->assertDatabaseHas('bidans', [
            'id' => $bidan->id,
            'nama_bidan' => 'Dewi Anggraini Baru, A.Md.Keb.',
            'nomor_str' => $bidan->nomor_str,
        ]);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($bidan->foto);
    }

    public function test_destroy_deletes_bidan_and_its_photo(): void
    {
        Storage::fake('public');
        $foto = 'bidans/foto-hapus.jpg';
        Storage::disk('public')->put($foto, 'foto');
        $bidan = Bidan::factory()->create(['foto' => $foto]);

        $this->delete(route('bidans.destroy', $bidan))
            ->assertRedirect(route('bidans.index'))
            ->assertSessionHas('success', 'Data bidan berhasil dihapus.');

        $this->assertModelMissing($bidan);
        Storage::disk('public')->assertMissing($foto);
    }

    public function test_database_seeder_creates_exactly_two_bidans_with_unique_identifiers(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('bidans', 2);
        $this->assertSame(2, Bidan::query()->distinct()->count('nomor_str'));
        $this->assertSame(2, Bidan::query()->distinct()->count('nomor_sipb'));
        $this->assertSame(2, Bidan::query()->distinct()->count('email'));
        $this->assertSame(2, Bidan::query()->where('status_aktif', 'Aktif')->count());
    }

    /**
     * @return array<string, string>
     */
    private function validBidanData(): array
    {
        return [
            'nama_bidan' => 'Dewi Anggraini, A.Md.Keb.',
            'nomor_str' => 'STR-VALID-0001',
            'nomor_sipb' => 'SIPB-VALID-0001',
            'no_telepon' => '0812 3456 7890',
            'email' => 'dewi.valid@example.test',
            'tempat_praktik' => 'Posyandu Melati',
            'alamat' => 'Jl. Melati No. 10, Kediri',
            'jadwal_praktik' => 'Senin - Jumat, 08.00 - 14.00 WIB',
            'status_aktif' => 'Aktif',
            'catatan' => 'Catatan simulasi.',
        ];
    }
}
