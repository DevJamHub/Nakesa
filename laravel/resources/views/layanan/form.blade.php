{{-- CREATE dan UPDATE memakai form yang sama.
     $layanan dari LayananController: object baru (belum ada di database) untuk Tambah, atau data dari database untuk Edit. --}}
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
      <p class="font-semibold">Data belum bisa disimpan:</p>
      <ul class="ml-5 list-disc">
        @foreach ($errors->all() as $message)
          <li>{{ $message }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ $isEdit ? route('layanan.update', $layanan) : route('layanan.store') }}"
        class="grid gap-4 rounded-xl border border-line bg-surface p-5 shadow-sm">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <label class="grid gap-1.5">
      <span class="font-semibold text-ink">Nama layanan</span>
      <input type="text" name="nama" value="{{ old('nama', $layanan->nama) }}" maxlength="100" required
             placeholder="Misal: Periksa Kehamilan"
             class="min-h-[44px] rounded-lg border border-line bg-canvas px-3 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30">
    </label>

    <label class="grid gap-1.5">
      <span class="font-semibold text-ink">Deskripsi</span>
      <textarea name="deskripsi" rows="3" maxlength="1000" required
                placeholder="Jelaskan singkat layanan ini untuk pasien"
                class="rounded-lg border border-line bg-canvas px-3 py-2 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
    </label>

    <div class="grid gap-4 sm:grid-cols-2">
      <label class="grid gap-1.5">
        <span class="font-semibold text-ink">Harga (Rp)</span>
        <input type="number" name="harga" value="{{ old('harga', $layanan->harga) }}" min="0" step="1000" required
               placeholder="75000"
               class="min-h-[44px] rounded-lg border border-line bg-canvas px-3 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30">
      </label>
      <label class="grid gap-1.5">
        <span class="font-semibold text-ink">Durasi (menit)</span>
        <input type="number" name="durasi_menit" value="{{ old('durasi_menit', $layanan->durasi_menit ?? 30) }}" min="5" max="480" step="5" required
               class="min-h-[44px] rounded-lg border border-line bg-canvas px-3 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30">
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
