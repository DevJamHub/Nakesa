// Unit tests Week 14 · SEO & Frontend Optimization — data layanan dari API → isi kartu di halaman publik /layanan/.
// Jalankan: node --test "tests/**/*.test.mjs"
import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { GAMBAR_LANGSUNG, UKURAN_GAMBAR, durasiText, slugify, toKartu } from '../js/layanan-publik.js';
import { createLaravelApi } from '../js/laravel-api.js';

describe('slugify: URL deskriptif (slide 05)', () => {
  it('huruf kecil, kata dipisah tanda hubung, tanpa simbol', () => {
    assert.equal(slugify('Periksa Kehamilan'), 'periksa-kehamilan');
    assert.equal(slugify('Periksa Bayi & Balita'), 'periksa-bayi-balita'); // sama dengan Str::slug() di Laravel
    assert.equal(slugify('  KB (Suntik/Pil)  '), 'kb-suntik-pil');
    assert.equal(slugify('Pijat Bayi Café'), 'pijat-bayi-cafe');
    assert.equal(slugify(''), '');
  });
});

describe('durasiText', () => {
  it('menit → teks yang mudah dibaca', () => {
    assert.equal(durasiText(30), '30 menit');
    assert.equal(durasiText(60), '1 jam');
    assert.equal(durasiText(90), '1 jam 30 menit');
  });
});

describe('toKartu: satu layanan → isi kartu', () => {
  const item = {
    id: 3, slug: 'imunisasi-anak', nama: 'Imunisasi Anak', deskripsi: 'Imunisasi dasar.',
    harga: 60000, durasi_menit: 15, gambar_url: 'http://localhost:8000/storage/layanan/a.jpg',
  };

  it('id kartu = slug dari API, judul punya id sendiri untuk aria-labelledby', () => {
    const kartu = toKartu(item, 0);
    assert.equal(kartu.id, 'imunisasi-anak');
    assert.equal(kartu.judulId, 'imunisasi-anak-judul');
    assert.equal(kartu.harga, 'Rp 60.000');
    assert.equal(kartu.durasi, '15 menit');
  });

  it('gambar: alt deskriptif + width/height tetap (mencegah layout shift)', () => {
    const { gambar } = toKartu(item, 0);
    assert.equal(gambar.alt, 'Gambar layanan Imunisasi Anak');
    assert.equal(gambar.width, UKURAN_GAMBAR.width);
    assert.equal(gambar.height, UKURAN_GAMBAR.height);
    assert.equal(gambar.width / gambar.height, 4 / 3);
  });

  it('gambar pertama dimuat langsung (prioritas tinggi), gambar di bawah lipatan memakai lazy loading', () => {
    assert.equal(toKartu(item, 0).gambar.loading, 'eager');
    assert.equal(toKartu(item, 0).gambar.fetchpriority, 'high');
    assert.equal(toKartu(item, GAMBAR_LANGSUNG - 1).gambar.loading, 'eager');
    assert.equal(toKartu(item, GAMBAR_LANGSUNG).gambar.loading, 'lazy');
    assert.equal(toKartu(item, GAMBAR_LANGSUNG).gambar.fetchpriority, 'auto');
  });

  it('tanpa gambar → null; tanpa slug → dibuat dari nama', () => {
    const kartu = toKartu({ id: 9, nama: 'Periksa Bayi & Balita', harga: 50000, durasi_menit: 20, gambar_url: null });
    assert.equal(kartu.gambar, null);
    assert.equal(kartu.id, 'periksa-bayi-balita');
  });
});

describe('listLayananPublik: GET /api/layanan-publik tanpa token', () => {
  it('memanggil endpoint publik tanpa header Authorization, walaupun belum login', async () => {
    const calls = [];
    const fetchImpl = async (url, init) => {
      calls.push({ url, ...init });
      return new Response(JSON.stringify({ data: [{ id: 1, nama: 'KB' }] }), { status: 200 });
    };
    const storage = { getItem: () => null, setItem() {}, removeItem() {} };
    const api = createLaravelApi({ baseUrl: 'http://localhost:8000/api', fetchImpl, storage });

    const data = await api.listLayananPublik();

    assert.deepEqual(data, [{ id: 1, nama: 'KB' }]);
    assert.equal(calls[0].url, 'http://localhost:8000/api/layanan-publik');
    assert.equal(calls[0].method, 'GET');
    assert.equal(calls[0].headers.Authorization, undefined);
  });
});
