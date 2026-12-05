<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Week 10 · Task 02 — Add Request & Validation.
// Aturan validasi Layanan dikumpulkan di satu class Request, lalu dipakai bersama oleh:
//   - LayananController (halaman web): store() dan update()
//   - Api\LayananController (REST API): store() dan update()
// Laravel menjalankan validasi ini SEBELUM method controller dipanggil.
//   Valid       → controller jalan, data masuk database lewat $request->validated().
//   Tidak valid → controller tidak dijalankan, database tidak tersentuh:
//                 halaman web kembali ke form dengan pesan error, API membalas JSON 422.
class LayananRequest extends FormRequest
{
    /**
     * Hak akses tidak dicek di sini. Di API, request tanpa JWT yang sah sudah ditolak JwtMiddleware (Week 11)
     * sebelum sampai ke sini; halaman web /layanan belum memakai login.
     */
    public function authorize(): bool
    {
        return true;
    }

    /** Aturan per kolom. */
    public function rules(): array
    {
        // PATCH (API) boleh mengirim sebagian kolom saja, misalnya hanya harga.
        // Create (POST) dan Update lengkap (PUT) tetap wajib mengisi semua kolom.
        $wajib = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        // Week 12 · Task 03 — Add File Validation (slide: 'image' => 'required|image|max:2048').
        // Tambah layanan di halaman web WAJIB memilih gambar. Saat Edit boleh kosong (gambar lama dipakai),
        // dan di REST API boleh kosong supaya client JSON Week 10–11 (Postman) tetap berjalan.
        $gambarWajib = $this->isMethod('POST') && ! $this->is('api/*');

        return [
            'nama' => [$wajib, 'string', 'max:100'],
            'deskripsi' => [$wajib, 'string', 'max:1000'],
            'harga' => [$wajib, 'integer', 'min:0', 'max:100000000'],
            'durasi_menit' => [$wajib, 'integer', 'min:5', 'max:480'],
            //  bail      berhenti di aturan pertama yang gagal, jadi pesannya satu saja
            //  image     harus file gambar; mimes membatasi ke format yang pasti tampil di browser
            //  max:2048  ukuran file maksimal 2048 KB (= 2 MB)
            'gambar' => ['bail', $gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan error dalam bahasa Indonesia.
     * min/max ditulis sebagai array per tipe data: Laravel memilih 'string' untuk teks
     * (jumlah karakter) dan 'numeric' untuk angka (nilai). Kunci seperti 'max.string' tidak dibaca Laravel.
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => [
                'string' => ':attribute minimal :min karakter.',
                'numeric' => ':attribute minimal :min.',
            ],
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'numeric' => ':attribute maksimal :max.',
                'file' => ':attribute maksimal :max KB (2 MB).',
            ],
            // Week 12: pesan khusus untuk file gambar.
            'gambar.required' => 'Gambar layanan wajib dipilih.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WEBP.',
            // File yang lebih besar dari upload_max_filesize di php.ini (Laragon: 2M) sudah ditolak PHP
            // sebelum sampai ke Laravel, dan aturan yang gagal adalah "uploaded".
            'uploaded' => ':attribute gagal diunggah. Ukuran maksimal 2048 KB (2 MB).',
        ];
    }

    /** Nama kolom yang tampil di pesan error (:attribute). */
    public function attributes(): array
    {
        return [
            'nama' => 'Nama layanan',
            'deskripsi' => 'Deskripsi',
            'harga' => 'Harga',
            'durasi_menit' => 'Durasi',
            'gambar' => 'Gambar layanan',
        ];
    }
}
