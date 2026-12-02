<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

// Data awal tabel `layanan`: layanan Praktik Bidan Sehati (akun demo siti@nakesa.test di app/data/contoh/).
// Disimpan lewat Layanan::create() (Eloquent), bukan ditulis langsung di HTML.
// Jalankan: php artisan db:seed   (atau php artisan migrate:fresh --seed untuk mulai dari awal)
class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Periksa Kehamilan', 'harga' => 75000, 'durasi_menit' => 30,
                'deskripsi' => 'Pemeriksaan rutin ibu hamil: tekanan darah, berat badan, tinggi fundus, dan detak jantung janin.'],
            ['nama' => 'KB', 'harga' => 50000, 'durasi_menit' => 20,
                'deskripsi' => 'Konsultasi dan pelayanan KB suntik, pil, atau implan sesuai pilihan ibu.'],
            ['nama' => 'Imunisasi Anak', 'harga' => 60000, 'durasi_menit' => 15,
                'deskripsi' => 'Imunisasi dasar dan lanjutan sesuai jadwal dari buku KIA anak.'],
            ['nama' => 'Periksa Bayi & Balita', 'harga' => 50000, 'durasi_menit' => 20,
                'deskripsi' => 'Pemantauan tumbuh kembang: berat badan, panjang badan, dan lingkar kepala.'],
        ];

        foreach ($data as $layanan) {
            Layanan::create($layanan);
        }
    }
}
