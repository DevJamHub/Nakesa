<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use Symfony\Component\HttpFoundation\Response;

// Week 11 · Task 02 — JWT Middleware (penjaga protected route).
// Didaftarkan dengan nama alias 'jwt' di bootstrap/app.php, lalu dipasang di routes/api.php.
// Middleware berjalan SEBELUM controller, jadi controller hanya dijalankan kalau token-nya sah:
//
//   REQUEST → JWT MIDDLEWARE (class ini) ─┬─ token valid   → CONTROLLER → MODEL → DATABASE → JSON 200
//                                         └─ token ditolak → JSON 401 (controller tidak dijalankan)
//
// Pesan 401 mengikuti slide Task 03 / Demo:
//   tanpa header Authorization                      → "Unauthenticated."
//   token rusak, palsu, atau tanda tangannya salah   → "Token is invalid."
//   token sah tetapi masa berlakunya habis (JWT_TTL) → "Token has expired."
//
// "implements AuthenticatesRequests" menandai class ini sebagai middleware autentikasi, sehingga Laravel
// menjalankannya SEBELUM route model binding: GET /api/layanan/999 tanpa token dibalas 401, bukan 404,
// jadi orang tanpa token tidak bisa mengecek id mana yang ada.
class JwtMiddleware implements AuthenticatesRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ambil token dari header "Authorization: Bearer <token>".
        $token = $request->bearerToken();

        if (! $token) {
            return $this->tolak('Unauthenticated.');
        }

        /** @var JWTGuard $guard guard 'api' (driver jwt) dari config/auth.php */
        $guard = auth('api');
        $guard->forgetUser(); // jangan memakai user dari request sebelumnya

        // 2. Periksa token: format 3 bagian, tanda tangan (dibuat dengan JWT_SECRET), dan waktu kedaluwarsa.
        try {
            $guard->setToken($token)->checkOrFail();
        } catch (TokenExpiredException) {
            return $this->tolak('Token has expired.');
        } catch (JWTException) {
            return $this->tolak('Token is invalid.');
        }

        // 3. Ambil user pemilik token (klaim "sub" = id user). Akun yang sudah dihapus ikut ditolak.
        if (! $guard->user()) {
            return $this->tolak('Token is invalid.');
        }

        // 4. Token sah: auth()->user() di controller berisi user ini, lalu request diteruskan ke controller.
        auth()->shouldUse('api');

        return $next($request);
    }

    /** 401 Unauthorized dalam bentuk JSON. Header WWW-Authenticate memberi tahu client bahwa yang diminta adalah Bearer token. */
    private function tolak(string $pesan): JsonResponse
    {
        return response()
            ->json(['message' => $pesan], Response::HTTP_UNAUTHORIZED)
            ->header('WWW-Authenticate', 'Bearer');
    }
}
