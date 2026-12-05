<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Bukti Week 12 — File Storage & File Upload, satu fitur yang terintegrasi dengan CRUD Layanan:
//   Task 01 Add Image Field          kolom `gambar` (path) di tabel layanan
//   Task 02 Build File Upload        form multipart → $request->file('gambar') → store('layanan', 'public')
//   Task 03 Add File Validation      wajib ada, harus gambar, maksimal 2048 KB
//   Task 04 Display Uploaded Image   path dari database → asset('storage/' . path) → <img>
//
// Storage::fake('public') mengganti disk public dengan folder sementara, jadi test tidak menulis ke storage/ asli.
// UploadedFile::fake()->create(nama, ukuranKB, mime) membuat file palsu dengan ukuran dan jenis tertentu.
class LayananUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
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

    private function gambar(string $nama = 'periksa.jpg', int $kb = 1200, string $mime = 'image/jpeg'): UploadedFile
    {
        return UploadedFile::fake()->create($nama, $kb, $mime);
    }

    // ── Task 01 · Add Image Field ──────────────────────────────────────────────────

    public function test_01_tabel_layanan_punya_kolom_gambar_yang_boleh_kosong(): void
    {
        $this->assertTrue(Schema::hasColumn('layanan', 'gambar'));

        // Layanan lama (Week 9–11) tanpa gambar tetap bisa disimpan.
        $lama = Layanan::create($this->contoh());
        $this->assertNull($lama->fresh()->gambar);
        $this->assertNull($lama->gambar_url);
    }

    // ── Task 02 · Build File Upload ────────────────────────────────────────────────

    public function test_02_form_tambah_mengirim_file_dengan_multipart(): void
    {
        $this->get('/layanan/create')
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('type="file" id="gambar" name="gambar"', false);
    }

    public function test_03_upload_menyimpan_file_ke_storage_dan_path_ke_database(): void
    {
        $this->post('/layanan', $this->contoh(['nama' => 'Nifas', 'gambar' => $this->gambar('nifas.jpg')]))
            ->assertRedirect('/layanan')
            ->assertSessionHasNoErrors();

        $layanan = Layanan::where('nama', 'Nifas')->firstOrFail();

        // Database hanya menyimpan PATH relatif terhadap disk public, dengan nama file acak dari Laravel.
        $this->assertMatchesRegularExpression('#^layanan/[A-Za-z0-9]{40}\.jpg$#', $layanan->gambar);
        $this->assertStringNotContainsString('nifas', $layanan->gambar);

        // File fisiknya ada di storage/app/public/layanan/.
        Storage::disk('public')->assertExists($layanan->gambar);
        $this->assertCount(1, Storage::disk('public')->files('layanan'));
    }

    // ── Task 03 · Add File Validation ──────────────────────────────────────────────

    public function test_04_tanpa_file_ditolak(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', $this->contoh())
            ->assertRedirect('/layanan/create')
            ->assertSessionHasErrors(['gambar' => 'Gambar layanan wajib dipilih.']);

        $this->assertDatabaseCount('layanan', 0);
    }

    public function test_05_file_bukan_gambar_ditolak(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', $this->contoh(['gambar' => $this->gambar('brosur.pdf', 500, 'application/pdf')]))
            ->assertRedirect('/layanan/create')
            ->assertSessionHasErrors(['gambar' => 'Gambar layanan harus berupa file gambar.']);

        $this->assertDatabaseCount('layanan', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles()); // file yang ditolak tidak disimpan
    }

    public function test_06_gambar_lebih_dari_2048_kb_ditolak(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', $this->contoh(['gambar' => $this->gambar('besar.jpg', 3 * 1024)]))
            ->assertRedirect('/layanan/create')
            ->assertSessionHasErrors(['gambar' => 'Gambar layanan maksimal 2048 KB (2 MB).']);

        $this->assertDatabaseCount('layanan', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_07_batas_ukuran_tepat_2048_kb_diterima(): void
    {
        $this->post('/layanan', $this->contoh(['gambar' => $this->gambar('pas.png', 2048, 'image/png')]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('layanan', 1);
    }

    public function test_08_pesan_error_gambar_tampil_di_form(): void
    {
        $this->followingRedirects()
            ->from('/layanan/create')
            ->post('/layanan', $this->contoh(['gambar' => $this->gambar('brosur.pdf', 500, 'application/pdf')]))
            ->assertOk()
            ->assertSee('Gambar layanan harus berupa file gambar.')
            ->assertSee('pilih file gambarnya lagi');
    }

    // ── Task 04 · Display Uploaded Image ───────────────────────────────────────────

    public function test_09_gambar_tampil_di_halaman_daftar_layanan(): void
    {
        $this->post('/layanan', $this->contoh(['nama' => 'Nifas', 'gambar' => $this->gambar()]));
        $layanan = Layanan::where('nama', 'Nifas')->firstOrFail();
        Layanan::create($this->contoh(['nama' => 'KB'])); // layanan lama tanpa gambar

        $url = asset('storage/' . $layanan->gambar);

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('src="' . $url . '"', false)
            ->assertSee('alt="Nifas"', false)
            ->assertSee('Belum ada gambar');   // placeholder untuk layanan tanpa gambar

        $this->assertSame($url, $layanan->gambar_url);
        $this->assertStringEndsWith('/storage/' . $layanan->gambar, $url);
    }

    // ── CRUD lama tetap berjalan ──────────────────────────────────────────────────

    public function test_10_edit_tanpa_file_baru_gambar_lama_tetap_dipakai(): void
    {
        $this->post('/layanan', $this->contoh(['gambar' => $this->gambar()]));
        $layanan = Layanan::firstOrFail();
        $path = $layanan->gambar;

        $this->get("/layanan/{$layanan->id}/edit")
            ->assertOk()
            ->assertSee('Gambar saat ini')
            ->assertSee($layanan->gambar_url, false);

        $this->put("/layanan/{$layanan->id}", $this->contoh(['harga' => 80000]))
            ->assertRedirect('/layanan')
            ->assertSessionHasNoErrors();

        $this->assertSame($path, $layanan->fresh()->gambar);
        $this->assertSame(80000, $layanan->fresh()->harga);
        Storage::disk('public')->assertExists($path);
    }

    public function test_11_edit_dengan_file_baru_mengganti_dan_menghapus_file_lama(): void
    {
        $this->post('/layanan', $this->contoh(['gambar' => $this->gambar('lama.jpg')]));
        $layanan = Layanan::firstOrFail();
        $lama = $layanan->gambar;

        $this->put("/layanan/{$layanan->id}", $this->contoh(['gambar' => $this->gambar('baru.png', 500, 'image/png')]))
            ->assertRedirect('/layanan');

        $baru = $layanan->fresh()->gambar;
        $this->assertNotSame($lama, $baru);
        Storage::disk('public')->assertExists($baru);
        Storage::disk('public')->assertMissing($lama);
    }

    public function test_12_edit_dengan_file_tidak_valid_tidak_mengubah_apa_pun(): void
    {
        $this->post('/layanan', $this->contoh(['gambar' => $this->gambar()]));
        $layanan = Layanan::firstOrFail();
        $path = $layanan->gambar;

        $this->from("/layanan/{$layanan->id}/edit")
            ->put("/layanan/{$layanan->id}", $this->contoh(['harga' => 1000, 'gambar' => $this->gambar('brosur.pdf', 100, 'application/pdf')]))
            ->assertRedirect("/layanan/{$layanan->id}/edit")
            ->assertSessionHasErrors('gambar');

        $this->assertSame($path, $layanan->fresh()->gambar);
        $this->assertSame(75000, $layanan->fresh()->harga);
    }

    public function test_13_hapus_layanan_ikut_menghapus_file_gambar(): void
    {
        $this->post('/layanan', $this->contoh(['gambar' => $this->gambar()]));
        $layanan = Layanan::firstOrFail();

        $this->delete("/layanan/{$layanan->id}")->assertRedirect('/layanan');

        $this->assertDatabaseMissing('layanan', ['id' => $layanan->id]);
        Storage::disk('public')->assertMissing($layanan->gambar);
    }

    public function test_14_rest_api_tetap_jalan_dan_menerima_gambar_opsional(): void
    {
        $this->withToken(auth('api')->login(User::factory()->create()));

        // Body JSON seperti Week 10–11 (tanpa gambar) tetap 201.
        $this->postJson('/api/layanan', $this->contoh(['nama' => 'Tanpa Gambar']))
            ->assertCreated()
            ->assertJsonPath('data.gambar', null)
            ->assertJsonPath('data.gambar_url', null);

        // Form-data dengan file gambar: disimpan seperti di halaman web.
        $response = $this->post('/api/layanan', $this->contoh(['nama' => 'Dengan Gambar', 'gambar' => $this->gambar()]), ['Accept' => 'application/json'])
            ->assertCreated();

        $path = $response->json('data.gambar');
        Storage::disk('public')->assertExists($path);
        $response->assertJsonPath('data.gambar_url', asset('storage/' . $path));

        // File bukan gambar ditolak dengan JSON 422.
        $this->post('/api/layanan', $this->contoh(['gambar' => $this->gambar('brosur.pdf', 100, 'application/pdf')]), ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonPath('errors.gambar.0', 'Gambar layanan harus berupa file gambar.');

        // Hapus lewat API juga menghapus file-nya.
        $this->deleteJson('/api/layanan/' . $response->json('data.id'))->assertOk();
        Storage::disk('public')->assertMissing($path);
    }
}
