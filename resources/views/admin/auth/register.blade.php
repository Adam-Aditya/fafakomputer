<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Buat Akun Member - fafakomputer.</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md my-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
            <!-- Top Midnight Navy Header -->
            <div class="bg-[#0A1120] px-8 py-7 text-center relative overflow-hidden">
                <div class="pointer-events-none absolute -top-12 left-1/2 -translate-x-1/2 w-56 h-24 bg-[#1D4ED8]/30 blur-2xl rounded-full"></div>
                <div class="relative z-10">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white inline-flex items-center">
                        <span>fafakomputer</span><span class="text-[#3B82F6]">.</span>
                    </a>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Daftar Member Loyalty 5x = 1 FREE</p>
                </div>
            </div>

            <!-- Register Form -->
            <div class="p-8">
                <h1 class="text-lg font-bold text-[#0A1120]">Buat Akun Member</h1>
                <p class="text-xs text-[#64748B] mt-1 mb-6">Kumpulkan stamp setiap selesai servis untuk klaim gratis Deep Clean.</p>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 font-medium">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Budi Santoso"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required
                               placeholder="budisantoso"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               placeholder="budi@email.com"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    <div>
                        <label for="phone_wa" class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp</label>
                        <input type="text" id="phone_wa" name="phone_wa" value="{{ old('phone_wa') }}" required
                               placeholder="081234567890"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <input type="password" id="password" name="password" required
                               placeholder="Minimal 10 karakter" minlength="10" autocomplete="new-password"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                        <p class="text-[11px] text-slate-500 mt-1">{{ \App\Support\Security\PasswordPolicy::hint() }}</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               placeholder="Ulangi password"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
                    </div>

                    @include('partials.privacy-consent', ['dataList' => 'nama, username, email, dan nomor WhatsApp', 'purpose' => 'pengelolaan akun member & program loyalti'])

                    <button type="submit"
                            class="w-full mt-2 bg-[#0A1120] hover:bg-black text-white font-semibold py-3 rounded-xl text-sm transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-[#64748B]">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-[#1D4ED8] hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
