<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Week 11 · Task 01 — validasi body POST /api/login: {"email": "...", "password": "..."}.
// Sama seperti LayananRequest (Week 10): kalau tidak valid, controller tidak dijalankan dan API membalas JSON 422.
class LoginRequest extends FormRequest
{
    /** Endpoint login terbuka untuk semua orang: justru di sinilah token didapat. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'email' => ':attribute harus berupa alamat email yang valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'Email',
            'password' => 'Password',
        ];
    }
}
