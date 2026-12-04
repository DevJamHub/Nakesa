{{-- CREATE dan UPDATE memakai form yang sama.
     $layanan dari LayananController: object baru (belum ada di database) untuk Tambah, atau data dari database untuk Edit.

     Week 10 · Task 02 — validasi dilakukan di server oleh App\Http\Requests\LayananRequest.
     - Form diberi atribut `novalidate`, jadi browser tidak menolak isian duluan. Semua isian dikirim ke server,
       lalu server yang memeriksa dan mengirim pesan error berbahasa Indonesia.
     - Kalau tidak valid, Laravel kembali ke halaman ini dengan $errors (pesan per kolom) dan old() (isian terakhir),
       dan data tidak masuk database. --}}
@extends('layouts.app')

@php($isEdit = $layanan->exists)

@section('title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
  <div>
    <a href="{{ route('layanan.index') }}" class="text-sm text-accent-ink">← Kembali ke daftar layanan</a>
    <h1 class="mt-1 font-serif text-[2rem] font-semibold leading-tight tracking-tight text-ink">{{ $isEdit ? 'Edit Layanan' : 'Tambah Layanan' }}</h1>
  </div>

  @if ($errors->any())
    <div class="rounded-lg bg-red-soft px-4 py-3 text-sm text-red" role="alert">
      <p class="font-semibold">Data belum bisa disimpan. Periksa {{ count($errors->keys()) }} isian berikut:</p>
      <ul class="ml-5 list-disc">
        @foreach ($errors->all() as $message)
          <li>{{ $message }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @php($field = 'min-h-[44px] rounded-lg border bg-canvas px-3 focus:outline-none focus:ring-2')
  @php($normal = 'border-line focus:border-accent focus:ring-accent/30')
  @php($salah = 'border-red focus:border-red focus:ring-red/30')

  <form method="POST" action="{{ $isEdit ? route('layanan.update', $layanan) : route('layanan.store') }}" novalidate
        class="grid gap-4 rounded-xl border border-line bg-surface p-5 shadow-sm">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <label class="grid gap-1.5">
      <span class="font-semibold text-ink">Nama layanan <small class="font-normal text-muted">(wajib, maks. 100 karakter)</small></span>
      <input type="text" name="nama" value="{{ old('nama', $layanan->nama) }}" required
             placeholder="Misal: Periksa Kehamilan"
             @error('nama') aria-invalid="true" aria-describedby="error-nama" @enderror
             class="{{ $field }} {{ $errors->has('nama') ? $salah : $normal }}">
      @error('nama')
        <span id="error-nama" class="text-sm text-red">{{ $message }}</span>
      @enderror
    </label>

    <label class="grid gap-1.5">
      <span class="font-semibold text-ink">Deskripsi <small class="font-normal text-muted">(wajib, maks. 1000 karakter)</small></span>
      <textarea name="deskripsi" rows="3" required
                placeholder="Jelaskan singkat layanan ini untuk pasien"
                @error('deskripsi') aria-invalid="true" aria-describedby="error-deskripsi" @enderror
                class="{{ $field }} py-2 {{ $errors->has('deskripsi') ? $salah : $normal }}">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
      @error('deskripsi')
        <span id="error-deskripsi" class="text-sm text-red">{{ $message }}</span>
      @enderror
    </label>

    <div class="grid gap-4 sm:grid-cols-2">
      <label class="grid gap-1.5">
        <span class="font-semibold text-ink">Harga (Rp)</span>
        <input type="number" name="harga" value="{{ old('harga', $layanan->harga) }}" min="0" step="1000" required
               placeholder="75000"
               @error('harga') aria-invalid="true" aria-describedby="error-harga" @enderror
               class="{{ $field }} {{ $errors->has('harga') ? $salah : $normal }}">
        @error('harga')
          <span id="error-harga" class="text-sm text-red">{{ $message }}</span>
        @enderror
      </label>
      <label class="grid gap-1.5">
        <span class="font-semibold text-ink">Durasi (menit) <small class="font-normal text-muted">(5–480)</small></span>
        <input type="number" name="durasi_menit" value="{{ old('durasi_menit', $layanan->durasi_menit ?? 30) }}" min="5" max="480" step="5" required
               @error('durasi_menit') aria-invalid="true" aria-describedby="error-durasi_menit" @enderror
               class="{{ $field }} {{ $errors->has('durasi_menit') ? $salah : $normal }}">
        @error('durasi_menit')
          <span id="error-durasi_menit" class="text-sm text-red">{{ $message }}</span>
        @enderror
      </label>
    </div>

    <div class="flex flex-wrap gap-2">
      <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center rounded-lg bg-accent px-5 font-semibold text-white hover:bg-accent-ink">
        {{ $isEdit ? 'Update' : 'Simpan' }}
      </button>
      <a href="{{ route('layanan.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-raised px-5 font-semibold text-body no-underline">Batal</a>
    </div>
  </form>
@endsection
