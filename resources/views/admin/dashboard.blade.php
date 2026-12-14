@extends('layouts.admin', ['title' => 'Dashboard Admin - fafakomputer.'])

@section('content')
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-7">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Dashboard Admin</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Ringkasan operasional lab servis, katalog sparepart, dan loyalti member.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3 self-start sm:self-auto">
            {{-- Toggle Layanan Antar Jemput (khusus admin) --}}
            @can('manage-settings')
            <form action="{{ route('admin.settings.toggle-pickup') }}" method="POST"
                  class="inline-flex items-center gap-2.5 bg-white border border-slate-200/80 rounded-full px-3.5 py-1.5 shadow-xs">
                @csrf
                <span class="text-xs font-semibold text-slate-700">Layanan Antar Jemput</span>
                <input type="hidden" name="enabled" value="{{ $pickupServiceEnabled ? '0' : '1' }}">
                <button type="submit"
                        aria-label="Toggle Layanan Antar Jemput"
                        class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out {{ $pickupServiceEnabled ? 'bg-[#10B981]' : 'bg-slate-300' }}">
                    <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out {{ $pickupServiceEnabled ? 'translate-x-4' : 'translate-x-0' }}"></span>
                </button>
            </form>
            @endcan

            <!-- Tombol Notifikasi Booking -->
            <div class="relative" id="admin-notif-wrapper">
                <button type="button" data-click="toggleAdminNotif"
                        aria-label="Notifikasi Booking"
                        class="relative w-10 h-10 rounded-full bg-white border border-slate-200/80 text-slate-700 hover:bg-slate-50 flex items-center justify-center shadow-xs transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if ($pendingBookingCount > 0)
                        <span id="admin-notif-dot" class="absolute top-1.5 right-2 w-2.5 h-2.5 rounded-full bg-rose-500 ring-2 ring-white animate-pulse"></span>
                    @endif
                </button>

                <!-- Dropdown Notifikasi (Responsif Mobile & Desktop) -->
                <div id="admin-notif-dropdown" class="hidden fixed inset-x-4 top-36 sm:inset-auto sm:absolute sm:right-0 sm:mt-2.5 sm:w-80 rounded-2xl bg-white border border-slate-200/90 shadow-xl z-40 overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                        <span class="text-xs font-bold text-[#0A1120]">Booking Masuk (Pending)</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pendingBookingCount > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500' }}">
                            {{ $pendingBookingCount }} Baru
                        </span>
                    </div>
                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                        @forelse ($pendingNotifications as $notif)
                            <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-3 hover:bg-slate-50 transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-[#0A1120]">{{ $notif->ticket_code }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $notif->created_at?->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-0.5 truncate">{{ $notif->customer_name }} - {{ $notif->laptop_brand_series }}</p>
                            </a>
                        @empty
                            <div class="px-4 py-6 text-center text-xs text-slate-500">
                                Tidak ada booking pending saat ini.
                            </div>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-2.5 text-center text-xs font-bold text-[#1D4ED8] bg-slate-50 hover:bg-slate-100 border-t border-slate-100">
                        Kelola Semua Booking →
                    </a>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 bg-white border border-slate-200/80 rounded-full px-4 py-2 text-xs font-semibold text-slate-700 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                <span>{{ $todayFormatted }}</span>
            </div>
        </div>
    </div>

    <!-- Baris 1: 4 Kartu Statistik (Grid 4 Kolom Sejajar) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
        <!-- Card 1: Total Layanan & Part -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1D4ED8] flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                </svg>
            </div>
            <p class="text-3xl font-extrabold tracking-tight text-[#0A1120]">{{ number_format($totalCatalogItems, 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-[#64748B] mt-1.5">Total Layanan &amp; Part</p>
        </div>

        <!-- Card 2: Total Booking Servis -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#0A1120] flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <p class="text-3xl font-extrabold tracking-tight text-[#0A1120]">{{ number_format($totalBookings, 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-[#64748B] mt-1.5">Total Booking Servis</p>
        </div>

        <!-- Card 3: Member Loyalty -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#10B981] flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-3xl font-extrabold tracking-tight text-[#0A1120]">{{ number_format($totalMembers, 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-[#64748B] mt-1.5">Member Loyalty (5x = 1 FREE)</p>
        </div>

        <!-- Card 4: Antrean Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-3xl font-extrabold tracking-tight text-[#0A1120]">{{ number_format($activeQueueCount, 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-[#64748B] mt-1.5">Antrean Aktif</p>
        </div>
    </div>

    <!-- Baris 2: Grafik Tren -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs mb-7">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-[#0A1120]">Booking Servis 7 Hari Terakhir</h2>
                <p class="text-xs text-[#64748B]">Tren jumlah tiket booking harian (Guest &amp; Member)</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1D4ED8] bg-blue-50 px-3 py-1 rounded-full self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-[#1D4ED8]"></span>
                <span>Update Real-time</span>
            </span>
        </div>
        <div class="h-64 sm:h-72 w-full">
            <canvas id="bookingTrendChart"></canvas>
        </div>
    </div>

    <!-- Baris 3: Ringkasan Terbaru (Grid 2 Kolom Sejajar) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card Kiri: Booking Terbaru -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-[#0A1120]">Booking Terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                            <th class="py-2.5 pr-3">Kode Booking</th>
                            <th class="py-2.5 px-3">Pelanggan</th>
                            <th class="py-2.5 px-3">Layanan/Part</th>
                            <th class="py-2.5 pl-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($recentBookings as $booking)
                            @php
                                $statusMap = [
                                    'pending' => ['Pending', 'bg-slate-100 text-slate-700'],
                                    'picked_up' => ['Picked Up', 'bg-blue-50 text-[#1D4ED8]'],
                                    'diagnosing' => ['Diagnosing', 'bg-indigo-50 text-indigo-700'],
                                    'in_progress' => ['In Progress', 'bg-amber-50 text-amber-700'],
                                    'testing_qc' => ['Testing QC', 'bg-purple-50 text-purple-700'],
                                    'waiting_payment' => ['Menunggu Pembayaran', 'bg-orange-50 text-orange-700'],
                                    'completed' => ['Completed', 'bg-emerald-50 text-[#10B981]'],
                                    'cancelled' => ['Cancelled', 'bg-rose-50 text-rose-600'],
                                ];
                                [$statusLabel, $statusClass] = $statusMap[$booking->status] ?? [$booking->status, 'bg-slate-100 text-slate-700'];
                                $itemNames = $booking->bookingItems->pluck('item_name_snapshot')->implode(', ');
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3 pr-3 font-bold text-[#0A1120] whitespace-nowrap">{{ $booking->ticket_code }}</td>
                                <td class="py-3 px-3 text-slate-700">
                                    <div class="font-medium">{{ $booking->customer_name }}</div>
                                    <div class="text-[10px] text-[#64748B]">{{ $booking->isGuest() ? 'Guest' : 'Member' }}</div>
                                </td>
                                <td class="py-3 px-3 text-slate-600 max-w-[170px] truncate">{{ $itemNames ?: $booking->laptop_brand_series }}</td>
                                <td class="py-3 pl-3 text-right whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-xs text-[#64748B]">
                                    Belum ada booking masuk
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Card Kanan: Katalog Terbaru -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-[#0A1120]">Katalog Terbaru</h2>
                <a href="{{ route('admin.catalog.index') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">Kelola Katalog →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                            <th class="py-2.5 pr-3">Nama Layanan/Part</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 pl-3 text-right">Garansi / Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($recentCatalogItems as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3 pr-3 font-semibold text-[#0A1120]">{{ $item->name }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $item->category === 'service' ? 'bg-blue-50 text-[#1D4ED8]' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $item->category === 'service' ? 'Service' : 'Sparepart' }}
                                    </span>
                                </td>
                                <td class="py-3 pl-3 text-right whitespace-nowrap">
                                    <div class="font-bold text-[#0A1120]">Rp {{ number_format($item->price_min, 0, ',', '.') }}</div>
                                    <div class="text-[10px] text-[#64748B]">Garansi {{ $item->warranty_days }} Hari</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-xs text-[#64748B]">
                                    Belum ada item katalog
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js" integrity="sha384-zYPBGXwO4633CABX/5Spf6emCKUJCfoOkhOMYyxMsatqQZPnDblmmOewfjsIVWCM" crossorigin="anonymous" nonce="{{ Vite::cspNonce() }}"></script>
<script nonce="{{ Vite::cspNonce() }}">
    function toggleAdminNotif() {
        const dropdown = document.getElementById('admin-notif-dropdown');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('admin-notif-wrapper');
        const dropdown = document.getElementById('admin-notif-dropdown');
        if (wrapper && dropdown && !wrapper.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('bookingTrendChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Booking',
                    data: @json($chartData),
                    borderColor: '#1D4ED8',
                    backgroundColor: 'rgba(29, 78, 216, 0.10)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#1D4ED8',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 4.5,
                    pointHoverRadius: 6,
                    tension: 0.35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0A1120',
                        padding: 10,
                        cornerRadius: 10,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#64748B',
                            font: { size: 11 }
                        },
                        grid: {
                            color: 'rgba(226, 232, 240, 0.7)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            color: '#64748B',
                            font: { size: 11 }
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
