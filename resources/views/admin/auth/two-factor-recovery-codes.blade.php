@extends('layouts.auth', ['title' => 'Recovery Code 2FA', 'subtitle' => 'Verifikasi Dua Langkah (2FA)'])

@section('content')
    <h1 class="text-lg font-bold text-[#0A1120]">2FA Aktif — Simpan Recovery Code</h1>
    <p class="text-xs text-[#64748B] mt-1 mb-5">
        Kode di bawah <strong>hanya ditampilkan sekali</strong>. Simpan di tempat aman (password manager / kertas di brankas).
        Setiap kode bisa dipakai satu kali untuk masuk jika HP authenticator hilang.
    </p>

    <ul class="grid grid-cols-2 gap-2 mb-6">
        @foreach ($codes as $code)
            <li class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-center font-mono text-sm font-semibold text-[#0A1120] select-all">{{ $code }}</li>
        @endforeach
    </ul>

    <a href="{{ route('admin.dashboard') }}" class="w-full inline-flex justify-center bg-[#0A1120] hover:bg-black text-white font-semibold py-3 rounded-xl text-sm transition-all">
        Sudah saya simpan, lanjut ke Dashboard
    </a>
@endsection
