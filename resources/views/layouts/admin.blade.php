<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - DP Admin Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body:    ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        ink: {
                            DEFAULT: '#0f0f0f',
                            50:  '#f5f5f5',
                            100: '#e8e8e8',
                            200: '#d1d1d1',
                            400: '#a3a3a3',
                            500: '#737373',
                            700: '#404040',
                            800: '#1f1f1f',
                            900: '#0f0f0f',
                        },
                        press: {
                            DEFAULT: '#f97316',
                            light:   '#fed7aa',
                            dark:    '#c2410c',
                        },
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Syne', sans-serif; }
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-thumb { background: #404040; border-radius: 2px; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.4s ease forwards; }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100 text-gray-900 flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-56 bg-gray-900 flex flex-col shrink-0 overflow-y-auto">

        {{-- Logo --}}
        <div class="px-4 py-5 border-b border-gray-700">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 bg-orange-500 flex items-center justify-center text-white text-xs font-bold rounded-sm">AP</span>
                <div class="leading-tight">
                    <div class="font-bold text-white text-sm">ALL Printing Tawangargo</div>
                    <div class="text-gray-400 text-xs">Admin Panel</div>
                </div>
            </div>
        </div>

        {{-- User Info --}}
        <div class="px-4 py-3 border-b border-gray-700">
            <div class="text-gray-500 text-xs uppercase tracking-widest mb-1">Login sebagai</div>
            <div class="text-white text-sm font-medium truncate">{{ auth()->user()->name }}</div>
            <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-sm text-white {{ auth()->user()->isAdmin() ? 'bg-orange-500' : 'bg-gray-600' }}">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5">
            <div class="text-gray-500 text-xs uppercase tracking-widest px-3 mb-2">Menu Utama</div>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500 text-white font-medium' : '' }}">
                <span class="text-base leading-none">&#9638;</span>
                <span>Dashboard</span>
            </a>

            {{-- Pesanan --}}
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-orange-500 text-white font-medium' : '' }}">
                <span class="text-base leading-none">&#9672;</span>
                <span>Pesanan</span>
                @php $pendingCount = \App\Models\Order::where('status', 'pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full font-bold">{{ $pendingCount }}</span>
                @endif
            </a>

            {{-- Produk (admin only) --}}
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-orange-500 text-white font-medium' : '' }}">
                <span class="text-base leading-none">&#9679;</span>
                <span>Produk</span>
            </a>
            @endif

            {{-- Pembayaran --}}
            <a href="{{ route('admin.payments.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.payments.*') ? 'bg-orange-500 text-white font-medium' : '' }}">
                <span class="text-base leading-none">&#9678;</span>
                <span>Pembayaran</span>
                @php $pendingPay = \App\Models\Payment::where('status', 'pending')->count(); @endphp
                @if($pendingPay > 0)
                    <span class="ml-auto bg-yellow-500 text-white text-xs px-1.5 py-0.5 rounded-full font-bold">{{ $pendingPay }}</span>
                @endif
            </a>

            {{-- Laporan (admin only) --}}
            @if(auth()->user()->isAdmin())
            <div class="text-gray-500 text-xs uppercase tracking-widest px-3 pt-4 pb-2">Menu Lainnya</div>
            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-orange-500 text-white font-medium' : '' }}">
                <span class="text-base leading-none">&#9647;</span>
                <span>Laporan</span>
            </a>
            <a href="{{ route('admin.karyawan.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.karyawan.*') ? 'bg-orange-500 text-white font-medium' : '' }}">
                <span class="text-base leading-none">&#9734;</span>
                <span>Karyawan</span>
            </a>
            @endif
        </nav>

        {{-- Footer Sidebar --}}
        <div class="p-3 border-t border-gray-700 space-y-1">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 text-sm rounded text-red-400 hover:bg-red-900 hover:text-red-200 transition-colors text-left">
                    <span>&#8594;</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between shrink-0 shadow-sm">
            <div>
                <h1 class="font-bold text-gray-900 text-lg leading-none" style="font-family: Syne, sans-serif;">
                    @yield('page-title', 'Dashboard')
                </h1>
                <div class="text-xs text-gray-500 mt-0.5">@yield('page-subtitle', '')</div>
            </div>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <span>{{ now()->format('d M Y') }}</span>
                <span class="text-gray-300">|</span>
                <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-6 mt-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-2.5 rounded">
                <span class="font-bold text-green-500">&#10003;</span>
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-green-400 hover:text-green-600">&#10005;</button>
            </div>
        @endif
        @if(session('error'))
            <div class="mx-6 mt-4 flex items-center gap-2 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-2.5 rounded">
                <span class="font-bold text-red-500">&#10005;</span>
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600">&#10005;</button>
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>