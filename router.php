<?php
// Router untuk server bawaan PHP. Jalankan dari folder proyek:
//   php -S localhost:8000 router.php
// Week 13 (CORS & API Integration): Laravel memakai port 8000, jadi frontend dijalankan di port 3000:
//   php -S localhost:3000 router.php   → http://localhost:3000/html/layanan-api.html
// Folder app/ (kode & data contoh) dan data/ (akun, pasien, …) tidak boleh dibuka dari browser,
// karena berisi hash kata sandi dan data pasien. File lain dilayani seperti biasa.
// Week 14: folder laravel/ (berisi .env dengan APP_KEY, JWT_SECRET, dan password database) dan file/folder
// berawalan titik (.git, .env) juga tidak boleh dibuka; Laravel punya server sendiri di port 8000.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
if (preg_match('#(^|/)(app|data|laravel)(/|$)#', $path) || preg_match('#(^|/)\.#', $path)) {
    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
    return true;
}
// Week 14 · URL deskriptif: halaman publik Layanan & Harga ada di /layanan/ (folder layanan/index.html).
// Satu halaman = satu alamat: /layanan (tanpa garis miring) diarahkan permanen (301) ke /layanan/.
if ($path === '/layanan') {
    header('Location: /layanan/', true, 301);
    return true;
}
return false;
