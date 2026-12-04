<?php

namespace Tests\Feature;

use App\Enums\StatusAntrian;
use App\Models\Antrian;
use App\Models\Layanan;
use App\Models\Loket;
use App\Models\User;
use App\Services\AntrianService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NadaPanggilTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_tiket_aktif_menampilkan_kontrol_nada_panggil(): void
    {
        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $antrian = Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'status' => StatusAntrian::Menunggu,
        ]);

        $this->get(route('queue.show', ['antrian' => $antrian]))
            ->assertOk()
            ->assertSee('data-nada-toggle', false)
            ->assertSee('data-nada-test', false)
            ->assertSee('data-nada-blocked', false)
            ->assertSeeText(__('queue.ringtone.active'))
            ->assertSeeText(__('queue.ringtone.test'));
    }

    public function test_halaman_tiket_selesai_tidak_menampilkan_kontrol_nada_panggil(): void
    {
        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $antrian = Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'status' => StatusAntrian::Selesai,
            'selesai_at' => now(),
        ]);

        $this->get(route('queue.show', ['antrian' => $antrian]))
            ->assertOk()
            ->assertDontSee('data-nada-toggle', false)
            ->assertDontSee('data-nada-test', false);
    }

    public function test_polling_menyertakan_waktu_dipanggil_saat_antrian_dipanggil(): void
    {
        $this->travelTo(Carbon::parse('2026-11-24 09:00:00', config('app.timezone')));

        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $loket = Loket::factory()->create(['nama' => 'Loket 1']);
        $antrian = Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'tanggal' => '2026-11-24',
            'status' => StatusAntrian::Menunggu,
        ]);

        $this->getJson(route('api.queue.now-serving', ['kode' => $antrian->kode]))
            ->assertOk()
            ->assertJsonPath('tiket.dipanggil_at', null);

        app(AntrianService::class)->ubahStatus($antrian, StatusAntrian::Dipanggil, null, $loket);

        $this->getJson(route('api.queue.now-serving', ['kode' => $antrian->kode]))
            ->assertOk()
            ->assertJsonPath('tiket.status', 'dipanggil')
            ->assertJsonPath('tiket.dipanggil_at', $antrian->fresh()->dipanggil_at?->toIso8601String());
    }

    public function test_panel_petugas_memicu_nada_panggil_setelah_memanggil_antrian(): void
    {
        $this->travelTo(Carbon::parse('2026-11-24 09:00:00', config('app.timezone')));

        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $loket = Loket::factory()->create(['nama' => 'Loket 1']);
        $loket->layanans()->attach($layanan);
        $petugas = User::factory()->create(['loket_id' => $loket->id]);

        Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'tanggal' => '2026-11-24',
            'status' => StatusAntrian::Menunggu,
        ]);

        $this->actingAs($petugas)
            ->get(route('officer.dashboard'))
            ->assertOk()
            ->assertSee('data-nada-toggle', false)
            ->assertDontSee('data-nada-panggil', false);

        $this->actingAs($petugas)
            ->post(route('officer.queue.call-next'))
            ->assertRedirect(route('officer.dashboard'))
            ->assertSessionHas('panggil_suara', true);

        $this->actingAs($petugas)
            ->get(route('officer.dashboard'))
            ->assertOk()
            ->assertSee('data-nada-panggil', false)
            ->assertSee('data-nada-blocked', false);
    }

    public function test_kontrol_nada_panggil_mengikuti_bahasa_yang_dipilih(): void
    {
        $layanan = Layanan::factory()->create(['nama' => 'Pembuatan KTP-el', 'prefix' => 'A']);
        $antrian = Antrian::factory()->create([
            'layanan_id' => $layanan->id,
            'status' => StatusAntrian::Menunggu,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('queue.show', ['antrian' => $antrian]))
            ->assertOk()
            ->assertSeeText('Call chime on')
            ->assertSeeText('Test chime');
    }
}
