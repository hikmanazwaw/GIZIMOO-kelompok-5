<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('GIZIMOO')
            ->assertSee('href="#home">Home</a>', false)
            ->assertSee('href="'.route('about').'">About</a>', false)
            ->assertSee('href="#features">Features</a>', false)
            ->assertSee('href="#services">Services</a>', false)
            ->assertDontSee('href="'.route('balita.index').'"', false)
            ->assertDontSee('href="'.route('ibu-hamils.index').'"', false)
            ->assertSee('id="home"', false)
            ->assertSee('id="about"', false)
            ->assertSee('id="features"', false)
            ->assertSee('id="services"', false)
            ->assertSee('status gizi ibu hamil', false)
            ->assertSee('Pengingat imunisasi')
            ->assertSee('Konsultasi bidan desa');
    }
}
