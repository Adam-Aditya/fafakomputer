@extends('layouts.auth', ['title' => 'Ganti Password', 'subtitle' => 'Keamanan Akun'])

@section('content')
    <h1 class="text-lg font-bold text-[#0A1120]">Ganti Password</h1>
    @if ($forced)
        <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 mt-2 mb-5">
            Password Anda baru saja direset oleh admin. Demi keamanan, buat password baru sebelum melanjutkan.
        </p>
    @else
        <p class="text-xs text-[#64748B] mt-1 mb-5">Perbarui password akun Anda.</p>
    @endif

    <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                {{ $forced ? 'Password sementara dari admin' : 'Password saat ini' }}
            </label>
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password baru</label>
            <input type="password" id="password" name="password" required autocomplete="new-password" minlength="{{ config('security.password.min_length') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
            <p class="text-[11px] text-slate-500 mt-1">{{ \App\Support\Security\PasswordPolicy::hint() }}</p>
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Ulangi password baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
        </div>

        <button type="submit" class="w-full bg-[#0A1120] hover:bg-black text-white font-semibold py-3 rounded-xl text-sm transition-all cursor-pointer">
            Simpan Password Baru
        </button>
    </form>

    <form action="{{ route('logout') }}" method="POST" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-xs font-semibold text-slate-500 hover:text-[#1D4ED8] cursor-pointer">Keluar</button>
    </form>
@endsection
