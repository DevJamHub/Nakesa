<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

// Bukti Week 11 — JWT Authentication.
//   Task 01 (Implement JWT Login): email benar, password benar, password salah, user tidak ditemukan, JWT diperoleh.
//   Task 02 (Protect Layanan API): tanpa token → ditolak, token invalid → ditolak, token valid → diterima.
//   Task 03 (Test JWT Authentication): urutan Postman di slide: login → salin token → GET → hapus token → token palsu.
class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    private User $siti;

    protected function setUp(): void
    {
        parent::setUp();

        // Password ditulis biasa; cast 'hashed' di Model User menyimpannya sebagai hash.
        $this->siti = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@nakesa.test',
            'password' => 'nakesa123',
        ]);
    }

    private function login(string $email = 'siti@nakesa.test', string $password = 'nakesa123')
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => $password]);
    }

    private function contohLayanan(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Periksa Kehamilan',
            'deskripsi' => 'Pemeriksaan rutin ibu hamil.',
            'harga' => 75000,
            'durasi_menit' => 30,
        ], $ubah);
    }

    // ── Task 01 · Implement JWT Login ──────────────────────────────────────────────

    public function test_01_email_dan_password_benar_mendapat_jwt(): void
    {
        $response = $this->login()
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user' => ['id', 'name', 'email']])
            ->assertJsonPath('token_type', 'bearer')
            ->assertJsonPath('expires_in', 60 * 60)
            ->assertJsonPath('user.email', 'siti@nakesa.test')
            ->assertJsonPath('user.name', 'Siti Aminah')
            ->assertJsonMissingPath('user.password');

        // JWT = header.payload.signature, header-nya selalu diawali "eyJ" (base64 dari '{"').
        $token = $response->json('access_token');
        $this->assertMatchesRegularExpression('/^eyJ[\w-]+\.[\w-]+\.[\w-]+$/', $token);

        // Isi payload: "sub" = id user pemilik token.
        $payload = json_decode(base64_decode(strtr(explode('.', $token)[1], '-_', '+/')), true);
        $this->assertSame((string) $this->siti->id, (string) $payload['sub']);
        $this->assertArrayHasKey('exp', $payload);
    }

    public function test_02_password_salah_ditolak_401(): void
    {
        $this->login(password: 'salah123')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Email atau password salah.']);
    }

    public function test_03_user_tidak_ditemukan_ditolak_401_dengan_pesan_yang_sama(): void
    {
        // Pesannya sama dengan password salah, supaya email terdaftar tidak bisa ditebak.
        $this->login(email: 'tidakada@nakesa.test')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Email atau password salah.']);
    }

    public function test_04_body_login_tidak_valid_422(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Data yang dikirim tidak valid.')
            ->assertJsonPath('errors.email.0', 'Email wajib diisi.')
            ->assertJsonPath('errors.password.0', 'Password wajib diisi.');

        $this->postJson('/api/login', ['email' => 'bukan-email', 'password' => 'x'])
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'Email harus berupa alamat email yang valid.');
    }

    // ── Task 02 · Protect Layanan API ──────────────────────────────────────────────

    public function test_05_tanpa_token_semua_endpoint_ditolak_401(): void
    {
        $layanan = Layanan::create($this->contohLayanan());

        $requests = [
            ['GET', '/api/layanan'],
            ['POST', '/api/layanan'],
            ['GET', "/api/layanan/{$layanan->id}"],
            ['PUT', "/api/layanan/{$layanan->id}"],
            ['PATCH', "/api/layanan/{$layanan->id}"],
            ['DELETE', "/api/layanan/{$layanan->id}"],
            ['GET', '/api/layanan/999'], // 401, bukan 404: tanpa token tidak bisa mengecek id mana yang ada
        ];

        foreach ($requests as [$method, $url]) {
            $this->json($method, $url, $this->contohLayanan(['nama' => 'Diubah tanpa izin']))
                ->assertUnauthorized()
                ->assertHeader('WWW-Authenticate', 'Bearer')
                ->assertExactJson(['message' => 'Unauthenticated.']);
        }

        // Controller tidak pernah dijalankan: database tidak berubah.
        $this->assertDatabaseCount('layanan', 1);
        $this->assertDatabaseHas('layanan', ['id' => $layanan->id, 'nama' => 'Periksa Kehamilan']);
    }

    public function test_06_token_invalid_ditolak_401(): void
    {
        $asli = $this->login()->json('access_token');
        [$header, $payload, $signature] = explode('.', $asli);

        // Payload diubah (sub = 999) tetapi tanda tangannya tetap → tanda tangan tidak cocok.
        $payloadPalsu = rtrim(strtr(base64_encode(json_encode(['sub' => '999'] + json_decode(base64_decode(strtr($payload, '-_', '+/')), true))), '+/', '-_'), '=');

        $tokenSalah = [
            'tokenpalsu',                           // bukan format JWT
            'aaa.bbb.ccc',                          // 3 bagian, tetapi isinya bukan JWT
            "{$header}.{$payloadPalsu}.{$signature}", // isi diubah setelah ditandatangani
            "{$header}.{$payload}.".strrev($signature), // tanda tangan dirusak
        ];

        foreach ($tokenSalah as $token) {
            $this->withToken($token)
                ->getJson('/api/layanan')
                ->assertUnauthorized()
                ->assertExactJson(['message' => 'Token is invalid.']);
        }
    }

    public function test_07_token_kedaluwarsa_ditolak_401(): void
    {
        $token = $this->login()->json('access_token');

        $this->travel(61)->minutes(); // JWT_TTL bawaan 60 menit

        $this->withToken($token)
            ->getJson('/api/layanan')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Token has expired.']);
    }

    public function test_08_token_milik_akun_yang_sudah_dihapus_ditolak_401(): void
    {
        $token = $this->login()->json('access_token');
        $this->siti->delete();

        $this->withToken($token)
            ->getJson('/api/layanan')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Token is invalid.']);
    }

    public function test_09_token_valid_bisa_get_post_put_delete(): void
    {
        $this->withToken($this->login()->json('access_token'));

        $this->getJson('/api/layanan')->assertOk()->assertJsonCount(0, 'data');

        $id = $this->postJson('/api/layanan', $this->contohLayanan(['nama' => 'Nifas']))
            ->assertCreated()
            ->json('data.id');

        $this->getJson("/api/layanan/{$id}")->assertOk()->assertJsonPath('data.nama', 'Nifas');

        $this->putJson("/api/layanan/{$id}", $this->contohLayanan(['nama' => 'Nifas', 'harga' => 80000]))
            ->assertOk()
            ->assertJsonPath('data.harga', 80000);

        $this->deleteJson("/api/layanan/{$id}")->assertOk();
        $this->assertDatabaseMissing('layanan', ['id' => $id]);
    }

    public function test_10_controller_mengenali_user_pemilik_token(): void
    {
        $this->withToken($this->login()->json('access_token'))
            ->getJson('/api/layanan')
            ->assertOk();

        $this->assertTrue(auth()->check());
        $this->assertSame($this->siti->id, auth()->id());
    }

    public function test_11_route_login_terbuka_dan_route_layanan_memakai_middleware_jwt(): void
    {
        $this->assertNotContains('jwt', Route::getRoutes()->getByName('api.login')->gatherMiddleware());

        foreach (['index', 'store', 'show', 'update', 'destroy'] as $aksi) {
            $this->assertContains('jwt', Route::getRoutes()->getByName("api.layanan.{$aksi}")->gatherMiddleware(), "api.layanan.{$aksi}");
        }
    }

    public function test_12_halaman_web_layanan_tidak_berubah(): void
    {
        // Week 11 hanya melindungi REST API. Halaman web /layanan (Week 9–10) tetap bisa dibuka seperti sebelumnya.
        $this->get('/layanan')->assertOk();
    }

    // ── Task 03 · Test JWT Authentication (urutan Postman di slide) ────────────────

    public function test_13_alur_postman_login_salin_token_get_hapus_token_token_palsu(): void
    {
        Layanan::create($this->contohLayanan());

        // 01 LOGIN → JWT
        $token = $this->login()->assertOk()->json('access_token');

        // 02 COPY TOKEN → 03 GET /api/layanan dengan "Authorization: Bearer <token>" → 200
        $this->getJson('/api/layanan', ['Authorization' => "Bearer {$token}"])
            ->assertOk()
            ->assertJsonPath('data.0.nama', 'Periksa Kehamilan');

        // 04 REMOVE TOKEN → 401
        $this->getJson('/api/layanan')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');

        // 05 INVALID TOKEN → 401
        $this->getJson('/api/layanan', ['Authorization' => 'Bearer invalidtoken'])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Token is invalid.');
    }
}
