<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappFloatTest extends TestCase
{
    use RefreshDatabase;

    public function test_tombol_whatsapp_tampil_di_halaman_publik_saat_nomor_dikonfigurasi(): void
    {
        config(['layanan.instansi.whatsapp' => '0812-3456-7890']);

        $expectedHref = 'href="https://wa.me/6281234567890?'.http_build_query(
            ['text' => __('common.whatsapp.default_message')],
            '',
            '&',
            PHP_QUERY_RFC3986
        ).'"';

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="wa-float noprint"', false)
            ->assertSee($expectedHref, false)
            ->assertSee('use href="#whatsapp"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('class="wa-float noprint"', false);

        $this->get(route('check-queue'))
            ->assertOk()
            ->assertSee('class="wa-float noprint"', false);
    }

    public function test_tombol_whatsapp_tidak_tampil_saat_nomor_belum_diisi(): void
    {
        config(['layanan.instansi.whatsapp' => '[nomor whatsapp]']);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('class="wa-float', false);

        config(['layanan.instansi.whatsapp' => '']);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('class="wa-float', false);
    }

    public function test_tombol_whatsapp_halaman_tiket_menyertakan_konteks_antrian(): void
    {
        config(['layanan.instansi.whatsapp' => '6281234567890']);

        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $antrian = Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'nomor' => 7,
        ]);

        $expectedMessage = __('common.whatsapp.ticket_message', [
            'number' => $antrian->nomor_tampil,
            'service' => $layanan->nama,
        ]);

        $expectedHref = 'href="https://wa.me/6281234567890?'.http_build_query(
            ['text' => $expectedMessage],
            '',
            '&',
            PHP_QUERY_RFC3986
        ).'"';

        $this->get(route('queue.show', ['antrian' => $antrian]))
            ->assertOk()
            ->assertSee('class="wa-float noprint"', false)
            ->assertSee($expectedHref, false);
    }

    public function test_tombol_whatsapp_mengikuti_bahasa_yang_dipilih(): void
    {
        config(['layanan.instansi.whatsapp' => '081234567890']);

        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('WhatsApp Chat')
            ->assertSee(rawurlencode('Hello SIAP RENTAN MPP Sumedang officer'), false);
    }

    public function test_tombol_whatsapp_tidak_tampil_di_panel_admin(): void
    {
        config(['layanan.instansi.whatsapp' => '081234567890']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('class="wa-float', false);
    }
}
