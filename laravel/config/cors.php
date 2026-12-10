<?php

/*
|--------------------------------------------------------------------------
| Week 13 · Task 01 — Configure CORS (Cross-Origin Resource Sharing)
|--------------------------------------------------------------------------
|
| Frontend NAKESA (html/layanan-api.html) berjalan di origin http://localhost:3000,
| sedangkan REST API Laravel berjalan di http://localhost:8000. Port-nya berbeda, jadi
| bagi browser keduanya CROSS-ORIGIN. Browser hanya mengizinkan JavaScript di :3000
| membaca response dari :8000 kalau response itu membawa header
|   Access-Control-Allow-Origin: http://localhost:3000
|
| Header itu ditambahkan middleware global Illuminate\Http\Middleware\HandleCors
| (sudah aktif bawaan Laravel 13) berdasarkan file ini. File ini dibuat dengan
|   php artisan config:publish cors
| lalu origin "*" bawaan Laravel diganti daftar origin frontend NAKESA saja.
|
| CORS BUKAN autentikasi: request dari origin yang diizinkan tetap wajib membawa JWT
| (Authorization: Bearer <token>) untuk /api/layanan. CORS juga tidak memblokir Postman/curl,
| karena yang memeriksa header CORS adalah browser, bukan server.
|
| Dokumentasi: https://laravel.com/docs/13.x/routing#cors
|
*/

return [

    // Hanya route REST API (/api/...) yang diberi header CORS. Halaman web /layanan tidak perlu,
    // karena dibuka langsung dari origin Laravel sendiri (same-origin).
    'paths' => ['api/*'],

    // Method yang dipakai frontend: GET (daftar), POST (tambah, login, upload), PUT/PATCH (edit), DELETE (hapus).
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    // Origin frontend yang boleh membaca response API. Origin = protocol + host + port.
    // localhost dan 127.0.0.1 dianggap origin BERBEDA oleh browser, jadi keduanya ditulis.
    // Bisa diganti lewat .env, dipisah koma: CORS_ALLOWED_ORIGINS=http://localhost:3000,http://127.0.0.1:3000
    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000,http://127.0.0.1:3000')),
    ))),

    'allowed_origins_patterns' => [],

    // Header yang boleh dikirim frontend:
    //   Authorization  → JWT (Bearer token) dari Week 11
    //   Content-Type   → application/json saat mengirim JSON
    //   Accept         → minta jawaban JSON
    'allowed_headers' => ['Accept', 'Authorization', 'Content-Type', 'X-Requested-With'],

    'exposed_headers' => [],

    // Lama (detik) browser boleh mengingat hasil preflight OPTIONS. 0 = selalu preflight,
    // supaya request OPTIONS terlihat setiap kali di tab Network saat demo.
    'max_age' => 0,

    // false: frontend tidak mengirim cookie ke API. Login API memakai JWT di header, bukan cookie session.
    'supports_credentials' => false,

];
