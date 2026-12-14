@extends('layouts.auth', ['title' => 'Verifikasi 2FA', 'subtitle' => 'Verifikasi Dua Langkah (2FA)'])

@section('content')
    <h1 class="text-lg font-bold text-[#0A1120]">Masukkan Kode Verifikasi</h1>
    <p class="text-xs text-[#64748B] mt-1 mb-5">Buka aplikasi authenticator Anda dan masukkan kode 6 digit untuk fafakomputer.</p>

    <form action="{{ route('admin.two-factor.challenge.verify') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="code" class="block text-xs font-semibold text-slate-700 mb-1.5">Kode 6 digit</label>
            <input type="text" id="code" name="code" autofocus inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]*" maxlength="7"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-center tracking-[0.4em] text-lg font-semibold text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
        </div>

        <details class="text-xs text-slate-600">
            <summary class="cursor-pointer font-semibold text-[#1D4ED8]">Tidak bisa akses aplikasi authenticator? Pakai recovery code</summary>
            <div class="mt-3">
                <label for="recovery_code" class="block text-xs font-semibold text-slate-700 mb-1.5">Recovery code (sekali pakai)</label>
                <input type="text" id="recovery_code" name="recovery_code" autocomplete="off" maxlength="32" placeholder="XXXXX-XXXXX"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-mono text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
            </div>
        </details>

        <button type="submit" class="w-full bg-[#0A1120] hover:bg-black text-white font-semibold py-3 rounded-xl text-sm transition-all cursor-pointer">
            Verifikasi &amp; Masuk
        </button>
    </form>

    <div class="mt-5 text-center">
        <a href="{{ route('admin.login') }}" class="text-xs font-semibold text-slate-500 hover:text-[#1D4ED8]">← Batal, kembali ke login</a>
    </div>
@endsection
