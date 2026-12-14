@php
    $currentStepIndex = array_search($booking->status, $stepKeys, true);
    $isCancelled = $booking->status === 'cancelled';
    $isCompleted = $booking->status === 'completed';
    $images = $booking->images_before_after ?? [];
    $itemNames = $booking->bookingItems->pluck('item_name_snapshot')->implode(', ');
    // [Indeks KAMI 5.29] Halaman tracking bersifat publik: data pribadi disamarkan.
    $mask = \App\Support\Privacy\Mask::class;
@endphp

<div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
    <!-- Top Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-slate-100">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3 py-1 rounded-full bg-[#0A1120] text-white text-xs font-bold tracking-wide">
                    {{ $booking->ticket_code }}
                </span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $booking->delivery_method === 'pickup_courier' ? 'bg-blue-50 text-[#1D4ED8]' : 'bg-slate-100 text-slate-700' }}">
                    {{ $booking->delivery_method === 'pickup_courier' ? 'Kurir fafakomputer' : 'Kirim Mandiri' }}
                </span>
                @if ($isCancelled)
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-600">Dibatalkan</span>
                @elseif ($booking->status === 'waiting_payment')
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">Menunggu Pembayaran</span>
                @elseif ($booking->status === 'completed')
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#10B981]">Selesai</span>
                @endif
            </div>
            <h3 class="text-base sm:text-lg font-extrabold text-[#0A1120] mt-2.5">{{ $booking->laptop_brand_series }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $itemNames ?: 'Diagnostik & Penanganan Teknisi' }} • Jadwal: {{ $booking->scheduled_date?->locale('id')->translatedFormat('d M Y') }} ({{ $booking->scheduled_time_slot }})
            </p>
            <p class="text-[11px] text-slate-400 mt-1" data-testid="masked-customer">
                Pemesan: {{ $mask::name($booking->customer_name) }} • WA: {{ $mask::phone($booking->customer_wa) }}
                @if ($booking->pickup_address)
                    • Alamat: {{ $mask::address($booking->pickup_address) }}
                @endif
            </p>
        </div>

        <div class="sm:text-right">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Estimasi / Total</p>
            <p class="text-lg font-extrabold text-[#0A1120]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Progress Stepper (Hanya tampil saat progres masih berjalan) -->
    @if (!$isCancelled && !$isCompleted)
        <div class="py-6 border-b border-slate-100">
            <div class="grid grid-cols-2 sm:grid-cols-7 gap-2.5">
                @foreach ($steps as $key => $label)
                    @php
                        $idx = array_search($key, $stepKeys, true);
                        $isDone = $currentStepIndex !== false && $idx <= $currentStepIndex;
                        $isCurrent = $booking->status === $key;
                    @endphp
                    <div class="flex flex-col items-start sm:items-center text-left sm:text-center p-2.5 rounded-2xl {{ $isCurrent ? 'bg-blue-50/80 border border-blue-200' : ($isDone ? 'bg-emerald-50/50 border border-emerald-100' : 'bg-slate-50 border border-slate-100') }}">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold mb-1.5 {{ $isCurrent ? 'bg-[#1D4ED8] text-white' : ($isDone ? 'bg-[#10B981] text-white' : 'bg-slate-200 text-slate-500') }}">
                            {{ $idx + 1 }}
                        </div>
                        <span class="text-[11px] font-bold {{ $isCurrent ? 'text-[#1D4ED8]' : ($isDone ? 'text-[#10B981]' : 'text-slate-400') }}">
                            {{ $label }}
                        </span>
                    </div>
                @endforeach
            </div>

            @if ($booking->status === 'waiting_payment')
                @php
                    $paymentMethodNote = $booking->initial_condition_notes['payment_method'] ?? 'Transfer Bank / QRIS (via WhatsApp)';
                    $waPayLines = [
                        '*KONFIRMASI PEMBAYARAN - fafakomputer*',
                        '• Kode Tiket: ' . $booking->ticket_code,
                        // [5.29] Nama tidak dicantumkan: halaman publik, kode tiket sudah cukup untuk identifikasi.
                        '• Unit / Item: ' . ($itemNames ?: $booking->laptop_brand_series),
                        '• Total Tagihan: Rp ' . number_format($booking->total_price, 0, ',', '.'),
                        '• Metode Bayar: ' . $paymentMethodNote,
                        '',
                        'Halo admin fafakomputer, saya ingin menyelesaikan pembayaran untuk tiket di atas. Mohon info QRIS / nomor rekeningnya. Terima kasih!',
                    ];
                    $waPayUrl = 'https://wa.me/62895365035256?text=' . rawurlencode(implode("\n", $waPayLines));
                @endphp
                <div class="mt-4 rounded-2xl bg-orange-50/90 border border-orange-200 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold text-orange-950">Menunggu Pembayaran — Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-orange-800 mt-0.5">
                            Unit/pesanan Anda telah selesai tahap Testing &amp; QC. Silakan lakukan pembayaran atau konfirmasi melalui WhatsApp Admin agar status dapat diselesaikan.
                        </p>
                    </div>
                    <a href="{{ $waPayUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold shadow-xs transition-all shrink-0 whitespace-nowrap">
                        <span>Bayar via WhatsApp</span>
                        <span>↗</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Details Grid: Keluhan, Suhu Teknisi, & Foto Before-After -->
    <div class="pt-5 grid grid-cols-1 lg:grid-cols-3 gap-5 text-xs">
        <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-4">
            <p class="font-bold text-[#0A1120] mb-1">Keluhan &amp; Kondisi Awal</p>
            <p class="text-slate-600 leading-relaxed">{{ $mask::freeText($booking->issue_complaint) }}</p>
        </div>

        <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-4">
            <p class="font-bold text-[#0A1120] mb-1">Hasil Pengecekan Suhu Lab</p>
            @if (!is_null($booking->temp_before_celsius) || !is_null($booking->temp_after_celsius))
                <p class="text-sm font-extrabold text-[#0A1120] mt-1">
                    {{ $booking->temp_before_celsius ?? '-' }}°C → <span class="text-[#10B981]">{{ $booking->temp_after_celsius ?? '-' }}°C</span>
                </p>
                @if ($booking->final_temp_drop)
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $booking->final_temp_drop }}</p>
                @endif
            @else
                <p class="text-slate-500">Menunggu pengukuran suhu oleh teknisi.</p>
            @endif
        </div>

        <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-4">
            <p class="font-bold text-[#0A1120] mb-2">Dokumentasi Before-After</p>
            @if (!empty($images['before']) || !empty($images['after']))
                <div class="flex items-center gap-3">
                    @if (!empty($images['before']))
                        <div>
                            <img src="{{ asset('storage/' . $images['before']) }}" alt="Before" class="w-16 h-14 rounded-xl object-cover border border-slate-200">
                            <span class="block text-[10px] text-slate-500 mt-1 text-center">Before</span>
                        </div>
                    @endif
                    @if (!empty($images['after']))
                        <div>
                            <img src="{{ asset('storage/' . $images['after']) }}" alt="After" class="w-16 h-14 rounded-xl object-cover border border-slate-200">
                            <span class="block text-[10px] text-[#10B981] font-semibold mt-1 text-center">After</span>
                        </div>
                    @endif
                </div>
            @else
                <p class="text-slate-500">Foto dokumentasi belum diunggah teknisi.</p>
            @endif
        </div>
    </div>
</div>
