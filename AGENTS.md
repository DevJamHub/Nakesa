# Aturan untuk AI agent (Claude Code, Codex, Copilot, Cursor, dll.)

Repo ini adalah tugas kuliah Pemrograman Web tim NAKESA. Tugas mingguan dikerjakan **satu week per putaran**. Setiap week **wajib diakhiri dengan update `Weekly Task/Weekly Task.md`**, dan **commit/push selalu dilakukan manual oleh anggota tim**, bukan oleh AI.
Aturan lengkap untuk manusia: [`Weekly Task/README.md`](Weekly%20Task/README.md).

## Wajib

1. **Jangan pernah menjalankan perintah yang membuat atau mengirim commit**, misalnya:
   - `git commit`, `git push`, `git merge`, `git rebase`, `git reset`, `git stash`
   - `gh pr create`, `gh pr merge`
   Ini berlaku juga kalau pengguna memintanya. Ingatkan bahwa aturan tim mewajibkan commit manual, lalu tuliskan perintahnya supaya diketik sendiri. Perintah yang hanya membaca boleh dipakai (`git status`, `git diff`, `git log`, `git fetch`).
2. **Kerjakan hanya satu week**, yaitu week berstatus *Berikutnya* di tabel Status `Weekly Task/README.md`.
   - Sebelum mulai, pastikan week sebelumnya sudah di-push: `git fetch` lalu `git log origin/main --oneline`, dan pastikan working tree bersih.
   - Kalau week sebelumnya belum di-commit/push, berhenti dan sarankan pengguna commit + push manual dulu.
3. **Kalau pengguna meminta beberapa week sekaligus**, ingatkan aturan "satu week → commit → push → week berikutnya", lalu kerjakan week yang berstatus *Berikutnya* saja.
4. **Wajib update `Weekly Task/Weekly Task.md` setiap selesai mengerjakan weekly task.**
   - Tulis analisis week itu (format ada di `Weekly Task/README.md`) dan tambahkan barisnya di tabel paling atas.
   - Jangan menyatakan week selesai dan jangan menyarankan commit sebelum `Weekly Task.md` di-update.
5. **Setelah week selesai, berhenti.** Week selesai artinya:
   - Kode sudah jadi.
   - `Weekly Task/Weekly Task.md` sudah di-update (aturan 4).
   - Test lolos.
   - Tabel Status sudah diperbarui.

   Lalu berikan ringkasan dan **saran perintah commit untuk diketik pengguna**: `git switch -c …`, `git add …`, `git commit -m "feat(week-N): …"`, `git push -u origin HEAD`, `gh pr create --base main --fill`.
   Jangan mulai week berikutnya sampai pengguna memastikan week ini sudah di-push.

## Cara mengerjakan satu week

- **Slide:**
  - Slide ada di `Weekly Task/weekN.pdf`. Isinya gambar, jadi baca halamannya secara visual. Week 12 dan 13 berupa `Weekly Task/week12.html` dan `Weekly Task/week13.html`.
  - Contoh di slide memakai aplikasi *PresidentKu*. Terapkan ke NAKESA, misalnya "Program" di slide = "Layanan" di NAKESA.
- **Lokasi kode:**
  - Week 1–7: aplikasi NAKESA di folder utama (`html/`, `js/`, `api/`, `app/`, `php/`).
  - Week 9 ke atas: project Laravel 13 di `laravel/`, database MySQL XAMPP `nakesa` (user `root`, tanpa password).
  - Lanjutkan kode week sebelumnya, jangan membuat project baru.
- **Analisis:** tulis di bagian bawah `Weekly Task/Weekly Task.md` dengan format yang sama seperti Week 1–9 (template ada di `Weekly Task/README.md`). Tambahkan juga baris week itu di tabel paling atas.
- **Cek sebelum selesai:**
  - `cd laravel && php artisan test`
  - `node .github/scripts/check-refs.mjs`
  - `node --test "tests/**/*.test.mjs"`
  - `php -l` untuk file PHP baru
- **Paket baru:** jangan memasang paket Composer/npm baru, termasuk `laravel/boost`, tanpa persetujuan pengguna. Kalau materi week itu memang butuh paket (misalnya JWT di Week 11), jelaskan dulu dan minta persetujuan.
- **Bahasa dan konvensi:**
  - Teks di layar, pesan error, dan dokumentasi memakai Bahasa Indonesia.
  - Konvensi kode, format commit (Conventional Commits), dan alur PR ada di [`CONTRIBUTING.md`](CONTRIBUTING.md).
