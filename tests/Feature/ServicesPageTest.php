<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    public function test_public_services_page_lists_health_profiles_and_available_services(): void
    {
        auth()->logout();

        $this->get(route('services'))
            ->assertOk()
            ->assertSeeText('Pemantauan Kesehatan')
            ->assertSeeText('Profil Balita')
            ->assertSee('href="'.route('balita.index').'"', false)
            ->assertSeeText('Profil Ibu Hamil')
            ->assertSee('href="'.route('ibu-hamils.index').'"', false)
            ->assertSee('href="'.route('monitoring.index').'"', false)
            ->assertSee('href="'.route('immunization-timelines.index').'"', false)
            ->assertSee('href="'.route('reminders.index').'"', false)
            ->assertSee('href="'.route('consultations.index').'"', false)
            ->assertDontSee('href="'.url('/login').'"', false)
            ->assertDontSee('href="'.url('/register').'"', false);
    }

    public function test_public_navigation_keeps_the_four_main_sections(): void
    {
        auth()->logout();

        $this->get(route('services'))
            ->assertOk()
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('about').'"', false)
            ->assertSee('href="'.route('features').'"', false)
            ->assertSee('href="'.route('services').'"', false)
            ->assertDontSee('Profil Balita (Semua Data)')
            ->assertDontSee('Akun Pengguna');
    }

    public function test_admin_navigation_does_not_duplicate_profile_links_from_services(): void
    {
        $response = $this->get(route('services'))->assertOk();

        $this->assertSame(1, substr_count($response->getContent(), 'href="'.route('balita.index').'"'));
        $this->assertSame(1, substr_count($response->getContent(), 'href="'.route('ibu-hamils.index').'"'));
    }
}
