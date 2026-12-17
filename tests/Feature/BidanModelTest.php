<?php

namespace Tests\Feature;

use App\Models\Bidan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidanModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_whatsapp_link_normalizes_local_phone_numbers_and_badge_class_matches_status(): void
    {
        $bidan = Bidan::make([
            'no_telepon' => '(0812) 3456-7890',
            'status_aktif' => 'Cuti',
        ]);

        $this->assertSame('https://wa.me/6281234567890', $bidan->whatsapp_link);
        $this->assertSame('bg-warning text-dark', $bidan->status_badge_class);

        $bidan->status_aktif = 'Nonaktif';
        $this->assertSame('bg-secondary', $bidan->status_badge_class);

        $bidan->status_aktif = 'Aktif';
        $this->assertSame('bg-success', $bidan->status_badge_class);
    }

    public function test_aktif_scope_returns_only_bidans_who_are_currently_active(): void
    {
        $activeBidan = Bidan::factory()->create(['status_aktif' => 'Aktif']);
        Bidan::factory()->create(['status_aktif' => 'Cuti']);
        Bidan::factory()->create(['status_aktif' => 'Nonaktif']);

        $this->assertSame(
            [$activeBidan->id],
            Bidan::aktif()->orderBy('id')->pluck('id')->all(),
        );
    }
}
