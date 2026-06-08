<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ALL Printing Tawangargo')</title>

    {{-- Fonts: Syne (display) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

    {{-- Tailwind CDN (development) — ganti dengan Vite build untuk production --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        ink:    { DEFAULT: '#0f0f0f', 50: '#f5f5f5', 100: '#e8e8e8', 200: '#d1d1d1', 500: '#737373', 800: '#1f1f1f', 900: '#0f0f0f' },
                        press:  { DEFAULT: '#f97316', light: '#fed7aa', dark: '#c2410c' },
                    },
                }
            }
        }
    </script>

    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,.font-display { font-family: 'Syne', sans-serif; }

        /* Grain texture overlay */
        body::before {
            content: '';
            position: fixed; inset: 0; pointer-events: none; z-index: 50;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: 0.35;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #f5f5f5; }
        ::-webkit-scrollbar-thumb { background: #0f0f0f; border-radius: 2px; }

        /* Fade-in animation */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.5s ease forwards; }
        .fade-up-1 { animation-delay: 0.05s; opacity: 0; }
        .fade-up-2 { animation-delay: 0.12s; opacity: 0; }
        .fade-up-3 { animation-delay: 0.20s; opacity: 0; }

        /* Accent underline on nav */
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute; bottom: -2px; left: 0; width: 0; height: 2px;
            background: #f97316; transition: width 0.25s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        /* Press button effect */
        .btn-press { transition: transform 0.1s ease, box-shadow 0.1s ease; }
        .btn-press:active { transform: translateY(2px); box-shadow: none !important; }
    </style>

    @stack('styles')
</head>

<body class="bg-ink-50 text-ink-900 min-h-screen"style="min-height: 100vh; display: flex; flex-direction: column;">

    {{-- ── Navbar ─────────────────────────────────────────── --}}
    <header class="sticky top-0 z-40 bg-white border-b border-ink-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <span class="w-8 h-8 bg-ink-900 text-white flex items-center justify-center text-xs font-display font-800 tracking-tight">AP</span>
                <span class="font-display font-700 text-ink-900 text-lg leading-none">ALL Printing<br><span class="text-press">Tawangargo</span></span>
            </a>

            {{-- Nav Links --}}
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}"         class="nav-link text-sm font-medium text-ink-800 hover:text-ink-900 {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('products.index') }}" class="nav-link text-sm font-medium text-ink-800 hover:text-ink-900 {{ request()->routeIs('products.*') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('orders.create') }}"  class="nav-link text-sm font-medium text-ink-800 hover:text-ink-900 {{ request()->routeIs('orders.create') ? 'active' : '' }}">Pesan Sekarang</a>
                <a href="{{ route('tracking.index') }}" class="nav-link text-sm font-medium text-ink-800 hover:text-ink-900 {{ request()->routeIs('tracking.*') ? 'active' : '' }}">Lacak Pesanan</a>
            </nav>

            {{-- CTA --}}
            <a href="{{ route('orders.create') }}"
               class="btn-press hidden md:inline-flex items-center gap-2 bg-ink-900 text-white text-sm font-medium px-4 py-2 shadow-[3px_3px_0px_#f97316] hover:shadow-[1px_1px_0px_#f97316] transition-all">
                Order Sekarang →
            </a>

            {{-- Mobile hamburger --}}
            <button id="menu-toggle" class="md:hidden p-2">
                <div class="w-5 h-0.5 bg-ink-900 mb-1 transition-all" id="bar1"></div>
                <div class="w-5 h-0.5 bg-ink-900 mb-1 transition-all" id="bar2"></div>
                <div class="w-5 h-0.5 bg-ink-900 transition-all" id="bar3"></div>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-ink-100 bg-white px-4 py-4 space-y-3">
            <a href="{{ url('/') }}"                    class="block text-sm font-medium py-1">Beranda</a>
            <a href="{{ route('products.index') }}"     class="block text-sm font-medium py-1">Produk</a>
            <a href="{{ route('orders.create') }}"      class="block text-sm font-medium py-1">Pesan Sekarang</a>
            <a href="{{ route('tracking.index') }}"     class="block text-sm font-medium py-1">Lacak Pesanan</a>
            <a href="{{ route('orders.create') }}" class="block mt-2 bg-ink-900 text-white text-center text-sm font-medium py-2">Order Sekarang →</a>
        </div>
    </header>

    {{-- ── Flash Messages ──────────────────────────────────── --}}
    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-4">
            <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3">
                <span class="text-green-500">✓</span>
                {{ session('success') }}
                <button onclick="this.parentElement.remove()" class="ml-auto text-green-400 hover:text-green-600">✕</button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-4">
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3">
                <span class="text-red-500">✕</span>
                {{ session('error') }}
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600">✕</button>
            </div>
        </div>
    @endif

    {{-- ── Main Content ─────────────────────────────────────── --}}
    <main style="flex: 1;">
        @yield('content')
    </main>

    {{-- ── Footer ───────────────────────────────────────────── --}}
    <footer class="bg-ink-900 text-white mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 bg-press flex items-center justify-center text-white text-xs font-display font-700">DP</span>
                    <span class="font-display font-700 text-lg">ALL Printing Tawangargo</span>
                </div>
                <p class="text-ink-200 text-sm leading-relaxed">Layanan cetak digital berkualitas tinggi. Cepat, rapi, dan harga terjangkau.</p>
            </div>
            <div>
                <h4 class="font-display font-600 mb-3 text-sm uppercase tracking-widest text-ink-200">Layanan</h4>
                <ul class="space-y-2 text-sm text-ink-200">
                    <li><a href="#" class="hover:text-press transition-colors">Banner & Spanduk</a></li>
                    <li><a href="#" class="hover:text-press transition-colors">Brosur & Kartu Nama</a></li>
                    <li><a href="#" class="hover:text-press transition-colors">Sticker & Undangan</a></li>
                    <li><a href="#" class="hover:text-press transition-colors">X-Banner & Roll Up</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-display font-600 mb-3 text-sm uppercase tracking-widest text-ink-200">Kontak</h4>
                <ul class="space-y-2 text-sm text-ink-200">
                    <li class="flex items-center gap-2">📍 Jl.Raya Tawangargo Dusun Ngudi RT.30 RW.09 Desa Tawangargo Kecamatan Karangploso</li>
                    <li class="flex items-center gap-2">📱 <a href="https://wa.me/6281234567890" class="hover:text-press">+62 812-3456-7890</a></li>
                    <li class="flex items-center gap-2">⏰ Senin–Sabtu, 08.00–17.00</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-ink-800 max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between text-xs text-ink-500">
            <span>© {{ date('Y') }} ALL Printing Tawangargo</span>
            <span>Sistem Informasi Pelayanan Digital Printing</span>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const toggle = document.getElementById('menu-toggle');
        const menu   = document.getElementById('mobile-menu');
        toggle?.addEventListener('click', () => menu.classList.toggle('hidden'));
    </script>

    @stack('scripts')
</body>
</html>
