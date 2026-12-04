<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Bukti Week 10 · Task 03: REST API /api/layanan.
// Setiap test sama dengan satu langkah "Demo & API Testing" di slide 19 (Postman).
// Sejak Week 11 semua endpoint /api/layanan dilindungi JWT, jadi setiap request di sini membawa token
// (Authorization: Bearer <token>). Kasus tanpa token / token salah diuji di JwtAuthTest.
class LayananApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Login sebagai user baru, lalu token-nya dipasang di header semua request pada test ini.
        $this->withToken(auth('api')->login(User::factory()->create()));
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

    public function test_01_get_semua_layanan_200(): void
    {
        Layanan::create($this->contoh());
        Layanan::create($this->contoh(['nama' => 'Imunisasi Anak', 'harga' => 60000]));

        $this->getJson('/api/layanan')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.nama', 'Periksa Kehamilan')
            ->assertJsonPath('data.1.harga', 60000)
            ->assertJsonStructure(['message', 'data' => [['id', 'nama', 'deskripsi', 'harga', 'durasi_menit', 'created_at', 'updated_at']]]);
    }

    public function test_02_post_membuat_layanan_201(): void
    {
        $this->postJson('/api/layanan', $this->contoh(['nama' => 'Nifas']))
            ->assertCreated()
            ->assertJsonPath('message', 'Layanan berhasil ditambahkan.')
            ->assertJsonPath('data.nama', 'Nifas')
            ->assertJsonPath('data.harga', 75000);

        $this->assertDatabaseHas('layanan', ['nama' => 'Nifas']);
    }

    public function test_03_get_detail_200_dan_id_tidak_ada_404(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->getJson("/api/layanan/{$layanan->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $layanan->id)
            ->assertJsonPath('data.nama', 'Periksa Kehamilan');

        $this->getJson('/api/layanan/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Layanan tidak ditemukan.']);
    }

    public function test_04_put_mengubah_semua_kolom_200(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->putJson("/api/layanan/{$layanan->id}", $this->contoh(['deskripsi' => 'Deskripsi terbaru.', 'harga' => 80000]))
            ->assertOk()
            ->assertJsonPath('message', 'Layanan berhasil diperbarui.')
            ->assertJsonPath('data.harga', 80000)
            ->assertJsonPath('data.deskripsi', 'Deskripsi terbaru.');

        $this->assertDatabaseHas('layanan', ['id' => $layanan->id, 'harga' => 80000]);
    }

    public function test_04b_patch_boleh_mengirim_sebagian_kolom(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->patchJson("/api/layanan/{$layanan->id}", ['harga' => 90000])
            ->assertOk()
            ->assertJsonPath('data.harga', 90000)
            ->assertJsonPath('data.nama', 'Periksa Kehamilan'); // kolom lain tidak berubah

        // PUT tetap wajib lengkap.
        $this->putJson("/api/layanan/{$layanan->id}", ['harga' => 90000])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nama', 'deskripsi', 'durasi_menit']);
    }

    public function test_05_delete_menghapus_200(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->deleteJson("/api/layanan/{$layanan->id}")
            ->assertOk()
            ->assertExactJson(['message' => 'Layanan "Periksa Kehamilan" berhasil dihapus.']);

        $this->assertDatabaseMissing('layanan', ['id' => $layanan->id]);
        $this->deleteJson("/api/layanan/{$layanan->id}")->assertNotFound();
    }

    public function test_06_post_data_kosong_422_dengan_pesan_indonesia(): void
    {
        $this->postJson('/api/layanan', ['nama' => '', 'deskripsi' => ''])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Data yang dikirim tidak valid.')
            ->assertJsonPath('errors.nama.0', 'Nama layanan wajib diisi.')
            ->assertJsonPath('errors.deskripsi.0', 'Deskripsi wajib diisi.');

        $this->postJson('/api/layanan', $this->contoh(['nama' => str_repeat('a', 101)]))
            ->assertStatus(422)
            ->assertJsonPath('errors.nama.0', 'Nama layanan maksimal 100 karakter.');

        $this->assertDatabaseCount('layanan', 0);
    }

    public function test_error_api_tetap_json_tanpa_header_accept(): void
    {
        // Seperti request dari Postman yang lupa header Accept: application/json.
        $this->post('/api/layanan', [])
            ->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('message', 'Data yang dikirim tidak valid.');

        $this->get('/api/layanan/999')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/json')
            ->assertExactJson(['message' => 'Layanan tidak ditemukan.']);

        $this->get('/api/tidak-ada')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Endpoint API tidak ditemukan.']);

        $this->delete('/api/layanan')
            ->assertStatus(405)
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_nama_route_api_tidak_bentrok_dengan_route_web(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->assertSame(url('/layanan'), route('layanan.index'));
        $this->assertSame(url('/api/layanan'), route('api.layanan.index'));
        $this->assertSame(url("/api/layanan/{$layanan->id}"), route('api.layanan.show', $layanan));
    }

    public function test_halaman_web_tidak_berubah_menjadi_json(): void
    {
        // Validasi di halaman web tetap kembali ke form, bukan JSON.
        $this->from('/layanan/create')->post('/layanan', [])->assertRedirect('/layanan/create');
        $this->assertStringStartsWith('text/html', $this->get('/layanan/999/edit')->assertNotFound()->headers->get('Content-Type'));
    }
}
