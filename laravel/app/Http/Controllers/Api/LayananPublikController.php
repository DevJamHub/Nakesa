<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

// Week 14 — SEO & Frontend Optimization.
// Data untuk halaman publik "Layanan & Harga" (frontend http://localhost:3000/layanan/), yang dibuka pasien
// dan search engine TANPA login. Karena itu endpoint ini terbuka (tanpa JWT), tetapi:
//   - hanya GET (baca saja); tambah/ubah/hapus tetap lewat /api/layanan yang dilindungi JWT (Week 11);
//   - hanya kolom yang memang boleh publik (tanpa path file, tanpa created_at/updated_at);
//   - dibatasi 60 request per menit per IP (throttle, routes/api.php).
class LayananPublikController extends Controller
{
    /** GET /api/layanan-publik → { message, data: [ { id, slug, nama, deskripsi, harga, durasi_menit, gambar_url } ] } */
    public function index(): JsonResponse
    {
        $data = Layanan::orderBy('id')->get()->map(fn (Layanan $layanan) => [
            'id' => $layanan->id,
            // Slug dari nama ("Periksa Bayi & Balita" → "periksa-bayi-balita"), dipakai sebagai id kartu,
            // jadi setiap layanan punya alamat yang mudah dibaca: /layanan/#periksa-bayi-balita.
            'slug' => Str::slug($layanan->nama),
            'nama' => $layanan->nama,
            'deskripsi' => $layanan->deskripsi,
            'harga' => $layanan->harga,
            'durasi_menit' => $layanan->durasi_menit,
            'gambar_url' => $layanan->gambar_url,
        ]);

        return response()
            ->json(['message' => 'Daftar layanan dan harga NAKESA.', 'data' => $data])
            // Performa: browser boleh memakai ulang jawaban ini selama 60 detik tanpa bertanya ke server lagi.
            ->header('Cache-Control', 'public, max-age=60');
    }
}
