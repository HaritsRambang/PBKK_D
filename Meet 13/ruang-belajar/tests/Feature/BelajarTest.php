<?php

namespace Tests\Feature;

use Tests\TestCase;

class BelajarTest extends TestCase
{
    public function test_beranda_memakai_view_hello_world(): void
    {
        $this->get('/')->assertOk()->assertViewIs('hello')->assertSee('Hello World!');
    }

    public function test_closure_mengirim_teks(): void
    {
        $this->get('/pesan')->assertOk()->assertContent('Selamat belajar Laravel!');
    }

    public function test_controller_mengembalikan_view_salam(): void
    {
        $this->get('/salam')->assertOk()->assertViewIs('belajar.salam')
            ->assertSee('Selamat datang di latihan Laravel saya.');
    }

    public function test_nama_dari_url_diteruskan_ke_view(): void
    {
        $this->get('/sapa/Harits')->assertOk()->assertViewHas('nama', 'Harits')->assertSee('Halo, Harits!');
    }

    public function test_nama_dengan_spasi_diterima(): void
    {
        $this->get('/sapa/Leyan%20Harits')->assertOk()->assertViewHas('nama', 'Leyan Harits')->assertSee('Halo, Leyan Harits!');
    }

    public function test_input_html_ditampilkan_sebagai_teks(): void
    {
        $input = '<img src=x onerror=alert(1)>';
        $this->get('/sapa/'.rawurlencode($input))->assertOk()
            ->assertSee(e($input), false)->assertDontSee($input, false);
    }

    public function test_parameter_wajib_dan_url_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/sapa')->assertNotFound();
        $this->get('/tidak-ada')->assertNotFound();
    }

    public function test_method_post_tidak_diterima_route_get(): void
    {
        $this->post('/salam')->assertStatus(405);
    }
}
