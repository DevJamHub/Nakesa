<?php

namespace Tests\Feature;

use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Bukti Week 9: Model + Eloquent + CRUD Layanan bekerja terhadap database.
// Test memakai SQLite di memori (phpunit.xml), jadi data MySQL `nakesa` tidak tersentuh.
// Jalankan: php artisan test
class LayananCrudTest extends TestCase
{
    use RefreshDatabase;

    private function contoh(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Periksa Kehamilan',
            'deskripsi' => 'Pemeriksaan rutin ibu hamil.',
            'harga' => 75000,
            'durasi_menit' => 30,
        ], $ubah);
    }

    public function test_halaman_utama_diarahkan_ke_daftar_layanan(): void
    {
        $this->get('/')->assertRedirect('/layanan');
    }

    public function test_eloquent_all_find_dan_create(): void
    {
        $dibuat = Layanan::create($this->contoh());
        Layanan::create($this->contoh(['nama' => 'KB', 'harga' => 50000]));

        $this->assertCount(2, Layanan::all());
        $this->assertSame('Periksa Kehamilan', Layanan::find($dibuat->id)->nama);
        $this->assertNull(Layanan::find(999));
        $this->assertSame('Rp 75.000', $dibuat->hargaRupiah());
        $this->getJson('/uji-eloquent')->assertOk()->assertJsonPath('Layanan::count()', 2);
    }

    public function test_read_menampilkan_data_dari_database(): void
    {
        Layanan::create($this->contoh(['nama' => 'Imunisasi Anak', 'harga' => 60000]));

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('Imunisasi Anak')
            ->assertSee('Rp 60.000');
    }

    public function test_read_tanpa_data_menampilkan_pesan_kosong(): void
    {
        $this->get('/layanan')->assertOk()->assertSee('Belum ada layanan');
    }

    public function test_create_menyimpan_layanan_baru(): void
    {
        Storage::fake('public'); // Week 12: file upload ditulis ke disk palsu, bukan ke storage/ asli

        $this->get('/layanan/create')->assertOk()->assertSee('Tambah Layanan');

        // Sejak Week 12, tambah layanan di halaman web wajib menyertakan gambar.
        $this->post('/layanan', $this->contoh(['gambar' => UploadedFile::fake()->create('periksa.jpg', 300, 'image/jpeg')]))
            ->assertRedirect('/layanan')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('layanan', ['nama' => 'Periksa Kehamilan', 'harga' => 75000, 'durasi_menit' => 30]);
    }

    public function test_create_menolak_isian_kosong_atau_salah(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', ['nama' => '', 'deskripsi' => '', 'harga' => 'abc', 'durasi_menit' => 1])
            ->assertRedirect('/layanan/create')
            ->assertSessionHasErrors(['nama', 'deskripsi', 'harga', 'durasi_menit']);

        $this->assertDatabaseCount('layanan', 0);
    }

    public function test_update_mengubah_layanan(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->get("/layanan/{$layanan->id}/edit")->assertOk()->assertSee('Periksa Kehamilan');

        $this->put("/layanan/{$layanan->id}", $this->contoh(['harga' => 80000, 'deskripsi' => 'Deskripsi baru.']))
            ->assertRedirect('/layanan');

        $this->assertDatabaseHas('layanan', ['id' => $layanan->id, 'harga' => 80000, 'deskripsi' => 'Deskripsi baru.']);
    }

    public function test_delete_menghapus_layanan(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->delete("/layanan/{$layanan->id}")->assertRedirect('/layanan');

        $this->assertDatabaseMissing('layanan', ['id' => $layanan->id]);
    }

    public function test_id_yang_tidak_ada_memberi_404(): void
    {
        $this->get('/layanan/999/edit')->assertNotFound();
        $this->delete('/layanan/999')->assertNotFound();
    }
}
