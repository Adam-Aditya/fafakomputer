@extends('layouts.admin', ['title' => 'Laporan Dinamis - fafakomputer.'])

@section('content')
    <!-- Header -->
    <div class="mb-7">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Laporan Dinamis</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">Filter transaksi booking berdasarkan tanggal, status, serta metode penyerahan unit dan ekspor ke PDF.</p>
    </div>

    <!-- Card 1: Bar Filter Horizontal -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs mb-6">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dari Tanggal</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Sampai Tanggal</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status</label>
                @php
                    $reportStatusOptions = [
                        'pending' => 'Menunggu Unit',
                        'picked_up' => 'Dijemput Kurir',
                        'diagnosing' => 'Diagnostik',
                        'in_progress' => 'Pengerjaan',
                        'testing_qc' => 'Testing & QC',
                        'waiting_payment' => 'Menunggu Pembayaran',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];
                @endphp
                <select name="status"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none bg-white">
                    <option value="all" @selected(request('status', 'all') === 'all')>Semua</option>
                    @foreach ($reportStatusOptions as $stKey => $stLabel)
                        <option value="{{ $stKey }}" @selected(request('status') === $stKey)>{{ $stLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode</label>
                <select name="delivery_method"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none bg-white">
                    <option value="all" @selected(request('delivery_method', 'all') === 'all')>Semua</option>
                    <option value="pickup_courier" @selected(request('delivery_method') === 'pickup_courier')>Kurir fafakomputer</option>
                    <option value="drop_off_delivery" @selected(request('delivery_method') === 'drop_off_delivery')>Kirim Mandiri</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-3">
                <button type="submit"
                        class="flex-1 bg-[#0A1120] hover:bg-black text-white font-semibold py-2.5 px-4 rounded-xl text-xs sm:text-sm transition-all shadow-xs cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('admin.reports.export-pdf', request()->query()) }}"
                   class="flex-1 bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-semibold py-2.5 px-4 rounded-xl text-xs sm:text-sm transition-all shadow-xs text-center whitespace-nowrap">
                    Export PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Card 2: 2 Kartu Ringkasan (Grid 2 Kolom Sejajar) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Total Booking</p>
            <p class="text-3xl font-extrabold tracking-tight text-[#0A1120] mt-2">{{ number_format($totalBooking, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">
                {{ request('status', 'all') === 'all' ? 'Total Pendapatan (Selesai)' : 'Total Nominal Filter' }}
            </p>
            <p class="text-3xl font-extrabold tracking-tight text-[#0A1120] mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Card 3: Tabel Data Laporan -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Kode Booking</th>
                        <th class="py-3 px-3">Pelanggan</th>
                        <th class="py-3 px-3">Layanan / Part</th>
                        <th class="py-3 px-3">Metode</th>
                        <th class="py-3 px-3">Total</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $reportStatusBadgeMap = [
                            'pending' => ['Menunggu Unit', 'bg-slate-100 text-slate-700'],
                            'picked_up' => ['Dijemput Kurir', 'bg-blue-50 text-[#1D4ED8]'],
                            'diagnosing' => ['Diagnostik', 'bg-indigo-50 text-indigo-700'],
                            'in_progress' => ['Pengerjaan', 'bg-amber-50 text-amber-700'],
                            'testing_qc' => ['Testing & QC', 'bg-purple-50 text-purple-700'],
                            'waiting_payment' => ['Menunggu Pembayaran', 'bg-orange-50 text-orange-700'],
                            'completed' => ['Selesai', 'bg-emerald-50 text-[#10B981]'],
                            'cancelled' => ['Dibatalkan', 'bg-rose-50 text-rose-600'],
                        ];
                    @endphp
                    @forelse ($bookings as $index => $booking)
                        @php
                            $itemNames = $booking->bookingItems->pluck('item_name_snapshot')->implode(', ');
                            [$stLabel, $stClass] = $reportStatusBadgeMap[$booking->status] ?? [$booking->status, 'bg-slate-100 text-slate-700'];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-3 font-semibold text-slate-500">{{ $bookings->firstItem() + $index }}</td>
                            <td class="py-3 px-3 font-bold text-[#0A1120] whitespace-nowrap">{{ $booking->ticket_code }}</td>
                            <td class="py-3 px-3">
                                <span class="font-semibold text-[#0A1120]">{{ $booking->customer_name }}</span>
                                <span class="text-[11px] text-[#64748B] ml-1">({{ $booking->isGuest() ? 'Guest' : 'Member' }})</span>
                            </td>
                            <td class="py-3 px-3 max-w-[180px] truncate text-slate-700">{{ $itemNames ?: $booking->laptop_brand_series }}</td>
                            <td class="py-3 px-3 whitespace-nowrap text-xs text-slate-700">
                                {{ $booking->delivery_method === 'pickup_courier' ? 'Kurir fafakomputer' : 'Kirim Mandiri' }}
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap font-bold text-[#0A1120]">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $stClass }}">
                                    {{ $stLabel }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap text-xs text-[#64748B]">
                                {{ $booking->created_at?->locale('id')->translatedFormat('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 text-center text-sm text-[#64748B]">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection
