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

        return [
            'nama' => [$wajib, 'string', 'max:100'],
            'deskripsi' => [$wajib, 'string', 'max:1000'],
            'harga' => [$wajib, 'integer', 'min:0', 'max:100000000'],
            'durasi_menit' => [$wajib, 'integer', 'min:5', 'max:480'],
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
            ],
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
        ];
    }
}
