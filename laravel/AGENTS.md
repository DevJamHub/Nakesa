# Project Laravel NAKESA (Week 9 ke atas)

Aturan utama ada di [`../AGENTS.md`](../AGENTS.md): kerjakan satu week per putaran, dan **jangan menjalankan `git commit`/`git push`**, karena commit wajib manual oleh anggota tim.

- Laravel 13, database MySQL XAMPP `nakesa` (lihat `.env.example`). Test memakai SQLite di memori (`phpunit.xml`), jadi `php artisan test` tidak menyentuh data MySQL.
- Fitur yang sudah ada: CRUD Layanan (Week 9).
  - Model: `app/Models/Layanan.php`
  - Controller: `app/Http/Controllers/LayananController.php`
  - Route: `routes/web.php`
  - View: `resources/views/layanan/`
  - Test: `tests/Feature/LayananCrudTest.php`
- Jangan memasang paket baru (termasuk `laravel/boost`) tanpa persetujuan pengguna.
- Setiap fitur baru diberi feature test di `tests/Feature/`, lalu jalankan `php artisan test` sebelum selesai.
