<?php

use App\Http\Controllers\LayananController;
use App\Models\Layanan;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung ke daftar layanan.
Route::redirect('/', '/layanan');

// Week 9 · Task 03 — CRUD Layanan. Satu baris ini membuat 6 route (lihat: php artisan route:list):
//   GET    /layanan                 index    READ   (daftar)
//   GET    /layanan/create          create   CREATE (form tambah)
//   POST   /layanan                 store    CREATE (simpan)
//   GET    /layanan/{layanan}/edit  edit     UPDATE (form edit)
//   PUT    /layanan/{layanan}       update   UPDATE (simpan)
//   DELETE /layanan/{layanan}       destroy  DELETE
Route::resource('layanan', LayananController::class)->except('show');

// Week 9 · Task 02 — Uji Eloquent: lihat bedanya Layanan::all() (banyak object) dan Layanan::find(1) (satu object).
// Hanya membaca data, jadi aman dibuka berkali-kali. Layanan::create() diuji lewat form Tambah dan seeder.
Route::get('/uji-eloquent', function () {
    return [
        'Layanan::count()' => Layanan::count(),
        'Layanan::all()' => Layanan::all(),
        'Layanan::find(1)' => Layanan::find(1),
    ];
});
