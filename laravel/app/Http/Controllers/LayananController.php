<?php

namespace App\Http\Controllers;

use App\Http\Requests\LayananRequest;
use App\Models\Layanan;
use Illuminate\Support\Facades\Storage;

// Week 10 · Task 01 — Move CRUD into Controller (padanan ProgramController di contoh PresidentKu).
// Semua proses CRUD halaman Layanan ada di class ini. routes/web.php hanya menunjuk ke method di sini,
// tidak ada logika di route. Alurnya: ROUTE → CONTROLLER → MODEL (Eloquent) → DATABASE → VIEW.
//
// Week 10 · Task 02 — store() dan update() menerima LayananRequest, bukan Request biasa.
// Validasinya sudah dijalankan Laravel sebelum method ini dipanggil, jadi yang sampai ke sini pasti data valid.
//
// Week 12 — File Storage & File Upload. Gambar layanan dikirim dari form (multipart/form-data), lalu:
//   $request->file('gambar')           ambil file dari request
//   ->store('layanan', 'public')       simpan file fisik ke storage/app/public/layanan/ dengan nama acak
//                                      dan kembalikan PATH-nya, misal "layanan/Xk3…9a.jpg"
//   Layanan::create([... 'gambar' => $path])   yang masuk database hanya path tersebut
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
        // Kolom teks dan angka yang sudah lolos validasi. 'gambar' dipisah karena isinya file, bukan teks.
        $data = $request->safe()->except('gambar');

        // Week 12 · Task 02 — file fisik → storage, path → database.
        $data['gambar'] = $request->file('gambar')->store('layanan', 'public');

        $layanan = Layanan::create($data);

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
        $data = $request->safe()->except('gambar');
        $gambarLama = null;

        // Week 12 — gambar boleh tidak diganti. Kalau ada file baru: simpan yang baru, lalu hapus file lama
        // supaya storage tidak berisi file yang sudah tidak dipakai record mana pun.
        if ($request->hasFile('gambar')) {
            $gambarLama = $layanan->gambar;
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        $layanan->update($data);

        if ($gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()->route('layanan.index')
            ->with('status', "Layanan \"{$layanan->nama}\" berhasil diperbarui.");
    }

    /** DELETE: DELETE /layanan/{layanan} — hapus baris dari database. */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        // Week 12 — record dan file dikelola bersama: record dihapus, file gambarnya ikut dihapus.
        if ($layanan->gambar) {
            Storage::disk('public')->delete($layanan->gambar);
        }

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
