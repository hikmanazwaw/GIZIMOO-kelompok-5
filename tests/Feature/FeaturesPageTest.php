<?php

namespace Tests\Feature;

use Tests\TestCase;

class FeaturesPageTest extends TestCase
{
    public function test_public_features_page_explains_capabilities_and_links_to_services_and_login(): void
    {
        $this->get(route('features'))
            ->assertOk()
            ->assertSeeText('Fitur Unggulan GiziMoo')
            ->assertSeeText('Manajemen Data Peserta')
            ->assertSeeText('Pemantauan Gizi')
            ->assertSeeText('Manajemen Imunisasi')
            ->assertSeeText('Dashboard dan Pelaporan Posyandu')
            ->assertSeeText('belum tersedia')
            ->assertSee('href="#feature-list"', false)
            ->assertSee('href="'.url('/#services').'"', false)
            ->assertSee('href="'.url('/login').'"', false);
    }
}
