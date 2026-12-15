<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LayananController;
use App\Http\Controllers\Api\LayananPublikController;
use Illuminate\Support\Facades\Route;

// Week 10 · Task 03 — RESTful API Layanan.
// File ini didaftarkan di bootstrap/app.php (api: ...), sehingga semua route di sini otomatis
// diawali /api dan memakai middleware grup "api" (tanpa session dan tanpa CSRF, cocok untuk Postman/aplikasi lain).
//
// Week 11 — JWT Authentication. Alurnya: login dulu → dapat token → kirim token di setiap request.
//   POST       /api/login              api.login            AuthController@login   TERBUKA (tempat mendapat token)
//   semua      /api/layanan...         api.layanan.*        LayananController      DILINDUNGI middleware 'jwt'

// Task 01 — Implement JWT Login.
Route::post('login', [AuthController::class, 'login'])->name('api.login');

// Task 02 — Protect Layanan API (di slide: Protect Program API).
// Middleware 'jwt' (app/Http/Middleware/JwtMiddleware.php) memeriksa header "Authorization: Bearer <token>"
// sebelum controller dijalankan: tanpa token atau token tidak valid → 401, token valid → diteruskan.
//
// apiResource membuat 5 route (lihat: php artisan route:list --path=api):
//   GET        /api/layanan            api.layanan.index    index()    READ semua
//   POST       /api/layanan            api.layanan.store    store()    CREATE  → 201
//   GET        /api/layanan/{layanan}  api.layanan.show     show()     READ detail
//   PUT|PATCH  /api/layanan/{layanan}  api.layanan.update   update()   UPDATE
//   DELETE     /api/layanan/{layanan}  api.layanan.destroy  destroy()  DELETE
//
// ->names('api.layanan') supaya nama route-nya tidak bentrok dengan route web (layanan.index, layanan.store, ...).
Route::middleware('jwt')->group(function () {
    Route::apiResource('layanan', LayananController::class)->names('api.layanan');
});

// Week 14 — SEO & Frontend Optimization. Halaman publik "Layanan & Harga" (frontend /layanan/) dibaca pasien
// dan search engine tanpa login, jadi datanya diambil dari endpoint baca-saja yang terbuka:
//   GET        /api/layanan-publik     api.layanan-publik   LayananPublikController  TERBUKA, maks. 60 request/menit
// Tambah/ubah/hapus tetap lewat /api/layanan di atas, yang dilindungi JWT.
Route::get('layanan-publik', [LayananPublikController::class, 'index'])
    ->middleware('throttle:60,1')
    ->name('api.layanan-publik');
