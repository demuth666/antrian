<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanduanSuaraTest extends TestCase
{
    use RefreshDatabase;

    public function test_panduan_suara_tampil_di_semua_halaman_publik(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-voice-toggle', false)
            ->assertSee('data-voice-bar', false)
            ->assertSee('data-voice-step="home-intro"', false)
            ->assertSee('data-voice-step="home-step-1"', false)
            ->assertSee('data-voice-step="home-step-2"', false)
            ->assertSee('data-voice-step="home-step-3"', false)
            ->assertSeeText(__('voice.home.listen_page'))
            ->assertSeeText(__('voice.home.listen_steps'));

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-voice-toggle', false)
            ->assertSee('data-voice-bar', false)
            ->assertSee('data-voice-step="reg-category"', false)
            ->assertSee('data-voice-step="reg-identity"', false)
            ->assertSee('data-voice-step="reg-service"', false)
            ->assertSee('data-voice-step="reg-assistance"', false)
            ->assertSeeText(__('voice.register.listen_all'));

        $this->get(route('check-queue'))
            ->assertOk()
            ->assertSee('data-voice-toggle', false)
            ->assertSee('data-voice-bar', false)
            ->assertSee('data-voice-step="check-intro"', false)
            ->assertSee('data-voice-step="check-nik"', false)
            ->assertDontSee('data-voice-step="check-phone"', false)
            ->assertSeeText(__('voice.check_queue.listen_guide'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-voice-toggle', false)
            ->assertSee('data-voice-bar', false)
            ->assertSee('data-voice-step="login-intro"', false);
    }

    public function test_panduan_suara_halaman_tiket_menyertakan_template_dinamis_dan_status(): void
    {
        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $antrian = Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'nomor' => 5,
        ]);

        $this->get(route('queue.show', ['antrian' => $antrian]))
            ->assertOk()
            ->assertSee('data-voice-toggle', false)
            ->assertSee('data-voice-bar', false)
            ->assertSee('data-status="'.$antrian->status->value.'"', false)
            ->assertSee('data-voice-step="ticket-summary"', false)
            ->assertSee('data-voice-dynamic="ticket"', false)
            ->assertSee('data-voice-step="ticket-next"', false)
            ->assertSeeText(__('voice.ticket.listen_ticket'));
    }

    public function test_panduan_suara_mengikuti_bahasa_yang_dipilih(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Listen to page guide')
            ->assertSeeText('Listen to the 3 registration steps')
            ->assertSee('aria-label="Voice guide controls"', false);
    }

    public function test_panduan_suara_tidak_tampil_di_panel_admin_dan_petugas(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('data-voice-bar', false)
            ->assertDontSee('data-voice-toggle', false);

        $petugas = User::factory()->create();

        $this->actingAs($petugas)
            ->get(route('officer.dashboard'))
            ->assertOk()
            ->assertDontSee('data-voice-bar', false)
            ->assertDontSee('data-voice-toggle', false);
    }
}
