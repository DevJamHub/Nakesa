// Pastikan setiap src/href lokal di HTML/PHP dan setiap import relatif di JS menunjuk ke file yang ada.
import { readFileSync, existsSync, readdirSync, statSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';

const walk = (d) => readdirSync(d).flatMap((n) => {
  const p = join(d, n);
  // vendor/ (paket Composer) dan laravel/storage/ (cache view Laravel) tidak di-commit.
  if (n.startsWith('.') || n === 'node_modules' || n === 'vendor' || p === join('laravel', 'storage')) return [];
  return statSync(p).isDirectory() ? walk(p) : [p];
});

// {{ … }} = link Blade (Laravel), dibuat route() saat halaman dijalankan.
const isLocal = (u) => u && !/^(https?:|\/\/|#|mailto:|tel:|data:|javascript:|\$\{|<\?|\{\{)/.test(u);
const missing = [];
for (const file of walk('.')) {
  // Slide dosen (Weekly Task/weekN.html) berisi contoh kode seperti src="gedung.webp" sebagai teks, bukan link sungguhan.
  if (/^Weekly Task[\\/]week\d+\.html$/.test(file)) continue;
  let refs = [];
  const src = readFileSync(file, 'utf8');
  if (/\.(html|php)$/.test(file)) refs = [...src.matchAll(/\b(?:src|href)\s*=\s*["']([^"']+)["']/g)].map((m) => m[1]);
  else if (file.endsWith('.js')) refs = [...src.matchAll(/(?:\bfrom\s*|\bimport\s*\(?\s*)["'](\.{1,2}\/[^"']+)["']/g)].map((m) => m[1]);
  for (const ref of refs.filter(isLocal)) {
    const clean = ref.split(/[?#]/)[0];
    if (!clean) continue;
    // Template di folder View/ di-include oleh front controller satu folder di atasnya (php/View → php/praktik.php),
    // jadi link relatifnya dibaca browser dari folder itu.
    const base = /(^|[\\/])View[\\/]/.test(file) ? dirname(dirname(file)) : dirname(file);
    const target = clean.startsWith('/') ? resolve('.' + clean) : resolve(base, clean);
    if (!existsSync(target)) missing.push(`${file}: ${ref}`);
  }
}
if (missing.length) {
  console.error('Referensi file tidak ditemukan:\n' + missing.join('\n'));
  process.exit(1);
}
console.log('Semua referensi file lokal valid.');
