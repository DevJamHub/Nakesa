{{-- READ: daftar layanan. $layanan dikirim LayananController::index() dari Layanan::orderBy('id')->get().
     Week 12 · Task 04 — Display Uploaded Image: kolom Gambar membaca path dari database ($item->gambar),
     lalu asset('storage/' . path) membentuk URL publiknya (lewat symbolic link public/storage). --}}
@extends('layouts.app')

@section('title', 'Layanan & Harga')

@section('content')
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h1 class="font-serif text-[2rem] font-semibold leading-tight tracking-tight text-ink">🩺 Layanan &amp; Harga</h1>
      <p class="text-muted">Layanan praktik yang dipilih pasien saat booking. Ada {{ $layanan->count() }} layanan tersimpan di database.</p>
    </div>
    <a href="{{ route('layanan.create') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-accent px-4 font-semibold text-white no-underline hover:bg-accent-ink">+ Tambah Layanan</a>
  </div>

  <section class="overflow-x-auto rounded-xl border border-line bg-surface shadow-sm">
    @if ($layanan->isEmpty())
      <div class="grid place-items-center gap-2 px-4 py-12 text-center">
        <p class="text-4xl" aria-hidden="true">📭</p>
        <p>Belum ada layanan. Tekan <strong>+ Tambah Layanan</strong> untuk membuat yang pertama.</p>
      </div>
    @else
      <table class="w-full min-w-[820px] text-left text-[15px]">
        <thead class="border-b border-line bg-raised/60 text-xs uppercase tracking-wider text-muted">
          <tr>
            <th class="px-4 py-3 font-semibold">No</th>
            <th class="px-4 py-3 font-semibold">Gambar</th>
            <th class="px-4 py-3 font-semibold">Nama Layanan</th>
            <th class="px-4 py-3 font-semibold">Deskripsi</th>
            <th class="px-4 py-3 font-semibold">Harga</th>
            <th class="px-4 py-3 font-semibold">Durasi</th>
            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">
          @foreach ($layanan as $item)
            <tr class="align-top">
              <td class="px-4 py-3 text-muted">{{ $loop->iteration }}</td>
              <td class="px-4 py-3">
                @if ($item->gambar)
                  <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}" loading="lazy"
                       class="h-16 w-16 rounded-lg border border-line object-cover">
                @else
                  <div class="grid h-16 w-16 place-items-center rounded-lg border border-dashed border-line text-center text-[11px] leading-tight text-muted">Belum ada gambar</div>
                @endif
              </td>
              <td class="px-4 py-3 font-semibold text-ink">{{ $item->nama }}</td>
              <td class="max-w-sm px-4 py-3">{{ $item->deskripsi }}</td>
              <td class="whitespace-nowrap px-4 py-3">{{ $item->hargaRupiah() }}</td>
              <td class="whitespace-nowrap px-4 py-3">{{ $item->durasi_menit }} menit</td>
              <td class="px-4 py-3">
                <div class="flex justify-end gap-2">
                  <a href="{{ route('layanan.edit', $item) }}" class="inline-flex min-h-[36px] items-center rounded-lg bg-blue-soft px-3 text-sm font-semibold text-blue no-underline hover:brightness-95">Edit</a>
                  <form method="POST" action="{{ route('layanan.destroy', $item) }}" data-confirm="Yakin ingin menghapus layanan &quot;{{ $item->nama }}&quot;?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-[36px] cursor-pointer items-center rounded-lg bg-red-soft px-3 text-sm font-semibold text-red hover:brightness-95">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </section>
@endsection
