@extends('layouts.app')

@section('content')

    @if (session('booking_ticket_info'))
        @php
            $ticketInfo = session('booking_ticket_info');
            $waBookingLines = [
                'Halo admin fafakomputer, saya baru saja membuat Booking Servis:',
                '• Kode Booking: ' . ($ticketInfo['ticket_code'] ?? '-'),
                '• Nama: ' . ($ticketInfo['customer_name'] ?? '-'),
                '• No. WA: ' . ($ticketInfo['customer_wa'] ?? '-'),
                '• Unit Laptop: ' . ($ticketInfo['laptop_brand_series'] ?? '-'),
                '• Layanan: ' . ($ticketInfo['service_name'] ?? 'Diagnosa / Konsultasi Umum'),
                '• Penyerahan: ' . ($ticketInfo['delivery_method'] ?? '-'),
                '• Jadwal: ' . trim(($ticketInfo['scheduled_date'] ?? '') . ' ' . ($ticketInfo['scheduled_time_slot'] ?? '')),
            ];
            if (!empty($ticketInfo['pickup_address'])) {
                $waBookingLines[] = '• Alamat Jemput: ' . $ticketInfo['pickup_address'];
            }
            $estPrice = (float) ($ticketInfo['total_price'] ?? 0);
            $isFreeVoucher = !empty($ticketInfo['is_using_free_voucher']);
            $waBookingLines[] = '• Estimasi Biaya Awal: ' . ($isFreeVoucher ? 'Gratis (Voucher Loyalty 5x)' : ($estPrice > 0 ? 'Rp ' . number_format($estPrice, 0, ',', '.') : 'Menunggu diagnosa teknisi'));
            $waBookingLines[] = '• Pembayaran: Setelah diagnosa / servis selesai';
            $waBookingLines[] = '';
            $waBookingLines[] = 'Mohon konfirmasi jadwal dan estimasi penanganannya. Terima kasih!';
            $waBookingUrl = 'https://wa.me/62895365035256?text=' . rawurlencode(implode("\n", $waBookingLines));
        @endphp
        <!-- POP-UP SUKSES BOOKING: SALIN KODE BOOKING & KONFIRMASI WHATSAPP -->
        <div id="bookingSuccessModal" role="dialog" aria-modal="true" aria-labelledby="bookingSuccessTitle"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/75 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl w-full max-w-md overflow-hidden my-8">
                <!-- Header -->
                <div class="bg-[#0A1120] px-6 py-6 text-center text-white relative overflow-hidden">
                    <div class="pointer-events-none absolute -top-12 left-1/2 -translate-x-1/2 w-52 h-24 bg-[#10B981]/25 blur-2xl rounded-full"></div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-2xl bg-[#10B981]/20 border border-[#10B981]/40 text-[#10B981] flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h3 id="bookingSuccessTitle" class="text-lg font-extrabold tracking-tight">Permintaan Servis Terkirim!</h3>
                        <p class="text-xs text-slate-300 mt-1">Lanjutkan konfirmasi ke WhatsApp admin agar jadwal &amp; estimasi biaya segera diproses.</p>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-4">
                    <div class="text-xs text-slate-500 text-center">
                        Unit: <strong class="text-[#0A1120]">{{ $ticketInfo['laptop_brand_series'] }}</strong>
                    </div>

                    <!-- Kode Booking -->
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Kode Booking</span>
                            <span id="copyTicketCode" class="text-base font-extrabold text-[#0A1120] tracking-wide">{{ $ticketInfo['ticket_code'] }}</span>
                        </div>
                        <button type="button"
                                onclick="copyFieldText('{{ $ticketInfo['ticket_code'] }}', this)"
                                class="px-3.5 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-bold transition-all shrink-0 cursor-pointer">
                            Salin
                        </button>
                    </div>

                    <!-- Nomor Telepon / WhatsApp -->
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">No. Telepon / WhatsApp</span>
                            <span id="copyCustomerWa" class="text-base font-extrabold text-[#0A1120] tracking-wide">{{ $ticketInfo['customer_wa'] }}</span>
                        </div>
                        <button type="button"
                                onclick="copyFieldText('{{ $ticketInfo['customer_wa'] }}', this)"
                                class="px-3.5 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-bold transition-all shrink-0 cursor-pointer">
                            Salin
                        </button>
                    </div>

                    <div class="rounded-xl bg-emerald-50/80 border border-emerald-200/80 px-3.5 py-2.5 text-[11px] text-emerald-900 leading-relaxed">
                        <strong>Alur Pembayaran:</strong> Tidak perlu bayar di muka. Teknisi akan mengonfirmasi estimasi biaya via WhatsApp setelah unit dicek.
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-1 space-y-2.5">
                        <a href="{{ $waBookingUrl }}" target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold shadow-sm transition-all">
                            <span>Konfirmasi Jadwal via WhatsApp</span>
                            <span>↗</span>
                        </a>

                        <button type="button"
                                onclick="copyFieldText('Kode Booking: {{ $ticketInfo['ticket_code'] }}\nNo. Telepon: {{ $ticketInfo['customer_wa'] }}', this, 'Salin Keduanya')"
                                class="w-full py-2.5 px-4 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#1D4ED8] border border-blue-200 text-xs font-bold transition-all cursor-pointer">
                            Salin Kode Booking &amp; No. Telepon
                        </button>

                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" onclick="closeBookingSuccessModal()"
                                    class="py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition-all cursor-pointer">
                                Tutup
                            </button>
                            <a href="{{ route('tracking.index', ['ticket_code' => $ticketInfo['ticket_code'], 'customer_wa' => $ticketInfo['customer_wa']]) }}"
                               class="py-2.5 px-4 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold text-center transition-all">
                                Cek Tracking ↗
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (session('booking_success'))
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-center justify-between gap-4 text-sm text-emerald-900 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-[#10B981] shrink-0"></span>
                <span class="font-semibold">{{ session('booking_success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold text-emerald-700 hover:text-emerald-950 cursor-pointer">Tutup</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 text-xs sm:text-sm text-rose-800 shadow-xs">
            <p class="font-bold mb-1">Mohon lengkapi data booking:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- 1. HERO CARD (ROUNDED DARK CONTAINER)      -->
    <!-- ========================================== -->
    <section class="relative rounded-3xl sm:rounded-[2.5rem] bg-[#070D19] text-white overflow-hidden shadow-2xl border border-slate-800/80 p-6 sm:p-12 lg:p-16 mb-16 radial-glow-hero">
        
        <!-- Subtle Glow Ambient Light -->
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-blue-600/20 blur-[120px] rounded-full"></div>

        <div class="relative z-10 max-w-4xl mx-auto text-center flex flex-col items-center pt-4 sm:pt-8 pb-4">
            
            <!-- Headline -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.12] text-white">
                Performa Laptop Maksimal,<br class="hidden sm:inline">
                Aman & Transparan.
            </h1>

            <!-- Subtitle -->
            <p class="mt-6 text-sm sm:text-base lg:text-lg text-slate-300 max-w-2xl font-normal leading-relaxed">
                Layanan servis laptop spesialis thermal cleaning, repasting presisi, dan spare part original bergaransi resmi. Pantau progres servis secara real-time.
            </p>

            <!-- Center Action Buttons -->
            <div class="mt-8 sm:mt-10 flex flex-wrap items-center justify-center gap-3.5">
                <button type="button" onclick="openRepairModal()" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#1D4ED8] hover:bg-[#2563EB] text-white text-xs sm:text-sm font-semibold transition-all duration-200 hover:scale-[1.02] shadow-[0_4px_20px_rgba(29,78,216,0.35)] cursor-pointer">
                    <span>Mulai Perbaiki Laptop Anda</span>
                    <span class="text-xs">↗</span>
                </button>
                <a href="https://wa.me/62895365035256?text=Halo%20fafakomputer%2C%20saya%20ingin%20konsultasi%20kendala%20laptop%20saya." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/[0.07] hover:bg-white/[0.12] border border-white/15 text-white text-xs sm:text-sm font-semibold backdrop-blur-md transition-all duration-200 hover:scale-[1.02] shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                    <span>Konsultasi</span>
                </a>
            </div>

            <!-- Hero Bottom Social Link -->
            <div class="w-full mt-12 sm:mt-16 pt-6 border-t border-slate-800/80 flex items-center justify-end text-xs">
                <a href="https://wa.me/62895365035256" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-white font-medium transition-colors flex items-center gap-1">
                    <span>WhatsApp</span>
                    <span class="text-[10px]">↗</span>
                </a>
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- 2. EDITORIAL STATEMENT SECTION             -->
    <!-- ========================================== -->
    <section class="my-16 sm:my-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-start">
            
            <!-- Left Pill Badge -->
            <div class="lg:col-span-3">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-slate-200/70 text-slate-800 text-xs font-semibold">
                    Tentang fafakomputer
                </span>
            </div>

            <!-- Right Large Editorial Text -->
            <div class="lg:col-span-9">
                <p class="text-xl sm:text-2xl lg:text-3xl font-bold tracking-tight text-slate-900 leading-[1.35]">
                    Di fafakomputer, kami bukan sekadar memperbaiki laptop - kami mengembalikan performa optimalnya. Berdiri dengan standar teknisi laboratorium, bebas cemas dengan transparansi penuh & keuntungan loyalitas: 
                    <a href="#loyalty" class="text-blue-600 underline decoration-blue-500 decoration-2 underline-offset-4 hover:text-blue-700 transition-colors">
                        5x Servis Gratis 1x Perawatan Deep Clean
                    </a>.
                </p>
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- 3. 3-COLUMN BENTO GRID                     -->
    <!-- ========================================== -->
    <section id="loyalty" class="my-16 sm:my-20 scroll-mt-28">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- KARTU 1 (KIRI): LOGISTIK ANTAR-JEMPUT (DARK) -->
            <div class="bg-[#0A1120] text-white rounded-3xl p-7 sm:p-8 flex flex-col justify-between border border-slate-800 shadow-xl relative overflow-hidden group">
                <div class="relative z-10">
                    <!-- Icon Box -->
                    <div class="w-11 h-11 rounded-xl bg-slate-800/80 border border-slate-700 flex items-center justify-center text-blue-400 mb-6">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                    </div>

                    <!-- Title -->
                    <h3 class="text-xl sm:text-2xl font-bold tracking-tight text-white leading-snug">
                        Layanan Antar–Jemput & On–Site Pickup - perbaikan tanpa repot ke workshop.
                    </h3>

                    <!-- Subtitle -->
                    <p class="mt-4 text-xs sm:text-sm text-slate-400 font-normal leading-relaxed">
                        Kurir khusus terlatih membawa safe–box anti–statis. Perangkat Anda diasuransikan sejak serah terima hingga pengantaran balik.
                    </p>
                </div>

                <!-- Bottom Status Pill -->
                <div class="mt-8 pt-4">
                    @if ($pickupServiceEnabled ?? true)
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 border border-slate-700/80 text-[11px] font-medium text-slate-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Mode Antar–Jemput: <strong class="text-white font-semibold">Aktif</strong></span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 border border-slate-700/80 text-[11px] font-medium text-slate-400">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Mode Antar–Jemput: <strong class="text-slate-200 font-semibold">Nonaktif</strong></span>
                        </span>
                    @endif
                </div>
            </div>


            <!-- KARTU 2 (TENGAH): VOUCHER AKTIF (ELECTRIC BLUE) -->
            <div class="bg-gradient-to-br from-[#1E40AF] via-[#1D4ED8] to-[#172554] text-white rounded-3xl p-7 sm:p-8 flex flex-col justify-between shadow-xl relative overflow-hidden border border-blue-400/30">
                
                <div class="relative z-10 flex flex-col items-center text-center">
                    <!-- Top Pill Tag -->
                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-900/60 border border-blue-300/30 text-[11px] font-semibold text-blue-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-300"></span>
                        <span>Voucher yang Tersedia</span>
                    </div>

                    @if (($activeVouchers ?? collect())->isNotEmpty())
                        <div class="w-full my-5 space-y-2.5">
                            @foreach ($activeVouchers as $voucher)
                                <div class="rounded-2xl bg-blue-800/40 border border-blue-400/20 backdrop-blur-sm px-4 py-3 text-left">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-sm sm:text-base font-black tracking-widest text-white">{{ $voucher->code }}</span>
                                        <span class="shrink-0 rounded-full bg-white/15 px-2.5 py-1 text-[11px] font-black text-blue-100">
                                            @if ($voucher->discount_type === 'percent')
                                                {{ rtrim(rtrim(number_format((float) $voucher->discount_value, 2, '.', ''), '0'), '.') }}%
                                            @else
                                                Rp {{ number_format((float) $voucher->discount_value, 0, ',', '.') }}
                                            @endif
                                        </span>
                                    </div>
                                    <p class="mt-1.5 text-[10px] sm:text-[11px] text-blue-100/80">
                                        @if ((float) $voucher->min_purchase > 0)
                                            Min. belanja Rp {{ number_format((float) $voucher->min_purchase, 0, ',', '.') }}
                                        @else
                                            Tanpa minimum belanja
                                        @endif
                                        @if ($voucher->expires_at)
                                            · Berlaku s.d. {{ $voucher->expires_at->format('d M Y') }}
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="w-full my-6 py-7 px-4 rounded-2xl bg-blue-800/40 border border-blue-400/20 backdrop-blur-sm text-center">
                            <div class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                                Belum Ada Voucher
                            </div>
                            <p class="mt-2 text-[11px] sm:text-xs text-blue-200 font-medium">
                                Voucher diskon aktif akan muncul di sini.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Bottom Highlight -->
                <div class="mt-6 pt-4 border-t border-blue-400/20 text-center">
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-100 hover:text-white transition-colors">
                        <span>Belanja dengan Voucher</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>


            <!-- KARTU 3 (KANAN): 5x = 1 FREE OFFICIAL CLUB (CLEAN WHITE) -->
            <div class="bg-white text-slate-900 rounded-3xl p-7 sm:p-8 flex flex-col justify-between border border-slate-200 shadow-md">
                
                <div>
                    <!-- Header -->
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-950">
                            5× = 1 FREE
                        </h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-bold">
                            Official Club
                        </span>
                    </div>

                    <h4 class="mt-2 text-xs sm:text-sm font-bold text-slate-900">
                        Program Loyalitas Member fafakomputer
                    </h4>

                    <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                        Kumpulkan cap digital setiap reparasi, upgrade, atau maintenance. Dapatkan 1x deep clean gratis tanpa syarat tersembunyi.
                    </p>

                    <!-- Dot Progress Bars for 3 Tiers -->
                    <div class="mt-6 space-y-3.5">
                        
                        <!-- Tier 1: Basic Tier (2/5) -->
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="w-20 text-slate-600 font-medium text-[11px]">Basic Tier</span>
                            <div class="flex items-center gap-1.5">
                                @for($i = 0; $i < 2; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                @endfor
                                @for($i = 0; $i < 3; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                                @endfor
                            </div>
                            <span class="w-8 text-right font-bold text-slate-700 text-[11px]">2/5</span>
                        </div>

                        <!-- Tier 2: Pro Gamer (4/5) -->
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="w-20 text-slate-600 font-medium text-[11px]">Pro Gamer</span>
                            <div class="flex items-center gap-1.5">
                                @for($i = 0; $i < 4; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                @endfor
                                @for($i = 0; $i < 1; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                                @endfor
                            </div>
                            <span class="w-8 text-right font-bold text-slate-700 text-[11px]">4/5</span>
                        </div>

                        <!-- Tier 3: Workstation (5/5 - GREEN) -->
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="w-20 text-slate-600 font-medium text-[11px]">Workstation</span>
                            <div class="flex items-center gap-1.5">
                                @for($i = 0; $i < 5; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                                @endfor
                            </div>
                            <span class="w-8 text-right font-extrabold text-emerald-600 text-[11px]">5/5</span>
                        </div>

                    </div>
                </div>

                <!-- Bottom WA Info & Action -->
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center text-xs">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 hover:underline font-bold flex items-center gap-1 transition-colors">
                        <span>Buat akun untuk mendapatkan Loyalty Stamp</span>
                        <span class="text-[10px]">↗</span>
                    </a>
                </div>

            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- 4. METRICS / SOCIAL PROOF BAR              -->
    <!-- ========================================== -->
    <section class="my-16 sm:my-20">
        <!-- Section Header -->
        <p class="text-center text-[11px] font-bold tracking-widest text-slate-400 uppercase mb-8 sm:mb-10">
            BUKTI NYATA KUALITAS PERBAIKAN
        </p>

        <!-- 4 Stats Columns -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 text-center max-w-5xl mx-auto">
            
            <div class="p-4">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-slate-900">
                    1,500+
                </div>
                <div class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                    Laptop Berhasil Ditangani
                </div>
            </div>

            <div class="p-4">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-slate-900">
                    99.2%
                </div>
                <div class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                    Tingkat Kepuasan Pelanggan
                </div>
            </div>

            <div class="p-4">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-slate-900">
                    7 Hari
                </div>
                <div class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                    Garansi Servis & Part Penuh
                </div>
            </div>

            <div class="p-4">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-slate-900">
                    5× = Free
                </div>
                <div class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                    Loyalty Stamp Reward
                </div>
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- 5. SECTION KATALOG LAYANAN & SPAREPART     -->
    <!-- ========================================== -->
    <section id="katalog" class="my-16 sm:my-20 scroll-mt-28">
        <div class="bg-white rounded-3xl sm:rounded-[2.5rem] border border-slate-200/80 shadow-sm p-8 sm:p-12 lg:p-14 flex flex-col md:flex-row md:items-center md:justify-between gap-8">
            <div class="max-w-2xl">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-slate-200/70 text-slate-800 text-xs font-semibold mb-4">
                    Katalog Layanan
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-950 leading-tight">
                    Solusi Lengkap &amp; Katalog Sparepart Berkualitas.
                </h2>

                <p class="mt-4 text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    Mulai dari ganti baterai original, upgrade RAM &amp; SSD NVMe, reballing chipset GPU, pembersihan total sistem pendingin, hingga penanganan laptop kena cairan.
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('catalog.index') }}" class="bg-[#0A1120] hover:bg-black text-white px-7 py-3.5 rounded-full text-xs sm:text-sm font-semibold tracking-wide transition-all shadow-sm hover:shadow-md active:scale-95 inline-flex items-center gap-2">
                    <span>Lihat Katalog</span>
                    <span class="text-xs">↗</span>
                </a>
            </div>
        </div>
    </section>


    <!-- ========================================== -->
    <!-- 6. BOTTOM CTA BANNER                       -->
    <!-- ========================================== -->
    <section class="my-16 sm:my-20">
        <div class="rounded-3xl sm:rounded-[2.5rem] bg-[#0A1120] text-white p-8 sm:p-12 lg:p-14 border border-slate-800 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden">
            
            <!-- Left Text -->
            <div class="relative z-10 text-center md:text-left">
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white leading-tight">
                    Siap Maksimalkan Laptop Anda Hari Ini?
                </h3>
                <p class="mt-2 text-xs sm:text-sm text-slate-400 max-w-xl">
                    Konsultasikan kendala gratis lewat WhatsApp atau jadwalkan kurir penjemputan sekarang.
                </p>
            </div>

            <!-- Right White Button -->
            <div class="relative z-10 flex-shrink-0">
                <a href="https://wa.me/62895365035256?text=Halo%20fafakomputer%2C%20saya%20ingin%20konsultasi%20kendala%20laptop%20saya." target="_blank" rel="noopener noreferrer" class="bg-white hover:bg-slate-100 text-[#0A1120] font-bold px-7 py-3.5 rounded-full text-xs sm:text-sm tracking-wide transition-all shadow-md hover:shadow-lg active:scale-95 inline-flex items-center gap-2">
                    <span>Chat Teknisi Sekarang</span>
                    <span class="text-xs">↗</span>
                </a>
            </div>

        </div>
    </section>

    <!-- ============================================================ -->
    <!-- POP-UP MODAL: DETAIL KONDISI LAPTOP & CATATAN PELANGGAN     -->
    <!-- ============================================================ -->
    <div id="repairModal" role="dialog" aria-modal="true" aria-labelledby="repairModalTitle"
         onclick="if (event.target === this) closeRepairModal()"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-2xl my-8 overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-[#0A1120] px-6 sm:px-8 py-5 flex items-center justify-between text-white">
                <div>
                    <h3 id="repairModalTitle" class="text-base sm:text-lg font-extrabold tracking-tight">Mulai Perbaiki Laptop Anda</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Isi detail kondisi laptop agar teknisi dapat menyiapkan penanganan yang presisi.</p>
                </div>
                <button type="button" onclick="closeRepairModal()" aria-label="Tutup" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none cursor-pointer transition-colors">&times;</button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('booking.store') }}" method="POST" class="p-6 sm:p-8 space-y-5 max-h-[78vh] overflow-y-auto">
                @csrf

                <!-- Info Pelanggan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="customer_name" required
                               value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                               placeholder="Contoh: Budi Santoso"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp <span class="text-rose-500">*</span></label>
                        <input type="text" name="customer_wa" required
                               value="{{ old('customer_wa', auth()->user()->phone_wa ?? '') }}"
                               placeholder="Contoh: 081234567890"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                </div>

                <!-- Merk & Layanan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Merk &amp; Seri Laptop <span class="text-rose-500">*</span></label>
                        <input type="text" name="laptop_brand_series" required
                               value="{{ old('laptop_brand_series') }}"
                               placeholder="Contoh: ASUS ROG Zephyrus G14"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Layanan Servis</label>
                        <select id="catalog_item_id" name="catalog_item_id" onchange="toggleSubcategoryOptions()"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                            <option value="">-- Konsultasi / Diagnosa Umum --</option>
                            @foreach ($catalogItems as $item)
                                @php
                                    $hasSubs = !empty($item->subcategories);
                                    if ($item->price_min <= 0) {
                                        $priceLabel = 'Estimasi via Diagnosa';
                                    } elseif ($item->price_max && $item->price_max > $item->price_min) {
                                        $priceLabel = 'Rp ' . number_format($item->price_min, 0, ',', '.') . ' – Rp ' . number_format($item->price_max, 0, ',', '.');
                                    } elseif ($hasSubs) {
                                        $priceLabel = 'Jasa mulai Rp ' . number_format($item->price_min, 0, ',', '.');
                                    } else {
                                        $priceLabel = 'Rp ' . number_format($item->price_min, 0, ',', '.');
                                    }
                                @endphp
                                <option value="{{ $item->id }}"
                                        data-name="{{ strtolower($item->name) }}"
                                        data-subcategories='@json($item->subcategories ?? [])'
                                        @selected(old('catalog_item_id') == $item->id)>
                                    {{ $item->name }} ({{ $priceLabel }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[11px] text-slate-500">Tarif awal jasa; biaya komponen/varian menyesuaikan pilihan di bawah atau hasil diagnosa teknisi.</p>

                        <!-- Klaim Voucher Gratis Deep Clean (Muncul hanya saat Member punya voucher & memilih Deep Clean) -->
                        @auth
                            @if (auth()->user()->free_service_voucher > 0)
                                <div id="freeDeepCleanWrapper" class="hidden mt-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5">
                                    <label class="inline-flex items-start gap-2 text-xs font-bold text-emerald-900 cursor-pointer">
                                        <input type="checkbox" id="use_free_voucher" name="use_free_voucher" value="1" class="mt-0.5 rounded border-emerald-300 text-[#10B981] focus:ring-[#10B981]">
                                        <span>Klaim Voucher Gratis Deep Clean (Tersedia: {{ auth()->user()->free_service_voucher }}) - Rp 0</span>
                                    </label>
                                    <p class="text-[11px] text-emerald-700 mt-1 pl-6">Voucher berkurang 1 setelah servis diselesaikan admin.</p>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Pilihan Subkategori / Varian Layanan (Dinamis dari Admin Panel) -->
                <div id="subcategoryOptionWrapper" class="hidden rounded-2xl bg-blue-50/70 border border-blue-200/80 p-4 space-y-3">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label for="subcategory_name" class="block text-xs font-bold text-[#0A1120]">
                                Pilih Varian / Subkategori Layanan
                            </label>
                            <span id="subcategoryPriceBadge" class="px-2.5 py-0.5 rounded-full bg-[#1D4ED8] text-white text-[11px] font-bold">
                                -
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-600 mb-2">Pilih opsi yang sesuai dengan kebutuhan Anda.</p>
                        <select id="subcategory_name" name="subcategory_name" onchange="updateSubcategoryPriceAndNote()"
                                class="w-full rounded-xl border border-blue-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:border-[#1D4ED8] outline-none">
                        </select>
                    </div>
                    <div id="subcategoryNoteWrapper" class="hidden">
                        <label for="subcategory_note" class="block text-[11px] font-semibold text-slate-700 mb-1">
                            Tulis Detail Request (Merek / Tipe yang Diinginkan)
                        </label>
                        <input type="text" id="subcategory_note" name="subcategory_note" value="{{ old('subcategory_note') }}"
                               placeholder="Contoh: Minta pakai Honeywell PTM7950 atau baterai seri tertentu"
                               class="w-full rounded-xl border border-blue-200 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-[#1D4ED8] outline-none">
                    </div>
                </div>

                <!-- Detail Kondisi Laptop -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 sm:p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#0A1120]">Detail Kondisi Laptop Saat Ini</h4>
                        <span class="text-[11px] font-medium text-slate-500">SOP Serah Terima Lab</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Kondisi Fisik Body</label>
                            <select name="physical_condition" required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#1D4ED8] outline-none">
                                <option value="Mulus">Mulus / Normal</option>
                                <option value="Lecet Ringan">Ada Lecet Ringan</option>
                                <option value="Penyok / Retak">Penyok / Casing Retak</option>
                                <option value="Engsel Bermasalah">Engsel Longgar / Patah</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Kondisi Layar</label>
                            <select name="screen_condition" required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#1D4ED8] outline-none">
                                <option value="Normal">Normal / Jernih</option>
                                <option value="Dead Pixel / Whitespot">Dead Pixel / Whitespot</option>
                                <option value="Bergaris / Flicker">Bergaris / Flicker</option>
                                <option value="Retak / Gelap">Retak / Tidak Tampil</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Status Nyala Unit</label>
                            <select name="power_status" required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#1D4ED8] outline-none">
                                <option value="Menyala Normal">Menyala Normal</option>
                                <option value="Overheat / Throttling">Cepat Panas / Overheat</option>
                                <option value="Sering Restart / Bluescreen">Sering Restart / BSOD</option>
                                <option value="Mati Total">Mati Total</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-2">Kelengkapan yang Disertakan</label>
                        <div class="flex flex-wrap gap-3 text-xs text-slate-700">
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="accessories[]" value="Charger Original" onchange="syncAccessoryCheckboxes(this)" class="accessory-item-cb rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Charger Original</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="accessories[]" value="Tas / Sleeve" onchange="syncAccessoryCheckboxes(this)" class="accessory-item-cb rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Tas / Sleeve</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" id="accessoryUnitOnly" name="accessories[]" value="Unit Saja" onchange="syncAccessoryCheckboxes(this)" class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Unit Laptop Saja</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Catatan Pelanggan (Opsional - Bisa Diisi atau Dikosongkan) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="customer_notes" class="block text-xs font-semibold text-slate-700">
                            Catatan Tambahan / Keluhan Khusus
                        </label>
                        <span class="text-[11px] font-medium text-slate-400">Opsional (boleh dikosongkan)</span>
                    </div>
                    <textarea id="customer_notes" name="customer_notes" rows="3"
                              placeholder="Ketik catatan atau keluhan spesifik laptop Anda di sini jika ada (misal: kipas bunyi kasar saat main game, minta backup data, dll). Kosongkan jika tidak ada tambahan."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">{{ old('customer_notes') }}</textarea>
                </div>

                <!-- Metode Penyerahan & Jadwal -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Penyerahan <span class="text-rose-500">*</span></label>
                        <select id="delivery_method" name="delivery_method" onchange="togglePickupAddress()" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                            @if ($pickupServiceEnabled ?? true)
                                <option value="pickup_courier" @selected(old('delivery_method') === 'pickup_courier')>Kurir fafakomputer</option>
                            @endif
                            <option value="drop_off_delivery" @selected(old('delivery_method') === 'drop_off_delivery' || !($pickupServiceEnabled ?? true))>Kirim Mandiri / Drop-off</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Jadwal <span class="text-rose-500">*</span></label>
                        <input type="date" id="scheduled_date" name="scheduled_date" required onchange="refreshTimeSlots()"
                               min="{{ now()->toDateString() }}"
                               value="{{ old('scheduled_date', now()->toDateString()) }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Slot Waktu <span class="text-rose-500">*</span></label>
                        <select id="scheduled_time_slot" name="scheduled_time_slot" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                            <option value="09:00 - 12:00">09:00 - 12:00</option>
                            <option value="13:00 - 16:00">13:00 - 16:00</option>
                            <option value="16:00 - 19:00">16:00 - 19:00</option>
                        </select>
                        <p id="slotFullNotice" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Semua slot pada tanggal ini sudah penuh. Pilih tanggal lain.</p>
                    </div>
                </div>

                <div id="pickupAddressWrapper">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-1.5">
                        <label for="pickup_address" class="block text-xs font-semibold text-slate-700">
                            Alamat Penjemputan Kurir fafakomputer <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" id="detectLocationBtn" onclick="detectCustomerLocation()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 hover:bg-blue-100 text-[#1D4ED8] text-[11px] font-bold border border-blue-200 transition-all cursor-pointer">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span id="detectLocationText">Ambil Lokasi Otomatis</span>
                            </button>
                            <a href="https://wa.me/62895365035256?text=Halo%20kurir%20fafakomputer%2C%20saya%20ingin%20koordinasi%20penjemputan%20laptop%20saya." target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold border border-emerald-200 transition-all">
                                <span>Hubungi Kurir</span>
                                <span class="text-[10px]">↗</span>
                            </a>
                        </div>
                    </div>
                    <input type="text" id="pickup_address" name="pickup_address" value="{{ old('pickup_address') }}"
                           placeholder="Ketik alamat lengkap atau klik Ambil Lokasi Otomatis..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    <p id="detectLocationStatus" class="hidden text-[11px] text-slate-500 mt-1"></p>
                </div>

                <!-- Lokasi fafa komputer (Muncul saat memilih Kirim Mandiri / Drop-off) -->
                <div id="dropOffLocationWrapper" class="hidden rounded-2xl bg-slate-50 border border-slate-200/80 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-[#0A1120]">Lokasi fafa komputer</p>
                        <p class="text-[11px] text-slate-600 mt-0.5">Silakan antar atau kirim unit laptop Anda sesuai jadwal ke titik lokasi kami.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="https://maps.app.goo.gl/n2UxrmZsGAYsXcbs7" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-semibold transition-all whitespace-nowrap">
                            <span>Buka Google Maps</span>
                            <span class="text-xs">↗</span>
                        </a>
                        <a href="https://wa.me/62895365035256?text=Halo%20admin%20fafakomputer%2C%20saya%20ingin%20koordinasi%20pengiriman%20laptop%20saya." target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition-all whitespace-nowrap">
                            <span>Hubungi Admin</span>
                            <span class="text-xs">↗</span>
                        </a>
                    </div>
                </div>

                <!-- Info Alur Pembayaran -->
                <div class="rounded-2xl bg-blue-50/70 border border-blue-200/80 px-4 py-3 text-[11px] text-slate-700 leading-relaxed">
                    <strong class="text-[#0A1120]">Pembayaran via WhatsApp setelah diagnosa:</strong> Setelah mengirim permintaan ini, Anda akan mendapatkan Kode Booking (<code class="font-bold text-[#1D4ED8]">FK-...</code>) dan tombol konfirmasi ke WhatsApp admin. Pembayaran dilakukan setelah estimasi biaya disepakati.
                </div>

                <!-- Modal Footer Actions -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeRepairModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow-md transition-all cursor-pointer">
                        Kirim Permintaan Servis ↗
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const repairModal = document.getElementById('repairModal');

        function openRepairModal() {
            togglePickupAddress();
            toggleSubcategoryOptions();
            refreshTimeSlots();
            repairModal.classList.remove('hidden');
            repairModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        async function refreshTimeSlots() {
            const dateInput = document.getElementById('scheduled_date');
            const slotSelect = document.getElementById('scheduled_time_slot');
            const fullNotice = document.getElementById('slotFullNotice');
            if (!dateInput || !slotSelect || !dateInput.value) return;

            try {
                const res = await fetch(`{{ route('booking.booked-slots') }}?date=${encodeURIComponent(dateInput.value)}`);
                const data = await res.json();
                const booked = Array.isArray(data.booked_slots) ? data.booked_slots : [];

                let availableCount = 0;
                let firstAvailableValue = null;

                Array.from(slotSelect.options).forEach(opt => {
                    const slotVal = opt.value;
                    const isTaken = booked.includes(slotVal);
                    opt.disabled = isTaken;
                    opt.textContent = isTaken ? `${slotVal} (Sudah Dibooking)` : slotVal;
                    if (!isTaken) {
                        availableCount++;
                        if (!firstAvailableValue) {
                            firstAvailableValue = slotVal;
                        }
                    }
                });

                if (slotSelect.options[slotSelect.selectedIndex]?.disabled && firstAvailableValue) {
                    slotSelect.value = firstAvailableValue;
                }

                if (fullNotice) {
                    fullNotice.classList.toggle('hidden', availableCount > 0);
                }
            } catch (e) {
                // Abaikan jika gagal mengambil slot, validasi server tetap menjaga
            }
        }

        function formatRupiah(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }

        function toggleSubcategoryOptions() {
            const select = document.getElementById('catalog_item_id');
            const wrapper = document.getElementById('subcategoryOptionWrapper');
            const subSelect = document.getElementById('subcategory_name');
            if (!select || !wrapper || !subSelect) return;

            const selected = select.options[select.selectedIndex];
            let subcategories = [];
            try {
                subcategories = selected ? JSON.parse(selected.getAttribute('data-subcategories') || '[]') : [];
            } catch (e) {
                subcategories = [];
            }

            subSelect.innerHTML = '';

            if (Array.isArray(subcategories) && subcategories.length > 0) {
                subcategories.forEach(sub => {
                    const isCustom = Boolean(sub.is_custom_price) || sub.price === null || sub.price === '';
                    const priceText = isCustom ? 'Tergantung harga' : formatRupiah(sub.price);
                    const opt = document.createElement('option');
                    opt.value = sub.name;
                    opt.textContent = `${sub.name} - ${priceText}`;
                    opt.setAttribute('data-price', isCustom ? '' : sub.price);
                    opt.setAttribute('data-custom', isCustom ? '1' : '0');
                    subSelect.appendChild(opt);
                });

                wrapper.classList.remove('hidden');
                subSelect.disabled = false;
                updateSubcategoryPriceAndNote();
            } else {
                wrapper.classList.add('hidden');
                subSelect.disabled = true;
                const noteWrapper = document.getElementById('subcategoryNoteWrapper');
                if (noteWrapper) noteWrapper.classList.add('hidden');
            }

            const freeWrapper = document.getElementById('freeDeepCleanWrapper');
            const freeCheckbox = document.getElementById('use_free_voucher');
            if (freeWrapper && freeCheckbox) {
                const itemName = selected ? (selected.getAttribute('data-name') || '') : '';
                const isDeepClean = itemName.includes('deep clean');
                freeWrapper.classList.toggle('hidden', !isDeepClean);
                freeCheckbox.disabled = !isDeepClean;
                if (!isDeepClean) {
                    freeCheckbox.checked = false;
                }
            }
        }

        function updateSubcategoryPriceAndNote() {
            const subSelect = document.getElementById('subcategory_name');
            const badge = document.getElementById('subcategoryPriceBadge');
            const noteWrapper = document.getElementById('subcategoryNoteWrapper');
            const noteInput = document.getElementById('subcategory_note');
            if (!subSelect || subSelect.disabled || !subSelect.options.length) return;

            const selected = subSelect.options[subSelect.selectedIndex];
            const isCustom = selected.getAttribute('data-custom') === '1';
            const price = selected.getAttribute('data-price');

            if (badge) {
                badge.textContent = isCustom || !price ? 'Tergantung Harga' : formatRupiah(price);
            }

            const isRequest = isCustom && selected.value.toLowerCase().includes('request');
            if (noteWrapper) {
                noteWrapper.classList.toggle('hidden', !isRequest);
                if (!isRequest && noteInput) {
                    noteInput.value = '';
                }
            }
        }

        function closeRepairModal() {
            repairModal.classList.add('hidden');
            repairModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function togglePickupAddress() {
            const method = document.getElementById('delivery_method').value;
            const wrapper = document.getElementById('pickupAddressWrapper');
            const dropOffWrapper = document.getElementById('dropOffLocationWrapper');
            const input = document.getElementById('pickup_address');
            const isCourier = method === 'pickup_courier';
            wrapper.classList.toggle('hidden', !isCourier);
            if (dropOffWrapper) {
                dropOffWrapper.classList.toggle('hidden', isCourier);
            }
            input.required = isCourier;
        }

        function detectCustomerLocation() {
            const btn = document.getElementById('detectLocationBtn');
            const btnText = document.getElementById('detectLocationText');
            const status = document.getElementById('detectLocationStatus');
            const input = document.getElementById('pickup_address');

            if (!navigator.geolocation) {
                status.textContent = 'Browser Anda tidak mendukung deteksi lokasi otomatis. Silakan ketik alamat secara manual.';
                status.classList.remove('hidden');
                return;
            }

            btn.disabled = true;
            btnText.textContent = 'Mencari lokasi...';
            status.classList.add('hidden');

            navigator.geolocation.getCurrentPosition(
                async function (position) {
                    const lat = position.coords.latitude.toFixed(6);
                    const lng = position.coords.longitude.toFixed(6);
                    const mapsUrl = `https://maps.google.com/?q=${lat},${lng}`;

                    try {
                        const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=id`);
                        const data = await res.json();
                        if (data && data.display_name) {
                            input.value = `${data.display_name} (${mapsUrl})`;
                        } else {
                            input.value = `Lokasi GPS: ${lat}, ${lng} (${mapsUrl})`;
                        }
                    } catch (e) {
                        input.value = `Lokasi GPS: ${lat}, ${lng} (${mapsUrl})`;
                    }

                    status.textContent = 'Lokasi berhasil diisi otomatis. Anda dapat melengkapi detail seperti nomor rumah/patokan jika perlu.';
                    status.classList.remove('hidden');
                    btn.disabled = false;
                    btnText.textContent = 'Ambil Lokasi Otomatis';
                },
                function () {
                    status.textContent = 'Izin lokasi ditolak atau gagal terdeteksi. Silakan ketik alamat Anda secara manual.';
                    status.classList.remove('hidden');
                    btn.disabled = false;
                    btnText.textContent = 'Ambil Lokasi Otomatis';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        @if (request()->boolean('open_repair'))
            document.addEventListener('DOMContentLoaded', function () {
                openRepairModal();
            });
        @endif

        function closeBookingSuccessModal() {
            const modal = document.getElementById('bookingSuccessModal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function syncAccessoryCheckboxes(changed) {
            const unitOnly = document.getElementById('accessoryUnitOnly');
            const itemCbs = document.querySelectorAll('.accessory-item-cb');
            if (!unitOnly) return;

            if (changed === unitOnly && unitOnly.checked) {
                itemCbs.forEach(cb => { cb.checked = false; });
            } else if (changed !== unitOnly && changed.checked) {
                unitOnly.checked = false;
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeRepairModal();
                closeBookingSuccessModal();
            }
        });

        async function copyFieldText(text, btn, defaultLabel = 'Salin') {
            try {
                await navigator.clipboard.writeText(text);
            } catch (e) {
                const temp = document.createElement('textarea');
                temp.value = text;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
            }

            const original = btn.textContent;
            btn.textContent = 'Tersalin ✓';
            setTimeout(() => {
                btn.textContent = original || defaultLabel;
            }, 1800);
        }
    </script>

@endsection

