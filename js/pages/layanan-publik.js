// Week 14 · SEO & Frontend Optimization — halaman publik Layanan & Harga (layanan/index.html).
//
//   BROWSER / SEARCH ENGINE membuka http://localhost:3000/layanan/
//     → HTML sudah berisi title, meta description, canonical, H1/H2, dan kerangka kartu (dibaca tanpa JavaScript)
//     → JavaScript: GET http://localhost:8000/api/layanan-publik (tanpa login, CORS dari Week 13)
//     → setiap layanan menjadi <article id="slug"> berisi <h3>, gambar (alt, width/height, lazy), harga, durasi
//
// Semua teks dari API ditulis lewat textContent (aman dari XSS), sama seperti halaman Week 13.

import { createLaravelApi } from '../laravel-api.js';
import { toKartu } from '../layanan-publik.js';

const api = createLaravelApi();

const daftar = document.querySelector('#daftar');
const status = document.querySelector('#status');
const jumlah = document.querySelector('#jumlah');
const tahun = document.querySelector('#tahun');
if (tahun) tahun.textContent = new Date().getFullYear();

/** Elemen baru dengan class dan teks (teks lewat textContent, bukan innerHTML). */
function el(tag, className, text) {
  const node = document.createElement(tag);
  if (className) node.className = className;
  if (text != null) node.textContent = text;
  return node;
}

/** Satu kartu: <li><article id="slug" aria-labelledby="slug-judul"> … </article></li> */
function renderKartu(kartu) {
  const li = el('li');
  const article = el('article', 'layanan-card');
  article.id = kartu.id;
  article.setAttribute('aria-labelledby', kartu.judulId);

  if (kartu.gambar) {
    const img = el('img', 'layanan-img');
    img.src = kartu.gambar.src;
    img.alt = kartu.gambar.alt;
    img.width = kartu.gambar.width;     // ruang gambar disiapkan sejak awal → tidak ada layout shift
    img.height = kartu.gambar.height;
    img.loading = kartu.gambar.loading; // 2 gambar pertama langsung, sisanya lazy
    img.decoding = 'async';
    img.setAttribute('fetchpriority', kartu.gambar.fetchpriority);
    // Gambar gagal dimuat (misalnya storage:link belum dibuat): ganti dengan kotak biasa, bukan ikon rusak.
    img.addEventListener('error', () => img.replaceWith(el('div', 'layanan-img layanan-img-kosong', 'Gambar tidak tersedia')), { once: true });
    article.append(img);
  } else {
    article.append(el('div', 'layanan-img layanan-img-kosong', 'Belum ada gambar'));
  }

  const body = el('div', 'layanan-body');
  const judul = el('h3', null, kartu.nama);
  judul.id = kartu.judulId;
  body.append(judul, el('p', 'layanan-desc', kartu.deskripsi));

  const meta = el('dl', 'layanan-meta');
  for (const [label, value] of [['Harga', kartu.harga], ['Durasi', kartu.durasi]]) {
    const row = el('div');
    row.append(el('dt', null, label), el('dd', null, value));
    meta.append(row);
  }
  body.append(meta);
  article.append(body);
  li.append(article);
  return li;
}

function tampilkanStatus(pesan, { ulangi = false } = {}) {
  status.replaceChildren(el('span', null, pesan));
  if (ulangi) {
    const tombol = el('button', 'button button-ghost', 'Coba lagi');
    tombol.type = 'button';
    tombol.addEventListener('click', muat);
    status.append(tombol);
  }
  status.hidden = false;
}

async function muat() {
  daftar.setAttribute('aria-busy', 'true');
  status.hidden = true;
  try {
    const items = await api.listLayananPublik();
    const kartu = items.map(toKartu);
    daftar.replaceChildren(...kartu.map(renderKartu));
    jumlah.textContent = `${kartu.length} layanan`;
    if (!kartu.length) tampilkanStatus('Belum ada layanan yang ditampilkan.');

    // Link langsung ke satu layanan (/layanan/#nifas): kartu baru ada setelah data dimuat, jadi digulir sekarang.
    const target = location.hash ? document.getElementById(decodeURIComponent(location.hash.slice(1))) : null;
    target?.classList.add('is-target'); // :target CSS tidak selalu aktif untuk elemen yang dibuat setelah halaman dimuat
    target?.scrollIntoView({ block: 'start' });
  } catch (error) {
    daftar.replaceChildren();
    jumlah.textContent = '';
    tampilkanStatus(
      error.status === 429
        ? 'Terlalu banyak permintaan. Tunggu sebentar, lalu coba lagi.'
        : 'Daftar layanan belum bisa dimuat. Pastikan Laravel API berjalan (php artisan serve).',
      { ulangi: true },
    );
  } finally {
    daftar.removeAttribute('aria-busy');
  }
}

/* Menu navigasi di layar kecil: tutup setelah link dipilih (sama seperti halaman Beranda). */
const menu = document.querySelector('#mobile-menu');
menu?.addEventListener('toggle', () => {
  const tombol = menu.querySelector('summary');
  tombol.textContent = menu.open ? '✕' : '☰';
  tombol.setAttribute('aria-label', menu.open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
});
menu?.addEventListener('click', (event) => {
  if (event.target.closest('a')) menu.open = false;
});

muat();
