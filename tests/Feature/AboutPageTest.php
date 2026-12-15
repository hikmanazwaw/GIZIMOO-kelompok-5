<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    public function test_about_page_introduces_gizimoo_and_its_purpose(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSeeText('Pengenalan Sistem')
            ->assertSeeText('Tujuan Sistem')
            ->assertSeeText('Pantau tumbuh kembang.')
            ->assertSeeText('Lebih tenang setiap hari.')
            ->assertSeeText('Teman sehat ibu & si kecil.');
    }
}
