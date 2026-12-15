<?php

namespace Tests\Feature;

use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Bukti Week 14 — SEO & Frontend Optimization (sisi Laravel).
// Halaman publik http://localhost:3000/layanan/ dibaca pasien dan search engine tanpa login. Datanya dari
// GET /api/layanan-publik: terbuka, hanya baca, hanya kolom publik, dibatasi throttle, dan boleh dibaca frontend (CORS).
// Halaman admin Laravel dan REST API lainnya tidak untuk hasil pencarian (noindex, robots.txt).
class LayananPublikTest extends TestCase
{
    use RefreshDatabase;

    private const FRONTEND = 'http://localhost:3000';

    private function buatLayanan(array $ubah = []): Layanan
    {
        return Layanan::create(array_merge([
            'nama' => 'Periksa Bayi & Balita',
            'deskripsi' => 'Pemantauan tumbuh kembang.',
            'harga' => 50000,
            'durasi_menit' => 20,
            'gambar' => 'layanan/bayi.jpg',
        ], $ubah));
    }

    public function test_01_daftar_layanan_publik_bisa_dibaca_tanpa_token(): void
    {
        $layanan = $this->buatLayanan();

        $this->getJson('/api/layanan-publik')
            ->assertOk()
            ->assertJsonPath('message', 'Daftar layanan dan harga NAKESA.')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $layanan->id)
            ->assertJsonPath('data.0.slug', 'periksa-bayi-balita')   // URL deskriptif: /layanan/#periksa-bayi-balita
            ->assertJsonPath('data.0.nama', 'Periksa Bayi & Balita')
            ->assertJsonPath('data.0.harga', 50000)
            ->assertJsonPath('data.0.durasi_menit', 20)
            ->assertJsonPath('data.0.gambar_url', asset('storage/layanan/bayi.jpg'));
    }

    public function test_02_hanya_kolom_publik_yang_dikirim(): void
    {
        $this->buatLayanan();

        $kolom = array_keys($this->getJson('/api/layanan-publik')->json('data.0'));
        sort($kolom);

        // Tanpa path file di server, created_at, dan updated_at.
        $this->assertSame(['deskripsi', 'durasi_menit', 'gambar_url', 'harga', 'id', 'nama', 'slug'], $kolom);
    }

    public function test_03_urutan_tetap_dan_layanan_tanpa_gambar_bernilai_null(): void
    {
        $this->buatLayanan(['nama' => 'Periksa Kehamilan', 'gambar' => null]);
        $this->buatLayanan(['nama' => 'KB']);

        $this->getJson('/api/layanan-publik')
            ->assertOk()
            ->assertJsonPath('data.0.nama', 'Periksa Kehamilan')
            ->assertJsonPath('data.0.gambar_url', null)
            ->assertJsonPath('data.1.slug', 'kb');
    }

    public function test_04_hanya_baca_tambah_ubah_hapus_tetap_butuh_jwt(): void
    {
        $layanan = $this->buatLayanan();

        foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
            $this->json($method, '/api/layanan-publik', ['nama' => 'Coba'])->assertStatus(405);
        }

        // Endpoint lama tetap dilindungi JWT (Week 11).
        $this->getJson('/api/layanan')->assertUnauthorized();
        $this->deleteJson("/api/layanan/{$layanan->id}")->assertUnauthorized();
        $this->assertDatabaseCount('layanan', 1);
    }

    public function test_05_boleh_dibaca_frontend_lintas_origin_cors(): void
    {
        $this->buatLayanan();

        $this->getJson('/api/layanan-publik', ['Origin' => self::FRONTEND])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND);

        // Origin lain tetap tidak diberi izin CORS (Week 13).
        $this->getJson('/api/layanan-publik', ['Origin' => 'http://localhost:5173'])
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    public function test_06_performa_jawaban_boleh_di_cache_browser_60_detik(): void
    {
        $cache = $this->getJson('/api/layanan-publik')->headers->get('Cache-Control');

        $this->assertStringContainsString('public', $cache);
        $this->assertStringContainsString('max-age=60', $cache);
    }

    public function test_07_dibatasi_60_request_per_menit(): void
    {
        for ($i = 1; $i <= 60; $i++) {
            $this->getJson('/api/layanan-publik')->assertOk();
        }

        $this->getJson('/api/layanan-publik')->assertStatus(429);
    }

    public function test_08_robots_txt_laravel_menutup_backend_kecuali_data_halaman_publik(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /', $robots);
        $this->assertStringContainsString('Allow: /api/layanan-publik', $robots);
        $this->assertStringContainsString('Allow: /storage/layanan/', $robots);
    }

    public function test_09_halaman_admin_laravel_tidak_untuk_hasil_pencarian(): void
    {
        $this->get('/layanan')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
