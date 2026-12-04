<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

// Week 11 · Task 01 — Implement JWT Login (padanan POST /api/login di contoh PresidentKu).
//
//   CLIENT → POST /api/login {email, password} → LoginRequest (validasi) → AuthController@login
//     → VERIFY USER (cari email di tabel users, cocokkan hash password) → JWT TOKEN → JSON RESPONSE
//
// Token yang didapat dikirim client di setiap request berikutnya:
//   Authorization: Bearer <access_token>
class AuthController extends Controller
{
    /** POST /api/login — tukar email + password dengan JWT. */
    public function login(LoginRequest $request): JsonResponse
    {
        /** @var JWTGuard $guard guard 'api' (driver jwt) dari config/auth.php */
        $guard = auth('api');

        // attempt(): cari user berdasarkan email, cocokkan password dengan hash di database.
        // Cocok → JWT dibuat dan ditandatangani dengan JWT_SECRET. Tidak cocok → false.
        $token = $guard->attempt($request->validated());

        // Email tidak terdaftar dan password salah sengaja diberi pesan yang SAMA,
        // supaya orang lain tidak bisa menebak email mana yang terdaftar.
        if (! $token) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $guard->getTTL() * 60, // detik (JWT_TTL di .env dalam menit, bawaan 60)
            'user' => $guard->user()->only(['id', 'name', 'email']),
        ]);
    }
}
