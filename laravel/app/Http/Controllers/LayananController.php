<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

// Week 9 · Task 03 — Build CRUD. Setiap method memakai Model Layanan (Eloquent), tidak ada data hard-code.
// Route-nya dibuat oleh Route::resource('layanan', ...) di routes/web.php.
class LayananController extends Controller
{
    /** READ: GET /layanan — semua layanan dari database. */
    public function index()
    {
        $layanan = Layanan::orderBy('id')->get();

        return view('layanan.index', compact('layanan'));
    }

    /** CREATE (form): GET /layanan/create */
    public function create()
    {
        return view('layanan.form', ['layanan' => new Layanan()]);
    }

    /** CREATE (simpan): POST /layanan — INSERT baris baru. */
    public function store(Request $request)
    {
        $layanan = Layanan::create($this->validated($request));

        return redirect()->route('layanan.index')
            ->with('status', "Layanan \"{$layanan->nama}\" berhasil ditambahkan.");
    }

    /** UPDATE (form): GET /layanan/{layanan}/edit — Laravel mencari barisnya lewat id di URL (route model binding). */
    public function edit(Layanan $layanan)
    {
        return view('layanan.form', compact('layanan'));
    }

    /** UPDATE (simpan): PUT /layanan/{layanan} — UPDATE baris yang ada. */
    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validated($request));

        return redirect()->route('layanan.index')
            ->with('status', "Layanan \"{$layanan->nama}\" berhasil diperbarui.");
    }

    /** DELETE: DELETE /layanan/{layanan} — hapus baris dari database. */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('status', "Layanan \"{$layanan->nama}\" sudah dihapus.");
    }

    /**
     * Cek isian form sebelum disimpan. Kalau ada yang salah, Laravel kembali ke form
     * dengan pesan error dan isian lama (old()). Validasi lebih lengkap dibahas di Week 10.
     */
    private function validated(Request $request): array
    {
        return $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'deskripsi' => ['required', 'string', 'max:1000'],
                'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
                'durasi_menit' => ['required', 'integer', 'min:5', 'max:480'],
            ],
            [
                'required' => ':attribute wajib diisi.',
                'integer' => ':attribute harus berupa angka bulat.',
                'min.numeric' => ':attribute minimal :min.',
                'max.numeric' => ':attribute maksimal :max.',
                'max.string' => ':attribute maksimal :max karakter.',
            ],
            [
                'nama' => 'Nama layanan',
                'deskripsi' => 'Deskripsi',
                'harga' => 'Harga',
                'durasi_menit' => 'Durasi',
            ],
        );
    }
}
