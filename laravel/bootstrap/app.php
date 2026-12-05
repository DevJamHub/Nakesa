<?php

use App\Http\Middleware\JwtMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // Week 10 · Task 03 — Laravel 13 tidak punya routes/api.php bawaan; file itu dibuat sendiri lalu didaftarkan di sini.
        // Route di dalamnya otomatis diawali /api.
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Week 11 · Task 02 — nama pendek 'jwt' untuk JWT middleware, dipakai di routes/api.php: Route::middleware('jwt').
        $middleware->alias([
            'jwt' => JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Semua error di /api/... dibalas JSON, bukan halaman HTML, walaupun client tidak mengirim header Accept: application/json.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Week 10 · Task 03 — 422: data tidak lolos LayananRequest. Pesannya dibuat berbahasa Indonesia.
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Data yang dikirim tidak valid.',
                    'errors' => $e->errors(),
                ], $e->status);
            }
        });

        // Week 10 · Task 03 — 404: id layanan tidak ada di database, atau alamat endpoint salah.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $message = $e->getPrevious() instanceof ModelNotFoundException
                    ? 'Layanan tidak ditemukan.'
                    : 'Endpoint API tidak ditemukan.';

                return response()->json(['message' => $message], 404);
            }
        });

        // 405: method HTTP tidak cocok dengan endpoint, misalnya DELETE /api/layanan tanpa id.
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Method HTTP ini tidak didukung untuk endpoint tersebut.'], 405);
            }
        });
    })->create();
