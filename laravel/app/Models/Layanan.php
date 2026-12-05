<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

// Week 9 · Task 02 — Build Model (padanan Model Program di contoh PresidentKu).
// Satu object Layanan = satu baris di tabel `layanan`. Eloquent yang menulis query SQL-nya:
//   Layanan::all()        → SELECT * FROM layanan               (banyak object, Collection)
//   Layanan::find(1)      → SELECT * FROM layanan WHERE id = 1  (satu object, atau null)
//   Layanan::create([...])→ INSERT INTO layanan (...) VALUES (...)
class Layanan extends Model
{
    // Tanpa baris ini Laravel menebak nama tabel dari nama class dalam bahasa Inggris: "layanans".
    protected $table = 'layanan';

    // Kolom yang boleh diisi sekaligus lewat create() / update() (mass assignment).
    // id, created_at, dan updated_at sengaja tidak ada: diisi database dan Eloquent sendiri.
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'durasi_menit',
        'gambar', // Week 12: path file gambar di disk public, misal "layanan/Xk3…9a.jpg"
    ];

    // Week 12: gambar_url ikut dikirim di JSON REST API, supaya client langsung tahu alamat gambarnya.
    protected $appends = ['gambar_url'];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'durasi_menit' => 'integer',
        ];
    }

    /** Harga dalam format rupiah, misal "Rp 75.000". */
    public function hargaRupiah(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Week 12 · Task 04 — URL publik gambar, dibentuk dari path di database:
     *   "layanan/Xk3…9a.jpg" → http://127.0.0.1:8000/storage/layanan/Xk3…9a.jpg
     * /storage di URL adalah symbolic link public/storage → storage/app/public (php artisan storage:link).
     * null kalau layanan belum punya gambar.
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->gambar ? asset('storage/' . $this->gambar) : null);
    }
}
