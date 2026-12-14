@extends('layouts.auth', ['title' => 'Aktifkan 2FA', 'subtitle' => 'Verifikasi Dua Langkah (2FA)'])

@section('content')
    <h1 class="text-lg font-bold text-[#0A1120]">Aktifkan Verifikasi Dua Langkah</h1>
    <p class="text-xs text-[#64748B] mt-1 mb-5">
        Akun panel admin wajib memakai 2FA. Pindai QR di bawah dengan aplikasi authenticator
        (Google Authenticator, Microsoft Authenticator, Authy, 2FAS), lalu masukkan kode 6 digit yang muncul.
    </p>

    <div class="flex justify-center mb-4">
        <div class="p-3 bg-white border border-slate-200 rounded-2xl">
            {{-- SVG dibangkitkan server dari URL otpauth milik sendiri (bukan input pengguna). --}}
            {!! $qrSvg !!}
        </div>
    </div>

    <div class="mb-5 text-center">
        <p class="text-[11px] text-slate-500">Tidak bisa memindai? Masukkan kunci ini secara manual:</p>
        <code class="block mt-1 text-xs font-mono font-semibold text-[#0A1120] break-all select-all">{{ trim(chunk_split($secret, 4, ' ')) }}</code>
    </div>

    <form action="{{ route('admin.two-factor.setup.confirm') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="code" class="block text-xs font-semibold text-slate-700 mb-1.5">Kode 6 digit</label>
            <input type="text" id="code" name="code" required autofocus inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]*" maxlength="7"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-center tracking-[0.4em] text-lg font-semibold text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none transition-all">
        </div>
        <button type="submit" class="w-full bg-[#0A1120] hover:bg-black text-white font-semibold py-3 rounded-xl text-sm transition-all cursor-pointer">
            Aktifkan 2FA &amp; Masuk
        </button>
    </form>
@endsection
