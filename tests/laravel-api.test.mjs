// Unit tests for js/laravel-api.js (Week 13 · API Integration) — run with: node --test "tests/**/*.test.mjs"
// fetch, sessionStorage, dan jam diganti versi palsu, jadi test tidak butuh Laravel yang sedang berjalan.
import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { API_BASE_URL, ApiError, SESSION_KEY, createLaravelApi, describeBody, toLayananPayload } from '../js/laravel-api.js';

/** sessionStorage palsu. */
function memoryStorage() {
  const map = new Map();
  return {
    getItem: (key) => (map.has(key) ? map.get(key) : null),
    setItem: (key, value) => map.set(key, String(value)),
    removeItem: (key) => map.delete(key),
    map,
  };
}

/** fetch palsu: mencatat setiap request dan menjawab dari antrean response. */
function fakeFetch(...responses) {
  const calls = [];
  const fetchImpl = async (url, init) => {
    calls.push({ url, ...init });
    const next = responses.shift();
    if (next instanceof Error) throw next;
    const { status = 200, body = {} } = next ?? {};
    return new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json' } });
  };
  return { fetchImpl, calls };
}

const LOGIN_OK = { status: 200, body: { access_token: 'eyJ.header.sig', token_type: 'bearer', expires_in: 3600, user: { id: 1, name: 'Siti Aminah', email: 'siti@nakesa.test' } } };

function loggedInApi(...responses) {
  const storage = memoryStorage();
  storage.setItem(SESSION_KEY, JSON.stringify({ token: 'eyJ.header.sig', expiresAt: Date.now() + 60_000, user: { name: 'Siti Aminah' } }));
  const fake = fakeFetch(...responses);
  const logs = [];
  const api = createLaravelApi({ fetchImpl: fake.fetchImpl, storage, onRequest: (entry) => logs.push(entry) });
  return { api, storage, calls: fake.calls, logs };
}

const contoh = { nama: ' Periksa Kehamilan ', deskripsi: 'Pemeriksaan rutin ibu hamil.', harga: '75000', durasi_menit: '30' };

describe('konfigurasi', () => {
  it('memanggil Laravel API di origin lain (port 8000), bukan origin frontend', () => {
    assert.equal(API_BASE_URL, 'http://localhost:8000/api');
    assert.equal(createLaravelApi({ baseUrl: 'http://127.0.0.1:8000/api/', storage: memoryStorage() }).baseUrl, 'http://127.0.0.1:8000/api');
  });

  it('mengubah isian form menjadi data Layanan: angka jadi number, kosong tetap kosong', () => {
    assert.deepEqual(toLayananPayload(contoh), { nama: 'Periksa Kehamilan', deskripsi: 'Pemeriksaan rutin ibu hamil.', harga: 75000, durasi_menit: 30 });
    assert.deepEqual(toLayananPayload({ nama: '', harga: '' }), { nama: '', deskripsi: '', harga: '', durasi_menit: '' });
  });

  it('meringkas jenis body untuk log request', () => {
    const formData = new FormData();
    formData.append('nama', 'x');
    formData.append('gambar', new Blob(['x']), 'a.jpg');
    assert.equal(describeBody(undefined), '—');
    assert.equal(describeBody({ a: 1 }), 'JSON');
    assert.equal(describeBody(formData), 'FormData (nama, gambar)');
  });
});

describe('login JWT', () => {
  it('POST /api/login dengan JSON, lalu token disimpan dan dipakai di request berikutnya', async () => {
    const storage = memoryStorage();
    const { fetchImpl, calls } = fakeFetch(LOGIN_OK, { status: 200, body: { data: [] } });
    const api = createLaravelApi({ fetchImpl, storage, now: () => 1_000 });

    assert.equal(api.isLoggedIn(), false);
    const user = await api.login(' siti@nakesa.test ', 'nakesa123');

    assert.equal(user.name, 'Siti Aminah');
    assert.equal(calls[0].url, 'http://localhost:8000/api/login');
    assert.equal(calls[0].method, 'POST');
    assert.equal(calls[0].headers['Content-Type'], 'application/json');
    assert.equal(calls[0].headers.Authorization, undefined, 'login tidak butuh token');
    assert.deepEqual(JSON.parse(calls[0].body), { email: 'siti@nakesa.test', password: 'nakesa123' });

    const session = api.getSession();
    assert.equal(session.token, 'eyJ.header.sig');
    assert.equal(session.expiresAt, 1_000 + 3600 * 1000);

    await api.listLayanan();
    assert.equal(calls[1].headers.Authorization, 'Bearer eyJ.header.sig');
  });

  it('login gagal 401 melempar pesan dari API dan tidak menyimpan token', async () => {
    const storage = memoryStorage();
    const { fetchImpl } = fakeFetch({ status: 401, body: { message: 'Email atau password salah.' } });
    const api = createLaravelApi({ fetchImpl, storage });

    await assert.rejects(api.login('siti@nakesa.test', 'salah'), { name: 'ApiError', status: 401, message: 'Email atau password salah.' });
    assert.equal(api.isLoggedIn(), false);
  });

  it('token kedaluwarsa dianggap belum login, dan request dilindungi tidak dikirim', async () => {
    const storage = memoryStorage();
    storage.setItem(SESSION_KEY, JSON.stringify({ token: 'lama', expiresAt: 500 }));
    const { fetchImpl, calls } = fakeFetch();
    const api = createLaravelApi({ fetchImpl, storage, now: () => 1_000 });

    assert.equal(api.isLoggedIn(), false);
    assert.equal(storage.getItem(SESSION_KEY), null);
    await assert.rejects(api.listLayanan(), { status: 401 });
    assert.equal(calls.length, 0);
  });

  it('logout menghapus token dari browser', () => {
    const { api, storage } = loggedInApi();
    api.logout();
    assert.equal(storage.getItem(SESSION_KEY), null);
    assert.equal(api.isLoggedIn(), false);
  });
});

describe('Task 02 · GET /api/layanan', () => {
  it('membaca JSON response dan mengembalikan isi "data"', async () => {
    const data = [{ id: 1, nama: 'Periksa Kehamilan' }, { id: 2, nama: 'Imunisasi Anak' }];
    const { api, calls, logs } = loggedInApi({ status: 200, body: { message: 'Daftar layanan berhasil diambil.', data } });

    assert.deepEqual(await api.listLayanan(), data);
    assert.equal(calls[0].url, 'http://localhost:8000/api/layanan');
    assert.equal(calls[0].method, 'GET');
    assert.equal(calls[0].headers.Accept, 'application/json');
    assert.equal(calls[0].body, undefined);
    assert.equal(logs[0].status, 200);
    assert.equal(logs[0].auth, true);
  });

  it('cek koneksi tanpa token: 401 tetap berarti CORS mengizinkan response dibaca', async () => {
    const storage = memoryStorage();
    const { fetchImpl, calls } = fakeFetch({ status: 401, body: { message: 'Unauthenticated.' } });
    const api = createLaravelApi({ fetchImpl, storage });

    assert.deepEqual(await api.checkConnection(), { status: 401 });
    assert.equal(calls[0].headers.Authorization, undefined);
  });

  it('fetch gagal total (server mati / diblokir CORS) → ApiError status 0 dengan petunjuk', async () => {
    const { api, logs } = loggedInApi(new TypeError('Failed to fetch'));

    await assert.rejects(api.listLayanan(), (error) => {
      assert.ok(error instanceof ApiError);
      assert.equal(error.status, 0);
      assert.match(error.message, /php artisan serve/);
      assert.match(error.message, /config\/cors\.php/);
      return true;
    });
    assert.equal(logs[0].status, 0);
    await assert.rejects(createLaravelApi({ fetchImpl: fakeFetch(new TypeError('x')).fetchImpl, storage: memoryStorage() }).checkConnection(), { status: 0 });
  });
});

describe('Task 03 · CRUD dari frontend', () => {
  it('CREATE tanpa gambar: POST JSON', async () => {
    const { api, calls } = loggedInApi({ status: 201, body: { message: 'Layanan berhasil ditambahkan.', data: { id: 5 } } });

    const result = await api.createLayanan(contoh);
    assert.equal(result.message, 'Layanan berhasil ditambahkan.');
    assert.equal(calls[0].method, 'POST');
    assert.equal(calls[0].url, 'http://localhost:8000/api/layanan');
    assert.equal(calls[0].headers['Content-Type'], 'application/json');
    assert.deepEqual(JSON.parse(calls[0].body), { nama: 'Periksa Kehamilan', deskripsi: 'Pemeriksaan rutin ibu hamil.', harga: 75000, durasi_menit: 30 });
  });

  it('CREATE dengan gambar: POST FormData, Content-Type diisi browser (bukan ditulis sendiri)', async () => {
    const { api, calls } = loggedInApi({ status: 201, body: { message: 'ok' } });
    const file = new File(['gambar'], 'periksa.jpg', { type: 'image/jpeg' });

    await api.createLayanan(contoh, file);
    assert.equal(calls[0].method, 'POST');
    assert.ok(calls[0].body instanceof FormData);
    assert.equal(calls[0].headers['Content-Type'], undefined);
    assert.equal(calls[0].headers.Authorization, 'Bearer eyJ.header.sig');
    assert.equal(calls[0].body.get('nama'), 'Periksa Kehamilan');
    assert.equal(calls[0].body.get('harga'), '75000');
    assert.equal(calls[0].body.get('gambar').name, 'periksa.jpg');
    assert.equal(calls[0].body.has('_method'), false);
  });

  it('UPDATE tanpa gambar: PUT JSON ke /api/layanan/{id}', async () => {
    const { api, calls } = loggedInApi({ status: 200, body: { message: 'Layanan berhasil diperbarui.' } });

    await api.updateLayanan(7, { ...contoh, harga: '90000' });
    assert.equal(calls[0].method, 'PUT');
    assert.equal(calls[0].url, 'http://localhost:8000/api/layanan/7');
    assert.equal(JSON.parse(calls[0].body).harga, 90000);
  });

  it('UPDATE dengan gambar: POST FormData + _method=PUT (PHP hanya membaca file dari POST)', async () => {
    const { api, calls } = loggedInApi({ status: 200, body: { message: 'ok' } });

    await api.updateLayanan(7, contoh, new File(['x'], 'baru.png', { type: 'image/png' }));
    assert.equal(calls[0].method, 'POST');
    assert.equal(calls[0].url, 'http://localhost:8000/api/layanan/7');
    assert.equal(calls[0].body.get('_method'), 'PUT');
    assert.equal(calls[0].body.get('gambar').name, 'baru.png');
  });

  it('DELETE ke /api/layanan/{id}', async () => {
    const { api, calls } = loggedInApi({ status: 200, body: { message: 'Layanan "X" berhasil dihapus.' } });

    assert.equal((await api.deleteLayanan(3)).message, 'Layanan "X" berhasil dihapus.');
    assert.equal(calls[0].method, 'DELETE');
    assert.equal(calls[0].url, 'http://localhost:8000/api/layanan/3');
  });

  it('error 422 membawa pesan per kolom untuk ditampilkan di bawah input', async () => {
    const { api } = loggedInApi({ status: 422, body: { message: 'Data yang dikirim tidak valid.', errors: { nama: ['Nama layanan wajib diisi.'] } } });

    await assert.rejects(api.createLayanan({}), (error) => {
      assert.equal(error.status, 422);
      assert.equal(error.message, 'Data yang dikirim tidak valid.');
      assert.deepEqual(error.errors, { nama: ['Nama layanan wajib diisi.'] });
      return true;
    });
  });

  it('error 401 dari endpoint dilindungi membuang token supaya pengguna login lagi', async () => {
    const { api, storage } = loggedInApi({ status: 401, body: { message: 'Token is invalid.' } });

    await assert.rejects(api.deleteLayanan(1), { status: 401, message: 'Token is invalid.' });
    assert.equal(storage.getItem(SESSION_KEY), null);
  });

  it('error 404 tidak membuang token', async () => {
    const { api } = loggedInApi({ status: 404, body: { message: 'Layanan tidak ditemukan.' } });

    await assert.rejects(api.deleteLayanan(999), { status: 404, message: 'Layanan tidak ditemukan.' });
    assert.equal(api.isLoggedIn(), true);
  });
});
