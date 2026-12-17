# Weekly Task — aturan kerja

Folder ini berisi slide tiap pertemuan (`weekN.pdf`, `week12.html`, `week13.html`, `week14.html`) dan analisis tugasnya di **[`Weekly Task.md`](Weekly%20Task.md)**.
Tugas mingguan dikerjakan **satu week per putaran**. Setiap putaran ditutup dengan **update `Weekly Task.md`**, lalu **commit + push yang diketik sendiri**.

```
Week 10 → update Weekly Task.md → commit & push
        → Week 11 → update Weekly Task.md → commit & push
        → Week 12 → update Weekly Task.md → commit & push
```

## Status

Perbarui tabel ini setiap kali satu week selesai di-push.

| Week | Materi | Slide | Status |
|---|---|---|---|
| 1–7 | Product Canvas, HTML/CSS, JavaScript/DOM/Tailwind, REST API & Fetch, PHP, PHP OOP, MVC | `week1.pdf` … `week7.pdf` | ✅ Selesai |
| 8 | — | — | Tidak ada materi |
| 9 | Laravel + CRUD + Database | [`week9.pdf`](week9.pdf) | ✅ Selesai |
| 10 | Controller, Routing & Validation (Request, Validation, REST API) | [`week10.pdf`](week10.pdf) | ✅ Selesai |
| 11 | JWT Authentication (Login, Token, Middleware) | [`week11.pdf`](week11.pdf) | ✅ Selesai |
| 12 | File Storage & File Upload | [`week12.html`](week12.html) (buka di browser) | ✅ Selesai |
| 13 | CORS & API Integration (CORS, Fetch, JWT, FormData dari frontend) | [`week13.html`](week13.html) (buka di browser) | ✅ Selesai |
| 14 | SEO & Frontend Optimization (metadata, semantic HTML, URL, gambar, sitemap/robots, performa) | [`week14.html`](week14.html) (buka di browser) | ✅ Selesai |

## Aturan

1. **Satu week, satu putaran.**
   - Kerjakan hanya week yang berstatus *Berikutnya* sampai selesai, lalu commit dan push.
   - Jangan mengerjakan dua week sekaligus, dan jangan melompati week.
   - Week berikutnya baru boleh dimulai setelah week sebelumnya ada di GitHub (PR-nya sudah di-merge ke `main`).
2. **Wajib update `Weekly Task.md` setiap selesai mengerjakan weekly task.**
   - Sebelum commit, tulis analisis week itu di [`Weekly Task.md`](Weekly%20Task.md) dengan [format di bawah](#format-analisis-di-weekly-taskmd): proses, Task 1–3, cara mendemokan, jawaban review, checklist.
   - Tambahkan juga barisnya di tabel paling atas `Weekly Task.md`.
   - Week yang belum ditulis di `Weekly Task.md` **belum dianggap selesai** dan belum boleh di-commit.
   - File `Weekly Task.md` ikut di commit yang sama dengan kodenya.
3. **Commit wajib manual.**
   - `git add`, `git commit`, dan `git push` diketik sendiri di terminal (atau lewat tombol Commit di VS Code) oleh anggota tim yang mengerjakan.
   - Jangan biarkan AI (Claude, Copilot, Codex, Cursor, dll.) atau skrip menjalankan commit/push untukmu. AI hanya boleh *menyarankan* pesan commit dan perintahnya.
   - Tujuannya supaya kamu memeriksa sendiri apa yang masuk ke repo, dan kontribusi tiap anggota tercatat atas namanya.
4. **Week dianggap selesai** kalau semua ini terpenuhi:
   - [ ] Semua task di slide dikerjakan dan **diterapkan ke NAKESA** (contoh *PresidentKu* di slide diganti fitur NAKESA).
   - [ ] **`Weekly Task.md` sudah di-update** (aturan 2): analisis ditulis dengan format di bawah, dan baris week itu ditambahkan ke tabel paling atas.
   - [ ] Test lolos: `cd laravel && php artisan test`
   - [ ] Pengecekan CI lolos: `node .github/scripts/check-refs.mjs` dan `node --test "tests/**/*.test.mjs"`
   - [ ] Tabel *Status* di atas diperbarui: week ini ✅, week berikutnya ⏭️.

## Format analisis di `Weekly Task.md`

Tambahkan di bagian paling bawah, dengan format yang sama seperti Week 1–9:

```markdown
---

## Week N — <Judul materi> (Sprint 0X)

**Materi:** <poin-poin materi di slide>
**Slide:** [`weekN.pdf`](weekN.pdf)

### Menjelaskan prosesnya
<apa yang dipelajari minggu ini dan bagaimana alurnya di NAKESA>

### Task 1 — <judul task 1 di slide>
<apa yang dibuat, file mana, cara kerjanya>

### Task 2 — <judul task 2 di slide>

### Task 3 — <judul task 3 di slide>

### Cara mendemokan
1. Tunjukkan <halaman/file/perintah> …
2. …

### Review (jawaban pertanyaan di slide)

### Checklist Sprint 0X

### Catatan / batasan
```

## Langkah per week (contoh: Week 10)

```bash
# 0. Mulai dari main terbaru
git switch main
git pull

# 1. Buat branch untuk week ini
git switch -c feat/week-10-controller-validation

# 2. Kerjakan task, lalu WAJIB update Weekly Task.md (analisis week ini), lalu cek
cd laravel && php artisan test && cd ..
node .github/scripts/check-refs.mjs

# 3. Commit MANUAL: periksa dulu apa saja yang berubah
git status
git diff
git add laravel "Weekly Task"    # Weekly Task.md wajib ikut
git commit -m "feat(week-10): controller, validasi, dan REST API layanan"

# 4. Push, lalu buka pull request ke main
git push -u origin HEAD
gh pr create --base main --fill
```

Setelah CI hijau dan PR di-merge, perbarui tabel *Status*, lalu mulai Week 11 dengan langkah yang sama.
Format pesan commit dan aturan PR lengkapnya ada di [`CONTRIBUTING.md`](../CONTRIBUTING.md).

## Menjalankan project Laravel (Week 9 ke atas)

Kode Laravel ada di folder [`laravel/`](../laravel/). Langkah lengkapnya ada di [`Weekly Task.md` → Week 9 → Cara menjalankan](Weekly%20Task.md#cara-menjalankan). Ringkasnya:

1. XAMPP: Start MySQL, lalu buat database `nakesa`.
2. `cd laravel`
3. Hanya sekali di laptop baru: `composer install`, `cp .env.example .env`, `php artisan key:generate`, `php artisan jwt:secret` (Week 11), `php artisan migrate --seed`, `php artisan storage:link` (Week 12)
4. `php artisan serve` → buka http://127.0.0.1:8000

## Titik awal tiap week

| Week | Mulai dari |
|---|---|
| 10 | CRUD Layanan dari Week 9: [`LayananController.php`](../laravel/app/Http/Controllers/LayananController.php) (validasinya masih `$request->validate()` di controller), [`routes/web.php`](../laravel/routes/web.php), dan form [`layanan/form.blade.php`](../laravel/resources/views/layanan/form.blade.php). Task 3 (REST API) belum ada `routes/api.php`. |
| 11 | REST API hasil Week 10. Semua endpoint `/api/layanan` dilindungi login JWT (`POST /api/login` → token → header `Authorization: Bearer <token>`). |
| 12 | Upload file untuk data NAKESA, misalnya foto/ikon layanan. File disimpan di `storage`, path-nya dicatat di database. |
| 13 | REST API `/api/layanan` + JWT + upload gambar dari Week 10–12, sejauh ini hanya dipakai lewat Postman. CORS masih bawaan Laravel (semua origin), belum ada frontend di origin lain yang memakai API. |
| 14 | Frontend Week 13 (`html/layanan-api.html`) hanya untuk staf: data baru tampil setelah login JWT, memakai Tailwind CDN, belum ada `robots.txt`/`sitemap.xml`/canonical, sehingga tidak ada halaman Layanan yang bisa ditemukan search engine. |
