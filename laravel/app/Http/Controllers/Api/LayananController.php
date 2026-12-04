<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LayananRequest;
use App\Models\Layanan;
use Illuminate\Http\JsonResponse;

// Week 10 · Task 03 — Build RESTful API (padanan /api/programs di contoh PresidentKu).
// Data dan validasinya sama dengan halaman web (Model Layanan + LayananRequest).
// Bedanya hanya di response: halaman web mengembalikan HTML (view), API mengembalikan JSON.
//
//   CLIENT (Postman / web / mobile) → HTTP REQUEST → ROUTE (routes/api.php) → CONTROLLER (class ini)
//     → MODEL Layanan (Eloquent) → DATABASE → JSON RESPONSE → CLIENT
//
// Status code yang dipakai:
//   200 OK         — berhasil mengambil, mengubah, atau menghapus data
//   201 Created    — data baru berhasil dibuat
//   404 Not Found  — id layanan tidak ada (diatur di bootstrap/app.php)
//   422 Unprocessable Content — data tidak lolos validasi LayananRequest (diatur di bootstrap/app.php)
class LayananController extends Controller
{
    /** GET /api/layanan — semua layanan. */
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Daftar layanan berhasil diambil.',
            'data' => Layanan::orderBy('id')->get(),
        ]);
    }

    /** POST /api/layanan — membuat layanan baru. */
    public function store(LayananRequest $request): JsonResponse
    {
        $layanan = Layanan::create($request->validated());

        return response()->json([
            'message' => 'Layanan berhasil ditambahkan.',
            'data' => $layanan,
        ], 201);
    }

    /** GET /api/layanan/{id} — detail satu layanan. */
    public function show(Layanan $layanan): JsonResponse
    {
        return response()->json([
            'message' => 'Detail layanan berhasil diambil.',
            'data' => $layanan,
        ]);
    }

    /**
     * PUT /api/layanan/{id}   — mengubah layanan, semua kolom wajib dikirim.
     * PATCH /api/layanan/{id} — mengubah sebagian kolom saja, misalnya hanya harga.
     */
    public function update(LayananRequest $request, Layanan $layanan): JsonResponse
    {
        $layanan->update($request->validated());

        return response()->json([
            'message' => 'Layanan berhasil diperbarui.',
            'data' => $layanan,
        ]);
    }

    /** DELETE /api/layanan/{id} — menghapus layanan. */
    public function destroy(Layanan $layanan): JsonResponse
    {
        $layanan->delete();

        return response()->json([
            'message' => "Layanan \"{$layanan->nama}\" berhasil dihapus.",
        ]);
    }
}
