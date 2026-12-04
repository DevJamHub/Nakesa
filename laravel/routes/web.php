<?php

use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

// Week 10 · Task 01 — Route hanya menunjuk ke controller. Tidak ada query atau logika lain di file ini.
// Alurnya: URL → ROUTE (file ini) → CONTROLLER (LayananController) → MODEL → DATABASE → VIEW.

// Halaman utama langsung ke daftar layanan.
Route::redirect('/', '/layanan');

// CRUD Layanan (Week 9 · Task 03). Satu baris ini membuat 6 route (lihat: php artisan route:list --path=layanan):
//   GET    /layanan                 layanan.index    index()    READ   (daftar)
//   GET    /layanan/create          layanan.create   create()   CREATE (form tambah)
//   POST   /layanan                 layanan.store    store()    CREATE (simpan, divalidasi LayananRequest)
//   GET    /layanan/{layanan}/edit  layanan.edit     edit()     UPDATE (form edit)
//   PUT    /layanan/{layanan}       layanan.update   update()   UPDATE (simpan, divalidasi LayananRequest)
//   DELETE /layanan/{layanan}       layanan.destroy  destroy()  DELETE
// REST API untuk data yang sama ada di routes/api.php (Week 10 · Task 03).
Route::resource('layanan', LayananController::class)->except('show');

// Uji Eloquent (Week 9 · Task 02): beda Layanan::all() dan Layanan::find(1). Kodenya sekarang di LayananController.
Route::get('/uji-eloquent', [LayananController::class, 'ujiEloquent']);
