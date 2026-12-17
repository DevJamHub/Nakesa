// Week 13 · API Integration — client REST API Laravel untuk frontend NAKESA.
//
//   FRONTEND (http://localhost:3000, html/layanan-api.html)
//     → fetch() HTTP REQUEST → BROWSER memeriksa CORS → LARAVEL API (http://localhost:8000/api)
//     → JWT middleware → controller → database → JSON RESPONSE → frontend menampilkan data
//
// Origin frontend (:3000) dan API (:8000) berbeda port, jadi setiap request adalah request LINTAS ORIGIN.
// Browser hanya memberikan response ke JavaScript kalau Laravel membalas dengan header
// Access-Control-Allow-Origin untuk origin ini (laravel/config/cors.php, Week 13 · Task 01).
//
// File ini tidak menyentuh DOM, sehingga bisa diuji dengan Node: tests/laravel-api.test.mjs.

/** Alamat REST API Laravel (php artisan serve). Semua endpoint ada di bawah /api. */
export const API_BASE_URL = 'http://localhost:8000/api';

/** Kunci sessionStorage tempat token JWT disimpan (hilang saat tab browser ditutup). */
export const SESSION_KEY = 'nakesa-laravel-jwt';

/** Error dari API: status HTTP (0 = tidak ada response), pesan, dan error per kolom (422). */
export class ApiError extends Error {
  constructor(message, { status = 0, errors = {}, body = null } = {}) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
    this.body = body;
  }
}

/** Kolom Layanan yang dikirim ke API (sama dengan LayananRequest di Laravel). */
const FIELDS = ['nama', 'deskripsi', 'harga', 'durasi_menit'];
const NUMBER_FIELDS = ['harga', 'durasi_menit'];

/** Isian form → data Layanan. Angka dikirim sebagai number; isian kosong tetap kosong supaya Laravel membalas "wajib diisi". */
export function toLayananPayload(fields) {
  const payload = {};
  for (const name of FIELDS) {
    const value = typeof fields[name] === 'string' ? fields[name].trim() : fields[name];
    payload[name] = NUMBER_FIELDS.includes(name) && value !== '' && value != null ? Number(value) : (value ?? '');
  }
  return payload;
}

/**
 * Membuat client API.
 * Parameter selain baseUrl hanya diganti oleh test: fetch palsu, storage palsu, dan jam palsu.
 */
export function createLaravelApi({
  baseUrl = API_BASE_URL,
  fetchImpl = (...args) => globalThis.fetch(...args),
  storage = globalThis.sessionStorage,
  now = () => Date.now(),
  onRequest = () => {},
} = {}) {
  const base = baseUrl.replace(/\/+$/, '');

  /* ---------- Token JWT (strategi penyimpanan: sessionStorage) ---------- */

  function getSession() {
    let session = null;
    try {
      session = JSON.parse(storage?.getItem(SESSION_KEY) ?? 'null');
    } catch {
      session = null;
    }
    // Token yang sudah lewat expires_in dibuang, supaya pengguna langsung diminta login lagi.
    if (!session?.token || !(session.expiresAt > now())) {
      if (session) clearSession();
      return null;
    }
    return session;
  }

  function saveSession(session) {
    storage?.setItem(SESSION_KEY, JSON.stringify(session));
  }

  function clearSession() {
    storage?.removeItem(SESSION_KEY);
  }

  /* ---------- Satu fungsi untuk semua request ---------- */

  /**
   * method: GET / POST / PUT / DELETE.
   * path: endpoint setelah /api, misalnya 'layanan' atau 'layanan/3'.
   * body: object biasa → dikirim sebagai JSON; FormData → dikirim sebagai multipart (untuk file gambar).
   * auth: true = kirim "Authorization: Bearer <token>" (endpoint yang dilindungi JWT).
   */
  async function request(method, path, { body, auth = true } = {}) {
    const url = `${base}/${path}`;
    const headers = { Accept: 'application/json' }; // minta jawaban JSON, termasuk untuk error
    let payload;

    if (body instanceof FormData) {
      // Content-Type TIDAK ditulis sendiri: browser yang mengisi "multipart/form-data; boundary=…".
      payload = body;
    } else if (body !== undefined) {
      headers['Content-Type'] = 'application/json';
      payload = JSON.stringify(body);
    }

    if (auth) {
      const session = getSession();
      if (!session) throw new ApiError('Sesi login berakhir. Silakan login lagi.', { status: 401 });
      headers.Authorization = `Bearer ${session.token}`;
    }

    const started = now();
    const entry = { method, url, bodyType: describeBody(body), auth };
    let response;
    try {
      response = await fetchImpl(url, { method, headers, body: payload });
    } catch {
      // fetch() hanya gagal total kalau TIDAK ADA response yang boleh dibaca: server mati, alamat salah,
      // atau browser memblokir response karena izin CORS tidak cocok. JavaScript sengaja tidak diberi tahu
      // penyebab persisnya; pesan CORS lengkapnya hanya muncul di tab Console browser.
      const error = new ApiError(
        `Tidak bisa menghubungi Laravel API di ${base}. Pastikan "php artisan serve" berjalan dan origin frontend ini `
        + 'diizinkan di laravel/config/cors.php. Detail error CORS ada di tab Console browser.',
        { status: 0 },
      );
      onRequest({ ...entry, status: 0, ms: now() - started, data: null });
      throw error;
    }

    const data = await response.json().catch(() => null); // response.json(): body JSON → object JavaScript
    onRequest({ ...entry, status: response.status, ms: now() - started, data });

    if (!response.ok) {
      // 401 di endpoint yang dilindungi = token ditolak (kedaluwarsa/palsu): token dibuang, login lagi.
      if (response.status === 401 && auth) clearSession();
      throw new ApiError(data?.message ?? `Server menjawab ${response.status}.`, {
        status: response.status,
        errors: data?.errors ?? {},
        body: data,
      });
    }
    return data;
  }

  /** Data Layanan → body request. Dengan file gambar: FormData; tanpa file: JSON biasa. */
  function layananBody(fields, file, methodOverride) {
    const payload = toLayananPayload(fields);
    if (!file) return payload;

    const formData = new FormData();
    for (const [name, value] of Object.entries(payload)) formData.append(name, value);
    formData.append('gambar', file);
    // PHP hanya membaca file dari request POST. Untuk update, request dikirim sebagai POST
    // lalu Laravel membacanya sebagai PUT dari field _method (method spoofing).
    if (methodOverride) formData.append('_method', methodOverride);
    return formData;
  }

  return {
    baseUrl: base,
    getSession,
    isLoggedIn: () => getSession() !== null,

    /** POST /api/login → simpan JWT. Mengembalikan data user. */
    async login(email, password) {
      const data = await request('POST', 'login', { body: { email: email.trim(), password }, auth: false });
      saveSession({
        token: data.access_token,
        expiresAt: now() + Number(data.expires_in ?? 3600) * 1000,
        user: data.user,
      });
      return data.user;
    },

    /** Keluar di sisi frontend: token dihapus dari browser (JWT tidak disimpan di server). */
    logout: clearSession,

    /**
     * Cek koneksi + CORS tanpa login: GET /api/layanan tanpa token.
     * Jawaban 401 justru tanda berhasil, karena berarti browser MENGIZINKAN JavaScript membaca response API.
     */
    async checkConnection() {
      try {
        await request('GET', 'layanan', { auth: false });
        return { status: 200 };
      } catch (error) {
        if (error.status > 0) return { status: error.status };
        throw error;
      }
    },

    /** GET /api/layanan → array layanan. */
    async listLayanan() {
      return (await request('GET', 'layanan')).data;
    },

    /** POST /api/layanan → layanan baru (201). */
    createLayanan(fields, file = null) {
      return request('POST', 'layanan', { body: layananBody(fields, file) });
    },

    /** PUT /api/layanan/{id} (JSON), atau POST + _method=PUT kalau membawa file gambar. */
    updateLayanan(id, fields, file = null) {
      return file
        ? request('POST', `layanan/${id}`, { body: layananBody(fields, file, 'PUT') })
        : request('PUT', `layanan/${id}`, { body: layananBody(fields) });
    },

    /** DELETE /api/layanan/{id}. */
    deleteLayanan(id) {
      return request('DELETE', `layanan/${id}`);
    },

    /**
     * Week 14: GET /api/layanan-publik → array layanan untuk halaman publik /layanan/ (tanpa token).
     * Isinya hanya kolom publik: id, slug, nama, deskripsi, harga, durasi_menit, gambar_url.
     */
    async listLayananPublik() {
      return (await request('GET', 'layanan-publik', { auth: false })).data;
    },
  };
}

/** Ringkasan body untuk log request di halaman: "JSON", "FormData (nama, …, gambar)", atau "—". */
export function describeBody(body) {
  if (body instanceof FormData) return `FormData (${[...body.keys()].join(', ')})`;
  return body === undefined ? '—' : 'JSON';
}
