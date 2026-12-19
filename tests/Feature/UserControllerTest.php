<?php

namespace Tests\Feature;

use App\Models\Bidan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_links_an_existing_bidan_profile_without_overwriting_profile_data(): void
    {
        $admin = User::factory()->admin()->create();
        $bidan = Bidan::factory()->create([
            'nama_bidan' => 'Bidan Profil Lama',
            'foto' => 'bidans/avatar-sebelumnya.jpg',
            'catatan' => 'Catatan lama tetap dipertahankan.',
        ]);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Akun Bidan',
                'email' => 'bidan-akun@example.test',
                'role' => 'bidan',
                'bidan_id' => $bidan->getKey(),
                'password' => 'password-kuat-123',
                'password_confirmation' => 'password-kuat-123',
            ])
            ->assertRedirect(route('users.index'));

        $bidanUser = User::query()->where('email', 'bidan-akun@example.test')->firstOrFail();
        $this->assertDatabaseHas('bidans', [
            'id' => $bidan->getKey(),
            'user_id' => $bidanUser->getKey(),
            'nama_bidan' => 'Bidan Profil Lama',
            'foto' => 'bidans/avatar-sebelumnya.jpg',
            'catatan' => 'Catatan lama tetap dipertahankan.',
        ]);
    }

    public function test_admin_cannot_link_one_bidan_profile_to_multiple_accounts(): void
    {
        $admin = User::factory()->admin()->create();
        $existingBidanUser = User::factory()->bidan()->create();
        $bidan = Bidan::factory()->create([
            'user_id' => $existingBidanUser->getKey(),
            'status_aktif' => 'Aktif',
        ]);

        $this->actingAs($admin)
            ->from(route('users.create'))
            ->post(route('users.store'), [
                'name' => 'Akun Bidan Duplikat',
                'email' => 'bidan-duplikat@example.test',
                'role' => 'bidan',
                'bidan_id' => $bidan->getKey(),
                'password' => 'password-kuat-456',
                'password_confirmation' => 'password-kuat-456',
            ])
            ->assertRedirect(route('users.create'))
            ->assertInvalid(['bidan_id']);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('bidans', [
            'id' => $bidan->getKey(),
            'user_id' => $existingBidanUser->getKey(),
        ]);
    }
}
