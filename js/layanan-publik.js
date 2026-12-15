// Week 14 · SEO & Frontend Optimization — data layanan dari API → isi kartu di halaman publik /layanan/.
// File ini tidak menyentuh DOM, jadi bisa diuji dengan Node: tests/layanan-publik.test.mjs.
// Yang menggambar kartunya ke halaman: js/pages/layanan-publik.js.

import { rupiah } from './format.js';

/**
 * Ukuran gambar kartu (rasio 4:3). Dipasang sebagai atribut width/height di <img>, sehingga browser sudah
 * menyiapkan ruangnya sebelum gambar selesai diunduh: layout tidak bergeser (CLS rendah).
 */
export const UKURAN_GAMBAR = { width: 480, height: 360 };

/** Berapa gambar pertama yang dimuat langsung. Sisanya loading="lazy": baru diunduh saat hampir terlihat. */
export const GAMBAR_LANGSUNG = 2;

/** "Periksa Bayi & Balita" → "periksa-bayi-balita" (huruf kecil, kata dipisah tanda hubung). */
export function slugify(text) {
  return String(text ?? '')
    .normalize('NFD').replace(/[̀-ͯ]/g, '') // é → e
    .toLowerCase()
    .replace(/&/g, ' ')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

/** 30 → "30 menit", 90 → "1 jam 30 menit", 120 → "2 jam" */
export function durasiText(menit) {
  const total = Number(menit) || 0;
  const jam = Math.floor(total / 60);
  const sisa = total % 60;
  if (!jam) return `${sisa} menit`;
  return sisa ? `${jam} jam ${sisa} menit` : `${jam} jam`;
}

/**
 * Satu layanan dari GET /api/layanan-publik → semua yang dibutuhkan satu kartu.
 * index = urutan kartu (0 = paling atas), untuk menentukan gambar mana yang dimuat langsung.
 */
export function toKartu(item, index = 0) {
  const nama = String(item?.nama ?? '').trim();
  const slug = item?.slug || slugify(nama) || `layanan-${item?.id ?? index + 1}`;
  return {
    id: slug,                                   // <article id="periksa-kehamilan"> → /layanan/#periksa-kehamilan
    judulId: `${slug}-judul`,                   // aria-labelledby kartu menunjuk ke <h3>
    nama,
    deskripsi: String(item?.deskripsi ?? '').trim(),
    harga: rupiah(item?.harga),
    durasi: durasiText(item?.durasi_menit),
    gambar: item?.gambar_url
      ? {
          src: item.gambar_url,
          alt: `Gambar layanan ${nama}`,        // alt deskriptif: gambar ini memberi informasi, bukan hiasan
          ...UKURAN_GAMBAR,
          loading: index < GAMBAR_LANGSUNG ? 'eager' : 'lazy',
          fetchpriority: index === 0 ? 'high' : 'auto',
        }
      : null,
  };
}
