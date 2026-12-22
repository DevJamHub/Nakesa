# Weekly Task — NAKESA

Catatan dan analisis tugas mingguan mata kuliah **Pemrograman Web**, diterapkan ke aplikasi NAKESA (manajemen praktik mandiri tenaga kesehatan).
Di slide, contoh latihannya memakai aplikasi *PresidentKu*; di sini setiap task diterapkan ke NAKESA.

| Week | Materi | Dikerjakan | Diterapkan di NAKESA |
|---|---|---|---|
| [1](#week-1--kickoff-define-your-product) | Kickoff: Define Your Product | Sigit & Bayhaqy | Product Canvas, repository GitHub, halaman pertama |
| [2](#week-2--html--css-sprint-01) | HTML & CSS | Bayhaqy | 18 halaman HTML semantic + responsive |
| [3](#week-3--javascript-dom--tailwind-sprint-02) | JavaScript, DOM & Tailwind | Bayhaqy | Interaksi halaman Keuangan, Tailwind, JavaScript Beranda |
| [4](#week-4--rest-api--fetch-api-sprint-03) | REST API & Fetch API | Bayhaqy | Libur nasional di Beranda + semua data lewat `fetch` |
| [5](#week-5--php-prosedural-sprint-04) | PHP Prosedural (server-side) | Sigit (Profil Praktik), Bayhaqy (Fitur & Profesi) | Halaman Profil Praktik dan Fitur & Profesi dibuat PHP |
| [6](#week-6--php-oop-sprint-05) | PHP OOP | Sigit | Class Model aplikasi + object profil praktik |
| [7](#week-7--mvc-sprint-06) | MVC | Sigit | Model / View / Controller untuk aplikasi dan profil praktik |
| 8 | — | — | Tidak ada materi/tugas (di slide Week 9, urutan materinya Week 7 → Week 9) |
| [9](#week-9--laravel--crud--database-sprint-07) | Laravel + CRUD + Database | Sigit | CRUD Layanan & Harga dengan Laravel + MySQL |
| [10](#week-10--controller-routing--validation-sprint-08) | Controller, Routing & Validation | Bayhaqy | CRUD Layanan lewat Controller, validasi `LayananRequest`, REST API `/api/layanan` |
| [11](#week-11--jwt-authentication-sprint-09) | JWT Authentication | Bayhaqy | Login `POST /api/login` → JWT, `/api/layanan` dilindungi JWT middleware, diuji di Postman |
| [12](#week-12--file-storage--file-upload-sprint-10) | File Storage & File Upload | Bayhaqy | Gambar layanan: kolom `gambar`, upload + validasi (gambar, maks. 2 MB), file di `storage/app/public/layanan`, tampil di daftar Layanan |
| [13](#week-13--cors--api-integration-sprint-11) | CORS & API Integration | Sigit | `config/cors.php` untuk origin `localhost:3000`; halaman frontend `html/layanan-api.html`: login JWT + CRUD Layanan lewat `/api/layanan` |
| [14](#week-14--seo--frontend-optimization-sprint-12) | SEO & Frontend Optimization | Bayhaqy | Halaman publik `/layanan/` dari `GET /api/layanan-publik`: title/meta, heading & semantic HTML, URL deskriptif, gambar (alt, ukuran, lazy), `robots.txt`, `sitemap.xml`, canonical, uji Lighthouse |

Kolom **Dikerjakan** diambil dari GitHub: assignee issue di milestone Week 1–7 (bagian Fitur & Profesi di Week 5 dari PR #74), dan pembuat pull request Week 9–14 (#90–#95).

### Menjalankan aplikasi NAKESA (untuk demo Week 1–7)

```bash
php -S localhost:8000 router.php    # dari folder utama NAKESA
```

Buka **http://localhost:8000/**. Akun demo: **siti@nakesa.test**, kata sandi **nakesa123** (akun lain ada di README). Untuk kembali ke data awal, hapus folder `data/`.
Week 9 ke atas memakai project Laravel terpisah di folder `laravel/`; cara menjalankannya ada di [bagian Week 9](#cara-menjalankan).

---

## Week 1 — Kickoff: Define Your Product

**Slide:** [`week1.pdf`](week1.pdf) · **Issue:** #29 (Product Canvas), #47–#49

### Menjelaskan prosesnya

Minggu pertama belum coding. Sebelum membuat aplikasi, kita menentukan dulu **produk apa yang dibuat**: siapa penggunanya, masalah apa yang diselesaikan, dan fitur apa yang wajib ada. Hasilnya dituangkan ke Product Canvas, lalu dibuat repository GitHub sebagai tempat semua kode tim.

### Task 1 — Definisikan produk (Product Canvas)

| Pertanyaan | Jawaban NAKESA |
|---|---|
| Siapa pengguna kita? | Tenaga kesehatan yang punya praktik mandiri (bidan, dokter, dokter gigi, perawat, fisioterapis, psikolog, ahli gizi), serta pasien yang booking lewat link |
| Masalah apa yang dihadapi? | Jadwal pasien, catatan pasien, stok obat, dan uang praktik masih dicatat di buku atau chat WhatsApp, jadi mudah tercecer |
| Solusi apa yang ditawarkan? | Satu aplikasi web: pasien booking sendiri, nakes mengonfirmasi, mencatat pasien, resep, stok, dan keuangan |
| Produk web apa yang dibuat? | NAKESA: aplikasi web mobile-first, ditambah halaman publik untuk booking dan profil praktik |
| Fitur utama yang wajib ada? | Daftar/masuk · Beranda · Booking · Pasien · Resep · Obat & stok · Keuangan · Jadwal & status buka · Layanan & harga · Link booking + QR |

### Task 2 — Buat repository GitHub

Repository `DevJamHub/Nakesa` dibuat di GitHub dan dipakai berdua (Sigit dan Bayhaqy). Pekerjaan dicatat sebagai issue, dikerjakan di branch, lalu masuk `main` lewat pull request.

### Task 3 — Commit halaman pertama

Commit awal (sampai tag `week-1`) berisi halaman pembuka `index.html` dengan `style.css`, dan `README.md` (penjelasan proyek). Sekarang `index.html` mengarahkan ke Beranda `html/index.html`. Kode saat Week 1 selesai bisa dibuka lewat tag `week-1`.

### Cara mendemokan

1. Tunjukkan Product Canvas di atas (atau issue #29 di GitHub) dan jelaskan 5 jawabannya.
2. Buka repository di GitHub: daftar commit, issue, dan pull request.
3. Tunjukkan riwayat awal: `git log --reverse --oneline` (commit pertama), atau buka **Tags → `week-1`** di GitHub.
4. Buka **http://localhost:8000/**: halaman pembuka NAKESA.

---

## Week 2 — HTML & CSS (Sprint 01)

**Slide:** [`week2.pdf`](week2.pdf) · **Issue:** #30, #50–#52

### Menjelaskan prosesnya

*From Idea to Web Interface.* Ide dari Week 1 diubah menjadi tampilan web. **HTML** menyusun struktur dan makna konten, **CSS** mengatur tampilan, tata letak, dan responsive. Hasilnya **18 halaman** di folder [`html/`](../html/): Beranda publik, Masuk, Daftar, Onboarding, Dashboard, Booking, Pasien, Resep, Obat, Keuangan, Praktik, Layanan & Harga, halaman booking pasien, dan lainnya.

### Task 1 — Struktur HTML semantic

Setiap halaman memakai tag yang sesuai maknanya, contohnya [`html/dashboard.html`](../html/dashboard.html):

```html
<header class="app-header"> nama praktik, status Buka/Tutup, tombol tema </header>
<nav class="app-nav" aria-label="Menu utama"> Beranda, Booking, Pasien, Resep, Obat, Keuangan … </nav>
<main id="app-main">
  <section> salam + status praktik </section>
  <section> ringkasan hari ini </section>
  <section> pasien hari ini </section>
</main>
```

Setiap input form punya `<label>`, sehingga jelas isiannya dan bisa dibaca pembaca layar.

### Task 2 — Style & responsive

- Awalnya gaya ditulis di `css/app.css` dan `css/auth.css`. Di Week 3 keduanya diganti Tailwind CSS, dengan konfigurasi bersama di [`js/tailwind-setup.js`](../js/tailwind-setup.js).
- **Mobile-first**: di HP (±400px) menu samping menjadi laci (☰) dan kartu tersusun 2×2. Di laptop (1280px) menu tetap di samping.
- Ada tema terang dan gelap ([`js/theme.js`](../js/theme.js)).

### Task 3 — Merapikan tampilan desktop dan mobile

- Tidak ada **horizontal overflow** (halaman melebar ke samping). Diukur di Chrome untuk 11 halaman pada lebar 360, 400, dan 1280px, hasilnya 0.
- Bug yang diperbaiki: link booking di halaman Praktik dan kartu di Layanan & Harga membuat halaman melebar di HP. Penyebabnya kolom grid yang ikut melebar sepanjang teks; diperbaiki dengan `grid-cols-[minmax(0,1fr)]`.

### Cara mendemokan

1. Masuk dengan akun demo, buka **Beranda**.
2. DevTools → **Elements**: tunjukkan `<header>`, `<nav>`, `<main>`, dan `<section>`.
3. DevTools → **Toggle device toolbar**: ubah lebar ke 400px (menu menjadi ☰, kartu 2×2), lalu ke 1280px (menu di samping). Tunjukkan tidak ada scroll ke samping.
4. Tekan tombol 🌙 untuk menunjukkan tema gelap.

---

## Week 3 — JavaScript, DOM & Tailwind (Sprint 02)

**Slide:** [`week3.pdf`](week3.pdf) · **Issue:** #31, #53–#58

### Menjelaskan prosesnya

*From Static to Interactive.* Halaman yang tadinya diam dibuat bisa merespons pengguna:

```
USER melakukan aksi → EVENT (click, input, scroll) → JAVASCRIPT → tampilan (DOM) berubah
```

Task 01–03 dikerjakan di halaman **Keuangan** ([`js/pages/finance.js`](../js/pages/finance.js)), karena halaman ini paling sering dipakai untuk mencari dan membaca angka. Task 04–06 tentang Tailwind CSS dan JavaScript di halaman Beranda publik.

### Task 1 — Select & Change

Memilih elemen dengan `querySelector`, lalu mengubah isinya:

```js
const title = document.querySelector('h1');               // selector tag
title.textContent = `Keuangan ${practice.name}`;
const subtitle = document.querySelector('#subjudul');     // selector id
const incomeButton = document.querySelector('.btn-success'); // selector class
incomeButton.textContent = '+ Catat Uang Masuk';
```

### Task 2 — Handle User Event

Kotak cari catatan keuangan: `search.addEventListener('input', render)`. Setiap kali mengetik, daftar langsung tersaring (misalnya ketik "KB" → hanya catatan KB yang tampil).

### Task 3 — Satu interaksi lengkap: rincian per kategori

Tombol **"📊 Lihat Rincian per Kategori"**: klik → JavaScript menjumlahkan uang masuk/keluar per kategori → tampil sebagai bar. Teks tombol berubah menjadi "📊 Tutup Rincian".

### Task 4 — CSS manual ke Tailwind: halaman Keuangan

Gaya yang ditulis manual (`style="..."` dan class seperti `.month-picker`, `.breakdown-*`) diganti class Tailwind, misalnya `display:flex; gap:10px` → `flex gap-2.5`. Setelah itu semua halaman aplikasi ikut memakai Tailwind, dan `css/app.css` serta `css/auth.css` dihapus.

### Task 5 — CSS manual ke Tailwind: halaman Beranda

Beranda publik (`html/index.html`) diubah dari `css/style.css` (±900 baris) ke Tailwind, dengan pendekatan mobile-first (`md:`, `lg:`).
**Catatan:** di versi akhir Week 3 (tag `week-3`), Beranda publik didesain ulang dan memakai CSS sendiri [`css/index.css`](../css/index.css). Versi Tailwind-nya ada di commit `f4dbb4c`. Semua halaman **aplikasi** (setelah login) tetap memakai Tailwind.

### Task 6 — JavaScript di halaman Beranda

File baru [`js/pages/index.js`](../js/pages/index.js):
- **Select & change:** tahun di footer (`#tahun`) terisi otomatis, ikon menu HP berubah ☰ ↔ ✕.
- **Handle event:** `click` (menu HP tertutup setelah memilih bagian, atau saat menyentuh di luar menu) dan `scroll` (link menu atas yang sesuai bagian yang sedang dilihat berubah warna).

### Cara mendemokan

1. Buka **Keuangan**. Tunjukkan judul dan tombol yang diisi JavaScript (Task 1).
2. Ketik "KB" di kotak cari → daftar tersaring (Task 2).
3. Tekan **Lihat Rincian per Kategori** → bar per kategori muncul (Task 3).
4. Buka `html/finance.html?tailwind` → semua elemen yang memakai Tailwind diberi garis putus-putus. Arahkan kursor untuk melihat class-nya (Task 4).
5. Buka Beranda publik di lebar HP: tekan ☰ (berubah ✕), pilih "Fitur" (menu tertutup sendiri). Di laptop, gulir halaman → link menu atas ikut berganti. Tunjukkan tahun di footer (Task 6).
6. Tunjukkan kodenya di `js/pages/finance.js` dan `js/pages/index.js`.

---

## Week 4 — REST API & Fetch API (Sprint 03)

**Slide:** [`week4.pdf`](week4.pdf) · **Issue:** #32, #59–#61

### Menjelaskan prosesnya

*From Interactive to Data-Driven.* Halaman tidak lagi memakai data yang ditulis langsung di HTML, tetapi **meminta data ke API**:

```
JavaScript fetch(url) → REQUEST ke server → RESPONSE berupa JSON → response.json() → ditampilkan ke DOM
```

Awalnya dipakai API publik **Hari Libur Nasional** (`cdn.jsdelivr.net/gh/guangrei/APIHariLibur_V2`). Sekarang **semua** data NAKESA juga lewat REST API buatan sendiri (`api/*.php`) memakai `fetch`.

### Task 1 — Connect to API

- [`js/holidays.js`](../js/holidays.js): `fetchHolidays()` → `fetch` → cek `response.ok` → `response.json()` → data diolah.
- [`js/api.js`](../js/api.js): satu fungsi `api()` untuk semua request ke server NAKESA, dengan method HTTP sesuai aksinya: `GET` (ambil booking hari ini), `POST` (tambah pasien), `PATCH` (konfirmasi booking), `PUT` (ganti jadwal), `DELETE` (hapus catatan keuangan).

### Task 2 — Display API data

Kartu **"Libur nasional terdekat"** di Beranda ([`js/pages/dashboard.js`](../js/pages/dashboard.js)): JSON dari API diubah menjadi daftar tanggal libur. Data Beranda lainnya (booking hari ini, keuangan 7 hari, obat yang perlu dicek) diambil dengan beberapa `fetch` sekaligus (`Promise.all`).

### Task 3 — Handle API state

Kartu libur nasional punya tiga keadaan: **Memuat…** → **Data berhasil dimuat · jam** → atau **Gagal dimuat** dengan tombol **↻ Coba Lagi**. Request ke server NAKESA yang gagal menampilkan pesan dari server (misalnya "Sesi Anda sudah berakhir") atau "Koneksi internet bermasalah".

### Cara mendemokan

1. Masuk, lalu buka **Beranda**. Tunjukkan kartu libur nasional.
2. DevTools → **Network** → muat ulang: tunjukkan request ke API hari libur dan ke `api/*.php`, dengan isi Response berupa JSON.
3. Klik kanan request `calendar.json` → **Block request URL** → tekan **↻ Coba Lagi** → muncul "Gagal dimuat". Hapus blokirnya, lalu tekan Coba Lagi lagi → data muncul (Task 3).
4. Tunjukkan kode `fetchHolidays()` di `js/holidays.js` dan fungsi `api()` di `js/api.js`.

---

## Week 5 — PHP Prosedural (Sprint 04)

**Slide:** [`week5.pdf`](week5.pdf) · **Issue:** #41 (Sigit), #42 (Bayhaqy), #62–#64

### Menjelaskan prosesnya

*From Client-Side to Server-Side.* Sebelumnya HTML dibuat di browser oleh JavaScript. Di Week 5, **HTML dibuat oleh PHP di server**:

```
Browser REQUEST → web server → PHP memproses (INPUT → PROCESS → OUTPUT) → RESPONSE berupa HTML jadi
```

Dibuat dua halaman PHP, masing-masing dengan Task 01–03 lengkap:
- **Profil Praktik** [`php/praktik.php`](../php/praktik.php) (Sigit), untuk pasien
- **Fitur & Profesi** [`php/fitur.php`](../php/fitur.php) (Bayhaqy), untuk calon pengguna

Pola INPUT → PROCESS → OUTPUT juga dipakai di setiap endpoint `api/*.php`.

### Task 1 — Create PHP Page

Variabel PHP ditampilkan ke HTML, misalnya nama praktik, nama nakes beserta gelarnya, dan profesi. Data dasarnya (profesi, nama hari dan bulan, contoh praktik) ada di [`php/data.php`](../php/data.php).

### Task 2 — Process Data with PHP

- **Array:** daftar profesi beserta layanannya, jadwal praktik per hari.
- **Conditional:** praktik sedang buka atau tutup, hari ini ada jadwal atau tidak, booking online aktif atau tidak.
- **Loop:** menampilkan jadwal Senin–Minggu dan daftar layanan.

### Task 3 — Build Dynamic Server-Side Content

Isi halaman berubah sesuai data. `php/praktik.php?p=praktik-bidan-sehati` menampilkan profil Praktik Bidan Sehati: status buka/tutup, jadwal seminggu dengan tanda "Hari ini", layanan, serta tombol booking dan WhatsApp. Kode link lain menampilkan praktik lain. Tanpa `?p=`, yang tampil profil contoh.
Di halaman Fitur & Profesi: tabel fitur bernomor dengan badge status, kartu fitur unggulan, dan kartu profesi.

### Cara mendemokan

1. Buka `http://localhost:8000/php/praktik.php` (profil contoh), lalu `?p=praktik-bidan-sehati` (data asli Bidan Siti).
2. Klik kanan → **View Page Source**: HTML sudah jadi dari server, tidak dibuat JavaScript.
3. Tunjukkan bagian kode array, `if`, dan `foreach` (sejak Week 7 ada di `php/Controller/` dan `php/View/`).
4. Buka `http://localhost:8000/php/fitur.php` (bagian Bayhaqy).

---

## Week 6 — PHP OOP (Sprint 05)

**Slide:** [`week6.pdf`](week6.pdf) · **Issue:** #76, #77–#79

### Menjelaskan prosesnya

Kode PHP prosedural disusun ulang menjadi **class dan object**. Class adalah cetakan, object adalah hasilnya. Data disimpan di **property** (dibuat `private`, jadi tidak bisa diubah sembarangan dari luar), dan diolah lewat **method**. Logika server NAKESA dibagi ke **10 class** di [`app/Model/`](../app/Model/), dan halaman profil praktik memakai object `Practice`, `Profession`, dan `Schedule` di [`php/Model/`](../php/Model/).

### Task 1 — Create a Class

| Class | Tugasnya |
|---|---|
| `Auth`, `User`, `UserRepository` | Masuk, keluar, siapa yang sedang login, data akun |
| `Account` | Data milik akun yang login (setiap akun hanya membuka foldernya sendiri) |
| `Table`, `JsonStore` | Satu tabel = satu file JSON: `all()`, `find()`, `insert()`, `update()`, `delete()` |
| `Inventory` | Stok obat per batch |
| `PrescriptionBook`, `PublicPractice` | Resep; profil praktik dan booking untuk pasien |
| `Practice`, `Profession`, `Schedule` | Object untuk halaman profil praktik |

### Task 2 — Add Properties & Methods

Contoh `Practice`: property `private string $name`, `private bool $isOpen`, `private Profession $profession` (object di dalam object), dan method `getName()`, `isOpen()`, `getOpenLabel()`.
Contoh `Auth`: `signIn($email, $password)`, `currentUser()`, `logout()`. Contoh `Inventory`: `receive()` (stok masuk), `stockOut()`, `dispense()` (stok keluar dari batch yang paling cepat kedaluwarsa).

### Task 3 — Generate Dynamic Content with Object

| Halaman | Object & method | Hasil |
|---|---|---|
| Obat | `(new Inventory($account))->list()` | Stok, batch, status "Menipis" / "Akan kedaluwarsa", badge di menu |
| Resep | `$book->complete($id)` → `Inventory::dispense()` | Resep selesai, stok berkurang dari batch paling cepat kedaluwarsa |
| Booking pasien | `$public->find($slug)`, `$public->book(...)` | Profil + jadwal praktik; booking baru berstatus "Perlu konfirmasi" |
| Profil praktik | object `Practice` | Nama, status buka, jadwal, dan layanan diambil dari method object |

### Cara mendemokan

1. Buka [`php/Model/Practice.php`](../php/Model/Practice.php) dan [`app/Model/Inventory.php`](../app/Model/Inventory.php): tunjukkan `class`, property `private`, `__construct`, dan method.
2. **Obat**: tunjukkan status stok (Menipis, Habis, Akan kedaluwarsa), hasil dari `Inventory->list()`.
3. **Resep** → buka resep draf → **Selesaikan & kurangi stok** → buka Obat, stoknya berkurang dari batch yang paling cepat kedaluwarsa.
4. Buka link booking pasien di tab penyamaran, isi, lalu kirim → booking masuk berstatus "Perlu konfirmasi".

---

## Week 7 — MVC (Sprint 06)

**Slide:** [`week7.pdf`](week7.pdf) · **Issue:** #80, #81–#83

### Menjelaskan prosesnya

*From OOP to MVC.* Class dari Week 6 dikelompokkan menurut **tanggung jawabnya**. Tampilan dan fitur tidak berubah; yang berubah susunan kodenya:
- **Model**: mengelola data dan aturannya (tanpa HTML)
- **View**: menampilkan data ke pengguna (tidak membaca data sendiri)
- **Controller**: menerima request, menjalankan proses, memanggil Model, lalu mengirim hasilnya ke View

### Task 1 — Design the MVC Structure

| Komponen | Seluruh aplikasi NAKESA | Halaman profil praktik |
|---|---|---|
| **Model** | `app/Model/` (10 class) + data JSON di `data/` | `php/Model/`: `PracticeModel`, `Practice`, `Profession`, `Schedule` |
| **View** | `html/*.html` + `js/pages/*.js` (18 halaman) | `php/View/practice-page.php` |
| **Controller** | `api/*.php` (pintu masuk) → 9 class di `app/Controller/` | `php/praktik.php` → `php/Controller/PracticeController.php` |

### Task 2 — Build the Controller

- `PracticeController`: `index()` membaca `?p=` dari URL, `show()` meminta object `Practice` ke Model, `process()` menyusun data untuk View, dan `render()` mengirimnya ke `practice-page.php`. Kalau praktiknya tidak ada → 404; kalau data gagal dibaca → 503.
- Aplikasi: setiap `api/*.php` hanya membaca method HTTP dan `?view=`, lalu memanggil method Controller, misalnya `api/bookings.php?view=today` → `BookingController::today()`. Ada 9 controller: Auth, PracticeSettings, Booking, Patient, Transaction, Medicine, Stock, Prescription, dan PublicBooking.

### Task 3 — Connect Model, Controller & View

```
Profil praktik : USER buka praktik.php?p=… → CONTROLLER index() → show() → MODEL findBySlug() → object Practice
                 → CONTROLLER process() → VIEW practice-page.php → HTML
Aplikasi       : VIEW bookings.js fetch ?view=today → CONTROLLER api/bookings.php → BookingController::today()
                 → MODEL Table bookings → JSON → VIEW menggambar bookings.html
```

### Cara mendemokan

1. Buka folder `php/` dan `app/` di VS Code: tunjukkan `Model/`, `View/`, dan `Controller/` (Task 1).
2. Buka `/php/praktik.php?p=praktik-bidan-sehati`, lalu `?p=tidak-ada` → muncul "Profil praktik tidak ditemukan" (404 dari Controller).
3. Telusuri satu request: DevTools → Network → `bookings.php?view=today` → buka `api/bookings.php` → `BookingController::today()` → Model `Table` → JSON (Task 3).
4. Tekan **✓ Konfirmasi** pada booking hari ini: satu `PATCH` ke `bookings.php`, dan angka di menu ikut turun.
5. Jawab 5 pertanyaan demo di slide: fungsi Controller, data yang dikelola Model, apa yang ditampilkan View, cara Controller berkomunikasi dengan Model (lewat object), dan cara data sampai ke View.

---

## Week 9 — Laravel + CRUD + Database (Sprint 07)

**Materi:** pengenalan framework, Laravel sebagai framework PHP, struktur project Laravel, konfigurasi database, migration, model, Eloquent ORM, dan CRUD dasar.
**Slide:** [`week9.pdf`](week9.pdf). Di slide contohnya "Program PresidentKu"; di NAKESA padanannya adalah **Layanan Praktik**.

| Contoh di slide (PresidentKu) | Di NAKESA |
|---|---|
| Tabel `programs` | Tabel `layanan` |
| Model `Program` | Model `Layanan` |
| Kolom `nama`, `deskripsi` | Kolom `nama`, `deskripsi`, ditambah `harga` dan `durasi_menit` |
| Halaman Program Management | Halaman **Layanan & Harga** (`/layanan`) |

### Menjelaskan prosesnya

Di Week 5–7, halaman PHP NAKESA (Profil Praktik) dibuat dengan PHP manual. Data layanannya masih **hard-code** di `php/data.php` atau dibaca dari file JSON. MVC-nya juga kita susun sendiri (`php/Controller`, `php/Model`, `php/View`).

Di Week 9, pengelolaan data itu dipindahkan ke **Laravel + database MySQL (XAMPP)**. Laravel sudah menyediakan struktur MVC, sehingga kita tinggal mengisi bagian-bagiannya:

```
USER buka /layanan
  → ROUTE        routes/web.php            mencocokkan URL dengan method controller
  → CONTROLLER   LayananController@index   menjalankan alur
  → MODEL        Layanan                   mewakili tabel layanan
  → ELOQUENT     Layanan::orderBy('id')->get()   membuat query SQL otomatis
  → DATABASE     MySQL nakesa, tabel layanan     menyimpan data
  → DATA         Collection berisi object Layanan
  → VIEW         layanan/index.blade.php   mengubah data jadi HTML
  → USER melihat tabel layanan di browser
```

Project Laravel ada di folder **`laravel/`** (terpisah dari `app/`, `api/`, `html/`, `php/` milik NAKESA lama). Jadi halaman Week 1–7 tidak berubah dan tetap jalan.

| Perbandingan | PHP manual (Week 5–7) | Laravel (Week 9) |
|---|---|---|
| Struktur | MVC disusun sendiri | Struktur project Laravel (`app/`, `database/`, `resources/views/`, `routes/`) |
| Data | Hard-code di array PHP / file JSON | Tabel di database MySQL |
| Membuat tabel | — | Migration (kode PHP) |
| Mengambil data | `file_get_contents` + `json_decode` | Eloquent: `Layanan::all()`, `find()`, `create()` |
| Tampilan | `<?= e($x) ?>` di file PHP | Blade: `{{ $x }}`, `@foreach`, `@extends` |

### Task 1 — Create Database Structure

Membuat struktur tabel untuk menyimpan data layanan, **lewat kode migration** (bukan klik di phpMyAdmin).

- File: [`laravel/database/migrations/2026_12_02_000000_create_layanan_table.php`](../laravel/database/migrations/2026_12_02_000000_create_layanan_table.php)
- Isi tabel `layanan`: `id`, `nama`, `deskripsi`, `harga`, `durasi_menit`, `created_at`, `updated_at` (dua yang terakhir dari `timestamps()`).
- Dijalankan dengan `php artisan migrate`. Laravel membaca method `up()` lalu membuat tabelnya di database `nakesa`. `php artisan migrate:rollback` menjalankan `down()` untuk menghapus tabel itu lagi.
- Koneksi database diatur di `laravel/.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=nakesa`, user `root` tanpa password, sesuai bawaan XAMPP).

**Intinya:** migration adalah cara Laravel mendefinisikan dan mengelola struktur database lewat kode. Struktur tabel jadi tercatat di git, dan teman satu tim cukup menjalankan `php artisan migrate` untuk mendapat tabel yang sama persis.

### Task 2 — Build Model

Menghubungkan tabel `layanan` dengan Laravel memakai **Eloquent Model**.

- File: [`laravel/app/Models/Layanan.php`](../laravel/app/Models/Layanan.php)
- `class Layanan extends Model`: dengan mewarisi `Model`, class ini langsung bisa `all()`, `find()`, `create()`, `update()`, `delete()`.
- `protected $table = 'layanan'`: tanpa baris ini, Laravel menebak nama tabel dalam bahasa Inggris (`layanans`).
- `protected $fillable = ['nama', 'deskripsi', 'harga', 'durasi_menit']`: kolom yang boleh diisi lewat `create()`/`update()`. `id` dan timestamps tidak boleh diisi dari form.
- Method `hargaRupiah()` menampilkan `75000` sebagai `Rp 75.000` (materi OOP Week 6: object punya method sendiri).
- Uji Eloquent ada di route **`/uji-eloquent`** ([`laravel/routes/web.php`](../laravel/routes/web.php)). Route ini menampilkan hasil `Layanan::count()`, `Layanan::all()`, dan `Layanan::find(1)` sebagai JSON. `Layanan::create()` dipakai di seeder dan di form Tambah.

| | `Layanan::all()` | `Layanan::find(1)` |
|---|---|---|
| Query yang dibuat Eloquent | `SELECT * FROM layanan` | `SELECT * FROM layanan WHERE id = 1 LIMIT 1` |
| Hasil | **Banyak object** (Collection) | **Satu object** Layanan, atau `null` kalau id tidak ada |

Data awal (4 layanan Praktik Bidan Sehati, sama dengan akun demo `siti@nakesa.test`) diisi oleh [`laravel/database/seeders/LayananSeeder.php`](../laravel/database/seeders/LayananSeeder.php) memakai `Layanan::create()`.

### Task 3 — Build CRUD

Menggabungkan Laravel, migration, database, model, dan Eloquent menjadi satu fitur: **halaman Layanan & Harga**.

- Route: `Route::resource('layanan', LayananController::class)->except('show')` di `routes/web.php`. Satu baris ini membuat 6 route (cek dengan `php artisan route:list`).
- Controller: [`laravel/app/Http/Controllers/LayananController.php`](../laravel/app/Http/Controllers/LayananController.php)
- View (Blade): [`laravel/resources/views/layanan/index.blade.php`](../laravel/resources/views/layanan/index.blade.php) (daftar), [`layanan/form.blade.php`](../laravel/resources/views/layanan/form.blade.php) (form Tambah dan Edit dipakai bersama), [`layouts/app.blade.php`](../laravel/resources/views/layouts/app.blade.php) (kerangka halaman dengan warna dan font NAKESA)

| CRUD | Di halaman | Route | Method controller | Eloquent |
|---|---|---|---|---|
| **Create** | Tombol "+ Tambah Layanan" → isi form → Simpan | `GET /layanan/create`, `POST /layanan` | `create()`, `store()` | `Layanan::create($data)` |
| **Read** | Tabel daftar layanan | `GET /layanan` | `index()` | `Layanan::orderBy('id')->get()` |
| **Update** | Tombol "Edit" → ubah → Update | `GET /layanan/{id}/edit`, `PUT /layanan/{id}` | `edit()`, `update()` | `$layanan->update($data)` |
| **Delete** | Tombol "Hapus" → konfirmasi "Yakin ingin menghapus…?" | `DELETE /layanan/{id}` | `destroy()` | `$layanan->delete()` |

Hal-hal yang diperhatikan:

- **Tidak ada data hard-code di HTML.** Semua baris tabel berasal dari database lewat `@foreach ($layanan as $item)`.
- Laravel mencari baris berdasarkan `{layanan}` di URL secara otomatis (*route model binding*). Kalau id tidak ada, hasilnya halaman 404.
- Form memakai `@csrf` (wajib di Laravel untuk POST/PUT/DELETE). Form HTML tidak mendukung PUT/DELETE, jadi dipakai `@method('PUT')` dan `@method('DELETE')`.
- Ada validasi dasar: nama, deskripsi, harga, dan durasi wajib diisi, harga dan durasi harus angka, dengan pesan error dalam bahasa Indonesia. Validasi lengkap dibahas di Week 10.
- Setelah simpan, edit, atau hapus, halaman kembali ke daftar dengan pesan hijau ("Layanan … berhasil ditambahkan").

**Bukti otomatis:** [`laravel/tests/Feature/LayananCrudTest.php`](../laravel/tests/Feature/LayananCrudTest.php) berisi 9 test Week 9: Eloquent `all`/`find`/`create`, Create, Read, Update, Delete, validasi isian salah, dan id yang tidak ada → 404. Jalankan dengan `php artisan test`. Test memakai SQLite di memori, jadi data MySQL tidak tersentuh.

### Cara menjalankan

```bash
# 1. XAMPP: Start MySQL. Buat database "nakesa" (sekali saja), lewat phpMyAdmin atau:
mysql -u root -e "CREATE DATABASE nakesa"

# 2. Dari folder laravel/
cd laravel
composer install              # sekali saja, membuat folder vendor/
cp .env.example .env          # sekali saja
php artisan key:generate      # sekali saja
php artisan migrate --seed    # membuat tabel layanan + mengisi 4 layanan contoh
php artisan serve             # buka alamat yang muncul, biasanya http://127.0.0.1:8000
```

Untuk mengembalikan data ke awal sebelum demo: `php artisan migrate:fresh --seed`.

### Cara mendemokan

Buka dua tab: **halaman Laravel** (`/layanan`) dan **phpMyAdmin** (`http://localhost/phpmyadmin` → database `nakesa` → tabel `layanan`). Setiap selesai satu aksi CRUD, refresh tab phpMyAdmin untuk menunjukkan bahwa datanya benar-benar berubah di database.

1. **Database:** tunjukkan tabel `layanan` di phpMyAdmin: kolom `id`, `nama`, `deskripsi`, `harga`, `durasi_menit`, `created_at`, `updated_at`, berisi 4 baris dari seeder. Bisa juga lewat terminal: `php artisan migrate:status` dan `php artisan db:table layanan`.
2. **Create:** tekan "+ Tambah Layanan", isi misalnya *Nifas · Perawatan ibu setelah melahirkan · 75000 · 30*, lalu Simpan. Di phpMyAdmin muncul baris ke-5.
3. **Read:** tunjukkan tabel di `/layanan`. Jelaskan bahwa datanya dari database, bukan ditulis di HTML: buka `index.blade.php` dan tunjukkan `@foreach`.
4. **Update:** tekan "Edit" pada *Periksa Kehamilan*, ubah harga jadi 80000, lalu Update. Di phpMyAdmin harganya berubah dan `updated_at` ikut berganti.
5. **Delete:** tekan "Hapus" pada *Nifas* → muncul "Yakin ingin menghapus…?" → OK. Barisnya hilang dari phpMyAdmin.
6. **Validasi (bonus):** kosongkan nama, lalu Simpan. Browser langsung menolak karena isiannya diberi atribut `required`, jadi data tidak terkirim. Di server juga ada `$request->validate()` dengan pesan bahasa Indonesia ("Nama layanan wajib diisi."). Buktinya test `test_create_menolak_isian_kosong_atau_salah`. Menampilkan pesan validasi server di form adalah materi Week 10.
7. **Kode:** tunjukkan tiga file inti:
   - Migration `create_layanan_table.php`: `Schema::create('layanan', …)`
   - Model `Layanan.php`: `extends Model`, `$table`, `$fillable`
   - Eloquent: buka `/uji-eloquent` untuk melihat beda `all()` (array banyak object) dan `find(1)` (satu object). Bisa juga lewat `php artisan tinker`:
     ```php
     App\Models\Layanan::all();
     App\Models\Layanan::find(1);
     App\Models\Layanan::create(['nama' => 'Konsultasi', 'deskripsi' => 'Konsultasi kesehatan ibu dan anak.', 'harga' => 40000, 'durasi_menit' => 15]);
     ```
8. **Route:** `php artisan route:list` menunjukkan 6 route dari `Route::resource`.
9. **Test:** `php artisan test` → semua hijau.

### Review: What Did You Learn? (jawaban slide 15)

1. **Apa fungsi Migration?** Membuat dan mengubah struktur tabel database lewat kode PHP. Strukturnya tercatat di git, bisa dijalankan ulang di laptop lain (`php artisan migrate`), dan bisa dibatalkan (`migrate:rollback`).
2. **Apa fungsi Model?** Mewakili satu tabel sebagai class. Satu object `Layanan` = satu baris di tabel `layanan`. Model juga mengatur kolom yang boleh diisi (`$fillable`).
3. **Apa fungsi Eloquent?** ORM Laravel yang menerjemahkan method PHP (`all()`, `find()`, `create()`, `update()`, `delete()`) menjadi query SQL, lalu mengembalikan hasilnya sebagai object. Kita tidak perlu menulis SQL sendiri.
4. **Apa perbedaan `Layanan::all()` dan `Layanan::find(1)`?** `all()` mengambil semua baris dan hasilnya banyak object (Collection). `find(1)` mengambil satu baris dengan id 1 dan hasilnya satu object, atau `null` kalau tidak ada.
5. **Apa yang dimaksud CRUD?** Create (tambah), Read (tampilkan), Update (ubah), Delete (hapus): empat operasi dasar untuk mengelola data. Di NAKESA: tambah, lihat, edit, dan hapus layanan.

**Apa yang berubah ketika NAKESA mulai menggunakan database?** Data layanan tidak lagi hard-code di `php/data.php` atau file JSON. Data tersimpan di tabel MySQL, dibaca Laravel lewat Eloquent, lalu ditampilkan oleh Blade. Pemilik praktik bisa menambah, mengubah, dan menghapus layanan dari halaman web tanpa menyentuh kode.

### Checklist Sprint 07

- [x] Laravel project berjalan (`laravel/`, Laravel 13)
- [x] Database terkoneksi (MySQL XAMPP, database `nakesa`)
- [x] Migration dibuat, tabel `layanan` tersedia dengan struktur yang benar
- [x] Model `Layanan` dibuat, `$fillable` dibuat, Eloquent digunakan
- [x] CREATE, READ, UPDATE, DELETE
- [x] Data berasal dari database dan tampil di NAKESA, tanpa hard-code
- [x] Tidak merusak halaman sebelumnya (Laravel di folder sendiri, file Week 1–7 tidak diubah)
- [ ] Commit & push

### Catatan / batasan

- Data layanan di Laravel **belum tersambung** ke aplikasi NAKESA utama (menu "Layanan & Harga" di `html/` masih memakai API PHP + file JSON), dan belum ada login. Halaman `/layanan` saat ini bisa diubah siapa saja yang membukanya. Login/autentikasi masuk materi Week 11 (JWT).
- Satu tabel `layanan` untuk satu praktik. Kalau nanti multi-praktik, tabel ini perlu kolom `practice_id` dan relasi ke tabel praktik.

---

## Week 10 — Controller, Routing & Validation (Sprint 08)

**Materi:** alur aplikasi dengan Controller, Routing, HTTP method, Controller + Eloquent, Request & Input, Validation (rules, pesan error, Validation + CRUD), RESTful API, API Response (JSON), dan HTTP status code (200, 201, 400, 404, 422, 500).
**Slide:** [`week10.pdf`](week10.pdf). Di slide contohnya `ProgramController` dan `/api/programs`; di NAKESA padanannya adalah **`LayananController`** dan **`/api/layanan`**.

| Contoh di slide (PresidentKu) | Di NAKESA |
|---|---|
| `ProgramController` | `LayananController` (halaman web) dan `Api\LayananController` (REST API) |
| `$request->validate([...])` di controller | Class **`LayananRequest`** (Form Request), dipakai web dan API |
| `routes/api.php` → `Route::apiResource('programs', ...)` | `routes/api.php` → `Route::apiResource('layanan', ...)->names('api.layanan')` |
| `GET/POST/PUT/DELETE /api/programs` | `GET/POST/PUT/PATCH/DELETE /api/layanan` |

### Menjelaskan prosesnya

Di Week 9, CRUD Layanan sudah jalan: Migration → Model → Eloquent → CRUD. Week 10 merapikan **alur request**-nya (*From CRUD to Application Flow*), sehingga setiap request melewati jalur yang jelas:

```
USER / CLIENT mengirim request (browser, Postman)
  → ROUTE        routes/web.php atau routes/api.php       mencocokkan URL + HTTP method dengan method controller
  → REQUEST      LayananRequest                           memeriksa input (store/update)
       ├─ tidak valid → web: kembali ke form + pesan error   API: JSON 422   (database tidak tersentuh)
       └─ valid ↓
  → CONTROLLER   LayananController / Api\LayananController  mengatur alur
  → MODEL        Layanan (Eloquent)                       create(), update(), delete(), get()
  → DATABASE     MySQL nakesa, tabel layanan
  → RESPONSE     web: VIEW Blade (HTML)                   API: JSON + status code
```

Tiga hal yang berubah dibanding Week 9:

1. **Route tidak berisi logika.** Di Week 9 masih ada satu route berisi kode langsung (`/uji-eloquent`). Sekarang semua route hanya menunjuk ke method controller.
2. **Validasi pindah ke class Request.** Di Week 9 validasinya `$request->validate()` di dalam controller, dan pesan max length-nya tidak terbaca (ditulis `'max.string'`). Sekarang aturan dan pesannya dikumpulkan di `LayananRequest`, dipakai bersama oleh halaman web dan API, dan semua pesannya berbahasa Indonesia.
3. **Ada REST API.** Data Layanan yang sama bisa diakses aplikasi lain (Postman, web, mobile) dalam format JSON lewat `/api/layanan`.

| Perbandingan | Week 9 | Week 10 |
|---|---|---|
| Logika di route | `/uji-eloquent` berisi kode langsung | Semua route → controller |
| Validasi | `$request->validate()` di controller | `LayananRequest` (Form Request), dipakai web + API |
| Pesan max length | Tidak terbaca (format `'max.string'`), muncul pesan bawaan bahasa Inggris | Terbaca (format array per tipe), bahasa Indonesia |
| Validasi di browser | Atribut `required`/`maxlength` → browser menolak duluan, pesan server tidak pernah terlihat | Form `novalidate` → server yang memvalidasi, pesan tampil di bawah tiap kolom |
| Response | HTML (Blade) | HTML untuk web + **JSON** untuk `/api/layanan` |

### Task 1 — Move CRUD into Controller

Memastikan seluruh proses CRUD ada di controller dan route hanya menunjuk ke controller.

- Controller: [`laravel/app/Http/Controllers/LayananController.php`](../laravel/app/Http/Controllers/LayananController.php)
- Route: [`laravel/routes/web.php`](../laravel/routes/web.php)

| Method | Fungsi | Route | HTTP method |
|---|---|---|---|
| `index()` | READ: daftar layanan | `/layanan` | GET |
| `create()` | FORM tambah | `/layanan/create` | GET |
| `store()` | CREATE: simpan layanan baru | `/layanan` | POST |
| `edit()` | FORM edit | `/layanan/{layanan}/edit` | GET |
| `update()` | UPDATE: simpan perubahan | `/layanan/{layanan}` | PUT |
| `destroy()` | DELETE: hapus layanan | `/layanan/{layanan}` | DELETE |
| `ujiEloquent()` | Uji Eloquent Week 9 (`all()` vs `find(1)`) | `/uji-eloquent` | GET |

- Kode `/uji-eloquent` yang di Week 9 ada langsung di `routes/web.php` dipindahkan ke `LayananController::ujiEloquent()`. Sekarang isi `routes/web.php` hanya `Route::redirect`, `Route::resource`, dan satu `Route::get` yang menunjuk ke controller.
- Controller **menerima request**: `store()` dan `update()` menerima `LayananRequest $request`, lalu mengambil data yang sudah lolos validasi dengan `$request->validated()`.

**Intinya:** URL tidak langsung menuju View. URL masuk ke Route, Route meneruskan ke Controller, dan Controller yang mengatur alurnya: memanggil Model, lalu memilih View atau JSON sebagai jawaban.

### Task 2 — Add Request & Validation

Validasi untuk Create dan Update, dengan pesan error berbahasa Indonesia yang tampil di form, dan data tidak valid tidak masuk database.

- Request: [`laravel/app/Http/Requests/LayananRequest.php`](../laravel/app/Http/Requests/LayananRequest.php) (dibuat dengan pola `php artisan make:request`)
- Form: [`laravel/resources/views/layanan/form.blade.php`](../laravel/resources/views/layanan/form.blade.php)

| Kolom | Aturan | Contoh pesan error |
|---|---|---|
| `nama` | `required`, `string`, `max:100` | "Nama layanan wajib diisi." · "Nama layanan maksimal 100 karakter." |
| `deskripsi` | `required`, `string`, `max:1000` | "Deskripsi wajib diisi." · "Deskripsi maksimal 1000 karakter." |
| `harga` | `required`, `integer`, `min:0`, `max:100000000` | "Harga harus berupa angka bulat." |
| `durasi_menit` | `required`, `integer`, `min:5`, `max:480` | "Durasi minimal 5." · "Durasi maksimal 480." |

Cara kerjanya:

1. Controller tidak lagi memanggil `$request->validate()`. Karena parameternya bertipe `LayananRequest`, Laravel menjalankan `rules()` **sebelum** method `store()`/`update()` dipanggil.
2. **Valid:** `store()`/`update()` jalan, `$request->validated()` berisi hanya kolom yang sudah diperiksa, lalu disimpan lewat Eloquent.
3. **Tidak valid:** controller tidak dijalankan sama sekali, jadi database tidak tersentuh. Laravel kembali ke form dengan `$errors` (pesan per kolom) dan `old()` (isian terakhir, supaya pengguna tidak mengetik ulang).
4. Pesan custom ditulis di `messages()`, dan nama kolom di pesan (`:attribute`) diatur di `attributes()`. Untuk `min`/`max`, pesannya ditulis sebagai **array per tipe data**: `'max' => ['string' => '... maksimal :max karakter.', 'numeric' => '... maksimal :max.']`. Laravel memilih `string` untuk teks (jumlah karakter) dan `numeric` untuk angka (nilai). Kunci `'max.string'` seperti di Week 9 tidak dibaca Laravel.
5. Form diberi atribut **`novalidate`** dan atribut `maxlength` dihapus. Tanpa ini, browser menolak isian kosong atau terlalu panjang duluan, sehingga pesan validasi dari server tidak pernah terlihat saat demo. Pesan error tampil di kotak merah di atas form dan di bawah tiap kolom yang salah (kolomnya diberi garis merah).
6. Untuk API, `PATCH` boleh mengirim sebagian kolom saja (`required` diganti `sometimes`). Create (POST) dan Update lengkap (PUT) tetap wajib semua kolom.

**Bukti otomatis:** [`laravel/tests/Feature/LayananValidationTest.php`](../laravel/tests/Feature/LayananValidationTest.php) berisi 7 test: semua route Layanan menunjuk ke `LayananController`, isian kosong ditolak, teks terlalu panjang ditolak dengan pesan "maksimal … karakter", angka di luar batas memakai pesan angka, pesan error dan isian lama tampil di form, data valid tersimpan, dan update yang tidak valid tidak mengubah database.

### Task 3 — Build RESTful API

Endpoint `/api/layanan` untuk mengelola data Layanan dalam format JSON.

- Route: [`laravel/routes/api.php`](../laravel/routes/api.php), didaftarkan di [`laravel/bootstrap/app.php`](../laravel/bootstrap/app.php) (`api: __DIR__.'/../routes/api.php'`)
- Controller: [`laravel/app/Http/Controllers/Api/LayananController.php`](../laravel/app/Http/Controllers/Api/LayananController.php)

| HTTP method | Endpoint | Fungsi | Status berhasil | Status gagal |
|---|---|---|---|---|
| GET | `/api/layanan` | Semua layanan | 200 | — |
| POST | `/api/layanan` | Tambah layanan | **201** | 422 |
| GET | `/api/layanan/{id}` | Detail satu layanan | 200 | 404 |
| PUT / PATCH | `/api/layanan/{id}` | Ubah layanan (PATCH boleh sebagian kolom) | 200 | 404, 422 |
| DELETE | `/api/layanan/{id}` | Hapus layanan | 200 | 404 |

Contoh response:

```json
// 201 — POST /api/layanan
{ "message": "Layanan berhasil ditambahkan.", "data": { "id": 5, "nama": "Nifas", "deskripsi": "Perawatan ibu setelah melahirkan.", "harga": 75000, "durasi_menit": 30, "created_at": "…", "updated_at": "…" } }

// 422 — POST /api/layanan dengan nama dan deskripsi kosong
{ "message": "Data yang dikirim tidak valid.", "errors": { "nama": ["Nama layanan wajib diisi."], "deskripsi": ["Deskripsi wajib diisi."] } }

// 404 — GET /api/layanan/999
{ "message": "Layanan tidak ditemukan." }
```

Hal-hal yang diperhatikan:

- **Laravel 13 tidak punya `routes/api.php` bawaan.** File itu dibuat sendiri lalu didaftarkan di `bootstrap/app.php`. Perintah `php artisan install:api` tidak dipakai karena memasang paket baru (Sanctum). Route di file ini otomatis diawali `/api` dan tidak memakai session/CSRF, jadi bisa diuji langsung dari Postman.
- **Nama route tidak bentrok.** `Route::resource` di web sudah memakai nama `layanan.index`, `layanan.store`, dan seterusnya, jadi route API diberi `->names('api.layanan')` (`api.layanan.index`, `api.layanan.store`, …). Cek dengan `php artisan route:list`.
- **Validasi yang sama.** API memakai `LayananRequest` yang sama dengan halaman web, jadi aturan dan pesannya pasti sama.
- **Error API selalu JSON.** Di `bootstrap/app.php`, semua error untuk `/api/...` dibalas JSON walaupun client tidak mengirim header `Accept: application/json`: 422 (validasi, pesan bahasa Indonesia), 404 ("Layanan tidak ditemukan." atau "Endpoint API tidak ditemukan."), dan 405 (method HTTP salah). Halaman web tetap HTML.
- **Pengujian dengan Postman:** koleksi siap impor ada di [`laravel/postman/NAKESA-Layanan-API.postman_collection.json`](../laravel/postman/NAKESA-Layanan-API.postman_collection.json). Isinya 8 request yang urutannya sama dengan slide 19 (GET semua, POST, GET detail, PUT, PATCH, DELETE, GET setelah dihapus → 404, POST kosong → 422), masing-masing dengan pengecekan status code otomatis.

**Bukti otomatis:** [`laravel/tests/Feature/LayananApiTest.php`](../laravel/tests/Feature/LayananApiTest.php) berisi 10 test: setiap endpoint dan status code-nya (200, 201, 404, 422, 405), PATCH sebagian kolom, error tetap JSON tanpa header Accept, nama route API tidak bentrok dengan route web, dan halaman web tetap HTML.

### Cara menjalankan

Sama seperti [Week 9](#cara-menjalankan). Kalau project Laravel sudah pernah di-setup, cukup:

```bash
cd laravel
php artisan migrate:fresh --seed   # opsional: kembalikan 4 layanan contoh
php artisan serve                  # http://127.0.0.1:8000
php artisan test                   # semua test Week 9 + Week 10
```

Tidak ada migration baru dan tidak ada paket Composer baru di Week 10.

### Cara mendemokan

Siapkan tiga jendela: **browser** (`http://127.0.0.1:8000/layanan`), **Postman** (impor `laravel/postman/NAKESA-Layanan-API.postman_collection.json`), dan **phpMyAdmin** (database `nakesa` → tabel `layanan`).

1. **Controller & Routing (Task 1):**
   - Buka `routes/web.php`: tunjukkan bahwa tidak ada logika di route, semuanya menunjuk ke `LayananController`.
   - Buka `LayananController.php`: tunjukkan `index`, `create`, `store`, `edit`, `update`, `destroy`.
   - Di terminal: `php artisan route:list --path=layanan` → terlihat 6 route web (`layanan.*`) dan 5 route API (`api.layanan.*`), masing-masing dengan HTTP method dan method controller-nya.
2. **Validasi Create (Task 2):** tekan "+ Tambah Layanan", biarkan semua kosong, lalu Simpan.
   - Browser tidak menolak (form `novalidate`), jadi request sampai ke server.
   - Muncul kotak merah "Data belum bisa disimpan" dan pesan di bawah tiap kolom: "Nama layanan wajib diisi.", dan seterusnya.
   - Di phpMyAdmin jumlah baris tidak bertambah.
3. **Validasi max length:** isi nama dengan lebih dari 100 karakter, isi kolom lain dengan benar, lalu Simpan.
   - Muncul "Nama layanan maksimal 100 karakter."
   - Isian lain tidak hilang (`old()`).
4. **Data valid tersimpan:** perbaiki nama jadi *Nifas*, lalu Simpan → kembali ke daftar dengan pesan hijau, dan barisnya muncul di phpMyAdmin.
5. **Validasi Update:** Edit *Nifas*, kosongkan harga, lalu Update → pesan "Harga wajib diisi.", dan data di phpMyAdmin tidak berubah.
6. **REST API di Postman (Task 3):** jalankan request 01–06 berurutan sambil menunjukkan status code di pojok kanan atas Postman:
   - 01 GET → **200** (daftar JSON)
   - 02 POST → **201**
   - 03 GET detail → **200**
   - 04 PUT → **200**, dan 04b PATCH → **200**
   - 05 DELETE → **200**, lalu 05b GET id yang sama → **404**
   - 06 POST kosong → **422**, dengan `errors` per kolom
   Setelah 02 dan 05, refresh phpMyAdmin: data benar-benar bertambah dan terhapus. Bisa juga tekan **Run collection** untuk menjalankan semuanya sekaligus.
7. **Bandingkan HTML vs JSON:** buka `http://127.0.0.1:8000/layanan` (HTML, tampilan tabel) dan `http://127.0.0.1:8000/api/layanan` (JSON) di browser. Datanya sama karena memakai Model yang sama.
8. **Test:** `php artisan test` → semua hijau (Week 9 + Week 10).

### Review (jawaban pertanyaan di slide 20)

1. **Apa fungsi Controller?** Pengatur alur aplikasi. Controller menerima request dari route, memanggil Model/Eloquent untuk mengolah data, lalu menentukan response-nya (View HTML atau JSON). Di NAKESA: `LayananController` untuk halaman web dan `Api\LayananController` untuk API.
2. **Apa fungsi Route?** Menghubungkan URL dan HTTP method dengan method controller yang dijalankan. Contoh: `GET /layanan` → `LayananController@index`, `POST /api/layanan` → `Api\LayananController@store`.
3. **Apa yang diterima Controller?** Request dari pengguna: input form atau body JSON (`nama`, `deskripsi`, `harga`, `durasi_menit`) lewat objek `$request`, ditambah parameter dari URL seperti `{layanan}` yang otomatis diubah Laravel menjadi object `Layanan` (route model binding).
4. **Mengapa validation dilakukan?** Supaya hanya data yang benar yang masuk database. Contohnya nama tidak kosong dan maksimal 100 karakter, serta harga berupa angka. Validasi juga memberi tahu pengguna apa yang salah, dan tetap berlaku walaupun request dikirim tanpa form (misalnya dari Postman).
5. **Apa perbedaan HTML response dan JSON response?** HTML response adalah halaman jadi untuk dilihat manusia di browser (View Blade, misalnya tabel `/layanan`). JSON response adalah data mentah terstruktur untuk dibaca program lain (Postman, aplikasi web/mobile), misalnya `{"data": [...]}` dari `/api/layanan`.
6. **Apa fungsi HTTP method?** Menentukan jenis operasi pada data: GET = membaca (READ), POST = menambah (CREATE), PUT/PATCH = mengubah (UPDATE), DELETE = menghapus (DELETE). URL yang sama bisa berbeda fungsinya tergantung method-nya, misalnya `GET /api/layanan` vs `POST /api/layanan`.
7. **Apa arti status 200, 201, 404, dan 422?** 200 OK: request berhasil dan data dikembalikan. 201 Created: data baru berhasil dibuat. 404 Not Found: data atau endpoint yang diminta tidak ada (misalnya layanan id 999). 422 Unprocessable Content: data yang dikirim tidak memenuhi aturan validasi.
8. **Bagaimana alur request sampai database?** User → Route → Request (validasi) → Controller → Model/Eloquent → Database, lalu baliknya Controller → Response (View atau JSON) → User.

**Apa yang berubah ketika CRUD NAKESA mulai memiliki Controller, Routing, dan Validation?** Alurnya jadi teratur dan aman. Sebelumnya: User → Route → logika CRUD → Database → Response. Sekarang: User → Route → **Controller** → **Validation** → Model → Eloquent → Database → Response. Route hanya mengarahkan, Controller mengatur alur, Validation menjaga data yang tidak benar tidak masuk database, dan data yang sama bisa dipakai aplikasi lain lewat REST API dalam format JSON.

### Checklist Sprint 08

**Controller**
- [x] Controller dibuat (`LayananController`, `Api\LayananController`)
- [x] CRUD dipindahkan ke Controller (termasuk `/uji-eloquent`)
- [x] Controller dapat menerima Request (`LayananRequest`)

**Routing**
- [x] GET
- [x] POST
- [x] PUT/PATCH
- [x] DELETE

**Validation**
- [x] Required
- [x] Max length
- [x] Validation error (tampil di form, bahasa Indonesia)
- [x] Data valid dapat disimpan

**REST API**
- [x] GET API
- [x] POST API
- [x] GET detail
- [x] UPDATE API
- [x] DELETE API
- [x] JSON response

**HTTP**
- [x] Status code digunakan dengan tepat (200, 201, 404, 422)
- [x] Endpoint diuji (feature test + koleksi Postman)
- [x] API testing berhasil

**Git**
- [ ] Commit
- [ ] Push
- [ ] Repository ter-update

### Catatan / batasan

- **Belum ada login.** Semua endpoint `/api/layanan` dan halaman `/layanan` masih bisa dipakai siapa saja. Di Week 11 (JWT), endpoint API yang mengubah data akan dilindungi token (`Authorization: Bearer <token>`).
- Validasi di browser sengaja dimatikan (`novalidate`) supaya validasi server bisa didemokan. Kolom angka masih memakai `type="number"` dan atribut `required`, jadi keyboard di HP tetap menampilkan angka.
- Response API mengembalikan kolom tabel apa adanya (`id`, `nama`, `deskripsi`, `harga`, `durasi_menit`, `created_at`, `updated_at`). Belum memakai API Resource class untuk mengatur bentuk JSON-nya.
- Data Laravel masih **belum tersambung** ke aplikasi NAKESA utama (menu "Layanan & Harga" di `html/` masih memakai API PHP + file JSON).

---

## Week 11 — JWT Authentication (Sprint 09)

**Materi:** Authentication, Session vs Token, JWT (struktur dan alurnya), Login API, JWT Response, Protected Route, mengirim JWT ke API (`Authorization: Bearer <token>`), Laravel JWT Architecture (Client → JWT → Route → Auth Middleware → Controller → Model → Database → JSON).
**Slide:** [`week11.pdf`](week11.pdf). Di slide contohnya *Build Secure PresidentKu API* dengan `/api/programs`; di NAKESA padanannya adalah **`/api/layanan`** hasil Week 10.

| Contoh di slide (PresidentKu) | Di NAKESA |
|---|---|
| `POST /api/login` | `POST /api/login` → `Api\AuthController@login` |
| User di contoh (`user@example.com` / `password`) | Akun demo `siti@nakesa.test` / `nakesa123` (`UserSeeder`) |
| JWT Middleware | `App\Http\Middleware\JwtMiddleware`, alias `jwt` |
| Protect Program API (`/api/programs`) | Protect Layanan API (`/api/layanan`: GET, POST, GET detail, PUT/PATCH, DELETE) |
| Postman / Insomnia | Koleksi Postman `laravel/postman/NAKESA-Layanan-API.postman_collection.json` (request 00–08) |

### Menjelaskan prosesnya

Di Week 10, REST API `/api/layanan` bisa dipakai **siapa saja**: siapa pun yang tahu alamatnya bisa menambah, mengubah, dan menghapus layanan. Week 11 menambahkan **authentication**, yaitu memastikan "siapa yang mengirim request ini". Caranya dengan **JWT (JSON Web Token)**:

```
1. LOGIN        CLIENT → POST /api/login {email, password}
                → LoginRequest (validasi) → AuthController@login → cari user + cocokkan hash password
                → JWT dibuat & ditandatangani dengan JWT_SECRET → JSON {access_token, token_type: "bearer", user}

2. PAKAI TOKEN  CLIENT → GET/POST/PUT/DELETE /api/layanan + header "Authorization: Bearer <access_token>"
                → ROUTE → JWT MIDDLEWARE ─┬─ tanpa token      → 401 {"message": "Unauthenticated."}
                                          ├─ token invalid    → 401 {"message": "Token is invalid."}
                                          ├─ token kedaluwarsa → 401 {"message": "Token has expired."}
                                          └─ token valid ↓
                → CONTROLLER → MODEL Layanan → DATABASE → JSON 200/201
```

**Session vs token.** Halaman web Laravel memakai *session*: setelah login, server menyimpan data login dan browser hanya membawa cookie berisi id session. API memakai *token*: server tidak menyimpan apa pun, semua yang dibutuhkan ada di dalam token, dan client mengirim token itu sendiri di setiap request. Karena itu token cocok untuk REST API yang dipakai Postman, aplikasi mobile, atau web lain yang tidak berbagi cookie dengan server.

**Isi JWT.** Token terdiri dari tiga bagian base64url yang dipisah titik: `header.payload.signature` (selalu diawali `eyJ`, yaitu base64 dari `{"`).

| Bagian | Isi di NAKESA | Fungsi |
|---|---|---|
| Header | `{"typ": "JWT", "alg": "HS256"}` | Jenis token dan algoritma tanda tangan |
| Payload | `sub` (id user), `iat` (dibuat), `exp` (kedaluwarsa, 60 menit), `nbf`, `jti`, `iss` | Data yang dibawa token; bisa dibaca siapa saja, jadi **tidak berisi password** |
| Signature | HMAC-SHA256 dari header + payload dengan `JWT_SECRET` | Bukti token dibuat server NAKESA dan isinya tidak diubah |

Kalau satu huruf payload diubah (misalnya `sub` diganti id user lain), signature-nya tidak cocok lagi dan token ditolak. Itu sebabnya `JWT_SECRET` hanya ada di `.env` dan tidak di-commit.

**Paket yang dipakai.** Laravel 13 tidak punya JWT bawaan (paket resmi Laravel untuk API, Sanctum, memakai token acak yang disimpan di database, bukan JWT). NAKESA memakai [`php-open-source-saver/jwt-auth`](https://packagist.org/packages/php-open-source-saver/jwt-auth) v2.10, lanjutan dari `tymon/jwt-auth` yang mendukung Laravel 12–13 dan PHP 8.3+. Paket ini menyediakan driver guard `jwt`, pembuatan/pemeriksaan token, dan perintah `php artisan jwt:secret`.

| Perbandingan | Week 10 | Week 11 |
|---|---|---|
| Siapa yang boleh memakai `/api/layanan` | Siapa saja | Hanya pembawa JWT yang sah |
| Cara mendapat akses | — | `POST /api/login` → `access_token` |
| Request ke `/api/layanan` | Tanpa header khusus | Wajib `Authorization: Bearer <token>` |
| Tanpa token / token salah | Diproses | **401**, controller tidak dijalankan |
| Guard Laravel | `web` (session) saja | `web` + `api` (driver `jwt`) |

### Task 1 — Implement JWT Login

`POST /api/login` menerima email dan password, lalu mengembalikan JWT.

- Controller: [`laravel/app/Http/Controllers/Api/AuthController.php`](../laravel/app/Http/Controllers/Api/AuthController.php)
- Validasi: [`laravel/app/Http/Requests/LoginRequest.php`](../laravel/app/Http/Requests/LoginRequest.php)
- Route: [`laravel/routes/api.php` baris 17](../laravel/routes/api.php#L17) (`Route::post('login', ...)`, **tanpa** middleware, karena di sinilah token didapat)
- Guard `api` (driver `jwt`): [`laravel/config/auth.php` baris 48](../laravel/config/auth.php#L48)
- Model: [`laravel/app/Models/User.php` baris 17](../laravel/app/Models/User.php#L17) (`implements JWTSubject`; `getJWTIdentifier()` mengisi klaim `sub` dengan id user)
- Akun: [`laravel/database/seeders/UserSeeder.php`](../laravel/database/seeders/UserSeeder.php) (`siti@nakesa.test` / `nakesa123`, password disimpan sebagai hash bcrypt oleh cast `hashed`)

Cara kerja `login()`:

1. `LoginRequest` memeriksa body: `email` wajib dan berformat email, `password` wajib. Tidak valid → **422** dengan pesan bahasa Indonesia (penanganan 422 yang sama dengan Week 10).
2. [`$guard->attempt(...)`](../laravel/app/Http/Controllers/Api/AuthController.php#L27) mencari user berdasarkan email, lalu mencocokkan password dengan hash di database (VERIFY USER).
3. **Gagal** (email tidak terdaftar *atau* password salah) → [**401** `{"message": "Email atau password salah."}`](../laravel/app/Http/Controllers/Api/AuthController.php#L31). Kedua kasus sengaja memakai pesan yang sama supaya orang lain tidak bisa mengecek email mana yang terdaftar (anjuran OWASP Authentication Cheat Sheet).
4. **Berhasil** → JWT dibuat dan ditandatangani, lalu dikembalikan dalam JSON (JWT RESPONSE):

```json
// 200 — POST /api/login {"email": "siti@nakesa.test", "password": "nakesa123"}
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOi…",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": { "id": 1, "name": "Siti Aminah", "email": "siti@nakesa.test" }
}

// 401 — password salah, atau email tidak terdaftar
{ "message": "Email atau password salah." }

// 422 — body kosong
{ "message": "Data yang dikirim tidak valid.", "errors": { "email": ["Email wajib diisi."], "password": ["Password wajib diisi."] } }
```

`expires_in` dalam detik (`JWT_TTL=60` menit di `.env`). Data `user` hanya berisi `id`, `name`, `email`; password dan hash-nya tidak pernah dikirim.

### Task 2 — Protect Layanan API (di slide: Protect Program API)

Semua endpoint Week 10 sekarang hanya bisa dipakai dengan token yang sah.

- Middleware: [`laravel/app/Http/Middleware/JwtMiddleware.php`](../laravel/app/Http/Middleware/JwtMiddleware.php)
- Nama alias `jwt`: [`laravel/bootstrap/app.php` baris 25](../laravel/bootstrap/app.php#L25)
- Dipasang di route: [`laravel/routes/api.php` baris 31](../laravel/routes/api.php#L31) (`Route::middleware('jwt')->group(...)` membungkus `apiResource('layanan', ...)`)

| HTTP method | Endpoint | Tanpa token | Token invalid | Token valid |
|---|---|---|---|---|
| GET | `/api/layanan` | 401 | 401 | 200 |
| POST | `/api/layanan` | 401 | 401 | 201 (atau 422) |
| GET | `/api/layanan/{id}` | 401 | 401 | 200 (atau 404) |
| PUT / PATCH | `/api/layanan/{id}` | 401 | 401 | 200 (atau 404, 422) |
| DELETE | `/api/layanan/{id}` | 401 | 401 | 200 (atau 404) |

Langkah di `JwtMiddleware::handle()` (berjalan **sebelum** controller):

1. [Ambil token](../laravel/app/Http/Middleware/JwtMiddleware.php#L34) dari header `Authorization: Bearer <token>`. Tidak ada → **401 "Unauthenticated."**
2. [Periksa token](../laravel/app/Http/Middleware/JwtMiddleware.php#L46): harus 3 bagian, signature cocok dengan `JWT_SECRET`, dan belum lewat `exp`. Kedaluwarsa → **401 "Token has expired."**; rusak, palsu, atau isinya diubah → **401 "Token is invalid."**
3. [Ambil user pemilik token](../laravel/app/Http/Middleware/JwtMiddleware.php#L54) dari klaim `sub`. Akun sudah dihapus → **401 "Token is invalid."**
4. Token sah → [`auth()->shouldUse('api')`](../laravel/app/Http/Middleware/JwtMiddleware.php#L59), sehingga `auth()->user()` di controller berisi user tersebut, lalu request diteruskan ke `Api\LayananController` (yang isinya tidak berubah dari Week 10).

Hal-hal yang diperhatikan:

- **Pesan 401 mengikuti slide** (Demo langkah 05 dan 06): `"Unauthenticated."` dan `"Token is invalid."`. Response 401 juga membawa header `WWW-Authenticate: Bearer`, cara standar HTTP memberi tahu client bahwa yang diminta adalah Bearer token (RFC 6750).
- **401 sebelum 404.** [`JwtMiddleware` mengimplementasikan `AuthenticatesRequests`](../laravel/app/Http/Middleware/JwtMiddleware.php#L29), sehingga Laravel menjalankannya sebelum route model binding. Akibatnya `GET /api/layanan/999` tanpa token dibalas 401, bukan 404, jadi orang tanpa token tidak bisa mengecek id mana yang ada.
- **Controller tidak berubah.** Perlindungan cukup dipasang di route. Inilah fungsi middleware: penjaga di antara route dan controller.
- **Halaman web `/layanan` tidak ikut dikunci.** Slide Week 11 hanya meminta API dilindungi JWT; halaman web memakai session dan belum punya halaman login.

### Task 3 — Test JWT Authentication (Postman)

Koleksi Postman Week 10 diperbarui: [`laravel/postman/NAKESA-Layanan-API.postman_collection.json`](../laravel/postman/NAKESA-Layanan-API.postman_collection.json).

- Di tab **Authorization** koleksi, tipe **Bearer Token** berisi `{{token}}`, jadi semua request otomatis mengirim `Authorization: Bearer <token>`.
- Request **00 Login** menyimpan `access_token` ke variabel `token` (langkah *Copy Token* di slide dilakukan otomatis oleh script Tests).

| Langkah slide Task 03 | Request di koleksi | Hasil |
|---|---|---|
| 01 Login | `00 POST /api/login` | 200, dapat `access_token` |
| (login gagal) | `00b POST /api/login` password salah | 401 |
| 02 Copy token | otomatis ke variabel `{{token}}` | — |
| 03 GET dengan token | `01 GET /api/layanan` (dan 02–06 dari Week 10) | 200 (201, 404, 422 sesuai request) |
| 04 Remove token | `07 GET /api/layanan tanpa token` (Auth: No Auth) | 401 "Unauthenticated." |
| 05 Invalid token | `08 GET /api/layanan dengan token palsu` (Bearer `invalidtoken`) | 401 "Token is invalid." |

**Bukti otomatis:**

- [`laravel/tests/Feature/JwtAuthTest.php`](../laravel/tests/Feature/JwtAuthTest.php) berisi 13 test: login benar dapat JWT (format `header.payload.signature`, `sub` = id user, tanpa password), password salah 401, user tidak ditemukan 401 dengan pesan yang sama, body login tidak valid 422, semua endpoint tanpa token 401 dan database tidak berubah, 4 macam token invalid 401, token kedaluwarsa 401, token milik akun yang sudah dihapus 401, token valid bisa GET/POST/PUT/DELETE, controller mengenali user pemilik token, route login terbuka dan semua route layanan memakai middleware `jwt`, halaman web `/layanan` tidak berubah, dan alur Postman di slide (login → GET dengan token → hapus token → token palsu).
- [`laravel/tests/Feature/LayananApiTest.php`](../laravel/tests/Feature/LayananApiTest.php): 10 test Week 10 tetap lolos, sekarang dengan token di setiap request (`withToken(...)` di `setUp()`).
- `phpunit.xml` memakai `JWT_SECRET` khusus test, jadi test tidak bergantung pada `.env` di laptop.

### Cara menjalankan

Week 11 memasang satu paket Composer baru. Di laptop yang sudah menjalankan Week 10, cukup sekali:

```bash
cd laravel
composer install                          # memasang php-open-source-saver/jwt-auth dari composer.lock (butuh PHP 8.4 + ekstensi sodium & openssl)
php artisan jwt:secret                    # membuat JWT_SECRET di .env (jawab "yes" kalau ditanya menimpa)
php artisan db:seed --class=UserSeeder    # akun siti@nakesa.test / nakesa123 (data layanan tidak dihapus)
php artisan serve                         # http://127.0.0.1:8000
php artisan test                          # semua test Week 9 + 10 + 11
```

Tidak ada migration baru: tabel `users` bawaan Laravel sudah ada sejak Week 9.

### Cara mendemokan

Siapkan **Postman** (impor ulang `laravel/postman/NAKESA-Layanan-API.postman_collection.json`), **VS Code**, dan **phpMyAdmin** (database `nakesa` → tabel `users` dan `layanan`).

1. **Akun di database:** buka tabel `users` di phpMyAdmin. Kolom `password` berisi hash `$2y$...`, bukan `nakesa123`.
2. **Login (Task 1):** kirim `00 POST /api/login` → **200**. Tunjukkan `access_token` (diawali `eyJ`), `token_type: "bearer"`, dan `user`. Tempel token di [jwt.io](https://jwt.io) untuk memperlihatkan header dan payload (`sub` = id Siti, `exp`).
3. **Login gagal:** kirim `00b` (password salah) → **401** "Email atau password salah." Ubah email menjadi email yang tidak ada → pesannya sama.
4. **Token valid (Task 2):** kirim `01 GET /api/layanan` → **200**. Di tab Headers request, tunjukkan `Authorization: Bearer eyJ...`. Lanjutkan `02 POST` (201), `04 PUT` (200), `05 DELETE` (200), lalu refresh phpMyAdmin.
5. **Tanpa token:** kirim `07` → **401** `{"message": "Unauthenticated."}`, dan tidak ada data yang berubah.
6. **Token palsu:** kirim `08` → **401** `{"message": "Token is invalid."}`. Bisa juga: di request `01`, ubah satu huruf token lalu Send → 401.
7. **Kode:** tunjukkan [`routes/api.php`](../laravel/routes/api.php) (login terbuka, layanan di dalam `middleware('jwt')`), lalu [`JwtMiddleware.php`](../laravel/app/Http/Middleware/JwtMiddleware.php) langkah 1–4. Di terminal: `php artisan route:list --path=api -v` memperlihatkan middleware `jwt` pada 5 route layanan.
8. **Test:** `php artisan test` → semua hijau.

### Review (jawaban pertanyaan di slide)

1. **Apa itu authentication?** Proses memastikan identitas pengirim request, yaitu "kamu siapa". Di NAKESA: membuktikan bahwa yang login benar pemilik akun `siti@nakesa.test` dengan mencocokkan password-nya. (Berbeda dengan *authorization*, yaitu "kamu boleh melakukan apa".)
2. **Apa perbedaan session dan token?** Session: data login disimpan **di server**, client hanya membawa cookie berisi id session (dipakai halaman web Laravel). Token: data login dibawa **oleh client** di dalam token, server tidak menyimpan apa-apa dan cukup memeriksa tanda tangannya (dipakai `/api/layanan`).
3. **Apa itu JWT?** JSON Web Token (RFC 7519): token berbentuk `header.payload.signature`. Payload berisi klaim seperti `sub` (id user) dan `exp` (waktu kedaluwarsa), dan signature membuktikan token dibuat server serta isinya tidak diubah.
4. **Mengapa JWT digunakan pada REST API?** REST API bersifat *stateless*: setiap request berdiri sendiri. JWT membawa identitas user di setiap request, sehingga server tidak perlu menyimpan session dan API bisa dipakai client apa saja (Postman, web, aplikasi mobile).
5. **Dari mana JWT diperoleh?** Dari endpoint login `POST /api/login` (`AuthController@login`), setelah email dan password cocok. Token ada di field `access_token` pada response.
6. **Bagaimana client mengirim JWT?** Lewat header HTTP `Authorization: Bearer <access_token>` di setiap request ke endpoint yang dilindungi. Di Postman: tab Authorization → Bearer Token.
7. **Apa fungsi middleware?** Penjaga yang berjalan di antara route dan controller. `JwtMiddleware` memeriksa token sebelum `Api\LayananController` dijalankan: token sah diteruskan, token tidak sah langsung dibalas 401.
8. **Apa yang terjadi jika token tidak valid?** Middleware membalas **401 Unauthorized** dengan `{"message": "Token is invalid."}` (atau `"Token has expired."` jika sudah lewat 60 menit). Controller tidak dijalankan, jadi database tidak tersentuh.
9. **Apa hubungan JWT dengan protected route?** Protected route adalah route yang dibungkus middleware JWT (`Route::middleware('jwt')`). JWT adalah "kunci"-nya: route itu hanya bisa diakses jika request membawa JWT yang sah.
10. **Bagaimana alur login sampai API dapat diakses?** User → `POST /api/login` (email + password) → verifikasi user → JWT dibuat → client menyimpan token → request `GET /api/layanan` + `Authorization: Bearer <token>` → JWT middleware memeriksa token → controller → model → database → JSON response.

**Apa yang berubah ketika REST API NAKESA mulai menggunakan JWT authentication?** Sebelumnya: Request → Controller → Database, siapa saja bisa mengubah data layanan. Sekarang: User → Login → JWT → Request + token → **Middleware** → Controller → Model → Database → Response. API tahu siapa pengirim setiap request, dan request tanpa token atau dengan token palsu ditolak sebelum menyentuh data.

### Checklist Sprint 09

**Authentication**
- [x] Login API dibuat (`POST /api/login`)
- [x] Credential diverifikasi (email + hash password)
- [x] JWT berhasil dibuat
- [x] JWT dikembalikan (`access_token`, `token_type: bearer`)

**JWT**
- [x] Token dapat digunakan
- [x] Bearer token digunakan
- [x] Token dikirim pada request (header `Authorization`)

**Middleware**
- [x] Protected route dibuat (`/api/layanan`)
- [x] JWT middleware (`JwtMiddleware`, alias `jwt`)
- [x] Token valid diterima
- [x] Token invalid ditolak
- [x] Request tanpa token ditolak

**API Testing**
- [x] Login berhasil
- [x] Protected API berhasil
- [x] No token diuji
- [x] Invalid token diuji
- [x] Response diperiksa (Postman Tests + feature test)

**Git**
- [ ] Commit
- [ ] Push
- [ ] Repository ter-update

### Catatan / batasan

- **Paket baru:** `php-open-source-saver/jwt-auth` (disetujui tim). Setelah `git pull`, setiap anggota perlu `composer install` dan `php artisan jwt:secret` sekali.
- **Belum ada logout, refresh token, atau register.** Token berlaku 60 menit; setelah itu login lagi. Slide Week 11 tidak memintanya.
- **Login belum dibatasi jumlah percobaannya** (rate limiting). Untuk aplikasi sungguhan, `POST /api/login` sebaiknya diberi `throttle` supaya password tidak bisa ditebak berulang-ulang.
- Belum ada pembagian hak akses (*authorization*/role): semua user yang login boleh mengubah semua layanan.
- Halaman web `/layanan` masih tanpa login (lihat Task 2).

**Referensi:** [RFC 7519 — JSON Web Token](https://www.rfc-editor.org/rfc/rfc7519), [RFC 6750 — Bearer Token Usage](https://www.rfc-editor.org/rfc/rfc6750), [OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html), [Laravel 13 — Middleware](https://laravel.com/docs/13.x/middleware), [php-open-source-saver/jwt-auth](https://github.com/PHP-Open-Source-Saver/jwt-auth).

---

## Week 12 — File Storage & File Upload (Sprint 10)

**Materi:** perbedaan database dan file storage, file upload (client → request → controller → storage), struktur `storage/app/public` dan file path, `$request->file()`, validasi file (`required|image|max:2048`), `store()` yang mengembalikan path, menampilkan file dengan `asset('storage/' . path)` dan `php artisan storage:link`.
**Slide:** [`week12.html`](week12.html) (buka di browser). Di slide contohnya kolom `image` di tabel `programs`; di NAKESA padanannya adalah kolom **`gambar`** di tabel **`layanan`**, dan folder **`layanan/`** di disk `public`.

| Contoh di slide (PresidentKu) | Di NAKESA |
|---|---|
| Kolom `image` di tabel `programs` | Kolom `gambar` di tabel `layanan` |
| `<input type="file" name="image">` | `<input type="file" name="gambar">` di form Tambah/Edit Layanan |
| `$request->file('image')->store('programs', 'public')` | `$request->file('gambar')->store('layanan', 'public')` |
| `'image' => 'required\|image\|max:2048'` | `'gambar' => ['bail', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']` |
| `asset('storage/' . $program->image)` | `asset('storage/' . $item->gambar)` di daftar Layanan |

### Menjelaskan prosesnya

Week 9–11 mengelola **data** layanan (nama, deskripsi, harga, durasi) di database. Week 12 menambahkan **file**, yaitu gambar layanan. File tidak disimpan di dalam tabel: database hanya menyimpan **path**-nya, sedangkan file fisiknya ada di **storage**.

```
1. PILIH FILE   Form Tambah Layanan (enctype="multipart/form-data") → <input type="file" name="gambar">
                (file masih di laptop pengguna, belum di server)
2. UPLOAD       Simpan → POST /layanan membawa isian teks + isi file
3. VALIDASI     LayananRequest: wajib ada, harus gambar (JPG/PNG/WEBP), maks. 2048 KB
                  └─ gagal → kembali ke form + pesan error, tidak ada file atau baris yang disimpan
4. STORE        LayananController@store: $request->file('gambar')->store('layanan', 'public')
                  → file fisik: storage/app/public/layanan/Xk3…9a.jpg   (nama acak 40 karakter)
                  → mengembalikan path: "layanan/Xk3…9a.jpg"
5. DATABASE     Layanan::create([... 'gambar' => 'layanan/Xk3…9a.jpg'])
6. TAMPIL       Daftar Layanan: <img src="{{ asset('storage/' . $item->gambar) }}">
                  → http://127.0.0.1:8000/storage/layanan/Xk3…9a.jpg
                  → public/storage (symbolic link dari php artisan storage:link) → storage/app/public/layanan/Xk3…9a.jpg
```

| | Database (tabel `layanan`) | File storage (disk `public`) |
|---|---|---|
| Yang disimpan | `id`, `nama`, `deskripsi`, `harga`, `durasi_menit`, **`gambar` (path)** | File gambar asli |
| Contoh | `gambar = "layanan/Xk3…9a.jpg"` | `storage/app/public/layanan/Xk3…9a.jpg` |
| Kenapa di sini | Data kecil terstruktur yang dicari, diurutkan, dan di-join | File besar (biner) yang cukup dikirim apa adanya ke browser |

**Kenapa foto tidak disimpan langsung di tabel?** Isi gambar berukuran ratusan KB sampai beberapa MB. Kalau disimpan di tabel, database cepat membengkak, backup dan query jadi lambat, dan setiap kali gambar ditampilkan isinya harus diambil dari database lalu dikirim lewat PHP. Dengan path, database tetap kecil dan browser mengambil file langsung dari folder publik.

**Record dan file dikelola bersama.** Record bisa tetap ada walaupun filenya hilang, dan sebaliknya. Karena itu di NAKESA: file lama ikut dihapus saat gambar diganti di Edit, dan file ikut dihapus saat layanan dihapus.

### Task 1 — Add Image Field

- Migration: [`laravel/database/migrations/2026_12_05_000000_add_gambar_to_layanan_table.php` baris 17](../laravel/database/migrations/2026_12_05_000000_add_gambar_to_layanan_table.php#L17): `$table->string('gambar')->nullable()`. Migration baru (`Schema::table`), bukan mengubah migration Week 9, supaya database yang sudah berisi data cukup menjalankan `php artisan migrate`.
- `nullable`: 4 layanan contoh dan layanan lama dari Week 9–11 belum punya gambar, dan tetap sah. Di daftar Layanan mereka tampil dengan kotak "Belum ada gambar".
- Model: [`laravel/app/Models/Layanan.php` baris 25](../laravel/app/Models/Layanan.php#L25), `gambar` masuk `$fillable` supaya bisa diisi lewat `create()`/`update()`. Accessor [`gambar_url` (baris 51)](../laravel/app/Models/Layanan.php#L51) membentuk URL publik dari path, dan [ikut dikirim di JSON API (baris 29)](../laravel/app/Models/Layanan.php#L29).

### Task 2 — Build File Upload

- Form: [`laravel/resources/views/layanan/form.blade.php`](../laravel/resources/views/layanan/form.blade.php):
  - [baris 42](../laravel/resources/views/layanan/form.blade.php#L42) `enctype="multipart/form-data"`. Tanpa atribut ini, browser hanya mengirim **nama** file sebagai teks, bukan isinya, sehingga `$request->file('gambar')` kosong.
  - [baris 108](../laravel/resources/views/layanan/form.blade.php#L108) `<input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">`. Atribut `accept` hanya membantu memfilter pilihan file di dialog; pemeriksaan sebenarnya tetap di server (Task 3).
  - Di halaman Edit, gambar saat ini ditampilkan beserta path-nya. Input file boleh dikosongkan kalau gambar tidak ingin diganti.
- Controller: [`laravel/app/Http/Controllers/LayananController.php`](../laravel/app/Http/Controllers/LayananController.php):
  - [`store()` baris 44–47](../laravel/app/Http/Controllers/LayananController.php#L44): `$request->safe()->except('gambar')` mengambil isian teks yang sudah valid, lalu `$request->file('gambar')->store('layanan', 'public')` menyimpan file ke `storage/app/public/layanan/` dengan nama acak dan mengembalikan path-nya. Path itulah yang disimpan ke kolom `gambar`.
  - [`update()` baris 64–77](../laravel/app/Http/Controllers/LayananController.php#L64): kalau ada file baru, file baru disimpan dulu, data diperbarui, lalu file lama dihapus dari storage. Tanpa file baru, gambar lama tetap dipakai.
  - [`destroy()` baris 91](../laravel/app/Http/Controllers/LayananController.php#L91): file gambar ikut dihapus bersama record-nya.
- **Nama file acak.** `store()` memakai nama acak 40 karakter (misal `layanan/Xk3…9a.jpg`), bukan nama asli dari laptop pengguna. Dua orang yang mengunggah `foto.jpg` tidak saling menimpa, dan nama file asli yang aneh atau berbahaya tidak dipakai di server.
- **REST API ikut mendukung**, tetapi gambar di API bersifat opsional: client JSON Week 10–11 (Postman 01–08) tetap jalan, dan request baru `09 POST /api/layanan dengan gambar` mengirim `form-data` dengan field file `gambar`. JSON setiap layanan sekarang membawa `gambar` dan `gambar_url`.

### Task 3 — Add File Validation

- Aturan: [`laravel/app/Http/Requests/LayananRequest.php` baris 46](../laravel/app/Http/Requests/LayananRequest.php#L46). Validasi berjalan **sebelum** controller, jadi file yang ditolak tidak pernah disimpan.

| Aturan | Arti | Pesan kalau gagal |
|---|---|---|
| `required` (Tambah di web) / `nullable` (Edit, API) | File wajib dipilih saat menambah layanan | "Gambar layanan wajib dipilih." |
| `image` | Harus file gambar (dicek dari isi file, bukan hanya nama/ekstensinya) | "Gambar layanan harus berupa file gambar." |
| `mimes:jpg,jpeg,png,webp` | Hanya format yang pasti tampil di semua browser (`image` saja juga menerima HEIC/AVIF) | "Gambar layanan harus berformat JPG, PNG, atau WEBP." |
| `max:2048` | Ukuran maksimal 2048 KB = 2 MB | "Gambar layanan maksimal 2048 KB (2 MB)." |
| `bail` | Berhenti di aturan pertama yang gagal | Hanya satu pesan per file |

- [`$gambarWajib` (baris 36)](../laravel/app/Http/Requests/LayananRequest.php#L36): wajib hanya untuk Tambah di halaman web. Saat Edit, kosong berarti "tidak mengganti gambar".
- **Batas dari PHP.** Laragon memakai `upload_max_filesize = 2M` di `php.ini`. File yang lebih besar dari itu ditolak PHP sebelum sampai ke Laravel, dan yang gagal adalah aturan `uploaded`, jadi pesannya diatur juga: [baris 76](../laravel/app/Http/Requests/LayananRequest.php#L76) "Gambar layanan gagal diunggah. Ukuran maksimal 2048 KB (2 MB)."
- Pesan error tampil di kotak merah atas form dan di bawah input file, dengan pengingat untuk memilih file lagi (browser tidak boleh mengisi ulang input file secara otomatis, berbeda dengan isian teks yang dipulihkan `old()`).

### Task 4 — Display Uploaded Image

- Daftar Layanan: [`laravel/resources/views/layanan/index.blade.php` baris 42](../laravel/resources/views/layanan/index.blade.php#L42): kolom baru **Gambar** berisi `<img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}">` (thumbnail 64×64). Layanan tanpa gambar menampilkan kotak "Belum ada gambar".
- `asset('storage/' . path)` → `http://127.0.0.1:8000/storage/layanan/Xk3…9a.jpg`. Folder `public/storage` adalah **symbolic link** ke `storage/app/public`, dibuat sekali dengan `php artisan storage:link`. Tanpa link ini record dan file tetap ada, tetapi gambar tidak tampil (404).
- File yang diunggah tidak ikut ke Git: `storage/app/public` sudah punya `.gitignore` sendiri, dan `public/storage` ada di `laravel/.gitignore`.

**Bukti otomatis:** [`laravel/tests/Feature/LayananUploadTest.php`](../laravel/tests/Feature/LayananUploadTest.php) berisi 14 test dengan disk palsu (`Storage::fake('public')`) dan file palsu (`UploadedFile::fake()->create(nama, ukuranKB, mime)`):

- **Task 1:** kolom `gambar` ada dan boleh kosong.
- **Task 2:** form memakai `multipart/form-data` dan input file `gambar`; upload menyimpan file di `layanan/` dengan nama acak dan path-nya di database.
- **Task 3:** tanpa file, PDF, dan gambar 3 MB ditolak tanpa menyimpan apa pun; gambar tepat 2048 KB diterima; pesan error tampil di form.
- **Task 4:** `<img src=".../storage/layanan/...">` dan placeholder tampil di daftar.
- **CRUD lama:** Edit tanpa file baru mempertahankan gambar, Edit dengan file baru mengganti dan menghapus file lama, Edit dengan file tidak valid tidak mengubah apa pun, Hapus ikut menghapus file, dan REST API (dengan JWT) tetap menerima JSON tanpa gambar serta form-data dengan gambar.

`LayananCrudTest` dan `LayananValidationTest` disesuaikan: menambah layanan lewat web sekarang menyertakan file gambar.

### Cara menjalankan

Tidak ada paket Composer baru. Ada satu migration baru, dan symbolic link storage perlu dibuat sekali:

```bash
cd laravel
php artisan migrate        # menambah kolom gambar ke tabel layanan (data lama tidak hilang)
php artisan storage:link   # membuat public/storage → storage/app/public (sekali saja per laptop)
php artisan serve          # http://127.0.0.1:8000/layanan
php artisan test           # 54 test: Week 9–12
```

### Cara mendemokan

Siapkan **browser** (`http://127.0.0.1:8000/layanan`), **File Explorer** di `laravel\storage\app\public\layanan`, **phpMyAdmin** (tabel `layanan`), dan dua file uji: satu gambar JPG/PNG di bawah 2 MB dan satu file PDF (atau gambar di atas 2 MB).

1. **Task 1 · kolom gambar:** di phpMyAdmin buka struktur tabel `layanan` → kolom `gambar` VARCHAR(255) NULL. Tunjukkan migration-nya. Di daftar Layanan, 4 layanan lama tampil dengan "Belum ada gambar".
2. **Task 3 · validasi:** tekan "+ Tambah Layanan", isi nama, deskripsi, harga, dan durasi:
   - tanpa memilih gambar → Simpan → "Gambar layanan wajib dipilih."
   - pilih file PDF → "Gambar layanan harus berupa file gambar."
   - pilih gambar di atas 2 MB → "… gagal diunggah. Ukuran maksimal 2048 KB (2 MB)."
   - Di phpMyAdmin dan folder `storage\app\public\layanan` tidak ada yang bertambah.
3. **Task 2 · upload:** pilih gambar yang benar → Simpan → kembali ke daftar dengan pesan hijau.
   - Folder `storage\app\public\layanan` berisi file baru bernama acak.
   - Di phpMyAdmin kolom `gambar` berisi `layanan/<nama acak>.jpg` (path, bukan isi gambar).
4. **Task 4 · tampil:** gambar muncul di kolom Gambar. Klik kanan gambar → *Open image in new tab* → alamatnya `http://127.0.0.1:8000/storage/layanan/...`. Tunjukkan `index.blade.php` baris 42 dan jelaskan `storage:link`.
5. **CRUD lama tetap jalan:** Edit layanan tadi → gambar saat ini tampil → ubah harga tanpa memilih file → Update → gambar tetap. Edit lagi dan pilih gambar lain → Update → gambar berganti, dan file lama hilang dari folder. Hapus layanan → baris dan filenya sama-sama hilang.
6. **API (opsional):** Postman → `00 Login` → `09 POST /api/layanan dengan gambar`, pilih file di tab Body → 201 dengan `gambar_url`.
7. **Test:** `php artisan test` → 54 passed.

### Review (jawaban pertanyaan di slide)

1. **Apa itu file upload?** Proses mengirim file dari client (browser) ke server lewat HTTP request. Di NAKESA: memilih gambar di form Tambah Layanan lalu menekan Simpan.
2. **Apa fungsi file storage?** Tempat menyimpan dan mengelola file fisik di luar database. Di NAKESA: disk `public` Laravel, folder `storage/app/public/layanan/`.
3. **Bagaimana Laravel menerima file?** Lewat HTTP request yang dikirim dengan `multipart/form-data`. File tersedia di controller sebagai object `UploadedFile`.
4. **Apa fungsi `file()`?** Mengambil file dari input request berdasarkan namanya: `$request->file('gambar')` mengambil file dari `<input type="file" name="gambar">`.
5. **Apa fungsi `store()`?** Menyimpan file ke folder dan disk tertentu dengan nama acak, lalu mengembalikan path-nya: `->store('layanan', 'public')` → `"layanan/Xk3…9a.jpg"`.
6. **Mengapa file perlu divalidasi?** Supaya hanya file yang sesuai yang disimpan (benar-benar gambar dan tidak terlalu besar). Validasi mencegah error tampilan, menghemat storage, dan menolak file berbahaya yang menyamar sebagai gambar.
7. **Apa fungsi rule `image`?** Memastikan file yang dikirim dikenali sebagai gambar dari isinya (jpg, png, gif, bmp, webp, dll.), sehingga PDF atau file lain yang diberi nama `.jpg` ditolak.
8. **Apa fungsi `max:2048`?** Membatasi ukuran file maksimal 2048 KB (2 MB). Untuk file, angka `max` dihitung dalam kilobyte.
9. **Mengapa file tidak disimpan di database?** File berukuran besar akan membuat database membengkak dan lambat. Database cukup menyimpan data dan path; file fisik disimpan di storage dan dikirim langsung ke browser.
10. **Apa hubungan path dan storage?** Path adalah alamat relatif file di dalam storage disk (`layanan/Xk3…9a.jpg` di disk `public` = `storage/app/public/layanan/Xk3…9a.jpg`). Path disimpan di database supaya file bisa ditemukan dan ditampilkan lagi.

**Apa yang berubah ketika Layanan NAKESA mulai memiliki gambar?** Request tidak hanya membawa teks tetapi juga file. Alurnya menjadi: Form (multipart) → Request → **Validasi file** → Controller → **Storage** (file fisik) → **Database** (path) → View membentuk URL dari path → gambar tampil di browser.

### Checklist Sprint 10

- [x] Migration image tersedia (kolom `gambar`, nullable)
- [x] Form menerima input file (`multipart/form-data`, `name="gambar"`)
- [x] File divalidasi (wajib, gambar JPG/PNG/WEBP, maks. 2048 KB)
- [x] File tersimpan di storage (`storage/app/public/layanan/`)
- [x] Path tersimpan di database (kolom `gambar`)
- [x] Image tampil di halaman (kolom Gambar di daftar Layanan + preview di Edit)
- [x] CRUD lama tetap berjalan (web dan REST API + JWT, semua test Week 9–11 lolos)
- [ ] Commit dan push dilakukan

### Catatan / batasan

- **Satu gambar per layanan.** Belum ada galeri, crop, atau resize otomatis; thumbnail di daftar hanya dikecilkan lewat CSS (`object-cover`).
- **Gambar tidak bisa dihapus tanpa diganti.** Di Edit, gambar hanya bisa diganti dengan file lain.
- **File di atas 8 MB** (batas `post_max_size` Laragon) membuat seluruh isi form tidak terkirim, sehingga Laravel menampilkan halaman "419 Page Expired", bukan pesan validasi. Untuk demo, pakai gambar 2–8 MB sebagai contoh file terlalu besar.
- Di REST API, update yang membawa file dikirim sebagai `POST /api/layanan/{id}` dengan field `_method=PUT`, karena PHP hanya membaca file dari request POST.
- Halaman web `/layanan` masih tanpa login (sama seperti Week 11).

**Referensi:** [Laravel 13 — File Storage](https://laravel.com/docs/13.x/filesystem), [Laravel 13 — Requests: Files](https://laravel.com/docs/13.x/requests#files), [Laravel 13 — Validation: File](https://laravel.com/docs/13.x/validation#rule-image), [PHP — Handling file uploads](https://www.php.net/manual/en/features.file-upload.php), [MDN — `<input type="file">`](https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input/file).

---

## Week 13 — CORS & API Integration (Sprint 11)

**Materi:** API integration (frontend → HTTP request → REST API → backend → JSON response), CORS dan origin (protocol + host + port, same-origin vs cross-origin), alasan browser memeriksa CORS, GET dengan Fetch API, POST data dari frontend, JWT pada request ke protected API (`Authorization: Bearer`), upload file dengan `FormData`, demo dan pengujian integrasi.
**Slide:** [`week13.html`](week13.html) (buka di browser). Di slide contohnya frontend PresidentKu di `http://localhost:3000` yang memanggil `/api/programs` di `http://localhost:8000`; di NAKESA padanannya adalah halaman frontend **Layanan & Harga** yang memanggil **`/api/layanan`** hasil Week 10–12.

| Contoh di slide (PresidentKu) | Di NAKESA |
|---|---|
| Frontend `http://localhost:3000` | Frontend NAKESA (folder utama) dijalankan `php -S localhost:3000 router.php`, halaman [`html/layanan-api.html`](../html/layanan-api.html) |
| Laravel API `http://localhost:8000` | `php artisan serve` di folder `laravel/` |
| `'allowed_origins' => ['http://localhost:3000']` | [`laravel/config/cors.php`](../laravel/config/cors.php): `http://localhost:3000` dan `http://127.0.0.1:3000` |
| `GET/POST/PUT/DELETE /api/programs` | `GET/POST/PUT/DELETE /api/layanan` |
| `renderProgramList(data.data)` | `renderList()` di [`js/pages/layanan-api.js`](../js/pages/layanan-api.js) |
| Login demo (token tiruan) | Login sungguhan `POST /api/login` → JWT dari Week 11 |
| Upload gambar program dengan `FormData` | Upload gambar layanan (Week 12) dengan `FormData` |

### Menjelaskan prosesnya

Week 9–12 membangun backend: database, CRUD, REST API, JWT, dan upload file. Sampai Week 12, REST API `/api/layanan` hanya dicoba dengan Postman. Week 13 menghubungkannya ke **frontend** yang berjalan di **origin lain**, sehingga NAKESA menjadi aplikasi full-stack:

```
FRONTEND  http://localhost:3000/html/layanan-api.html   (HTML + JavaScript, php -S localhost:3000 router.php)
   │  fetch('http://localhost:8000/api/layanan', { headers: { Authorization: 'Bearer <JWT>' } })
   ▼
BROWSER   origin halaman (:3000) ≠ origin API (:8000)  → request LINTAS ORIGIN
   │  method/header "tidak sederhana" (PUT, DELETE, Authorization, JSON) → kirim PREFLIGHT dulu:
   │  OPTIONS /api/layanan/5   Origin: http://localhost:3000   Access-Control-Request-Method: PUT
   ▼
LARAVEL   HandleCors (config/cors.php) → 204 + Access-Control-Allow-Origin: http://localhost:3000
   │  browser mengirim request aslinya → JwtMiddleware → Api\LayananController → Model → Database
   ▼
RESPONSE  JSON + Access-Control-Allow-Origin: http://localhost:3000
   ▼
BROWSER   header cocok → JavaScript boleh membaca response → response.json() → daftar layanan di layar
          header tidak ada/tidak cocok → response DIBLOKIR, fetch() gagal, error CORS di tab Console
```

**Origin** adalah gabungan **protocol + host + port**. `http://localhost:3000` dan `http://localhost:8000` hanya berbeda port, tetapi bagi browser keduanya origin berbeda (cross-origin). `http://localhost:3000` dan `http://127.0.0.1:3000` juga berbeda, karena host-nya berbeda.

**CORS bukan autentikasi dan bukan firewall.** Header CORS hanya dibaca browser. Postman dan curl tidak memeriksa CORS, jadi API tetap harus dilindungi JWT. Sebaliknya, request dari origin yang diizinkan tetap ditolak 401 kalau tidak membawa token.

| Perbandingan | Week 10–12 | Week 13 |
|---|---|---|
| Client API | Postman | Halaman frontend NAKESA di browser (+ Postman tetap bisa) |
| Origin client | — (Postman tidak punya origin) | `http://localhost:3000`, lintas origin dengan API di `:8000` |
| CORS | Bawaan Laravel: semua origin (`*`) | `config/cors.php`: hanya origin frontend NAKESA |
| Token JWT | Disalin manual ke Postman | Disimpan frontend setelah login, dikirim otomatis di setiap request |
| Data di layar | Response JSON mentah | Dibentuk jadi daftar layanan oleh JavaScript |

### Task 1 — Configure CORS

- Config: [`laravel/config/cors.php`](../laravel/config/cors.php), dibuat dengan `php artisan config:publish cors`, lalu origin `*` bawaan diganti daftar origin frontend. Middleware `HandleCors` sudah aktif bawaan Laravel 13, jadi tidak ada middleware yang perlu didaftarkan.

| Pengaturan | Isi di NAKESA | Alasan |
|---|---|---|
| [`paths`](../laravel/config/cors.php#L31) | `['api/*']` | Hanya REST API yang dipanggil dari origin lain. Halaman web `/layanan` dibuka dari origin Laravel sendiri. |
| [`allowed_methods`](../laravel/config/cors.php#L34) | `GET, POST, PUT, PATCH, DELETE, OPTIONS` | Semua method CRUD + preflight |
| [`allowed_origins`](../laravel/config/cors.php#L39) | `http://localhost:3000`, `http://127.0.0.1:3000` | Origin frontend saja. Bisa diubah lewat `CORS_ALLOWED_ORIGINS` di `.env` (dipisah koma). |
| [`allowed_headers`](../laravel/config/cors.php#L50) | `Accept, Authorization, Content-Type, X-Requested-With` | `Authorization` untuk JWT, `Content-Type` untuk body JSON |
| [`max_age`](../laravel/config/cors.php#L56) | `0` | Preflight dikirim setiap kali, supaya terlihat di tab Network saat demo |
| [`supports_credentials`](../laravel/config/cors.php#L59) | `false` | Login API memakai JWT di header, bukan cookie |

- Karena ada **dua** origin, Laravel tidak memasang satu origin tetap, tetapi **mengembalikan origin pengirim** kalau origin itu ada di daftar, ditambah header `Vary: Origin`. Origin lain (misalnya Live Server VS Code `http://127.0.0.1:5500`) tidak mendapat header `Access-Control-Allow-Origin`, sehingga browser memblokir response-nya.
- `.env.example` diberi `CORS_ALLOWED_ORIGINS`, dan `phpunit.xml` diberi nilai yang sama supaya test tidak bergantung pada `.env` di laptop.
- **Bukti di halaman:** kartu *Koneksi frontend → Laravel API* ([`checkCors()`](../js/pages/layanan-api.js#L102)) menampilkan origin frontend dan origin API, lalu mengirim `GET /api/layanan` tanpa token. Jawaban 401 yang **bisa dibaca** berarti CORS mengizinkan, dan badge berubah menjadi "CORS diizinkan". Dari origin yang tidak diizinkan, badge menjadi "Diblokir / tidak terhubung" dan tab Console menampilkan *"has been blocked by CORS policy: No 'Access-Control-Allow-Origin' header…"*.

### Task 2 — Consume Layanan API (di slide: Consume Program API)

Daftar layanan dibentuk dari JSON `GET /api/layanan`, bukan data hard-code di HTML/JavaScript.

- Client API: [`js/laravel-api.js`](../js/laravel-api.js), satu-satunya tempat yang memanggil `fetch()`:
  - [`API_BASE_URL`](../js/laravel-api.js#L14) = `http://localhost:8000/api`.
  - [`request()`](../js/laravel-api.js#L90) memasang `Accept: application/json` dan [`Authorization: Bearer <token>`](../js/laravel-api.js#L106), lalu membaca body dengan [`response.json()`](../js/laravel-api.js#L127).
  - [`listLayanan()`](../js/laravel-api.js#L190) mengembalikan `data` dari response (`{ message, data: [...] }`).
- Tampilan: [`loadLayanan()`](../js/pages/layanan-api.js#L187) → [`renderList()`](../js/pages/layanan-api.js#L204) → [`renderItem()`](../js/pages/layanan-api.js#L216) membuat kartu per layanan: gambar (`gambar_url` dari Week 12) atau "Belum ada gambar", nama, harga rupiah, durasi, dan deskripsi.
- Teks dari API dimasukkan lewat `textContent`, bukan `innerHTML`, sehingga nama layanan berisi `<script>` tampil sebagai teks biasa (aman dari XSS).
- **Login JWT dari frontend** ([`login()`](../js/laravel-api.js#L162)): form login mengirim `POST /api/login`. Token disimpan di `sessionStorage` bersama waktu kedaluwarsanya (`expires_in`), dan [`getSession()`](../js/laravel-api.js#L59) membuang token yang sudah kedaluwarsa.
- **State dan error ditangani:** saat memuat tampil spinner; daftar kosong menampilkan "Belum ada layanan"; server mati atau CORS menolak (fetch gagal tanpa response, [baris 114](../js/laravel-api.js#L114)) menampilkan petunjuk "Pastikan `php artisan serve` berjalan dan origin … diizinkan di `laravel/config/cors.php`". JavaScript memang tidak diberi tahu penyebab persisnya; detail CORS hanya ada di Console.

### Task 3 — Connect CRUD to Frontend

Setiap tombol di halaman memanggil endpoint REST API yang sesuai, lalu menampilkan pesan dari API.

| Aksi di halaman | Request | Body | Response yang ditangani |
|---|---|---|---|
| Buka halaman / ↻ Muat ulang | `GET /api/layanan` | — | 200 → daftar; 401 → kembali ke login |
| Isi form → **Simpan** | `POST /api/layanan` | JSON, atau `FormData` kalau ada gambar | 201 → toast + daftar dimuat ulang; 422 → pesan di bawah input |
| **Edit** → ubah → **Simpan** | `PUT /api/layanan/{id}` | JSON | 200 → toast; 422 → pesan per kolom; 404 → daftar dimuat ulang |
| **Edit** + pilih gambar baru → **Simpan** | `POST /api/layanan/{id}` + `_method=PUT` | `FormData` | 200 → gambar berganti |
| **Hapus** → konfirmasi | `DELETE /api/layanan/{id}` | — | 200 → toast "Layanan "…" berhasil dihapus."; 404 → daftar dimuat ulang |
| Keluar | — | — | Token dihapus dari `sessionStorage` |

- Fungsi client: [`createLayanan()`](../js/laravel-api.js#L195), [`updateLayanan()`](../js/laravel-api.js#L200), [`deleteLayanan()`](../js/laravel-api.js#L207). [`layananBody()`](../js/laravel-api.js#L143) memilih **JSON** (tanpa file, `Content-Type: application/json`) atau **FormData** (dengan file). Untuk FormData, header `Content-Type` sengaja tidak ditulis sendiri, karena browser yang mengisi `multipart/form-data; boundary=…` (anjuran slide 08).
- Update dengan gambar dikirim sebagai `POST` + [`_method=PUT`](../js/laravel-api.js#L152), karena PHP hanya membaca file dari request POST (sama seperti Postman di Week 12).
- Form: [submit](../js/pages/layanan-api.js#L285) memanggil create atau update; [`startEdit()`](../js/pages/layanan-api.js#L257) mengisi form dari data layanan dan menampilkan gambar saat ini; [`removeLayanan()`](../js/pages/layanan-api.js#L314) meminta konfirmasi lalu menghapus.
- **Validasi tetap di Laravel** (`LayananRequest`), tidak diduplikasi di JavaScript. Error 422 `{ errors: { nama: [...] } }` ditampilkan di bawah input yang bersangkutan oleh [`setFieldErrors()`](../js/pages/layanan-api.js#L65).
- **401** (token kedaluwarsa atau palsu): client [membuang token](../js/laravel-api.js#L132), lalu halaman kembali ke form login dengan pesan "API menolak token…" ([`handleUnauthorized()`](../js/pages/layanan-api.js#L179)).
- **Log request API** (panel di bawah halaman, [`addLog()`](../js/pages/layanan-api.js#L80)) mencatat method, URL, status, jenis body, pemakaian Bearer token, durasi, dan response JSON terakhir. Token di log dipotong, tidak ditampilkan utuh.

**Bukti otomatis:**

- [`laravel/tests/Feature/CorsTest.php`](../laravel/tests/Feature/CorsTest.php) berisi 8 test. Test mengirim header `Origin` seperti browser:
  - config hanya berisi origin frontend (bukan `*`);
  - preflight `OPTIONS` dari `localhost:3000` dan `127.0.0.1:3000` dijawab 204 dengan method dan header yang diizinkan;
  - origin lain (`:5173`, domain lain, `:8000`) tidak mendapat izin;
  - `GET` dengan token membawa JSON + `Access-Control-Allow-Origin` + `Vary: Origin`;
  - tanpa token tetap 401 (CORS bukan autentikasi);
  - alur CRUD lengkap (login → POST → PUT → upload `FormData` + `_method=PUT` → GET → DELETE) membawa header CORS;
  - response error 401, 404, dan 422 juga membawa header CORS;
  - halaman web `/layanan` dan request tanpa `Origin` (Postman) tidak berubah.
- [`tests/laravel-api.test.mjs`](../tests/laravel-api.test.mjs) berisi 18 unit test untuk `js/laravel-api.js` dengan `fetch` dan `sessionStorage` palsu: URL dan method setiap endpoint, header `Authorization`, JSON vs `FormData`, `_method=PUT`, token disimpan/kedaluwarsa/dibuang saat 401, error 422 per kolom, dan pesan saat fetch gagal (server mati/CORS).
- Total: `php artisan test` → 62 test (Week 9–13); `node --test "tests/**/*.test.mjs"` → 90 test.

### Cara menjalankan

Tidak ada paket Composer/npm baru dan tidak ada migration baru. Dibutuhkan **dua terminal**, karena frontend dan API memang berjalan di origin berbeda:

```bash
# Terminal 1 — Laravel API (port 8000)
cd laravel
php artisan config:clear   # hanya kalau pernah menjalankan config:cache
php artisan serve          # http://127.0.0.1:8000

# Terminal 2 — frontend NAKESA (port 3000), dari folder utama NAKESA
php -S localhost:3000 router.php
# buka http://localhost:3000/html/layanan-api.html
```

Syarat dari week sebelumnya: `composer install` + `php artisan jwt:secret` + `php artisan db:seed --class=UserSeeder` (Week 11), `php artisan migrate` + `php artisan storage:link` (Week 12).

- Kalau `composer install` gagal dengan pesan *"lcobucci/jwt requires ext-sodium"*, PHP yang dipakai (misalnya PHP XAMPP di macOS) tidak punya ekstensi `sodium`. Aktifkan `extension=sodium` di `php.ini`, atau jalankan `composer install` sekali dengan PHP lain yang punya `sodium`. Setelah `vendor/` lengkap, `php artisan serve` dan `php artisan test` tetap jalan dengan PHP XAMPP.
- `.env` tidak wajib diubah: tanpa `CORS_ALLOWED_ORIGINS`, origin bawaannya sudah `http://localhost:3000` dan `http://127.0.0.1:3000`.

### Cara mendemokan

Siapkan **browser** dengan **DevTools** terbuka (tab **Network** dan **Console**), **phpMyAdmin** (tabel `layanan`), **VS Code**, dan satu gambar JPG/PNG di bawah 2 MB. Urutan di bawah mengikuti 6 skenario demo di slide 10.

1. **CORS (Task 1):** buka `http://localhost:3000/html/layanan-api.html`.
   - Kartu Koneksi menampilkan origin frontend `http://localhost:3000`, Laravel API `http://localhost:8000/api`, dan badge "CORS diizinkan".
   - Di Network klik request `layanan`: Response Headers berisi `Access-Control-Allow-Origin: http://localhost:3000`.
   - Tunjukkan [`config/cors.php`](../laravel/config/cors.php) baris 39.
2. **JWT:** login dengan password salah → "Email atau password salah." Login `siti@nakesa.test` / `nakesa123` → daftar muncul.
   - Di Network: `POST /api/login` → `access_token`.
   - Request berikutnya membawa `Authorization: Bearer eyJ…`. Ada juga request `OPTIONS` (preflight) sebelum request yang memakai header `Authorization`.
3. **GET (Task 2):** daftar layanan sama dengan isi tabel `layanan` di phpMyAdmin.
   - Buka panel *Log request API*: `GET http://localhost:8000/api/layanan → 200` dan JSON-nya.
   - Tunjukkan [`listLayanan()`](../js/laravel-api.js#L190) dan [`renderItem()`](../js/pages/layanan-api.js#L216): tidak ada data hard-code.
4. **CREATE (Task 3):**
   - Tekan Simpan dengan form kosong → pesan 422 di bawah setiap input.
   - Isi form dan pilih gambar → Simpan → toast "Layanan berhasil ditambahkan." dan kartu baru dengan gambar. Log: `POST … FormData (nama, deskripsi, harga, durasi_menit, gambar) → 201`.
   - Refresh phpMyAdmin: baris baru ada.
5. **UPDATE:** Edit layanan tadi → ubah harga → Simpan → `PUT /api/layanan/{id} → 200`, harga di kartu berubah.
6. **DELETE:** Hapus → konfirmasi → `DELETE /api/layanan/{id} → 200`, kartu hilang, baris di phpMyAdmin hilang.
7. **Protected API:** di DevTools → Application → Session Storage, ubah satu huruf token `nakesa-laravel-jwt` → ↻ Muat ulang → `401 "Token is invalid."` → halaman kembali ke form login.
8. **CORS ditolak (pembanding):** jalankan frontend di port lain, `php -S localhost:3001 router.php`, lalu buka `http://localhost:3001/html/layanan-api.html`.
   - Badge menjadi "Diblokir / tidak terhubung".
   - Console: *"Access to fetch … from origin 'http://localhost:3001' has been blocked by CORS policy"*.
   - Di Postman, request yang sama tetap berhasil: CORS hanya berlaku di browser.
9. **Test:** `php artisan test` → 62 passed; `node --test "tests/**/*.test.mjs"` → 90 passed.

### Review (jawaban pertanyaan di slide)

1. **Apa itu CORS?** Cross-Origin Resource Sharing: mekanisme berbasis response header yang memberi tahu browser origin mana yang boleh membaca response. Di NAKESA: Laravel membalas `Access-Control-Allow-Origin: http://localhost:3000` untuk `/api/*`.
2. **Apa yang dimaksud origin?** Gabungan protocol, host, dan port, misalnya `http` + `localhost` + `3000`.
3. **Same-origin vs cross-origin?** Same-origin: protocol, host, dan port sama. Jika salah satu berbeda, request lintas origin. `http://localhost:3000` → `http://localhost:8000` adalah cross-origin karena port berbeda.
4. **Mengapa browser melakukan CORS check?** Browser menerapkan *same-origin policy* supaya JavaScript di satu situs tidak bisa membaca data situs lain (yang mungkin login sebagai pengguna). Untuk request lintas origin, browser baru memberikan response ke JavaScript kalau server mengizinkan lewat header CORS.
5. **Apa fungsi `fetch()`?** Mengirim HTTP request dari JavaScript dan menghasilkan Promise yang berisi response. Di NAKESA dipakai di [`request()`](../js/laravel-api.js#L90) untuk semua endpoint.
6. **Bagaimana frontend menerima JSON?** Dengan `response.json()`, yang mengubah body JSON menjadi object JavaScript, lalu `data` dipakai untuk membentuk daftar layanan di DOM.
7. **Bagaimana frontend mengirim POST?** Siapkan payload, `method: 'POST'`, header `Content-Type: application/json`, dan `body: JSON.stringify(data)`. Kalau ada file, body diganti `FormData` tanpa menulis `Content-Type`.
8. **Bagaimana JWT digunakan?** Frontend menerima `access_token` dari `POST /api/login`, menyimpannya, lalu mengirimnya di header `Authorization: Bearer <token>` pada setiap request ke `/api/layanan`. `JwtMiddleware` memeriksa token itu.
9. **Apa hubungan CORS dan API integration?** CORS menentukan apakah browser mengizinkan frontend membaca response API lintas origin. Tanpa konfigurasi CORS yang benar, API yang berfungsi di Postman tetap tidak bisa dipakai frontend di browser.
10. **Bagaimana frontend dan backend berkomunikasi?** Frontend mengirim HTTP request (method, URL endpoint, header, body) ke REST API. Backend memprosesnya (CORS → JWT → validasi → controller → database) dan mengembalikan response JSON beserta status code, lalu frontend memperbarui tampilan.

### Checklist Sprint 11

- [x] CORS dipahami dan dikonfigurasi (`config/cors.php`)
- [x] Origin frontend dikenali (`http://localhost:3000`, `http://127.0.0.1:3000`)
- [x] Frontend dapat mengakses API (badge "CORS diizinkan")
- [x] GET API berhasil
- [x] POST API berhasil (JSON dan `FormData` dengan gambar)
- [x] UPDATE API berhasil (`PUT`, dan `POST` + `_method=PUT` untuk gambar)
- [x] DELETE API berhasil
- [x] JSON response diproses (`response.json()`, error 401/404/422)
- [x] Data tampil di frontend (daftar dari API, bukan hard-code)
- [x] Login API berhasil
- [x] Bearer token digunakan
- [x] Protected API dapat diakses (tanpa token/token palsu → 401 → login lagi)
- [ ] Commit dan Push selesai

### Catatan / batasan

- **Token di `sessionStorage`.** Token hilang saat tab ditutup, tetapi bisa dibaca JavaScript di halaman yang sama, sehingga halaman harus bebas XSS. Karena itu semua teks dari API ditulis lewat `textContent`. Cara yang lebih aman (cookie `HttpOnly` + `supports_credentials` + CSRF) di luar materi slide.
- **Logout hanya di sisi frontend.** Token dihapus dari browser, tetapi tetap sah sampai kedaluwarsa (60 menit), karena belum ada endpoint logout/blacklist (sama seperti Week 11).
- **Halaman ini terpisah dari aplikasi NAKESA Week 1–7.** Aplikasi lama (`html/*.html`) masih memakai backend PHP `api/*.php` dengan session; data di halaman Layanan lama (`services.html`) bukan tabel `layanan` Laravel. Menu aplikasi lama tidak diubah.
- **`max_age` = 0** supaya preflight terlihat saat demo. Untuk produksi sebaiknya diisi (misalnya `600`) supaya browser tidak mengirim `OPTIONS` sebelum setiap request.
- **Alamat API ditulis tetap** (`http://localhost:8000/api` di `js/laravel-api.js`). `php artisan serve` mendengarkan di `127.0.0.1:8000`, dan browser mengarahkan `localhost` ke alamat yang sama. Kalau port API diganti, ubah `API_BASE_URL`; kalau frontend dibuka dari origin lain (misalnya Live Server `:5500`), tambahkan origin itu ke `CORS_ALLOWED_ORIGINS`.
- Console menampilkan peringatan "cdn.tailwindcss.com should not be used in production", sama seperti halaman NAKESA lain sejak Week 3.

**Referensi:** [MDN — Cross-Origin Resource Sharing (CORS)](https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS), [MDN — Same-origin policy](https://developer.mozilla.org/en-US/docs/Web/Security/Same-origin_policy), [MDN — Using the Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch), [MDN — FormData](https://developer.mozilla.org/en-US/docs/Web/API/FormData), [Laravel 13 — CORS](https://laravel.com/docs/13.x/routing#cors), [fruitcake/php-cors](https://github.com/fruitcake/php-cors).

---

## Week 14 — SEO & Frontend Optimization (Sprint 12)

**Materi:** cara kerja search engine (crawling → indexing → ranking), metadata (`<title>` dan meta description), hierarki heading dan semantic HTML, URL yang deskriptif, optimasi gambar dan alt text, technical SEO (`sitemap.xml`, `robots.txt`, canonical, HTTPS), performa frontend (Core Web Vitals: LCP, INP, CLS), dan audit SEO sebelum halaman dinyatakan siap.
**Slide:** [`week14.html`](week14.html) (buka di browser). Di slide contohnya *halaman program PresidentKu*; di NAKESA padanannya adalah halaman publik **Layanan & Harga** di `/layanan/`, yang datanya diambil dari REST API Laravel.

| Contoh di slide (PresidentKu) | Di NAKESA |
|---|---|
| Halaman program (`/program/pendidikan`) | Halaman publik Layanan & Harga: [`layanan/index.html`](../layanan/index.html) → `http://localhost:3000/layanan/` |
| Data program dari API | `GET /api/layanan-publik` ([`LayananPublikController`](../laravel/app/Http/Controllers/Api/LayananPublikController.php)), tanpa login |
| `<title>Program Pendidikan \| PresidentKu</title>` | `<title>Layanan & Harga Praktik Kesehatan \| NAKESA</title>` |
| H1 Program → H2 Program Pendidikan → H3 Beasiswa | H1 Layanan & Harga Praktik → H2 Daftar layanan → H3 nama tiap layanan |
| `<img src="gedung.webp" alt="…" loading="lazy">` | Gambar layanan Week 12: `alt`, `width`/`height`, `loading="lazy"` |
| `sitemap.xml`, `robots.txt`, canonical, HTTPS | [`sitemap.xml`](../sitemap.xml), [`robots.txt`](../robots.txt), [`laravel/public/robots.txt`](../laravel/public/robots.txt), `<link rel="canonical">`; HTTPS saat deployment (Week 15) |

### Menjelaskan prosesnya

Sampai Week 13, semua halaman Layanan NAKESA adalah halaman **kerja staf**: halaman admin Laravel `/layanan` dan halaman frontend `html/layanan-api.html` yang baru menampilkan data setelah login JWT. Search engine tidak bisa login, jadi tidak ada satu pun halaman Layanan yang bisa ditemukan calon pasien di hasil pencarian.

Week 14 menambahkan **satu halaman publik** yang bisa dibaca siapa saja, lalu mengoptimalkannya mengikuti checklist slide:

```
CRAWLING   search engine membaca robots.txt → menemukan http://localhost:3000/layanan/ dari sitemap.xml
           dan dari link di Beranda (html/index.html)
   ▼
HALAMAN    layanan/index.html: <title>, meta description, canonical, H1/H2, header/nav/main/section/footer
           (semua ini sudah ada di HTML, sebelum JavaScript berjalan)
   ▼
DATA       js/pages/layanan-publik.js → GET http://localhost:8000/api/layanan-publik (tanpa token, CORS Week 13)
           → setiap layanan menjadi <article id="slug"> berisi <h3>, gambar (alt, width/height, lazy), harga, durasi
   ▼
INDEXING   search engine yang menjalankan JavaScript melihat daftar layanan lengkap;
           halaman staf (layanan-api.html, admin Laravel) ditandai noindex supaya tidak ikut muncul
```

Tiga istilah dari slide 02 yang perlu dibedakan:

| Tahap | Artinya | Di NAKESA |
|---|---|---|
| Crawling | Search engine menemukan dan membuka URL | `robots.txt` mengizinkan, `sitemap.xml` dan link Beranda memberi tahu alamatnya |
| Indexing | Isi halaman dipahami dan disimpan | `<title>`, description, heading, dan isi kartu layanan; halaman staf `noindex` |
| Ranking | Halaman dinilai relevan untuk sebuah pencarian | Konten yang jelas (layanan, harga, durasi), halaman cepat dan stabil (Core Web Vitals) |

Halaman yang di-crawl belum tentu terindeks, dan yang terindeks belum tentu mendapat ranking tinggi (slide 02).

**Kenapa endpoint baru, bukan `/api/layanan`?** `/api/layanan` dilindungi JWT sejak Week 11 dan dipakai untuk tambah/ubah/hapus. Daftar layanan dan harga memang informasi untuk umum, jadi dibuat endpoint baca-saja yang terbuka: [`GET /api/layanan-publik`](../laravel/routes/api.php#L39). Endpoint ini hanya mengirim kolom publik (tanpa path file, tanpa `created_at`/`updated_at`), hanya menerima GET, dan dibatasi 60 request per menit per IP (`throttle:60,1`). Endpoint lama tetap wajib token.

| Perbandingan | Week 13 (`html/layanan-api.html`) | Week 14 (`/layanan/`) |
|---|---|---|
| Untuk siapa | Staf (login JWT) | Pasien dan search engine (tanpa login) |
| Data | `GET /api/layanan` + token | `GET /api/layanan-publik` tanpa token, baca saja |
| URL | `/html/layanan-api.html` | `/layanan/` (deskriptif, `/layanan` diarahkan 301) |
| Diindeks search engine | Tidak (`noindex`) | Ya (`index, follow`, ada di `sitemap.xml`) |
| CSS | Tailwind CDN (dikompilasi di browser) | CSS biasa (`css/index.css` + `css/layanan.css`) |

### Task 1 — Perbaiki title dan meta description

- [`layanan/index.html` baris 11](../layanan/index.html#L11): `<title>Layanan & Harga Praktik Kesehatan | NAKESA</title>`, 42 karakter: topik halaman di depan, nama situs di belakang, dan tidak sama dengan title halaman lain.
- [Baris 12](../layanan/index.html#L12): meta description 157 karakter yang merangkum isi halaman (jenis layanan, tarif, dan durasi), di bawah batas yang biasanya terlihat utuh di hasil pencarian.
- [Baris 22](../layanan/index.html#L22): tag Open Graph (`og:title`, `og:description`, `og:url`) untuk pratinjau saat link dibagikan, misalnya di WhatsApp.
- Contoh snippet di hasil pencarian (slide 03):

```
localhost:3000 › layanan
Layanan & Harga Praktik Kesehatan | NAKESA
Daftar layanan dan harga praktik NAKESA: periksa kehamilan, KB, imunisasi anak, periksa bayi dan balita,
serta nifas. Lihat tarif dan durasi sebelum booking.
```

Seperti catatan di slide, ini hanya contoh: search engine bisa memilih snippet sendiri.

### Task 2 — Rapikan heading dan semantic HTML

```
<header>   logo + <nav aria-label="Navigasi utama"> (Beranda · Layanan · Cara booking)
<main>
  <section>  <nav class="breadcrumb">  Beranda › Layanan
             H1  Layanan & Harga Praktik
  <section>  H2  Daftar layanan
             <ul> <li><article id="periksa-kehamilan">  H3 Periksa Kehamilan  … </article></li> …
  <section>  H2  Tiga langkah memesan layanan
             <ol> H3 Pilih layanan · H3 Pilih jadwal · H3 Datang sesuai jadwal
</main>
<footer>   <nav aria-label="Link footer">
```

- Tepat **satu H1** ([baris 83](../layanan/index.html#L83)), lalu H2 per bagian dan H3 per layanan, tanpa melompati tingkat.
- [`<header>` baris 44](../layanan/index.html#L44), [`<main>` baris 73](../layanan/index.html#L73), [`<section>` daftar baris 92](../layanan/index.html#L92), [`<footer>` baris 126](../layanan/index.html#L126). Tidak ada struktur halaman yang hanya terdiri dari `<div>`.
- Setiap layanan adalah [`<article aria-labelledby="slug-judul">`](../js/pages/layanan-publik.js#L30) dengan harga dan durasi dalam `<dl>` (pasangan label → nilai).
- Breadcrumb ([baris 77](../layanan/index.html#L77)) dan `aria-current="page"` menunjukkan posisi halaman. Link "Langsung ke daftar layanan" membantu pengguna keyboard dan pembaca layar.

### Task 3 — Gunakan URL yang deskriptif

- Halaman ada di folder [`layanan/index.html`](../layanan/index.html), jadi alamatnya `http://localhost:3000/layanan/`: huruf kecil, satu kata yang menjelaskan isi, tanpa `.html` dan tanpa parameter seperti `?page=3`.
- [`router.php` baris 18](../router.php#L18): `/layanan` (tanpa garis miring) diarahkan **301 Moved Permanently** ke `/layanan/`, supaya satu halaman hanya punya satu alamat (slide 05: "gunakan redirect saat URL berubah"). Alamat yang sama dipakai di `<link rel="canonical">` dan `sitemap.xml`.
- Setiap layanan punya **slug** dari namanya: `Str::slug()` di [`LayananPublikController` baris 25](../laravel/app/Http/Controllers/Api/LayananPublikController.php#L25) dan [`slugify()`](../js/layanan-publik.js#L17) di frontend. "Periksa Bayi & Balita" → `periksa-bayi-balita`, dipakai sebagai `id` kartu, sehingga `http://localhost:3000/layanan/#periksa-bayi-balita` langsung menuju kartu itu ([`scrollIntoView`](../js/pages/layanan-publik.js#L93)) dan kartunya diberi garis oranye (`:target`).

### Task 4 — Optimalkan gambar dan alt text

Gambar layanan berasal dari upload Week 12 (`gambar_url`). Atributnya diatur [`toKartu()`](../js/layanan-publik.js#L39):

| Optimasi | Isi | Alasan |
|---|---|---|
| `alt` | `Gambar layanan Periksa Kehamilan` ([baris 52](../js/layanan-publik.js#L52)) | Gambar memberi informasi, jadi alt-nya deskriptif; layanan tanpa gambar menampilkan kotak "Belum ada gambar" |
| `width="480" height="360"` | [`UKURAN_GAMBAR`](../js/layanan-publik.js#L11), rasio 4:3, ditambah [`aspect-ratio: 4 / 3`](../css/layanan.css#L39) | Browser menyiapkan ruang gambar sebelum file selesai diunduh, jadi layout tidak bergeser (CLS) |
| `loading` | 2 gambar pertama `eager` (yang pertama `fetchpriority="high"`), sisanya `lazy` ([`GAMBAR_LANGSUNG`](../js/layanan-publik.js#L14)) | Gambar yang langsung terlihat dimuat duluan; gambar di bawah baru diunduh saat hampir terlihat |
| `decoding="async"` | [`renderKartu()`](../js/pages/layanan-publik.js#L30) | Gambar didekode tanpa menahan tampilan teks |
| Gambar gagal dimuat | Diganti kotak "Gambar tidak tersedia" | Tidak ada ikon gambar rusak (misalnya `storage:link` belum dibuat) |
| Format | Upload sudah dibatasi JPG/PNG/**WEBP** maks. 2 MB (Week 12) | WEBP biasanya jauh lebih kecil untuk kualitas yang sama |

### Task 5 — Periksa sitemap, robots.txt, canonical, HTTPS

| Komponen | File | Isi |
|---|---|---|
| `sitemap.xml` | [`sitemap.xml`](../sitemap.xml) | 2 halaman publik: Beranda (`/html/index.html`) dan `/layanan/`. Halaman yang butuh login sengaja tidak dicantumkan. |
| `robots.txt` frontend | [`robots.txt`](../robots.txt) | `Allow: /`, `Disallow: /api/` (backend PHP lama), dan `Sitemap: http://localhost:3000/sitemap.xml` |
| `robots.txt` Laravel | [`laravel/public/robots.txt`](../laravel/public/robots.txt) | `Disallow: /` untuk backend, kecuali `Allow: /api/layanan-publik` dan `/storage/layanan/`: halaman publik butuh data dan gambar dari sana untuk ditampilkan |
| Canonical | [`layanan/index.html` baris 16](../layanan/index.html#L16), [`html/index.html`](../html/index.html) | Alamat utama setiap halaman publik, sama dengan `<loc>` di sitemap |
| `noindex` | [`html/layanan-api.html` baris 9](../html/layanan-api.html#L9), [`laravel/resources/views/layouts/app.blade.php` baris 8](../laravel/resources/views/layouts/app.blade.php#L8) | Halaman kerja staf dan admin tidak muncul di hasil pencarian |
| HTTPS | — | Di laptop masih `http://localhost`. Saat deployment (Week 15), canonical, sitemap, dan robots diganti ke domain `https://`, dan HTTP diarahkan ke HTTPS. |

- `robots.txt` hanya instruksi untuk crawler yang patuh, **bukan pengaman** (slide 07). Data tetap dilindungi JWT.
- **Temuan keamanan saat audit:** `php -S localhost:3000 router.php` dari Week 13 ternyata ikut melayani `http://localhost:3000/laravel/.env` (berisi `APP_KEY`, `JWT_SECRET`, password database) dan `/.git/config`. [`router.php` baris 11](../router.php#L11) sekarang juga memblokir folder `laravel/` dan semua file/folder berawalan titik (404). Laravel tetap dibuka lewat `php artisan serve` di port 8000.

### Task 6 — Uji performa halaman

Optimasi performa yang dipasang:

- **Tanpa Tailwind CDN.** Halaman lain memuat `cdn.tailwindcss.com`, yang menyusun CSS di browser setiap halaman dibuka. Halaman publik memakai CSS biasa yang sudah jadi ([`css/index.css`](../css/index.css) dari Beranda + [`css/layanan.css`](../css/layanan.css)), sehingga tidak ada JavaScript besar sebelum halaman tampil.
- **Script `type="module"`** ([baris 38](../layanan/index.html#L38)) otomatis `defer`: HTML digambar dulu, JavaScript jalan setelahnya.
- **`preconnect` ke Laravel API** ([baris 32](../layanan/index.html#L32)) dan server font: koneksi dibuka lebih awal, sebelum `fetch()` dijalankan.
- **Kerangka 3 kartu** ([baris 100](../layanan/index.html#L100)) dengan ukuran sama dengan kartu asli, ditambah ukuran gambar tetap: saat data datang, isi halaman tidak meloncat (CLS).
- **Cache jawaban API 60 detik** ([`Cache-Control: public, max-age=60`](../laravel/app/Http/Controllers/Api/LayananPublikController.php#L36)): membuka halaman lagi dalam semenit tidak perlu bertanya ke server.
- **Kontras warna** teks abu-abu di bagian Cara booking dan footer dinaikkan dari 4,3:1 menjadi 5,6:1 ([`css/layanan.css` baris 12](../css/layanan.css#L12)), memenuhi WCAG AA.

Hasil **Lighthouse** di laptop (Chrome DevTools → tab Lighthouse → Mode *Navigation*, Device *Mobile*, jendela **Incognito** supaya ekstensi Chrome tidak ikut memperlambat; Laravel API dan MySQL Laragon berjalan, 15 Desember 2026):

| Halaman | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Week 13 `html/layanan-api.html` (halaman staf) | 68 | 95 | 96 | 63 |
| **Week 14 `/layanan/`** (halaman publik) | **91** | **100** | **100** | **100** |

| Metrik | Week 13 `layanan-api.html` | Week 14 `/layanan/` |
|---|---|---|
| First Contentful Paint (teks pertama tampil) | 3,1 s 🔴 | **1,4 s** 🟢 |
| Largest Contentful Paint (konten utama tampil) | 3,5 s 🟠 | 3,4 s 🟠 |
| Total Blocking Time (halaman "macet" karena JavaScript; wakil INP di Lighthouse, karena INP butuh interaksi nyata) | 🔴 buruk | 🟢 baik |
| Cumulative Layout Shift (layout bergeser) | — | 🟢 baik |

- **SEO 63 → 100:** halaman staf memang sengaja `noindex` (tidak untuk hasil pencarian), sedangkan halaman publik lolos semua pemeriksaan SEO Lighthouse (title, description, canonical, link yang bisa di-crawl, `robots.txt` valid, dll.).
- **First Contentful Paint 3,1 s → 1,4 s** dan Total Blocking Time merah → hijau: dampak terbesar dari membuang Tailwind CDN (CSS tidak lagi disusun JavaScript di browser).
- **Largest Contentful Paint masih ±3,4 s (oranye).** Elemen terbesarnya adalah gambar kartu pertama, dan gambar itu baru diketahui alamatnya setelah `fetch()` ke API selesai (data dirender JavaScript). Perbaikan berikutnya, di luar materi minggu ini: mengecilkan/mengubah gambar ke WEBP, atau merender data di server.
- Angka Lighthouse berubah sedikit di setiap pengukuran, tergantung kondisi laptop. Pengukuran di jendela biasa (dengan ekstensi aktif) memberi Performance 89 untuk `/layanan/` dan 63 untuk halaman yang salah dibuka, sehingga yang dicatat adalah hasil Incognito.

**Bukti otomatis:**

- [`tests/seo.test.mjs`](../tests/seo.test.mjs) berisi 13 test, mengikuti audit slide 09:
  - title unik dan relevan (30–60 karakter) dan description 70–160 karakter;
  - `lang`, viewport, canonical, `index, follow`;
  - tepat satu H1 lalu H2/H3; `header`, `nav`, `main`, `section`, `footer`, breadcrumb;
  - tanpa Tailwind CDN, script module, `preconnect`; kerangka kartu;
  - `noindex` di halaman staf; link dari Beranda;
  - `robots.txt` (Allow, Sitemap) dan `sitemap.xml` (XML valid, hanya halaman publik, sama dengan canonical);
  - `router.php` dijalankan sungguhan: `/layanan` → 301, `/layanan/` → 200, `/laravel/.env.example`, `/.git/config`, `/app/`, `/data/` → 404.
- [`tests/layanan-publik.test.mjs`](../tests/layanan-publik.test.mjs) berisi 7 test: `slugify()`, `durasiText()`, `toKartu()` (alt, width/height 4:3, eager/lazy, tanpa gambar), dan `listLayananPublik()` tanpa header `Authorization`.
- [`laravel/tests/Feature/LayananPublikTest.php`](../laravel/tests/Feature/LayananPublikTest.php) berisi 9 test: tanpa token 200, hanya kolom publik, slug, urutan, POST/PUT/PATCH/DELETE → 405 dan `/api/layanan` tetap 401, CORS untuk `localhost:3000`, `Cache-Control`, throttle (request ke-61 → 429), isi `laravel/public/robots.txt`, dan `noindex` di halaman admin.
- Total: `php artisan test` → 71 test (Week 9–14); `node --test "tests/**/*.test.mjs"` → 110 test.

### Cara menjalankan

Tidak ada paket Composer/npm baru dan tidak ada migration baru. Dua terminal, sama seperti Week 13:

```bash
# Terminal 1 — Laravel API (port 8000)
cd laravel
php artisan serve

# Terminal 2 — frontend NAKESA (port 3000), dari folder utama NAKESA
php -S localhost:3000 router.php
# buka http://localhost:3000/layanan/
```

Syarat dari week sebelumnya tetap berlaku: `composer install`, `php artisan jwt:secret`, `php artisan db:seed --class=UserSeeder` (Week 11), `php artisan migrate`, `php artisan storage:link` (Week 12).

### Cara mendemokan

Siapkan **Chrome** dengan **DevTools** terbuka, **VS Code**, dan tab kedua berisi `http://localhost:3000/html/layanan-api.html` sebagai pembanding.

1. **URL (Task 3):** ketik `http://localhost:3000/layanan` → alamat berubah sendiri menjadi `/layanan/` (tab Network: `301` → `200`). Klik link "Layanan & Harga" di Beranda: halaman yang sama.
2. **Data dari API tanpa login:** daftar layanan dengan gambar tampil tanpa login. Network: `GET http://localhost:8000/api/layanan-publik → 200`, tanpa header `Authorization`, dengan `Cache-Control: max-age=60, public`. Bandingkan dengan isi tabel `layanan` di phpMyAdmin.
3. **Metadata (Task 1):** klik kanan → *View page source* (Ctrl+U): baris 11–22 berisi title, description, robots, canonical, dan Open Graph. Judul tab browser = title.
4. **Struktur (Task 2):** DevTools → Elements, tunjukkan `header` → `nav` → `main` → `section` → `article` → `footer`, satu `h1`, dan `h3` per layanan.
5. **Gambar (Task 4):** inspect satu gambar: `alt="Gambar layanan …"`, `width="480" height="360"`, `loading="lazy"` mulai kartu ketiga. Network → filter *Img*, gulir pelan-pelan: gambar di bawah baru diunduh saat mendekati layar.
6. **Slug:** buka `http://localhost:3000/layanan/#nifas` → halaman langsung menuju kartu Nifas yang bergaris oranye.
7. **Technical SEO (Task 5):** buka `http://localhost:3000/robots.txt`, `http://localhost:3000/sitemap.xml`, dan `http://localhost:8000/robots.txt`. Di tab `layanan-api.html`, View source: `<meta name="robots" content="noindex, nofollow">`. Buka `http://localhost:3000/laravel/.env` → 404 (sebelumnya terbuka).
8. **Performa (Task 6):** DevTools → Lighthouse → Mobile → *Analyze page load* untuk `/layanan/`, lalu untuk `html/layanan-api.html`. Pakai jendela Incognito (Ctrl+Shift+N) dan bandingkan dengan tabel di Task 6.
9. **Test:** `php artisan test` → 71 passed; `node --test "tests/**/*.test.mjs"` → 110 passed.

### Audit SEO (checklist slide 09)

Slide Week 14 tidak memuat pertanyaan review; sebagai gantinya, audit halaman `/layanan/` mengikuti checklist slide 09:

| Item audit | Status | Bukti |
|---|---|---|
| Title unik dan relevan | ✅ | "Layanan & Harga Praktik Kesehatan \| NAKESA" (42 karakter), beda dari halaman lain |
| Meta description sesuai konten | ✅ | 157 karakter tentang layanan, tarif, dan durasi |
| Heading terstruktur | ✅ | 1× H1 → H2 Daftar layanan / Cara booking → H3 per layanan dan per langkah |
| Semantic HTML digunakan | ✅ | `header`, `nav` (utama, breadcrumb, footer), `main`, `section`, `article`, `dl`, `ol`, `footer` |
| URL mudah dibaca | ✅ | `/layanan/`, `#periksa-bayi-balita`; `/layanan` → 301 |
| Alt text gambar tersedia | ✅ | `alt="Gambar layanan <nama>"`; tanpa gambar → kotak teks |
| Sitemap & robots.txt diperiksa | ✅ | `sitemap.xml`, `robots.txt` frontend dan Laravel |
| Canonical & HTTPS diperiksa | ✅ / ⏭️ | Canonical ada; HTTPS menunggu deployment Week 15 |
| Gambar dan aset dioptimalkan | ✅ | width/height, lazy, eager untuk gambar pertama, tanpa Tailwind CDN, cache API 60 detik |
| Performa diuji | ✅ | Lighthouse Incognito: Performance 68 → 91, SEO 63 → 100, FCP 3,1 s → 1,4 s (tabel di Task 6) |

**Apa yang berubah ketika halaman Layanan NAKESA dioptimalkan untuk SEO?** Sebelumnya data layanan hanya bisa dilihat staf yang login, di halaman yang tidak punya alamat publik. Sekarang ada halaman `/layanan/` yang bisa ditemukan (sitemap, robots, link dari Beranda), dipahami (title, description, heading, semantic HTML, alt), dan dibuka dengan cepat dan stabil (CSS tanpa CDN, ukuran gambar tetap, lazy loading). Halaman staf ditandai `noindex`, sehingga yang muncul di hasil pencarian hanya halaman untuk pasien.

### Definition of Done Sprint 12

- [x] Metadata sesuai isi halaman
- [x] Struktur HTML dapat ditinjau (heading dan semantic HTML)
- [x] Halaman program (Layanan) menggunakan data API (`GET /api/layanan-publik`)
- [x] Aset dan performa telah diperiksa (Lighthouse)
- [ ] Perubahan sudah di-commit dan di-push

### Catatan / batasan

- **Data dirender JavaScript.** Search engine modern menjalankan JavaScript sebelum mengindeks, tetapi prosesnya bisa lebih lambat daripada HTML yang sudah berisi data. Title, description, heading, dan teks pengantar sudah ada di HTML tanpa JavaScript, dan `<noscript>` memberi pesan kalau JavaScript mati.
- **Belum ada halaman detail per layanan.** Setiap layanan punya alamat `#slug` di satu halaman, bukan halaman sendiri (misalnya `/layanan/nifas/`), karena frontend ini berupa file statis tanpa server render.
- **Alamat masih `localhost`.** Canonical, sitemap, dan `robots.txt` memakai `http://localhost:3000`; diganti domain `https://` saat deployment (Week 15).
- **Gambar tidak diubah ke WEBP otomatis.** Upload sudah menerima WEBP, tetapi gambar JPG/PNG disimpan apa adanya. Konversi atau resize otomatis membutuhkan ekstensi GD/Imagick.
- **`/api/layanan-publik` terbuka untuk umum.** Isinya memang informasi publik dan hanya bisa dibaca; throttle 60 request per menit membatasi penyalahgunaan.
- Halaman staf dan halaman lain NAKESA (Week 1–13) masih memakai Tailwind CDN; optimasi Week 14 difokuskan pada halaman publik.
- **`check-refs.mjs` disesuaikan:** slide `week14.html` berisi contoh kode `src="gedung.webp"` sebagai teks, jadi file slide `Weekly Task/weekN.html` tidak ikut diperiksa. Pengecekan folder `View/` juga kini mengenali path Windows (`php\View\…`), sehingga `node .github/scripts/check-refs.mjs` di laptop Windows tidak lagi salah melaporkan `practice-page.php`.

**Referensi:** [Google Search Central — SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide), [Google — Title links](https://developers.google.com/search/docs/appearance/title-link), [Google — Meta description / snippets](https://developers.google.com/search/docs/appearance/snippet), [Google — Canonical URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls), [Google — robots.txt](https://developers.google.com/search/docs/crawling-indexing/robots/intro), [Google — Sitemaps](https://developers.google.com/search/docs/crawling-indexing/sitemaps/overview), [Google — JavaScript SEO basics](https://developers.google.com/search/docs/crawling-indexing/javascript/javascript-seo-basics), [web.dev — Core Web Vitals](https://web.dev/articles/vitals), [web.dev — Browser-level image lazy loading](https://web.dev/articles/browser-level-image-lazy-loading), [MDN — `<img>`](https://developer.mozilla.org/en-US/docs/Web/HTML/Element/img), [WCAG 2.2 — Contrast (Minimum)](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html).
