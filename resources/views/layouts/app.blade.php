<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth scroll-pt-28">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'fafakomputer. - Perawatan, Diagnostik & Sparepart Laptop' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <meta name="description" content="Layanan servis laptop spesialis thermal cleaning, repasting presisi PTM7950, kurir antar-jemput safe-box, dan sparepart original bergaransi resmi.">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased selection:bg-blue-600 selection:text-white">

    <!-- FLOATING PILL NAVBAR -->
    <header id="main-header" class="sticky top-0 z-50 py-3.5 px-4 sm:px-6 lg:px-8 transition-all duration-300 border-b border-transparent">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <!-- Left: Mobile Hamburger + Brand Logo -->
            <div class="flex items-center gap-2.5">
                <button type="button" id="mobile-nav-btn" data-click="toggleMobileNav" aria-label="Buka Menu"
                        class="md:hidden p-2 rounded-xl bg-white border border-slate-200/80 text-slate-700 hover:bg-slate-50 shadow-xs cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="group flex items-center text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 transition-opacity hover:opacity-90">
                    <span>fafakomputer</span><span class="text-blue-600 transition-transform group-hover:scale-125 inline-block">.</span>
                </a>
            </div>

            <!-- Center Pill Navigation Container -->
            <nav class="hidden md:flex items-center gap-7 bg-white border border-slate-200/80 px-7 py-2.5 rounded-full shadow-[0_2px_12px_rgba(0,0,0,0.04)]">
                <button type="button"
                        data-click="openRepairOrRedirect" data-args="{{ json_encode([route('home', ['open_repair' => 1])]) }}"
                        class="text-xs sm:text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors cursor-pointer">
                    Diagnostik
                </button>
                <a href="{{ route('home') }}#loyalty" class="text-xs sm:text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">
                    Loyalty 5x
                </a>
                <a href="{{ route('catalog.index') }}" class="text-xs sm:text-sm font-medium {{ request()->routeIs('catalog.index') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }} transition-colors">
                    Katalog
                </a>
                <a href="{{ route('tracking.index') }}" class="text-xs sm:text-sm font-medium {{ request()->routeIs('tracking.index') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }} transition-colors">
                    Tracking
                </a>
            </nav>

            <!-- Right CTA / User Avatar -->
            <div class="flex items-center gap-3">
                @auth
                    @php
                        $user = auth()->user();
                        $words = preg_split('/\s+/', trim($user->name));
                        $initials = count($words) >= 2
                            ? strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1))
                            : strtoupper(mb_substr($user->name, 0, 2));
                    @endphp
                    <div class="relative" id="user-menu-wrapper">
                        <button type="button" data-click="toggleUserMenu"
                                title="{{ $user->name }}"
                                class="w-10 h-10 rounded-full bg-[#0A1120] hover:bg-[#1D4ED8] text-white text-xs font-extrabold tracking-wider flex items-center justify-center shadow-sm hover:shadow-md transition-all cursor-pointer ring-2 ring-white border border-slate-200">
                            {{ $initials }}
                        </button>

                        <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2.5 w-60 rounded-2xl bg-white border border-slate-200/90 shadow-xl py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                @php
                                    $tier = $user->member_tier ?: 'Basic Tier';
                                    $tierClass = match ($tier) {
                                        'Workstation' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                        default => 'bg-blue-50 text-blue-600 border-blue-200',
                                    };
                                @endphp
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-[#0A1120] truncate">{{ $user->name }}</p>
                                    @if ($user->role === 'customer')
                                        <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $tierClass }}">{{ $tier }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                                @if ($user->role === 'customer')
                                    <div class="mt-2 space-y-1.5">
                                        <div class="flex items-center justify-between text-[11px] font-semibold bg-slate-50 rounded-lg px-2.5 py-1.5 border border-slate-100">
                                            <span class="text-slate-600">Loyalty Stamp</span>
                                            <span class="text-[#1D4ED8]">{{ $user->service_stamp_count }}/5</span>
                                        </div>
                                        <div class="flex items-center justify-between text-[11px] font-semibold rounded-lg px-2.5 py-1.5 border {{ $user->free_service_voucher > 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-slate-50 border-slate-100 text-slate-600' }}">
                                            <span>Voucher Deep Clean</span>
                                            <span>{{ $user->free_service_voucher }} Free</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('account.show') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#1D4ED8]">
                                Data Akun Saya
                            </a>

                            @if (in_array($user->role, ['admin', 'technician'], true))
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#1D4ED8]">
                                    Buka Admin Panel →
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="bg-[#0A1120] hover:bg-black text-white px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold tracking-wide transition-all shadow-sm hover:shadow-md active:scale-95 inline-flex items-center gap-1.5">
                        <span>Login</span>
                        <span class="text-xs">↗</span>
                    </a>
                @endauth
            </div>
        </div>

        <!-- Mobile Navigation Dropdown -->
        <div id="mobile-nav-menu" class="hidden md:hidden mt-3 max-w-6xl mx-auto rounded-2xl bg-white border border-slate-200/90 shadow-xl p-3 space-y-1">
            <button type="button"
                    data-click="openRepairFromMobileNav" data-args="{{ json_encode([route('home', ['open_repair' => 1])]) }}"
                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors cursor-pointer">
                Diagnostik
            </button>
            <a href="{{ route('home') }}#loyalty" data-click="toggleMobileNav" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                Loyalty 5x
            </a>
            <a href="{{ route('catalog.index') }}" data-click="toggleMobileNav" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('catalog.index') ? 'text-blue-600 bg-blue-50/70' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600' }} transition-colors">
                Katalog
            </a>
            <a href="{{ route('tracking.index') }}" data-click="toggleMobileNav" class="block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('tracking.index') ? 'text-blue-600 bg-blue-50/70' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600' }} transition-colors">
                Tracking
            </a>
        </div>
    </header>

    <!-- MAIN PAGE CONTENT -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-12">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- MINIMAL FOOTER -->
    <footer class="border-t border-slate-200/80 mt-16 py-8 text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                © {{ date('Y') }} fafakomputer. Seluruh Hak Cipta Dilindungi. Presisi &amp; Transparansi Servis.
            </div>
            <div class="flex flex-wrap items-center gap-6">
                <button type="button" data-click="openGlobalInfoModal" data-args='["warrantyModal"]' class="hover:text-slate-800 transition-colors cursor-pointer">
                    Syarat &amp; Ketentuan Garansi
                </button>
                <a href="{{ route('tracking.index') }}" class="hover:text-slate-800 transition-colors">Cek Status Tiket Servis</a>
                <a href="{{ route('privacy.policy') }}" class="hover:text-slate-800 transition-colors">Kebijakan Privasi</a>
                <button type="button" data-click="openGlobalInfoModal" data-args='["workshopModal"]' class="hover:text-slate-800 transition-colors cursor-pointer">
                    Lokasi Workshop
                </button>
            </div>
        </div>
    </footer>

    <!-- MODAL: SYARAT & KETENTUAN GARANSI -->
    <div id="warrantyModal" role="dialog" aria-modal="true" aria-labelledby="warrantyModalTitle"
         data-click-self="closeGlobalInfoModal" data-args='["warrantyModal"]'
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-lg overflow-hidden my-8">
            <div class="bg-[#0A1120] px-6 py-5 flex items-center justify-between text-white">
                <div>
                    <h3 id="warrantyModalTitle" class="text-base font-extrabold tracking-tight">Syarat &amp; Ketentuan Garansi</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Perlindungan servis &amp; sparepart fafakomputer.</p>
                </div>
                <button type="button" data-click="closeGlobalInfoModal" data-args='["warrantyModal"]' aria-label="Tutup"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none cursor-pointer">&times;</button>
            </div>
            <div class="p-6 space-y-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                <ul class="list-disc list-inside space-y-2">
                    <li><strong class="text-[#0A1120]">Masa Garansi 7 Hari:</strong> Berlaku untuk keluhan/kerusakan yang sama sejak unit diterima pelanggan (kecuali produk digital non-garansi atau sesuai keterangan item).</li>
                    <li><strong class="text-[#0A1120]">Segel &amp; Bukti Tiket:</strong> Wajib menyertakan kode tiket (<code class="text-xs font-bold text-[#1D4ED8]">FK-...</code> / <code class="text-xs font-bold text-[#1D4ED8]">ORD-...</code>) dan segel garansi workshop dalam kondisi utuh.</li>
                    <li><strong class="text-[#0A1120]">Pengecualian:</strong> Garansi tidak berlaku akibat human error (terjatuh, terkena cairan, korsleting listrik eksternal, atau dibongkar pihak lain).</li>
                    <li><strong class="text-[#0A1120]">Klaim Cepat:</strong> Hubungi WhatsApp admin dengan menyertakan kode tiket untuk penjadwalan pengecekan ulang tanpa biaya jasa tambahan.</li>
                </ul>
                <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-100">
                    <a href="https://wa.me/62895365035256?text=Halo%20admin%20fafakomputer%2C%20saya%20ingin%20tanya%20atau%20klaim%20garansi." target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold">
                        Hubungi Admin WA ↗
                    </a>
                    <button type="button" data-click="closeGlobalInfoModal" data-args='["warrantyModal"]'
                            class="px-4 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-semibold cursor-pointer">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: LOKASI WORKSHOP -->
    <div id="workshopModal" role="dialog" aria-modal="true" aria-labelledby="workshopModalTitle"
         data-click-self="closeGlobalInfoModal" data-args='["workshopModal"]'
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-lg overflow-hidden my-8">
            <div class="bg-[#0A1120] px-6 py-5 flex items-center justify-between text-white">
                <div>
                    <h3 id="workshopModalTitle" class="text-base font-extrabold tracking-tight">Lokasi Workshop fafakomputer</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Drop-off mandiri atau koordinasi penjemputan kurir.</p>
                </div>
                <button type="button" data-click="closeGlobalInfoModal" data-args='["workshopModal"]' aria-label="Tutup"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none cursor-pointer">&times;</button>
            </div>
            <div class="p-6 space-y-4 text-xs sm:text-sm text-slate-600">
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-1.5">
                    <p class="font-bold text-[#0A1120]">Jam Operasional Workshop</p>
                    <p>Senin – Minggu: <strong class="text-[#0A1120]">09:00 – 19:00 WIB</strong></p>
                    <p class="text-xs text-slate-500">Disarankan melakukan booking atau konfirmasi via WhatsApp sebelum datang agar teknisi siap menyambut unit Anda.</p>
                </div>
                <div class="flex flex-wrap items-center justify-end gap-2.5">
                    <a href="https://maps.app.goo.gl/n2UxrmZsGAYsXcbs7" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold">
                        Buka Google Maps ↗
                    </a>
                    <a href="https://wa.me/62895365035256?text=Halo%20admin%20fafakomputer%2C%20saya%20ingin%20konfirmasi%20kunjungan%20ke%20workshop." target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold">
                        Chat Admin WA ↗
                    </a>
                    <button type="button" data-click="closeGlobalInfoModal" data-args='["workshopModal"]'
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar Scroll Background Script -->
    <script nonce="{{ Vite::cspNonce() }}">
        (function() {
            const navbar = document.getElementById('main-header');
            if (!navbar) return;

            function updateNavbar() {
                if (window.scrollY > 10) {
                    navbar.classList.add('bg-white', 'shadow-sm', 'border-slate-200/80');
                    navbar.classList.remove('border-transparent');
                } else {
                    navbar.classList.remove('bg-white', 'shadow-sm', 'border-slate-200/80');
                    navbar.classList.add('border-transparent');
                }
            }

            window.addEventListener('scroll', updateNavbar, { passive: true });
            updateNavbar();
        })();

        function openRepairOrRedirect(url) {
            if (typeof openRepairModal === 'function') {
                openRepairModal();
            } else {
                window.location.href = url;
            }
        }

        function openRepairFromMobileNav(url) {
            toggleMobileNav();
            openRepairOrRedirect(url);
        }

        function toggleMobileNav() {
            const menu = document.getElementById('mobile-nav-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        function toggleUserMenu() {
            const dropdown = document.getElementById('user-menu-dropdown');
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function(event) {
            const wrapper = document.getElementById('user-menu-wrapper');
            const dropdown = document.getElementById('user-menu-dropdown');
            if (wrapper && dropdown && !wrapper.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        function openGlobalInfoModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeGlobalInfoModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                ['warrantyModal', 'workshopModal'].forEach(closeGlobalInfoModal);
            }
        });
    </script>

</body>
</html>

