# Project Laravel NAKESA (Week 9 ke atas)

Aturan utama ada di [`../AGENTS.md`](../AGENTS.md): kerjakan satu week per putaran, dan **jangan menjalankan `git commit`/`git push`**, karena commit wajib manual oleh anggota tim.

- Laravel 13, database MySQL XAMPP `nakesa` (lihat `.env.example`). Test memakai SQLite di memori (`phpunit.xml`), jadi `php artisan test` tidak menyentuh data MySQL.
- Fitur yang sudah ada: CRUD Layanan (Week 9), validasi Form Request dan REST API `/api/layanan` (Week 10).
  - Model: `app/Models/Layanan.php`
  - Controller: `app/Http/Controllers/LayananController.php` (web), `app/Http/Controllers/Api/LayananController.php` (API)
  - Validasi: `app/Http/Requests/LayananRequest.php` (dipakai web dan API; pesan min/max ditulis sebagai array per tipe)
  - Route: `routes/web.php`, `routes/api.php` (didaftarkan di `bootstrap/app.php`, nama route `api.layanan.*`)
  - Error JSON untuk `/api/*` (404, 405, 422): `bootstrap/app.php`
  - View: `resources/views/layanan/`
  - Test: `tests/Feature/LayananCrudTest.php`, `LayananValidationTest.php`, `LayananApiTest.php`
  - Koleksi Postman: `postman/NAKESA-Layanan-API.postman_collection.json`
- Jangan memasang paket baru (termasuk `laravel/boost`) tanpa persetujuan pengguna.
- Setiap fitur baru diberi feature test di `tests/Feature/`, lalu jalankan `php artisan test` sebelum selesai.
