<?php

namespace App\Http\Controllers;

use App\Http\Requests\LayananRequest;
use App\Models\Layanan;

// Week 10 · Task 01 — Move CRUD into Controller (padanan ProgramController di contoh PresidentKu).
// Semua proses CRUD halaman Layanan ada di class ini. routes/web.php hanya menunjuk ke method di sini,
// tidak ada logika di route. Alurnya: ROUTE → CONTROLLER → MODEL (Eloquent) → DATABASE → VIEW.
//
// Week 10 · Task 02 — store() dan update() menerima LayananRequest, bukan Request biasa.
// Validasinya sudah dijalankan Laravel sebelum method ini dipanggil, jadi yang sampai ke sini pasti data valid.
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

    /**
     * CREATE (simpan): POST /layanan — INSERT baris baru.
     * Kalau isian tidak valid, LayananRequest mengembalikan pengguna ke form dengan pesan error dan isian lama (old()).
     */
    public function store(LayananRequest $request)
    {
        $layanan = Layanan::create($request->validated());

        return redirect()->route('layanan.index')
            ->with('status', "Layanan \"{$layanan->nama}\" berhasil ditambahkan.");
    }

    /** UPDATE (form): GET /layanan/{layanan}/edit — Laravel mencari barisnya lewat id di URL (route model binding). */
    public function edit(Layanan $layanan)
    {
        return view('layanan.form', compact('layanan'));
    }

    /** UPDATE (simpan): PUT /layanan/{layanan} — UPDATE baris yang ada, setelah lolos validasi. */
    public function update(LayananRequest $request, Layanan $layanan)
    {
        $layanan->update($request->validated());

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
     * Uji Eloquent dari Week 9 (GET /uji-eloquent): beda Layanan::all() (banyak object) dan Layanan::find(1) (satu object).
     * Di Week 9 kodenya ada langsung di routes/web.php; di Week 10 dipindah ke sini supaya route hanya menunjuk ke controller.
     */
    public function ujiEloquent()
    {
        return [
            'Layanan::count()' => Layanan::count(),
            'Layanan::all()' => Layanan::all(),
            'Layanan::find(1)' => Layanan::find(1),
        ];
    }
}
