<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Digital Printing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { display: ['Syne','sans-serif'], body: ['DM Sans','sans-serif'] },
                colors: { ink: { 50:'#f5f5f5',100:'#e8e8e8',200:'#d1d1d1',400:'#a3a3a3',500:'#737373',700:'#404040',800:'#1f1f1f',900:'#0f0f0f' }, press: { DEFAULT:'#f97316',dark:'#c2410c' } }
            }}
        }
    </script>
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        h1,h2,.font-display { font-family: 'Syne', sans-serif; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        .fade-up { animation: fadeUp 0.6s ease forwards; }
    </style>
</head>
<body class="bg-ink-900 min-h-screen flex items-center justify-center px-4">

    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-5"
         style="background-image: linear-gradient(#fff 1px,transparent 1px), linear-gradient(90deg,#fff 1px,transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute top-0 left-0 right-0 h-1 bg-press"></div>

    <div class="relative w-full max-w-sm fade-up">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-2">
                <span class="w-10 h-10 bg-press flex items-center justify-center text-white font-display font-700 text-sm">DP</span>
                <span class="font-display font-700 text-white text-xl">Digital Printing</span>
            </div>
            <p class="text-ink-400 text-sm">Panel Admin & Operator</p>
        </div>

        {{-- Form Card --}}
        <div class="bg-white p-8">
            <h2 class="font-display font-700 text-ink-900 text-lg mb-6">Masuk ke Panel</h2>

            @if(session('error'))
            <div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm px-3 py-2.5 mb-5">
                <span>✕</span> {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="youremail@gmail.com"
                           class="w-full border border-ink-200 px-3 py-2.5 text-sm focus:outline-none focus:border-ink-900 transition-colors @error('email') border-red-400 @enderror"
                           required autofocus>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="relative">
                        <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">Password</label>
                            <input type="password" name="password" id="password"
                            placeholder="••••••••"
                            class="w-full border border-ink-200 px-3 py-2.5 pr-10 text-sm focus:outline-none focus:border-ink-900 transition-colors"
                            required>
                            <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-9 text-gray-500 hover:text-gray-800">
                                👁️
                            </button>
                    </div>
                        <script>
                        function togglePassword() {
                            const input = document.getElementById('password');

                            if (input.type === "password") {
                                input.type = "text";
                            } else {
                                input.type = "password";
                            }
                        }
                        </script>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="w-3 h-3">
                    <label for="remember" class="text-xs text-ink-500 cursor-pointer">Ingat saya</label>
                </div>

                <button type="submit"
                        class="w-full bg-ink-900 text-white font-display font-600 py-3 text-sm shadow-[4px_4px_0px_#f97316] hover:shadow-[2px_2px_0px_#f97316] transition-all mt-2">
                    Masuk →
                </button>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/') }}" class="text-xs text-ink-400 hover:text-ink-200 transition-colors">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</body>
</html>