// Audit SEO Week 14 (checklist slide 09) untuk halaman publik /layanan/ — jalankan: node --test "tests/**/*.test.mjs"
// Memeriksa isi file HTML, robots.txt, sitemap.xml, dan router.php tanpa browser.
import assert from 'node:assert/strict';
import { spawn, spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { describe, it } from 'node:test';
import { fileURLToPath } from 'node:url';

const read = (file) => readFileSync(new URL(`../${file}`, import.meta.url), 'utf8');
const page = read('layanan/index.html');
const count = (html, re) => (html.match(re) ?? []).length;
const attr = (html, re) => html.match(re)?.[1] ?? '';

describe('Halaman publik /layanan/ (layanan/index.html)', () => {
  it('title unik dan relevan, panjang wajar untuk hasil pencarian (≤ 60 karakter)', () => {
    const title = attr(page, /<title>([^<]+)<\/title>/).replace(/&amp;/g, '&');
    assert.match(title, /Layanan & Harga/);
    assert.match(title, /NAKESA/);
    assert.ok(title.length >= 30 && title.length <= 60, `panjang title ${title.length}`);
    // Tidak sama dengan title halaman lain.
    for (const other of ['html/index.html', 'html/layanan-api.html']) {
      assert.notEqual(attr(read(other), /<title>([^<]+)<\/title>/), attr(page, /<title>([^<]+)<\/title>/), other);
    }
  });

  it('meta description sesuai isi, 70–160 karakter', () => {
    const description = attr(page, /<meta name="description" content="([^"]+)"/);
    assert.match(description, /layanan dan harga/i);
    assert.ok(description.length >= 70 && description.length <= 160, `panjang description ${description.length}`);
  });

  it('bahasa, viewport, canonical, dan boleh diindeks', () => {
    assert.match(page, /<html lang="id">/);
    assert.match(page, /<meta name="viewport" content="width=device-width, initial-scale=1.0">/);
    assert.match(page, /<link rel="canonical" href="http:\/\/localhost:3000\/layanan\/">/);
    assert.match(page, /<meta name="robots" content="index, follow">/);
  });

  it('heading terstruktur: tepat satu H1, lalu H2 dan H3', () => {
    assert.equal(count(page, /<h1[\s>]/g), 1);
    assert.ok(count(page, /<h2[\s>]/g) >= 2);
    assert.ok(page.indexOf('<h1') < page.indexOf('<h2'));
  });

  it('semantic HTML: header, nav, main, section, footer, dan breadcrumb', () => {
    for (const tag of ['header', 'nav', 'main', 'section', 'footer']) assert.match(page, new RegExp(`<${tag}[\\s>]`), tag);
    assert.equal(count(page, /<main[\s>]/g), 1);
    assert.match(page, /<nav class="breadcrumb" aria-label="Breadcrumb">/);
    assert.match(page, /aria-current="page"/);
  });

  it('performa: tanpa Tailwind CDN, script module (defer), preconnect ke API', () => {
    assert.doesNotMatch(page, /cdn\.tailwindcss\.com/);
    assert.match(page, /<script type="module" src="\.\.\/js\/pages\/layanan-publik\.js"><\/script>/);
    assert.match(page, /<link rel="preconnect" href="http:\/\/localhost:8000" crossorigin>/);
  });

  it('kerangka kartu memesan ruang sebelum data datang (mencegah layout shift)', () => {
    assert.equal(count(page, /class="layanan-skeleton"/g), 3);
    assert.match(read('css/layanan.css'), /aspect-ratio: 4 \/ 3/);
  });
});

describe('Halaman lain', () => {
  it('halaman kerja staf (layanan-api.html) tidak diindeks', () => {
    assert.match(read('html/layanan-api.html'), /<meta name="robots" content="noindex, nofollow">/);
  });

  it('Beranda menautkan halaman Layanan & Harga dan punya canonical', () => {
    const landing = read('html/index.html');
    assert.match(landing, /href="\.\.\/layanan\/"/);
    assert.match(landing, /<link rel="canonical" href="http:\/\/localhost:3000\/html\/index\.html">/);
  });
});

describe('Technical SEO: robots.txt dan sitemap.xml (folder utama)', () => {
  const robots = read('robots.txt');
  const sitemap = read('sitemap.xml');

  it('robots.txt mengizinkan crawling dan menunjuk ke sitemap', () => {
    assert.match(robots, /^User-agent: \*$/m);
    assert.match(robots, /^Allow: \/$/m);
    assert.match(robots, /^Sitemap: http:\/\/localhost:3000\/sitemap\.xml$/m);
  });

  it('sitemap.xml berisi halaman publik, tanpa halaman yang butuh login', () => {
    assert.match(sitemap, /^<\?xml version="1.0" encoding="UTF-8"\?>/);
    assert.match(sitemap, /<urlset xmlns="http:\/\/www\.sitemaps\.org\/schemas\/sitemap\/0\.9">/);
    const locs = [...sitemap.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1]);
    assert.deepEqual(locs, ['http://localhost:3000/html/index.html', 'http://localhost:3000/layanan/']);
    assert.equal(count(sitemap, /<url>/g), count(sitemap, /<\/url>/g));
  });

  it('URL di sitemap sama dengan canonical halamannya', () => {
    assert.match(sitemap, new RegExp(`<loc>${attr(page, /<link rel="canonical" href="([^"]+)">/)}</loc>`));
  });
});

// router.php dijalankan sungguhan dengan server bawaan PHP (dilewati kalau perintah php tidak ada).
const hasPhp = spawnSync('php', ['-v']).status === 0;

describe('router.php (php -S)', { skip: !hasPhp && 'php tidak tersedia' }, () => {
  it('/layanan diarahkan 301 ke /layanan/, file rahasia tidak bisa dibuka', async () => {
    const port = 3900 + Math.floor(Math.random() * 90);
    const root = fileURLToPath(new URL('..', import.meta.url)); // juga benar di Windows
    const server = spawn('php', ['-S', `127.0.0.1:${port}`, 'router.php'], { cwd: root, stdio: 'ignore' });
    try {
      let ready = false;
      for (let i = 0; i < 40 && !ready; i++) {
        await new Promise((r) => setTimeout(r, 100));
        ready = await fetch(`http://127.0.0.1:${port}/robots.txt`).then(() => true, () => false);
      }
      const get = (path) => fetch(`http://127.0.0.1:${port}${path}`, { redirect: 'manual' });

      const redirect = await get('/layanan');
      assert.equal(redirect.status, 301);
      assert.equal(redirect.headers.get('location'), '/layanan/');

      const halaman = await get('/layanan/');
      assert.equal(halaman.status, 200);
      assert.match(await halaman.text(), /<h1 id="judul-halaman">/);

      for (const path of ['/laravel/.env.example', '/laravel/composer.json', '/.git/config', '/app/', '/data/']) {
        assert.equal((await get(path)).status, 404, path);
      }
      assert.equal((await get('/js/laravel-api.js')).status, 200); // nama file yang mengandung "laravel" tetap bisa
    } finally {
      server.kill();
    }
  });
});
