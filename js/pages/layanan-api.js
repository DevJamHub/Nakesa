// Week 13 · CORS & API Integration — halaman html/layanan-api.html.
//   Task 01: menampilkan origin frontend vs origin API dan hasil pemeriksaan CORS.
//   Task 02: GET /api/layanan → response.json() → daftar layanan dibentuk dari data API (bukan hard-code).
//   Task 03: Create (POST), Read (GET), Update (PUT), Delete (DELETE) dari UI, dengan pesan sukses & error.
// Semua request lewat js/laravel-api.js; file ini hanya mengurus tampilan.
import { ApiError, createLaravelApi } from '../laravel-api.js';
import { rupiah } from '../format.js';

const $ = (id) => document.getElementById(id);

const LOG_LIMIT = 15;
const FIELDS = ['nama', 'deskripsi', 'harga', 'durasi_menit', 'gambar'];

const api = createLaravelApi({ onRequest: addLog });

let layanan = []; // data terakhir dari GET /api/layanan
let editingId = null; // null = form Tambah; angka = form Edit layanan itu

/* ---------- Elemen kecil ---------- */

/** Membuat elemen dengan atribut dan isi teks. Teks dari API selalu lewat textContent (aman dari XSS). */
function el(tag, attrs = {}, ...children) {
  const node = document.createElement(tag);
  for (const [name, value] of Object.entries(attrs)) {
    if (name === 'text') node.textContent = value;
    else if (value !== null && value !== undefined && value !== false) node.setAttribute(name, value);
  }
  node.append(...children.filter(Boolean));
  return node;
}

let toastTimer;
function toast(message, tone = 'success') {
  const box = $('toast');
  box.textContent = message;
  box.className = `toast toast-${tone}`;
  box.hidden = false;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => { box.hidden = true; }, 3500);
}

function showAlert(container, message, tone = 'error') {
  container.replaceChildren(el('div', { class: `alert alert-${tone}`, role: tone === 'error' ? 'alert' : 'status', text: message }));
  container.hidden = false;
}

function clearAlert(container) {
  container.replaceChildren();
  container.hidden = true;
}

function setLoading(button, loading, text) {
  const label = button.querySelector('.btn-label');
  if (loading) {
    button.dataset.label = label.textContent;
    label.textContent = text;
  } else if (button.dataset.label) {
    label.textContent = button.dataset.label;
  }
  button.disabled = loading;
  button.classList.toggle('is-loading', loading);
}

/** Pesan error 422 dari Laravel ditaruh di bawah input yang bersangkutan. */
function setFieldErrors(names, errors = {}) {
  for (const name of names) {
    const input = $(name);
    const message = errors[name]?.[0] ?? '';
    const errorEl = $(`${name}-error`);
    errorEl.textContent = message;
    errorEl.hidden = !message;
    input.closest('.field').classList.toggle('field-invalid', Boolean(message));
    if (message) input.setAttribute('aria-invalid', 'true');
    else input.removeAttribute('aria-invalid');
  }
}

/* ---------- Log request (bukti integrasi saat demo) ---------- */

function addLog({ method, url, status, ms, bodyType, auth, data }) {
  const tone = status === 0 ? 'badge-red' : status < 300 ? 'badge-green' : status < 500 ? 'badge-orange' : 'badge-red';
  const item = el(
    'li',
    { class: 'flex flex-wrap items-center gap-2' },
    el('span', { class: `badge ${tone}`, text: status === 0 ? 'GAGAL' : String(status) }),
    el('strong', { class: 'text-ink', text: method }),
    el('span', { class: 'break-all', text: url }),
    el('span', { class: 'text-muted', text: `· ${bodyType}${auth ? ' · Bearer token' : ''} · ${ms} ms` }),
  );
  const log = $('log');
  log.prepend(item);
  while (log.children.length > LOG_LIMIT) log.lastElementChild.remove();
  $('log-count').textContent = String(Number($('log-count').textContent) + 1);

  // Token tidak ditampilkan utuh di layar.
  const shown = data?.access_token ? { ...data, access_token: `${data.access_token.slice(0, 24)}…` } : data;
  $('last-json').textContent = shown === null ? '(tidak ada response yang bisa dibaca)' : JSON.stringify(shown, null, 2);
}

/* ---------- Task 01 · CORS ---------- */

async function checkCors() {
  $('frontend-origin').textContent = window.location.origin;
  $('api-base').textContent = api.baseUrl;
  const badge = $('cors-badge');
  const detail = $('cors-detail');

  if (window.location.protocol === 'file:') {
    badge.className = 'badge badge-red';
    badge.textContent = 'Origin "null"';
    detail.textContent = 'Halaman dibuka sebagai file. Jalankan frontend dengan "php -S localhost:3000 router.php" dari folder utama NAKESA, lalu buka http://localhost:3000/html/layanan-api.html.';
    return;
  }

  try {
    const { status } = await api.checkConnection();
    badge.className = 'badge badge-green';
    badge.textContent = 'CORS diizinkan';
    detail.textContent = `Browser mengizinkan JavaScript di ${window.location.origin} membaca response API (status ${status}`
      + `${status === 401 ? ', wajar karena request ini sengaja tanpa token' : ''}). Lihat header Access-Control-Allow-Origin di tab Network.`;
  } catch (error) {
    badge.className = 'badge badge-red';
    badge.textContent = 'Diblokir / tidak terhubung';
    detail.textContent = error.message;
  }
}

/* ---------- Login & logout ---------- */

function showLogin(message) {
  $('app-view').hidden = true;
  $('session-bar').hidden = true;
  $('login-view').hidden = false;
  if (message) showAlert($('login-alert'), message, 'info');
  $('email').focus();
}

async function showApp() {
  const { user, expiresAt } = api.getSession();
  const until = new Date(expiresAt).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
  $('session-info').textContent = `Masuk sebagai ${user?.name ?? user?.email ?? 'pengguna'} · token berlaku sampai ${until}`;
  $('login-view').hidden = true;
  $('session-bar').hidden = false;
  $('app-view').hidden = false;
  await loadLayanan();
}

$('login-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = $('login-submit');
  clearAlert($('login-alert'));
  setFieldErrors(['email', 'password']);
  setLoading(button, true, 'Memeriksa…');
  try {
    const user = await api.login($('email').value, $('password').value);
    $('password').value = '';
    toast(`Login berhasil. Selamat datang, ${user.name}.`);
    await showApp();
  } catch (error) {
    if (error.status === 422) setFieldErrors(['email', 'password'], error.errors);
    showAlert($('login-alert'), error.message);
  } finally {
    setLoading(button, false);
  }
});

function leaveApp(message) {
  layanan = []; // data akun sebelumnya tidak ditampilkan lagi
  resetForm();
  showLogin(message);
}

$('logout').addEventListener('click', () => {
  api.logout();
  leaveApp('Kamu sudah keluar. Token dihapus dari browser ini.');
});

/** 401 dari API (token kedaluwarsa/palsu, sudah dibuang oleh laravel-api.js): kembali ke form login. */
function handleUnauthorized(error) {
  if (!(error instanceof ApiError) || error.status !== 401) return false;
  leaveApp(error.message.startsWith('Sesi') ? error.message : `API menolak token: "${error.message}" Silakan login lagi.`);
  return true;
}

/* ---------- Task 02 · GET /api/layanan → tampilkan ---------- */

async function loadLayanan() {
  const list = $('list');
  list.setAttribute('aria-busy', 'true');
  if (!layanan.length) list.replaceChildren(el('div', { class: 'empty-state' }, el('span', { class: 'spinner' }), el('p', { class: 'text-muted', text: 'Mengambil data dari API…' })));
  try {
    layanan = await api.listLayanan();
    renderList();
  } catch (error) {
    if (handleUnauthorized(error)) return;
    list.replaceChildren(el('div', { class: 'card' }, el('div', { class: 'alert alert-error', role: 'alert', text: error.message }),
      el('button', { type: 'button', class: 'btn btn-ghost btn-small mt-3', text: 'Coba lagi' })));
    list.querySelector('button').addEventListener('click', loadLayanan);
  } finally {
    list.removeAttribute('aria-busy');
  }
}

function renderList() {
  $('count').textContent = `${layanan.length} layanan`;
  if (!layanan.length) {
    $('list').replaceChildren(el('div', { class: 'card empty-state' },
      el('div', { class: 'empty-icon', text: '🩺' }),
      el('p', { class: 'font-semibold text-ink', text: 'Belum ada layanan' }),
      el('p', { class: 'text-sm text-muted', text: 'Tambahkan layanan pertama lewat form di samping.' })));
    return;
  }
  $('list').replaceChildren(...layanan.map(renderItem));
}

function renderItem(item) {
  const gambar = item.gambar_url && /^https?:\/\//.test(item.gambar_url)
    ? el('img', { class: 'h-16 w-16 shrink-0 rounded-lg border border-line object-cover', src: item.gambar_url, alt: item.nama, loading: 'lazy' })
    : el('div', { class: 'grid h-16 w-16 shrink-0 place-items-center rounded-lg border border-dashed border-line-strong bg-raised px-1 text-center text-[11px] leading-tight text-muted', text: 'Belum ada gambar' });

  const editButton = el('button', { type: 'button', class: 'btn btn-ghost btn-small', text: 'Edit' });
  const deleteButton = el('button', { type: 'button', class: 'btn btn-danger-ghost btn-small' },
    el('span', { class: 'btn-spinner', 'aria-hidden': 'true' }), el('span', { class: 'btn-label', text: 'Hapus' }));
  editButton.addEventListener('click', () => startEdit(item));
  deleteButton.addEventListener('click', () => removeLayanan(item, deleteButton));

  return el('article', { class: `item${item.id === editingId ? ' border-accent' : ''}` },
    el('div', { class: 'flex items-start gap-3.5' },
      gambar,
      el('div', { class: 'grid min-w-0 flex-1 gap-1' },
        el('div', { class: 'item-main' },
          el('h3', { class: 'item-title', text: item.nama }),
          el('span', { class: 'badge badge-blue', text: `${item.durasi_menit} menit` })),
        el('p', { class: 'font-semibold text-ink', text: rupiah(item.harga) }),
        el('p', { class: 'item-sub', text: item.deskripsi }))),
    el('div', { class: 'item-actions justify-end' }, editButton, deleteButton));
}

/* ---------- Task 03 · Create / Update / Delete ---------- */

function readForm() {
  return { nama: $('nama').value, deskripsi: $('deskripsi').value, harga: $('harga').value, durasi_menit: $('durasi_menit').value };
}

function resetForm() {
  editingId = null;
  $('layanan-form').reset();
  $('form-title').textContent = 'Tambah Layanan';
  $('cancel-edit').hidden = true;
  $('current-image').hidden = true;
  $('gambar-info').textContent = 'JPG, PNG, atau WEBP, maksimal 2 MB. Dengan gambar, data dikirim sebagai FormData.';
  clearAlert($('form-alert'));
  setFieldErrors(FIELDS);
  if (layanan.length) renderList();
}

function startEdit(item) {
  resetForm();
  editingId = item.id;
  $('form-title').textContent = `Edit Layanan #${item.id}`;
  $('cancel-edit').hidden = false;
  $('nama').value = item.nama;
  $('deskripsi').value = item.deskripsi;
  $('harga').value = item.harga;
  $('durasi_menit').value = item.durasi_menit;
  if (item.gambar_url) {
    $('current-image-img').src = item.gambar_url;
    $('current-image-img').alt = item.nama;
    $('current-image').hidden = false;
  }
  renderList();
  $('nama').focus();
}

$('cancel-edit').addEventListener('click', resetForm);

// Metadata file yang dipilih (slide 08): nama, ukuran, jenis.
$('gambar').addEventListener('change', () => {
  const file = $('gambar').files[0];
  $('gambar-info').textContent = file
    ? `${file.name} · ${Math.ceil(file.size / 1024)} KB · ${file.type || 'jenis tidak dikenal'} → dikirim sebagai FormData.`
    : 'JPG, PNG, atau WEBP, maksimal 2 MB. Dengan gambar, data dikirim sebagai FormData.';
});

$('layanan-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = $('form-submit');
  const file = $('gambar').files[0] ?? null;
  const isEdit = editingId !== null;
  clearAlert($('form-alert'));
  setFieldErrors(FIELDS);
  setLoading(button, true, isEdit ? 'Memperbarui…' : 'Menyimpan…');
  try {
    // Validasi dilakukan Laravel (LayananRequest), supaya aturannya hanya ada di satu tempat.
    const result = isEdit
      ? await api.updateLayanan(editingId, readForm(), file)
      : await api.createLayanan(readForm(), file);
    toast(result.message);
    resetForm();
    await loadLayanan(); // READ lagi: daftar selalu sama dengan isi database
  } catch (error) {
    if (handleUnauthorized(error)) return;
    if (error.status === 422) setFieldErrors(FIELDS, error.errors);
    if (error.status === 404) {
      resetForm();
      await loadLayanan();
    }
    showAlert($('form-alert'), error.message);
  } finally {
    setLoading(button, false);
  }
});

async function removeLayanan(item, button) {
  if (!window.confirm(`Yakin ingin menghapus layanan "${item.nama}"?`)) return;
  setLoading(button, true, 'Menghapus…');
  try {
    const result = await api.deleteLayanan(item.id);
    toast(result.message);
    if (editingId === item.id) resetForm();
    await loadLayanan();
  } catch (error) {
    if (handleUnauthorized(error)) return;
    toast(error.message, 'error');
    if (error.status === 404) await loadLayanan();
  } finally {
    if (button.isConnected) setLoading(button, false);
  }
}

$('reload').addEventListener('click', loadLayanan);

/* ---------- Mulai ---------- */

checkCors();
if (api.isLoggedIn()) showApp();
else showLogin();
