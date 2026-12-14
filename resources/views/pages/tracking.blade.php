@extends('layouts.app', ['title' => 'Tracking Progres Servis - fafakomputer.'])

@section('content')
    @php
        $steps = [
            'pending' => 'Menunggu Unit',
            'picked_up' => 'Dijemput Kurir',
            'diagnosing' => 'Diagnostik',
            'in_progress' => 'Pengerjaan',
            'testing_qc' => 'Testing & QC',
            'waiting_payment' => 'Menunggu Pembayaran',
            'completed' => 'Selesai',
        ];
        $stepKeys = array_keys($steps);
    @endphp

    <!-- Header Section -->
    <section class="mb-8">
        <div class="rounded-3xl bg-[#0A1120] text-white p-7 sm:p-10 border border-slate-800 shadow-xl relative overflow-hidden">
            <div class="pointer-events-none absolute -top-20 right-0 w-72 h-72 bg-[#1D4ED8]/20 blur-[90px] rounded-full"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-blue-300 text-[11px] font-semibold mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                        Live Service Tracking
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Tracking Progres Servis</h1>
                    <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-xl">
                        Pantau status pengerjaan laptop Anda secara real-time, lengkap dengan hasil pengecekan suhu teknisi dan dokumentasi Before-After.
                    </p>
                </div>

                <!-- Search Form (Untuk Guest atau Cari Tiket Spesifik) -->
                <form action="{{ route('tracking.index') }}" method="GET" class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 w-full lg:w-[440px] space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <input type="text" name="ticket_code" value="{{ $ticketCode }}" required
                               placeholder="Kode Booking / Pembelian (FK-... / ORD-...)"
                               class="w-full rounded-xl bg-white/95 text-slate-900 px-3.5 py-2.5 text-xs font-medium outline-none focus:ring-2 focus:ring-[#3B82F6]">
                        <input type="text" name="customer_wa" value="{{ $customerWa }}" required
                               placeholder="No. WhatsApp"
                               class="w-full rounded-xl bg-white/95 text-slate-900 px-3.5 py-2.5 text-xs font-medium outline-none focus:ring-2 focus:ring-[#3B82F6]">
                    </div>
                    <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-[#2563EB] text-white font-semibold py-2.5 rounded-xl text-xs transition-all cursor-pointer">
                        Cek Status Tiket ↗
                    </button>
                </form>
            </div>
        </div>
    </section>

    @if ($lockoutMessage ?? null)
        <section class="mb-8">
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 text-xs sm:text-sm text-rose-700 font-medium" role="alert">
                {{ $lockoutMessage }}
            </div>
        </section>
    @endif

    <!-- Hasil Pencarian Manual -->
    @if ($searchPerformed)
        <section class="mb-10">
            <h2 class="text-lg font-extrabold text-[#0A1120] mb-4">Hasil Pencarian Tiket</h2>
            @if ($searchedBooking)
                @include('pages.partials.tracking-card', ['booking' => $searchedBooking, 'steps' => $steps, 'stepKeys' => $stepKeys])
            @else
                <div class="bg-white rounded-3xl border border-slate-200/80 p-8 text-center shadow-xs">
                    <p class="text-sm font-bold text-[#0A1120]">Tiket tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Pastikan Kode Booking (contoh: FK-202612-7KQ4ZP9M) dan Nomor WhatsApp sesuai dengan data saat pemesanan.</p>
                </div>
            @endif
        </section>
    @endif

    <!-- Daftar Update Pengerjaan Laptop Member -->
    <section>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#0A1120]">
                    @auth
                        Update Pengerjaan Laptop Anda ({{ auth()->user()->name }})
                    @else
                        Riwayat &amp; Update Pengerjaan Member
                    @endauth
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    @auth
                        Menampilkan seluruh riwayat dan status terbaru tiket servis akun Anda.
                    @else
                        Login sebagai Member untuk melihat seluruh update pengerjaan laptop Anda secara otomatis.
                    @endauth
                </p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-[#0A1120] hover:bg-black text-white px-5 py-2.5 rounded-full text-xs font-semibold transition-all self-start sm:self-auto">
                    <span>Login Member</span>
                    <span>↗</span>
                </a>
            @endguest
        </div>

        @auth
            @if ($memberBookings->isNotEmpty())
                <div class="space-y-6">
                    @foreach ($memberBookings as $booking)
                        @include('pages.partials.tracking-card', ['booking' => $booking, 'steps' => $steps, 'stepKeys' => $stepKeys])
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
                    <p class="text-sm font-bold text-[#0A1120]">Belum ada riwayat servis pada akun Anda</p>
                    <p class="text-xs text-slate-500 mt-1 mb-5">Ajukan perbaikan laptop melalui tombol Mulai Perbaiki Laptop Anda di beranda.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-[#1D4ED8] hover:bg-[#1E40AF] text-white px-5 py-2.5 rounded-full text-xs font-semibold transition-all">
                        ← Kembali ke Beranda
                    </a>
                </div>
            @endif
        @else
            @if (!$searchPerformed)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
                    <p class="text-sm font-bold text-[#0A1120]">Belum Login?</p>
                    <p class="text-xs text-slate-500 mt-1">Masukkan Kode Tiket &amp; No. WhatsApp di atas, atau login ke akun Member Anda untuk melihat update pengerjaan secara otomatis.</p>
                </div>
            @endif
        @endauth
    </section>
@endsection
