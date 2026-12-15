<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#faf9f5">
  {{-- Week 14: halaman admin CRUD tidak untuk hasil pencarian. Halaman publiknya: frontend /layanan/. --}}
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title') · NAKESA</title>
  {{-- Tailwind Play CDN, sama seperti halaman NAKESA lain (tanpa build step). Warna dan font mengikuti js/tailwind-setup.js. --}}
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            canvas: '#faf9f5', surface: '#ffffff', raised: '#f0eee6', line: '#e8e6dc',
            ink: '#141413', body: '#3d3929', muted: '#73726c', accent: '#c96442', 'accent-ink': '#b05232',
            'green-soft': '#edf3ec', green: '#448361', 'red-soft': '#fdebec', red: '#c44540',
            'blue-soft': '#e7f3f8', blue: '#337ea9',
          },
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            serif: ['"Source Serif 4"', 'Georgia', 'serif'],
          },
        },
      },
    };
  </script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600&display=swap">
</head>
<body class="min-h-screen bg-canvas font-sans text-[16px] leading-relaxed text-body antialiased">
  <header class="border-b border-line bg-canvas/80 backdrop-blur">
    <div class="mx-auto flex max-w-5xl items-center gap-3 px-4 py-3">
      <a href="{{ route('layanan.index') }}" class="flex items-center gap-3 no-underline">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-[#e48a5f] via-accent to-[#a3442a] text-lg font-bold text-white">N</span>
        <span class="grid leading-tight">
          <strong class="font-serif text-lg font-semibold text-ink">NAKESA</strong>
          <small class="text-xs text-muted">Digital Practice Management · Laravel</small>
        </span>
      </a>
    </div>
  </header>

  <main class="mx-auto grid max-w-5xl gap-5 px-4 py-6">
    @if (session('status'))
      <p class="rounded-lg bg-green-soft px-4 py-2.5 text-sm font-medium text-green" role="status">✅ {{ session('status') }}</p>
    @endif

    @yield('content')
  </main>

  <footer class="mx-auto max-w-5xl px-4 pb-8 text-xs text-muted">
    Data di halaman ini dibaca dari tabel <code>layanan</code> di database MySQL lewat Model Eloquent <code>Layanan</code> (Week 9).
  </footer>

  <script>
    // Konfirmasi sebelum menghapus: setiap form dengan data-confirm menanyakan dulu.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
      });
    });
  </script>
</body>
</html>
