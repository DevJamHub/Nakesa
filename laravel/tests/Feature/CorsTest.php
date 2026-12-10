<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

// Bukti Week 13 — CORS & API Integration.
// Browser mengirim header "Origin" di setiap request lintas origin. Test ini meniru browser dengan menambahkan
// header itu, lalu memeriksa header CORS di response (config/cors.php, middleware HandleCors):
//   Task 01 (Configure CORS): origin frontend diizinkan, origin lain tidak, preflight OPTIONS dijawab.
//   Task 02 (Consume Layanan API): GET /api/layanan dari origin frontend membawa JSON + izin CORS.
//   Task 03 (Connect CRUD): login → POST → PUT → upload FormData → DELETE dari origin frontend, termasuk response error.
class CorsTest extends TestCase
{
    use RefreshDatabase;

    /** Origin frontend NAKESA: php -S localhost:3000 router.php */
    private const FRONTEND = 'http://localhost:3000';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@nakesa.test',
            'password' => 'nakesa123',
        ]);
    }

    private function contoh(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Periksa Kehamilan',
            'deskripsi' => 'Pemeriksaan rutin ibu hamil.',
            'harga' => 75000,
            'durasi_menit' => 30,
        ], $ubah);
    }

    /** Preflight: browser bertanya dulu "boleh kirim METHOD dengan header ini dari origin ini?" sebelum request aslinya. */
    private function preflight(string $url, string $method, string $origin = self::FRONTEND): TestResponse
    {
        return $this->call('OPTIONS', $url, server: [
            'HTTP_ORIGIN' => $origin,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => $method,
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization,content-type',
        ]);
    }

    /** Login dari frontend, lalu token dipasang di header request berikutnya (sama seperti js/laravel-api.js). */
    private function loginDariFrontend(): void
    {
        $token = $this->withHeader('Origin', self::FRONTEND)
            ->postJson('/api/login', ['email' => 'siti@nakesa.test', 'password' => 'nakesa123'])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->json('access_token');

        $this->withToken($token);
    }

    // ── Task 01 · Configure CORS ───────────────────────────────────────────────────

    public function test_01_config_cors_hanya_mengizinkan_origin_frontend(): void
    {
        $this->assertSame(['api/*'], config('cors.paths'));
        $this->assertSame(['http://localhost:3000', 'http://127.0.0.1:3000'], config('cors.allowed_origins'));
        $this->assertNotContains('*', config('cors.allowed_origins'), 'Origin bawaan "*" (semua origin) harus diganti.');
        $this->assertFalse(config('cors.supports_credentials'));
    }

    public function test_02_preflight_dari_origin_frontend_diizinkan(): void
    {
        $layanan = Layanan::create($this->contoh());

        foreach (['http://localhost:3000', 'http://127.0.0.1:3000'] as $origin) {
            $response = $this->preflight("/api/layanan/{$layanan->id}", 'PUT', $origin)
                ->assertNoContent() // 204: preflight dijawab HandleCors, belum sampai ke JWT middleware/controller
                ->assertHeader('Access-Control-Allow-Origin', $origin);

            $methods = $response->headers->get('Access-Control-Allow-Methods');
            foreach (['GET', 'POST', 'PUT', 'DELETE'] as $method) {
                $this->assertStringContainsString($method, $methods);
            }
            $this->assertStringContainsStringIgnoringCase('authorization', $response->headers->get('Access-Control-Allow-Headers'));
            $this->assertStringContainsStringIgnoringCase('content-type', $response->headers->get('Access-Control-Allow-Headers'));
        }

        // Preflight tidak mengubah data apa pun.
        $this->assertDatabaseHas('layanan', ['id' => $layanan->id, 'nama' => 'Periksa Kehamilan']);
    }

    public function test_03_origin_lain_tidak_mendapat_izin_cors(): void
    {
        // Port berbeda (Vite 5173) dan domain lain sama-sama bukan origin frontend NAKESA.
        foreach (['http://localhost:5173', 'https://contoh-lain.test', 'http://localhost:8000'] as $origin) {
            $this->preflight('/api/layanan', 'GET', $origin)
                ->assertHeaderMissing('Access-Control-Allow-Origin');
        }

        // CORS dijalankan browser, bukan firewall: server tetap menjawab, tetapi tanpa izin CORS
        // sehingga JavaScript di origin itu tidak boleh membaca response-nya.
        $this->loginDariFrontend();
        $this->withHeader('Origin', 'https://contoh-lain.test')
            ->getJson('/api/layanan')
            ->assertOk()
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    // ── Task 02 · Consume Layanan API (slide: Consume Program API) ─────────────────

    public function test_04_get_layanan_dari_frontend_mendapat_json_dan_izin_cors(): void
    {
        Layanan::create($this->contoh());
        Layanan::create($this->contoh(['nama' => 'Imunisasi Anak', 'harga' => 60000]));

        $this->loginDariFrontend();

        $response = $this->getJson('/api/layanan')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.1.nama', 'Imunisasi Anak')
            ->assertJsonStructure(['message', 'data' => [['id', 'nama', 'deskripsi', 'harga', 'durasi_menit', 'gambar_url']]]);

        // Dua origin diizinkan, jadi isi Access-Control-Allow-Origin mengikuti request → cache browser dibedakan per Origin.
        $this->assertStringContainsString('Origin', $response->headers->get('Vary'));
    }

    public function test_05_cors_bukan_autentikasi_tanpa_token_tetap_401(): void
    {
        // Origin diizinkan, tetapi tanpa JWT tetap ditolak. Header CORS tetap ada,
        // supaya frontend bisa membaca pesan 401 dan mengarahkan pengguna ke form login.
        $this->withHeader('Origin', self::FRONTEND)
            ->getJson('/api/layanan')
            ->assertUnauthorized()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->assertExactJson(['message' => 'Unauthenticated.']);
    }

    // ── Task 03 · Connect CRUD to Frontend ────────────────────────────────────────

    public function test_06_crud_lengkap_dari_frontend_membawa_header_cors(): void
    {
        $this->loginDariFrontend();

        // CREATE — POST JSON
        $id = $this->postJson('/api/layanan', $this->contoh(['nama' => 'Konsultasi Laktasi']))
            ->assertCreated()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->json('data.id');

        // UPDATE — PUT JSON
        $this->putJson("/api/layanan/{$id}", $this->contoh(['nama' => 'Konsultasi Laktasi', 'harga' => 90000]))
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->assertJsonPath('data.harga', 90000);

        // UPDATE dengan gambar — FormData dikirim sebagai POST + _method=PUT (PHP hanya membaca file dari POST)
        $response = $this->post("/api/layanan/{$id}", $this->contoh([
            'nama' => 'Konsultasi Laktasi',
            'harga' => 90000,
            '_method' => 'PUT',
            'gambar' => UploadedFile::fake()->create('laktasi.jpg', 300, 'image/jpeg'),
        ]), ['Accept' => 'application/json'])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND);
        Storage::disk('public')->assertExists($response->json('data.gambar'));

        // READ — data baru tampil di daftar
        $this->getJson('/api/layanan')
            ->assertOk()
            ->assertJsonPath('data.0.nama', 'Konsultasi Laktasi');

        // DELETE
        $this->deleteJson("/api/layanan/{$id}")
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->assertJsonPath('message', 'Layanan "Konsultasi Laktasi" berhasil dihapus.');

        $this->assertDatabaseMissing('layanan', ['id' => $id]);
    }

    public function test_07_response_error_juga_membawa_header_cors(): void
    {
        $this->loginDariFrontend();

        // 422: frontend perlu membaca "errors" untuk menampilkan pesan di bawah input.
        $this->postJson('/api/layanan', [])
            ->assertStatus(422)
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->assertJsonPath('errors.nama.0', 'Nama layanan wajib diisi.');

        // 404: layanan sudah dihapus di tab lain.
        $this->deleteJson('/api/layanan/999')
            ->assertNotFound()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND)
            ->assertExactJson(['message' => 'Layanan tidak ditemukan.']);

        // 401: login gagal.
        $this->postJson('/api/login', ['email' => 'siti@nakesa.test', 'password' => 'salah123'])
            ->assertUnauthorized()
            ->assertHeader('Access-Control-Allow-Origin', self::FRONTEND);
    }

    public function test_08_halaman_web_dan_postman_tidak_berubah(): void
    {
        // Halaman web /layanan tidak termasuk 'paths' CORS, jadi tidak diberi header CORS.
        $this->withHeader('Origin', self::FRONTEND)
            ->get('/layanan')
            ->assertOk()
            ->assertHeaderMissing('Access-Control-Allow-Origin');

        // Postman/curl tidak mengirim header Origin: API tetap jalan seperti Week 11–12.
        $this->flushHeaders();
        $this->withToken(auth('api')->login(User::first()))
            ->getJson('/api/layanan')
            ->assertOk()
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }
}
