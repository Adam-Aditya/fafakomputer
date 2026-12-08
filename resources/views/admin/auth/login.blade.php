<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - fafakomputer.</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
            <!-- Top Midnight Navy Header -->
            <div class="bg-[#0A1120] px-8 py-7 text-center relative overflow-hidden">
                <div class="pointer-events-none absolute -top-12 left-1/2 -translate-x-1/2 w-56 h-24 bg-[#1D4ED8]/30 blur-2xl rounded-full"></div>
                <div class="relative z-10">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white inline-flex items-center">
                        <span>fafakomputer</span><span class="text-[#3B82F6]">.</span>
                    </a>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Member Loyalty &amp; Admin Panel</p>
                </div>
            </div>

            <!-- Login Form -->
            <div class="p-8">
                <h1 class="text-lg font-bold text-[#0A1120]">Masuk ke Akun Anda</h1>
                <p class="text-xs text-[#64748B] mt-1 mb-6">Masuk sebagai Member Loyalty 5x atau Administrator.</p>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="login" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau Username</label>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                               placeholder="nama@email.com atau username"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                            <span>Ingat saya</span>
                        </label>
                        <a href="https://wa.me/62895365035256?text=Halo%20admin%20fafakomputer%2C%20saya%20lupa%20password%20akun%20member%20saya." target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-slate-500 hover:text-[#1D4ED8] transition-colors">
                            Lupa Password?
                        </a>
                    </div>

                    <div class="pt-1 text-right">
                        <a href="{{ route('home') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">
                            ← Kembali ke Beranda
                        </a>
                    </div>

                    <button type="submit"
                            class="w-full mt-2 bg-[#0A1120] hover:bg-black text-white font-semibold py-3 rounded-xl text-sm transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer">
                        Masuk
                    </button>
                </form>

                <!-- Buat Akun (Register) -->
                <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                    <p class="text-xs text-[#64748B] mb-3">Belum punya akun Member Loyalty 5x?</p>
                    <a href="{{ route('register') }}"
                       class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-[#0A1120] font-semibold py-2.5 px-4 text-xs sm:text-sm transition-all">
                        <span>Buat Akun</span>
                        <span class="text-xs">↗</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
