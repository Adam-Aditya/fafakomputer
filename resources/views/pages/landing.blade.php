@extends('layouts.app')

@section('content')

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
                    <span>Mulai Perbaiki Komputer Anda</span>
                    <span class="text-xs">↗</span>
                </button>
                <a href="#diagnostik" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/[0.07] hover:bg-white/[0.12] border border-white/15 text-white text-xs sm:text-sm font-semibold backdrop-blur-md transition-all duration-200 hover:scale-[1.02] shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                    <span>Konsultasi</span>
                </a>
            </div>

            <!-- Hero Bottom Credibility & Social Bar -->
            <div class="w-full mt-14 sm:mt-20 pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-6 text-xs">
                
                <!-- Left: Certified Technician ESD Badge -->
                <div class="flex items-center gap-3 text-left">
                    <div class="flex -space-x-1.5">
                        <span class="w-7 h-7 rounded-full bg-blue-600 border border-slate-900 text-[10px] font-bold flex items-center justify-center text-white">FK</span>
                        <span class="w-7 h-7 rounded-full bg-sky-500 border border-slate-900 text-[10px] font-bold flex items-center justify-center text-white">LAB</span>
                        <span class="w-7 h-7 rounded-full bg-emerald-500 border border-slate-900 text-[10px] font-bold flex items-center justify-center text-white">PRO</span>
                    </div>
                    <div>
                        <p class="font-bold text-slate-200">Ditangani Teknisi Bersertifikat</p>
                        <p class="text-[11px] text-slate-400">Peralatan ESD-Safe & Lab Standar</p>
                    </div>
                </div>

                <!-- Right: Social Links -->
                <div class="flex items-center gap-5 text-slate-400 font-medium text-xs">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors flex items-center gap-1">
                        <span>Instagram</span>
                        <span class="text-[10px]">↗</span>
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors flex items-center gap-1">
                        <span>WhatsApp</span>
                        <span class="text-[10px]">↗</span>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors flex items-center gap-1">
                        <span>TikTok</span>
                        <span class="text-[10px]">↗</span>
                    </a>
                </div>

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
                    Di fafakomputer, kami bukan sekadar memperbaiki laptop — kami mengembalikan performa optimalnya. Berdiri dengan standar teknisi laboratorium, bebas cemas dengan transparansi penuh & keuntungan loyalitas: 
                    <a href="#loyalty" class="text-blue-600 underline decoration-blue-500 decoration-2 underline-offset-4 hover:text-blue-700 transition-colors">
                        10x Servis Gratis 1x Perawatan Deep Clean
                    </a>.
                </p>
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- 3. 3-COLUMN BENTO GRID                     -->
    <!-- ========================================== -->
    <section id="loyalty" class="my-16 sm:my-20">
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
                        Layanan Antar–Jemput & On–Site Pickup — perbaikan tanpa repot ke workshop.
                    </h3>

                    <!-- Subtitle -->
                    <p class="mt-4 text-xs sm:text-sm text-slate-400 font-normal leading-relaxed">
                        Kurir khusus terlatih membawa safe–box anti–statis. Perangkat Anda diasuransikan sejak serah terima hingga pengantaran balik.
                    </p>
                </div>

                <!-- Bottom Status Pill -->
                <div class="mt-8 pt-4">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 border border-slate-700/80 text-[11px] font-medium text-slate-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Mode Antar–Jemput: <strong class="text-white font-semibold">Aktif</strong></span>
                    </span>
                </div>
            </div>


            <!-- KARTU 2 (TENGAH): DEEP CLEAN & REPASTA MASTER (ELECTRIC BLUE) -->
            <div class="bg-gradient-to-br from-[#1E40AF] via-[#1D4ED8] to-[#172554] text-white rounded-3xl p-7 sm:p-8 flex flex-col justify-between shadow-xl relative overflow-hidden border border-blue-400/30">
                
                <div class="relative z-10 flex flex-col items-center text-center">
                    <!-- Top Pill Tag -->
                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-900/60 border border-blue-300/30 text-[11px] font-semibold text-blue-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-300"></span>
                        <span>Deep Clean & Repasta Master</span>
                    </div>

                    <!-- Large Highlight Temp Drop Box -->
                    <div class="w-full my-6 py-6 px-4 rounded-2xl bg-blue-800/40 border border-blue-400/20 backdrop-blur-sm text-center">
                        <div class="text-4xl sm:text-5xl font-black tracking-tight text-white">
                            -18°C
                        </div>
                        <p class="text-[11px] sm:text-xs text-blue-200 font-medium mt-1 uppercase tracking-wider">
                            Penurunan Suhu Maksimal
                        </p>
                    </div>

                    <!-- Title & Details -->
                    <h3 class="text-lg font-bold text-white tracking-tight">
                        Thermal Grizzly & Honeywell PTM7950
                    </h3>
                    <p class="mt-2 text-xs text-blue-100/90 leading-relaxed font-normal">
                        Menggunakan senyawa termal standar kompetisi industri tanpa risiko korosi komponen.
                    </p>
                </div>

                <!-- Bottom Guarantee -->
                <div class="mt-6 pt-4 border-t border-blue-400/20 text-center">
                    <span class="text-xs font-semibold text-blue-200">
                        Garansi Suhu Stabil 6 Bulan
                    </span>
                </div>
            </div>


            <!-- KARTU 3 (KANAN): 10x = 1 FREE OFFICIAL CLUB (CLEAN WHITE) -->
            <div class="bg-white text-slate-900 rounded-3xl p-7 sm:p-8 flex flex-col justify-between border border-slate-200 shadow-md">
                
                <div>
                    <!-- Header -->
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-950">
                            10× = 1 FREE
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
                        
                        <!-- Tier 1: Basic Tier (5/10) -->
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="w-20 text-slate-600 font-medium text-[11px]">Basic Tier</span>
                            <div class="flex items-center gap-1.5">
                                @for($i = 0; $i < 5; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                @endfor
                                @for($i = 0; $i < 5; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                                @endfor
                            </div>
                            <span class="w-8 text-right font-bold text-slate-700 text-[11px]">5/10</span>
                        </div>

                        <!-- Tier 2: Pro Gamer (8/10) -->
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="w-20 text-slate-600 font-medium text-[11px]">Pro Gamer</span>
                            <div class="flex items-center gap-1.5">
                                @for($i = 0; $i < 8; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                @endfor
                                @for($i = 0; $i < 2; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                                @endfor
                            </div>
                            <span class="w-8 text-right font-bold text-slate-700 text-[11px]">8/10</span>
                        </div>

                        <!-- Tier 3: Workstation (10/10 - GREEN) -->
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="w-20 text-slate-600 font-medium text-[11px]">Workstation</span>
                            <div class="flex items-center gap-1.5">
                                @for($i = 0; $i < 10; $i++)
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                                @endfor
                            </div>
                            <span class="w-8 text-right font-extrabold text-emerald-600 text-[11px]">10/10</span>
                        </div>

                    </div>
                </div>

                <!-- Bottom WA Info & Action -->
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400 text-[11px]">Otomatis terhubung nomor WA</span>
                    <a href="#loyalty" class="text-blue-600 hover:text-blue-700 font-bold flex items-center gap-1 transition-colors">
                        <span>Klaim Gratis</span>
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
                    30 Hari
                </div>
                <div class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                    Garansi Servis & Part Penuh
                </div>
            </div>

            <div class="p-4">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-slate-900">
                    10× = Free
                </div>
                <div class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                    Loyalty Stamp Reward
                </div>
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- 5. SPLIT SECTION KATALOG LAYANAN & SPAREPART-->
    <!-- ========================================== -->
    <section id="katalog" class="my-16 sm:my-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- Left Column: Headline, Description & CTA -->
            <div class="lg:col-span-5 flex flex-col items-start">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-slate-200/70 text-slate-800 text-xs font-semibold mb-4">
                    Katalog Layanan
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-950 leading-tight">
                    Solusi Lengkap & Katalog Sparepart Berkualitas.
                </h2>

                <p class="mt-4 text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    Mulai dari ganti baterai original, upgrade RAM & SSD NVMe, reballing chipset GPU, pembersihan total sistem pendingin, hingga penanganan laptop kena cairan.
                </p>

                <a href="{{ route('catalog.index') }}" class="mt-8 bg-[#0A1120] hover:bg-black text-white px-6 py-3 rounded-full text-xs sm:text-sm font-semibold tracking-wide transition-all shadow-sm hover:shadow-md active:scale-95 inline-flex items-center gap-2">
                    <span>Lihat Katalog</span>
                    <span class="text-xs">↗</span>
                </a>
            </div>

            <!-- Right Column: 2 Product Cards -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- CARD 1: PENGGANTIAN BATERAI ORIGINAL -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-md flex flex-col justify-between group hover:border-slate-300 transition-all">
                    <div>
                        <!-- Top Header Pill & Arrow -->
                        <div class="flex items-center justify-between mb-5">
                            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold border border-slate-200">
                                Spare Part Asli
                            </span>
                            <span class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 group-hover:text-slate-900 group-hover:bg-slate-200 transition-colors text-xs font-bold">
                                ↗
                            </span>
                        </div>

                        <!-- Dark Preview Box -->
                        <div class="w-full h-36 rounded-2xl bg-[#0F172A] border border-slate-800 flex flex-col items-center justify-center p-4 text-center my-2 shadow-inner">
                            <div class="w-9 h-9 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <p class="text-xs font-black tracking-wider text-white">ORIGINAL CELL 100%</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">Health Kalibrasi Sesuai Pabrikan</p>
                        </div>

                        <!-- Title & Description -->
                        <h4 class="mt-4 text-base font-bold text-slate-950">
                            Penggantian Baterai Original
                        </h4>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                            Garansi replace 3 bulan tanpa penurunan drastis kapasitas.
                        </p>
                    </div>
                </div>

                <!-- CARD 2: UPGRADE NVME SSD & RAM DDR5 -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-md flex flex-col justify-between group hover:border-slate-300 transition-all">
                    <div>
                        <!-- Top Header Pill & Arrow -->
                        <div class="flex items-center justify-between mb-5">
                            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold border border-slate-200">
                                Performa Ekstrem
                            </span>
                            <span class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 group-hover:text-slate-900 group-hover:bg-slate-200 transition-colors text-xs font-bold">
                                ↗
                            </span>
                        </div>

                        <!-- Navy Preview Box -->
                        <div class="w-full h-36 rounded-2xl bg-[#091E42] border border-blue-900/40 flex flex-col items-center justify-center p-4 text-center my-2 shadow-inner">
                            <div class="w-9 h-9 rounded-xl bg-blue-400/20 text-blue-300 flex items-center justify-center mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <p class="text-xs font-black tracking-wider text-white">UP TO 7400 MB/S</p>
                            <p class="text-[10px] text-blue-200/80 mt-0.5">PCIe Gen 4.0 NVMe High Endurance</p>
                        </div>

                        <!-- Title & Description -->
                        <h4 class="mt-4 text-base font-bold text-slate-950">
                            Upgrade NVMe SSD & RAM DDR5
                        </h4>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                            Migrasi OS lancar bebas hilang data dan garansi seumur hidup.
                        </p>
                    </div>
                </div>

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
                <a href="https://wa.me/6281234567890?text=Halo%20fafakomputer%2C%20saya%20ingin%20konsultasi%20kendala%20laptop%20saya." target="_blank" rel="noopener noreferrer" class="bg-white hover:bg-slate-100 text-[#0A1120] font-bold px-7 py-3.5 rounded-full text-xs sm:text-sm tracking-wide transition-all shadow-md hover:shadow-lg active:scale-95 inline-flex items-center gap-2">
                    <span>Chat Teknisi Sekarang</span>
                    <span class="text-xs">↗</span>
                </a>
            </div>

        </div>
    </section>

    <!-- ============================================================ -->
    <!-- POP-UP MODAL: DETAIL KONDISI LAPTOP & CATATAN PELANGGAN     -->
    <!-- ============================================================ -->
    <div id="repairModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-2xl my-8 overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-[#0A1120] px-6 sm:px-8 py-5 flex items-center justify-between text-white">
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold tracking-tight">Mulai Perbaiki Laptop Anda</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Isi detail kondisi laptop agar teknisi dapat menyiapkan penanganan yang presisi.</p>
                </div>
                <button type="button" onclick="closeRepairModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none cursor-pointer transition-colors">&times;</button>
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Layanan / Sparepart</label>
                        <select name="catalog_item_id"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                            <option value="">-- Konsultasi / Cek Diagnostik --</option>
                            @foreach ($catalogItems as $item)
                                <option value="{{ $item->id }}" @selected(old('catalog_item_id') == $item->id)>
                                    {{ $item->name }} (Rp {{ number_format($item->price_min, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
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
                                <input type="checkbox" name="accessories[]" value="Charger Original" class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Charger Original</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="accessories[]" value="Tas / Sleeve" class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Tas / Sleeve</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="accessories[]" value="Unit Saja" class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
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
                            <option value="pickup_courier" @selected(old('delivery_method') === 'pickup_courier')>Kurir Safe-Box</option>
                            <option value="drop_off_delivery" @selected(old('delivery_method') === 'drop_off_delivery')>Kirim Mandiri / Drop-off</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Jadwal <span class="text-rose-500">*</span></label>
                        <input type="date" name="scheduled_date" required
                               min="{{ now()->toDateString() }}"
                               value="{{ old('scheduled_date', now()->toDateString()) }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Slot Waktu <span class="text-rose-500">*</span></label>
                        <select name="scheduled_time_slot" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                            <option value="09:00 - 12:00">09:00 - 12:00</option>
                            <option value="13:00 - 16:00">13:00 - 16:00</option>
                            <option value="16:00 - 19:00">16:00 - 19:00</option>
                        </select>
                    </div>
                </div>

                <div id="pickupAddressWrapper">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Penjemputan Kurir Safe-Box <span class="text-rose-500">*</span></label>
                    <input type="text" id="pickup_address" name="pickup_address" value="{{ old('pickup_address') }}"
                           placeholder="Masukkan alamat lengkap penjemputan unit..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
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
            repairModal.classList.remove('hidden');
            repairModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeRepairModal() {
            repairModal.classList.add('hidden');
            repairModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function togglePickupAddress() {
            const method = document.getElementById('delivery_method').value;
            const wrapper = document.getElementById('pickupAddressWrapper');
            const input = document.getElementById('pickup_address');
            const isCourier = method === 'pickup_courier';
            wrapper.classList.toggle('hidden', !isCourier);
            input.required = isCourier;
        }
    </script>

@endsection

