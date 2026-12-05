# Project Laravel NAKESA (Week 9 ke atas)

Aturan utama ada di [`../AGENTS.md`](../AGENTS.md): kerjakan satu week per putaran, dan **jangan menjalankan `git commit`/`git push`**, karena commit wajib manual oleh anggota tim.

- Laravel 13, database MySQL XAMPP `nakesa` (lihat `.env.example`). Test memakai SQLite di memori (`phpunit.xml`), jadi `php artisan test` tidak menyentuh data MySQL.
- Fitur yang sudah ada: CRUD Layanan (Week 9), validasi Form Request dan REST API `/api/layanan` (Week 10), login JWT yang melindungi `/api/layanan` (Week 11), upload gambar layanan (Week 12).
  - Model: `app/Models/Layanan.php` (kolom `gambar` = path di disk `public`, accessor `gambar_url`)
  - Upload (Week 12): file disimpan `store('layanan', 'public')` → `storage/app/public/layanan/`; butuh `php artisan storage:link`; file lama dihapus saat diganti/dihapus. Di web wajib saat Tambah, di API opsional.
  - Controller: `app/Http/Controllers/LayananController.php` (web), `app/Http/Controllers/Api/LayananController.php` (API), `app/Http/Controllers/Api/AuthController.php` (`POST /api/login`)
  - Validasi: `app/Http/Requests/LayananRequest.php` (dipakai web dan API; pesan min/max ditulis sebagai array per tipe), `LoginRequest.php`
  - JWT: paket `php-open-source-saver/jwt-auth`, guard `api` (driver `jwt`) di `config/auth.php`, `User` implements `JWTSubject`, middleware `app/Http/Middleware/JwtMiddleware.php` (alias `jwt`). `JWT_SECRET` dibuat dengan `php artisan jwt:secret`; test memakai secret dari `phpunit.xml`.
  - Akun login: `database/seeders/UserSeeder.php` (`siti@nakesa.test` / `nakesa123`)
  - Route: `routes/web.php`, `routes/api.php` (didaftarkan di `bootstrap/app.php`, nama route `api.layanan.*`)
  - Error JSON untuk `/api/*` (404, 405, 422): `bootstrap/app.php`; 401 JWT di `JwtMiddleware`
  - View: `resources/views/layanan/`
  - Test: `tests/Feature/LayananCrudTest.php`, `LayananValidationTest.php`, `LayananApiTest.php` (memakai token), `JwtAuthTest.php`, `LayananUploadTest.php` (pakai `Storage::fake('public')`)
  - Koleksi Postman: `postman/NAKESA-Layanan-API.postman_collection.json`
- Jangan memasang paket baru (termasuk `laravel/boost`) tanpa persetujuan pengguna.
- Setiap fitur baru diberi feature test di `tests/Feature/`, lalu jalankan `php artisan test` sebelum selesai.
