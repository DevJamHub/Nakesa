<?php

namespace Tests\Feature;

use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

// Bukti Week 10 · Task 01 dan Task 02 di halaman web:
//   - semua route Layanan menunjuk ke LayananController (Task 01)
//   - validasi Create dan Update lewat LayananRequest: required dan max length,
//     pesan error bahasa Indonesia tampil di form, data tidak valid tidak masuk database (Task 02)
class LayananValidationTest extends TestCase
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

    public function test_semua_route_layanan_menunjuk_ke_controller(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'layanan') || $route->uri() === 'uji-eloquent');

        $this->assertCount(7, $routes); // 6 route resource + /uji-eloquent

        foreach ($routes as $route) {
            $this->assertStringStartsWith(
                'App\Http\Controllers\LayananController@',
                $route->getActionName(),
                "Route {$route->uri()} belum menunjuk ke LayananController.",
            );
        }
    }

    public function test_create_kosong_ditolak_dengan_pesan_bahasa_indonesia(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', ['nama' => '', 'deskripsi' => '', 'harga' => '', 'durasi_menit' => ''])
            ->assertRedirect('/layanan/create')
            ->assertSessionHasErrors([
                'nama' => 'Nama layanan wajib diisi.',
                'deskripsi' => 'Deskripsi wajib diisi.',
                'harga' => 'Harga wajib diisi.',
                'durasi_menit' => 'Durasi wajib diisi.',
            ]);

        $this->assertDatabaseCount('layanan', 0);
    }

    public function test_create_terlalu_panjang_ditolak_dengan_pesan_max_karakter(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', $this->contoh(['nama' => str_repeat('a', 101), 'deskripsi' => str_repeat('b', 1001)]))
            ->assertRedirect('/layanan/create')
            ->assertSessionHasErrors([
                'nama' => 'Nama layanan maksimal 100 karakter.',
                'deskripsi' => 'Deskripsi maksimal 1000 karakter.',
            ]);

        $this->assertDatabaseCount('layanan', 0);
    }

    public function test_create_angka_di_luar_batas_memakai_pesan_angka(): void
    {
        $this->from('/layanan/create')
            ->post('/layanan', $this->contoh(['harga' => 'abc', 'durasi_menit' => 1]))
            ->assertSessionHasErrors([
                'harga' => 'Harga harus berupa angka bulat.',
                'durasi_menit' => 'Durasi minimal 5.',
            ]);

        $this->from('/layanan/create')
            ->post('/layanan', $this->contoh(['harga' => 200000000, 'durasi_menit' => 600]))
            ->assertSessionHasErrors([
                'harga' => 'Harga maksimal 100000000.',
                'durasi_menit' => 'Durasi maksimal 480.',
            ]);

        $this->assertDatabaseCount('layanan', 0);
    }

    public function test_pesan_error_tampil_di_form_beserta_isian_lama(): void
    {
        $this->followingRedirects()
            ->from('/layanan/create')
            ->post('/layanan', $this->contoh(['nama' => '', 'deskripsi' => 'Deskripsi tetap ada.']))
            ->assertOk()
            ->assertSee('Data belum bisa disimpan')
            ->assertSee('Nama layanan wajib diisi.')
            ->assertSee('Deskripsi tetap ada.') // old(): isian yang benar tidak hilang
            ->assertSee('novalidate', false);   // browser tidak menolak duluan, server yang memvalidasi
    }

    public function test_data_valid_tersimpan_ke_database(): void
    {
        Storage::fake('public'); // Week 12: tambah layanan di web wajib menyertakan gambar

        $this->post('/layanan', $this->contoh(['nama' => str_repeat('a', 100), 'gambar' => UploadedFile::fake()->create('a.png', 100, 'image/png')]))
            ->assertRedirect('/layanan')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('layanan', ['nama' => str_repeat('a', 100)]);
    }

    public function test_update_tidak_valid_tidak_mengubah_database(): void
    {
        $layanan = Layanan::create($this->contoh());

        $this->from("/layanan/{$layanan->id}/edit")
            ->put("/layanan/{$layanan->id}", $this->contoh(['nama' => '', 'harga' => 'mahal']))
            ->assertRedirect("/layanan/{$layanan->id}/edit")
            ->assertSessionHasErrors(['nama' => 'Nama layanan wajib diisi.', 'harga' => 'Harga harus berupa angka bulat.']);

        $this->assertDatabaseHas('layanan', ['id' => $layanan->id, 'nama' => 'Periksa Kehamilan', 'harga' => 75000]);
    }
}
