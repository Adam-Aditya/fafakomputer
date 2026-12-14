@extends('layouts.admin', ['title' => 'Kelola Booking Servis - fafakomputer.'])

@section('content')
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Kelola Booking Servis</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">Pantau antrean unit, perbarui status pengerjaan, suhu teknisi, dan dokumentasi Before-After.</p>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs mb-5">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode booking, nama, WA, atau laptop..."
                   class="flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
            <select name="status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-800 focus:border-[#1D4ED8] outline-none">
                <option value="all" @selected(request('status', 'all') === 'all')>Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>1. Menunggu Unit</option>
                <option value="picked_up" @selected(request('status') === 'picked_up')>2. Dijemput Kurir</option>
                <option value="diagnosing" @selected(request('status') === 'diagnosing')>3. Diagnostik</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>4. Pengerjaan</option>
                <option value="testing_qc" @selected(request('status') === 'testing_qc')>5. Testing &amp; QC</option>
                <option value="waiting_payment" @selected(request('status') === 'waiting_payment')>6. Menunggu Pembayaran</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-semibold cursor-pointer">Cari</button>
                @if (request()->filled('q') || (request()->filled('status') && request('status') !== 'all'))
                    <a href="{{ route('admin.bookings.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-2.5">Kode</th>
                        <th class="py-3 px-2.5">Pelanggan</th>
                        <th class="py-3 px-2.5">Layanan / Part</th>
                        <th class="py-3 px-2.5">Metode</th>
                        <th class="py-3 px-2.5">Suhu</th>
                        <th class="py-3 px-2.5">Total</th>
                        <th class="py-3 px-2.5">Status</th>
                        <th class="py-3 px-2.5">Tanggal</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($bookings as $index => $booking)
                        @php
                            $statusMap = [
                                'pending' => ['1. Menunggu Unit', 'bg-slate-100 text-slate-700'],
                                'picked_up' => ['2. Dijemput Kurir', 'bg-blue-50 text-[#1D4ED8]'],
                                'diagnosing' => ['3. Diagnostik', 'bg-indigo-50 text-indigo-700'],
                                'in_progress' => ['4. Pengerjaan', 'bg-amber-50 text-amber-700'],
                                'testing_qc' => ['5. Testing & QC', 'bg-purple-50 text-purple-700'],
                                'waiting_payment' => ['6. Menunggu Pembayaran', 'bg-orange-50 text-orange-700'],
                                'completed' => ['Selesai', 'bg-emerald-50 text-[#10B981]'],
                                'cancelled' => ['Dibatalkan', 'bg-rose-50 text-rose-600'],
                            ];
                            [$statusLabel, $statusClass] = $statusMap[$booking->status] ?? [$booking->status, 'bg-slate-100 text-slate-700'];
                            $itemNames = $booking->bookingItems->pluck('item_name_snapshot')->implode(', ');
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-3 font-semibold text-slate-500">{{ $bookings->firstItem() + $index }}</td>
                            <td class="py-3 px-2.5 font-bold text-[#0A1120] whitespace-nowrap">{{ $booking->ticket_code }}</td>
                            <td class="py-3 px-2.5">
                                <div class="font-semibold text-[#0A1120] max-w-[120px] truncate">{{ $booking->customer_name }}</div>
                                <div class="text-[10px] flex items-center gap-1 mt-0.5">
                                    <span class="px-1.5 py-0.5 rounded-full font-semibold {{ $booking->isGuest() ? 'bg-slate-100 text-slate-600' : 'bg-blue-50 text-[#1D4ED8]' }}">
                                        {{ $booking->isGuest() ? 'Guest' : 'Member' }}
                                    </span>
                                    <span class="text-[#64748B]">{{ $booking->customer_wa }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-2.5 max-w-[140px]">
                                <div class="font-medium text-slate-800 truncate">{{ $itemNames ?: '-' }}</div>
                                <div class="text-[11px] text-[#64748B] truncate">{{ $booking->laptop_brand_series }}</div>
                            </td>
                            <td class="py-3 px-2.5 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $booking->delivery_method === 'pickup_courier' ? 'bg-blue-50 text-[#1D4ED8]' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $booking->delivery_method === 'pickup_courier' ? 'Kurir' : 'Mandiri' }}
                                </span>
                            </td>
                            <td class="py-3 px-2.5 whitespace-nowrap text-[11px] font-medium text-slate-700">
                                @if (!is_null($booking->temp_before_celsius) || !is_null($booking->temp_after_celsius))
                                    <span>{{ $booking->temp_before_celsius ?? '-' }}→<strong class="text-[#10B981]">{{ $booking->temp_after_celsius ?? '-' }}°C</strong></span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-2.5 whitespace-nowrap font-bold text-[#0A1120]">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-2.5 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-3 px-2.5 whitespace-nowrap text-[11px] text-[#64748B]">
                                {{ $booking->created_at?->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <button type="button"
                                        data-click="openBookingModal" data-args="{{ json_encode([$booking]) }}"
                                        class="px-3 py-1.5 rounded-xl bg-[#0A1120] hover:bg-black text-white text-[11px] font-semibold transition-all cursor-pointer">
                                    Update
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-14 text-center text-sm text-[#64748B]">
                                Belum ada booking servis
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

    <!-- Modal Detail & Update Progres -->
    <div id="bookingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-2xl my-8 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-[#0A1120] text-white">
                <div>
                    <h3 class="text-base font-bold">Update Progres Servis</h3>
                    <p id="bk_ticket_subtitle" class="text-xs text-slate-400 mt-0.5"></p>
                </div>
                <button type="button" data-click="closeBookingModal" class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">&times;</button>
            </div>

            <form id="bookingForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <!-- Info Ringkas -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-[#64748B]">Unit &amp; Keluhan:</span>
                        <span id="bk_laptop" class="font-bold text-[#0A1120]"></span>
                    </div>
                    <p id="bk_complaint" class="text-slate-600 italic"></p>
                    <div id="bk_member_notice" class="hidden pt-1 text-[#10B981] font-semibold">
                        ★ Booking Member: Mengubah status ke "Selesai" otomatis menambah +1 Loyalty Stamp.
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Progres Servis (Sesuai Tracking)</label>
                        <select id="bk_status" name="status" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none bg-white">
                            <option value="pending">Step 1: Menunggu Unit (pending)</option>
                            <option value="picked_up">Step 2: Dijemput Kurir (picked_up)</option>
                            <option value="diagnosing">Step 3: Diagnostik (diagnosing)</option>
                            <option value="in_progress">Step 4: Pengerjaan (in_progress)</option>
                            <option value="testing_qc">Step 5: Testing &amp; QC (testing_qc)</option>
                            <option value="waiting_payment">Step 6: Menunggu Pembayaran (waiting_payment)</option>
                            <option value="completed">Selesai (completed)</option>
                            <option value="cancelled">Dibatalkan (cancelled)</option>
                        </select>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="bk_total_price" class="block text-xs font-semibold text-slate-700">Total Harga (Rp)</label>
                            <span id="bk_custom_price_badge" class="hidden px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold">
                                Tergantung Harga
                            </span>
                        </div>
                        <input type="number" id="bk_total_price" name="total_price" min="0" step="1000" placeholder="Contoh: 125000"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-[#0A1120] focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Suhu Awal (°C)</label>
                        <input type="number" step="0.1" id="bk_temp_before" name="temp_before_celsius" placeholder="Contoh: 92.5"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Suhu Akhir (°C)</label>
                        <input type="number" step="0.1" id="bk_temp_after" name="temp_after_celsius" placeholder="Contoh: 73.0"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Dokumentasi Before</label>
                        <input type="file" name="photo_before" accept="image/*"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                        <div id="preview_before" class="mt-2 hidden">
                            <img src="" alt="Foto Before" class="h-20 rounded-xl border border-slate-200 object-cover">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Dokumentasi After</label>
                        <input type="file" name="photo_after" accept="image/*"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                        <div id="preview_after" class="mt-2 hidden">
                            <img src="" alt="Foto After" class="h-20 rounded-xl border border-slate-200 object-cover">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" data-click="closeBookingModal" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="button" data-click="handleSaveProgress" class="px-5 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold shadow-sm cursor-pointer">
                        Simpan Progres
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Selesai / Dibatalkan -->
    <div id="confirmProgressModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/70 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl w-full max-w-sm overflow-hidden p-6 text-center space-y-4">
            <div id="cp_icon_box" class="w-12 h-12 rounded-2xl mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 id="cp_title" class="text-base font-extrabold text-[#0A1120]">Konfirmasi Perubahan</h4>
                <p id="cp_message" class="text-xs text-slate-600 mt-1.5 leading-relaxed"></p>
            </div>
            <div class="grid grid-cols-2 gap-2.5 pt-2">
                <button type="button" data-click="closeConfirmProgressModal" class="py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold cursor-pointer">
                    Batal
                </button>
                <button type="button" id="cp_confirm_btn" data-click="submitBookingForm" class="py-2.5 px-4 rounded-xl text-white text-xs font-bold shadow-sm cursor-pointer">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script nonce="{{ Vite::cspNonce() }}">
    const bookingModal = document.getElementById('bookingModal');
    const bookingForm = document.getElementById('bookingForm');

    function openBookingModal(booking) {
        bookingForm.action = `/admin/bookings/${booking.id}`;
        document.getElementById('bk_ticket_subtitle').textContent = `${booking.ticket_code} • ${booking.customer_name}`;
        document.getElementById('bk_laptop').textContent = booking.laptop_brand_series;
        document.getElementById('bk_complaint').textContent = `"${booking.issue_complaint}"`;
        document.getElementById('bk_status').value = booking.status;
        const priceVal = parseInt(booking.total_price || 0, 10);
        document.getElementById('bk_total_price').value = priceVal;
        const customPriceBadge = document.getElementById('bk_custom_price_badge');
        if (customPriceBadge) {
            customPriceBadge.classList.toggle('hidden', priceVal > 0);
        }
        document.getElementById('bk_temp_before').value = booking.temp_before_celsius ?? '';
        document.getElementById('bk_temp_after').value = booking.temp_after_celsius ?? '';

        const memberNotice = document.getElementById('bk_member_notice');
        memberNotice.classList.toggle('hidden', !booking.user_id);

        const images = booking.images_before_after || {};
        const prevBefore = document.getElementById('preview_before');
        const prevAfter = document.getElementById('preview_after');

        if (images.before) {
            prevBefore.querySelector('img').src = `/storage/${images.before}`;
            prevBefore.classList.remove('hidden');
        } else {
            prevBefore.classList.add('hidden');
        }

        if (images.after) {
            prevAfter.querySelector('img').src = `/storage/${images.after}`;
            prevAfter.classList.remove('hidden');
        } else {
            prevAfter.classList.add('hidden');
        }

        bookingModal.classList.remove('hidden');
        bookingModal.classList.add('flex');
    }

    function closeBookingModal() {
        bookingModal.classList.add('hidden');
        bookingModal.classList.remove('flex');
    }

    function handleSaveProgress() {
        const status = document.getElementById('bk_status').value;
        if (status !== 'completed' && status !== 'cancelled') {
            bookingForm.submit();
            return;
        }

        const confirmModal = document.getElementById('confirmProgressModal');
        const iconBox = document.getElementById('cp_icon_box');
        const title = document.getElementById('cp_title');
        const message = document.getElementById('cp_message');
        const confirmBtn = document.getElementById('cp_confirm_btn');

        if (status === 'completed') {
            iconBox.className = 'w-12 h-12 rounded-2xl mx-auto flex items-center justify-center bg-emerald-50 text-[#10B981]';
            title.textContent = 'Selesaikan Progres Servis?';
            message.textContent = 'Apakah Anda yakin ingin menyelesaikan progres servis ini?';
            confirmBtn.className = 'py-2.5 px-4 rounded-xl bg-[#10B981] hover:bg-emerald-600 text-white text-xs font-bold shadow-sm cursor-pointer';
            confirmBtn.textContent = 'Ya, Selesaikan';
        } else {
            iconBox.className = 'w-12 h-12 rounded-2xl mx-auto flex items-center justify-center bg-rose-50 text-rose-600';
            title.textContent = 'Batalkan Progres Servis?';
            message.textContent = 'Apakah Anda yakin ingin membatalkan progres servis ini?';
            confirmBtn.className = 'py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm cursor-pointer';
            confirmBtn.textContent = 'Ya, Batalkan';
        }

        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
    }

    function closeConfirmProgressModal() {
        const confirmModal = document.getElementById('confirmProgressModal');
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
    }

    function submitBookingForm() {
        closeConfirmProgressModal();
        bookingForm.submit();
    }
</script>
@endpush
