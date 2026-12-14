<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Lab & Admin Panel - fafakomputer.' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased selection:bg-[#1D4ED8] selection:text-white">

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" data-click="toggleAdminSidebar" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs hidden lg:hidden"></div>

    <!-- FIXED SIDEBAR -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0A1120] text-slate-300 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out border-r border-slate-800/80">
        <div>
            <!-- Header Sidebar -->
            <div class="px-6 pt-7 pb-6 border-b border-slate-800/80 flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-extrabold tracking-tight text-white inline-flex items-center">
                        <span>fafakomputer</span><span class="text-[#3B82F6]">.</span>
                    </a>
                    <p class="text-[11px] font-medium text-slate-400 mt-0.5 tracking-wide">Lab &amp; Admin Panel</p>
                </div>
                <button type="button" data-click="toggleAdminSidebar" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="px-3 py-5 space-y-1.5">
                @php
                    $isDashboard = request()->routeIs('admin.dashboard*');
                    $isCatalog = request()->routeIs('admin.catalog.*');
                    $isKatalog = request()->routeIs('admin.katalog.*');
                    $isBookings = request()->routeIs('admin.bookings.*');
                    $isMembers = request()->routeIs('admin.members.*');
                    $isReports = request()->routeIs('admin.reports.*');
                    $isAudit = request()->routeIs('admin.audit-logs.*');
                    $isStaff = request()->routeIs('admin.staff.*');
                @endphp

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isDashboard ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isDashboard ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.catalog.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isCatalog ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isCatalog ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Layanan Treatment</span>
                </a>

                <a href="{{ route('admin.katalog.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isKatalog ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isKatalog ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Katalog</span>
                </a>

                <a href="{{ route('admin.bookings.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isBookings ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isBookings ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>Kelola Booking</span>
                </a>

                @can('manage-members')
                <a href="{{ route('admin.members.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isMembers ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isMembers ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Member &amp; Loyalty</span>
                </a>
                @endcan

                @can('manage-staff')
                <a href="{{ route('admin.staff.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isStaff ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isStaff ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                    <span>Kelola Staf</span>
                </a>
                @endcan

                @can('view-reports')
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isReports ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isReports ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Laporan</span>
                </a>
                @endcan

                @can('view-audit-logs')
                <a href="{{ route('admin.audit-logs.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $isAudit ? 'bg-[#162036] text-white border-l-[3px] border-[#1D4ED8]' : 'text-slate-300 hover:bg-[#162036]/60 hover:text-white border-l-[3px] border-transparent' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 {{ $isAudit ? 'text-[#3B82F6]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Audit Log</span>
                </a>
                @endcan

                <div class="pt-3 mt-3 border-t border-slate-800/80 space-y-1.5">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#60A5FA] hover:bg-[#162036]/60 transition-all border-l-[3px] border-transparent">
                        <svg class="w-4.5 h-4.5 shrink-0 text-[#60A5FA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Ke Website</span>
                    </a>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-rose-500/10 hover:text-rose-400 transition-all border-l-[3px] border-transparent cursor-pointer">
                            <svg class="w-4.5 h-4.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Sidebar Footer User Badge -->
        <div class="px-5 py-4 border-t border-slate-800/80 bg-[#070D19]/60">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-[#1D4ED8] text-white text-xs font-bold flex items-center justify-center shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="text-[11px] text-slate-400 capitalize truncate">{{ auth()->user()->role ?? 'admin' }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="lg:pl-64 min-h-screen flex flex-col">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden sticky top-0 z-30 bg-white border-b border-slate-200/80 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" data-click="toggleAdminSidebar" class="p-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="text-base font-extrabold tracking-tight text-[#0A1120]">
                    fafakomputer<span class="text-[#1D4ED8]">.</span>
                </span>
            </div>
            <span class="text-xs font-semibold text-slate-500">Admin Panel</span>
        </header>

        <main class="flex-1 p-5 sm:p-7 lg:p-9 max-w-[1400px] w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200/80 px-4 py-3.5 flex items-center justify-between gap-3 text-sm text-emerald-800 shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" data-dismiss="parent" class="text-emerald-600 hover:text-emerald-900 text-xs font-semibold">Tutup</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200/80 px-4 py-3.5 text-sm text-rose-800 shadow-xs">
                    <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script nonce="{{ Vite::cspNonce() }}">
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
