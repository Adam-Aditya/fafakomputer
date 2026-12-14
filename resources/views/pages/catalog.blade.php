@extends('layouts.app', ['title' => 'Lihat Katalog Layanan & Sparepart - fafakomputer.'])

@section('content')

    @if (session('catalog_order_info'))
        @php $orderInfo = session('catalog_order_info'); @endphp
        <!-- POP-UP SUKSES PEMBELIAN KATALOG -->
        <div id="catalogOrderSuccessModal" role="dialog" aria-modal="true" aria-labelledby="catalogOrderSuccessTitle"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/75 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl w-full max-w-md overflow-hidden my-8">
                <div class="bg-[#0A1120] px-6 py-6 text-center text-white">
                    <div class="w-12 h-12 rounded-2xl bg-[#10B981]/20 border border-[#10B981]/40 text-[#10B981] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 id="catalogOrderSuccessTitle" class="text-lg font-extrabold tracking-tight">Pesanan Katalog Terkirim!</h3>
                    <p class="text-xs text-slate-300 mt-1">Salin Kode Booking &amp; No. Telepon di bawah untuk melacak pesanan Anda di menu Tracking.</p>
                </div>
                <div class="p-6 space-y-4">
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 flex items-center justify-between gap-3">
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Kode Booking</span>
                            <span class="text-base font-extrabold text-[#0A1120]">{{ $orderInfo['ticket_code'] }}</span>
                        </div>
                        <button type="button" data-click="copyCatalogText" data-args="{{ json_encode([$orderInfo['ticket_code'], '$el']) }}"
                                class="px-3.5 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-bold cursor-pointer">
                            Salin
                        </button>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 flex items-center justify-between gap-3">
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">No. Telepon / WhatsApp</span>
                            <span class="text-base font-extrabold text-[#0A1120]">{{ $orderInfo['customer_wa'] }}</span>
                        </div>
                        <button type="button" data-click="copyCatalogText" data-args="{{ json_encode([$orderInfo['customer_wa'], '$el']) }}"
                                class="px-3.5 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-bold cursor-pointer">
                            Salin
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                        <button type="button" data-hide="#catalogOrderSuccessModal"
                                class="py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold cursor-pointer">
                            Tutup
                        </button>
                        <a href="{{ route('tracking.index', ['ticket_code' => $orderInfo['ticket_code'], 'customer_wa' => $orderInfo['customer_wa']]) }}"
                           class="py-2.5 px-4 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold text-center">
                            Cek Tracking ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 text-xs sm:text-sm text-rose-800 shadow-xs">
            <p class="font-bold mb-1">Mohon lengkapi data pembelian:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Top Back Button -->
    <div class="mb-6 flex items-center justify-start">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200/90 hover:border-slate-300 hover:bg-slate-50 text-[#0A1120] text-xs font-bold shadow-xs transition-all">
            <span>←</span>
            <span>Kembali</span>
        </a>
    </div>

    <!-- ========================================== -->
    <!-- SPLIT FILTER SIDEBAR & PRODUCT GRID        -->
    <!-- ========================================== -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start mb-12">

        <!-- Left Filter Sidebar -->
        <aside class="lg:col-span-3 bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-[#0A1120]">Filter Katalog</h3>
                <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">Reset</a>
            </div>

            <form action="{{ route('catalog.index') }}" method="GET" class="space-y-5">
                @if (request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <!-- Pencarian -->
                <div>
                    <label class="block text-xs font-bold text-[#0A1120] mb-2">Cari Layanan / Part</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Repasta, Baterai, SSD..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs text-slate-800 focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>

                <!-- Kategori Produk -->
                <div>
                    <p class="text-xs font-bold text-[#0A1120] mb-2.5">Kategori Produk</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center justify-between cursor-pointer p-1.5 rounded-lg hover:bg-slate-50">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <input type="radio" name="product_type" value="" @checked(!request('product_type')) class="text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Semua Produk</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">{{ $totalPhysical + $totalDigital }}</span>
                        </label>
                        <label class="flex items-center justify-between cursor-pointer p-1.5 rounded-lg hover:bg-slate-50">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <input type="radio" name="product_type" value="physical" @checked(request('product_type') === 'physical') class="text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Produk Fisik</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[10px] font-bold text-[#1D4ED8]">{{ $totalPhysical }}</span>
                        </label>
                        <label class="flex items-center justify-between cursor-pointer p-1.5 rounded-lg hover:bg-slate-50">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <input type="radio" name="product_type" value="digital" @checked(request('product_type') === 'digital') class="text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Produk Digital</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-[10px] font-bold text-indigo-700">{{ $totalDigital }}</span>
                        </label>
                    </div>
                </div>

                <!-- Rentang Harga -->
                <div>
                    <p class="text-xs font-bold text-[#0A1120] mb-2">Rentang Harga (Rp)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 py-2 text-xs outline-none focus:border-[#1D4ED8]">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 py-2 text-xs outline-none focus:border-[#1D4ED8]">
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#0A1120] hover:bg-black text-white font-semibold py-2.5 rounded-xl text-xs transition-all cursor-pointer">
                    Terapkan Filter
                </button>
            </form>

            <!-- Help Box -->
            <div class="rounded-2xl bg-blue-50/70 border border-blue-100 p-4">
                <p class="text-xs font-bold text-[#0A1120]">Butuh Serial Check?</p>
                <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                    Kirimkan foto stiker laptop atau part lama, kami carikan model presisi tanpa salah beli.
                </p>
                <a href="https://wa.me/62895365035256?text=Halo%20fafakomputer%2C%20saya%20ingin%20tanya%20kecocokan%20part%20laptop%20saya." target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1 text-xs font-bold text-[#1D4ED8] hover:underline mt-2.5">
                    <span>Tanya Tim Teknisi</span>
                    <span>↗</span>
                </a>
            </div>
        </aside>

        <!-- Right Product Catalog Grid -->
        <div class="lg:col-span-9">
            <!-- Top Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div class="flex items-center gap-2.5">
                    <h1 class="text-lg sm:text-xl font-extrabold text-[#0A1120]">Katalog Layanan &amp; Sparepart Teruji</h1>
                    <span class="px-2.5 py-1 rounded-full bg-white border border-slate-200 text-[11px] font-bold text-slate-600">
                        {{ $items->total() }} Item
                    </span>
                </div>

                <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="hidden" name="product_type" value="{{ request('product_type') }}">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                    <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                    <span class="text-xs text-slate-500 font-medium">Urutkan:</span>
                    <select name="sort" data-autosubmit
                            class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 outline-none focus:border-[#1D4ED8] cursor-pointer">
                        <option value="relevant" @selected($sort === 'relevant')>Paling Relevan</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                    </select>
                </form>
            </div>

            <!-- Grid Cards -->
            @if ($items->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($items as $item)
                        <div class="bg-white rounded-3xl border border-slate-200/90 p-4 sm:p-5 shadow-xs hover:shadow-md hover:border-slate-300 transition-all flex flex-col justify-between">
                            <div>
                                <!-- Top Badges -->
                                @php
                                    $isItemDigital = ($item->product_type ?? 'physical') === 'digital';
                                    $warrantyBadge = $item->warranty_days > 0
                                        ? $item->warranty_days . ' Hari Garansi'
                                        : ($isItemDigital ? 'Aktivasi Digital' : 'Non-Garansi');
                                @endphp
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $isItemDigital ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-[#10B981]' }}">
                                        {{ $item->badge_label ?: ($isItemDigital ? 'Produk Digital' : 'Produk Fisik') }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full bg-[#0A1120] text-white text-[10px] font-bold">
                                        {{ $warrantyBadge }}
                                    </span>
                                </div>

                                <!-- Visual Preview Box / Image -->
                                @if ($item->image_path)
                                    <div class="w-full h-36 rounded-2xl overflow-hidden border border-slate-100 mb-3.5 bg-slate-50">
                                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-full h-36 rounded-2xl {{ $isItemDigital ? 'bg-gradient-to-br from-[#1E1B4B] to-[#0F172A]' : ($item->category === 'service' ? 'bg-[#091E42]' : 'bg-[#0F172A]') }} border border-slate-800 flex flex-col items-center justify-center p-4 text-center mb-3.5">
                                        <span class="text-xs font-black tracking-wider text-white uppercase">
                                            {{ $item->highlight_metric ?: ($isItemDigital ? 'DIGITAL PRODUCT' : ($item->category === 'service' ? 'ESD-SAFE LAB' : 'ORIGINAL PART')) }}
                                        </span>
                                        <span class="text-[10px] text-blue-200/80 mt-1">
                                            {{ $isItemDigital ? 'Aktivasi & Pengiriman via WhatsApp' : ($item->category === 'service' ? 'Standar Laboratorium Presisi' : ($item->warranty_days > 0 ? 'Teruji & Bergaransi Resmi' : 'Produk Teruji fafakomputer')) }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Title & Desc -->
                                <h3 class="text-sm font-extrabold text-[#0A1120] leading-snug">{{ $item->name }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                    {{ $item->description }}
                                </p>

                            </div>

                            <!-- Bottom Price & CTA -->
                            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-sm sm:text-base font-extrabold text-[#1D4ED8]">
                                        Rp {{ number_format($item->price_min, 0, ',', '.') }}
                                    </span>
                                </div>
                                <button type="button"
                                        data-click="openCatalogOrderModal" data-args="{{ json_encode([$item]) }}"
                                        class="px-3.5 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold transition-all whitespace-nowrap cursor-pointer">
                                    Pilih Layanan
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($items->hasPages())
                    <div class="mt-7 bg-white rounded-2xl border border-slate-200/80 px-5 py-3">
                        {{ $items->links() }}
                    </div>
                @endif
            @else
                <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
                    <p class="text-sm font-bold text-[#0A1120]">Belum ada item katalog yang sesuai filter</p>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Coba ubah kata kunci atau reset filter pencarian Anda.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-flex px-5 py-2 rounded-full bg-[#0A1120] text-white text-xs font-semibold">Reset Filter</a>
                </div>
            @endif
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 3. BOTTOM VERIFICATION BANNER              -->
    <!-- ========================================== -->
    <section class="mb-8">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#0A1120] text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                    LAB
                </div>
                <div>
                    <span class="text-[11px] font-bold text-[#1D4ED8]">Verifikasi Part Number Gratis</span>
                    <h3 class="text-base sm:text-lg font-extrabold text-[#0A1120] mt-0.5">Ragu dengan tipe atau nomor part laptop Anda?</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-xl">
                        Kirimkan foto fisik stiker part lama atau nomor seri laptop. Teknisi workshop kami akan memverifikasi kompatibilitas tegangan, konektor pin, dan dimensi fisik sebelum dikerjakan.
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="https://wa.me/62895365035256?text=Halo%20fafakomputer%2C%20saya%20ingin%20verifikasi%20part%20number%20laptop%20saya." target="_blank" rel="noopener noreferrer"
                   class="px-5 py-2.5 rounded-xl bg-[#065F46] hover:bg-[#047857] text-white text-xs font-bold transition-all whitespace-nowrap">
                    Konsultasi Part via WhatsApp
                </a>
                <a href="{{ route('home') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-[#0A1120] text-xs font-bold transition-all whitespace-nowrap">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- POP-UP MODAL: DETAIL PEMBELIAN KATALOG                       -->
    <!-- ============================================================ -->
    <div id="catalogOrderModal" role="dialog" aria-modal="true" aria-labelledby="catalogOrderModalTitle"
         data-click-self="closeCatalogOrderModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-2xl my-8 overflow-hidden">
            <!-- Header -->
            <div class="bg-[#0A1120] px-6 sm:px-8 py-5 flex items-center justify-between text-white">
                <div>
                    <h3 id="catalogOrderModalTitle" class="text-base sm:text-lg font-extrabold tracking-tight">Detail Pembelian &amp; Pemesanan</h3>
                    <p id="co_item_subtitle" class="text-xs text-slate-300 mt-0.5"></p>
                </div>
                <button type="button" data-click="closeCatalogOrderModal" aria-label="Tutup" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none cursor-pointer">&times;</button>
            </div>

            <!-- Form -->
            <form action="{{ route('catalog.order') }}" method="POST" class="p-6 sm:p-8 space-y-5 max-h-[78vh] overflow-y-auto">
                @csrf
                <input type="hidden" id="co_catalog_item_id" name="catalog_item_id">

                <!-- Subkategori Varian (Jika tersedia) -->
                <div id="co_subcategory_wrapper" class="hidden rounded-2xl bg-blue-50/70 border border-blue-200/80 p-4">
                    <label for="co_subcategory_name" class="block text-xs font-bold text-[#0A1120] mb-1.5">Pilih Varian / Tipe</label>
                    <select id="co_subcategory_name" name="subcategory_name" data-change="recalculateCatalogOrder"
                            class="w-full rounded-xl border border-blue-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 outline-none">
                    </select>
                </div>

                <!-- Jumlah & Opsi Pemasangan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Jumlah Pembelian <span id="co_stock_info" class="text-[11px] font-normal text-slate-500"></span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" data-click="adjustCatalogQty" data-args="[-1]" class="w-10 h-10 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 font-bold text-slate-700 cursor-pointer">−</button>
                            <input type="number" id="co_quantity" name="quantity" value="1" min="1" max="100" required data-input="clampCatalogQty"
                                   class="w-full text-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-[#0A1120] outline-none focus:border-[#1D4ED8]">
                            <button type="button" data-click="adjustCatalogQty" data-args="[1]" class="w-10 h-10 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 font-bold text-slate-700 cursor-pointer">+</button>
                        </div>
                    </div>

                    <div id="co_installation_wrapper">
                        <label for="co_installation" class="block text-xs font-semibold text-slate-700 mb-1.5">Opsi Pemasangan</label>
                        <select id="co_installation" name="installation_option" data-change="recalculateCatalogOrder"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                            <option value="part_only">Beli Barang Saja (+ Rp 0)</option>
                            <option value="with_installation">Sekalian Pasang Teknisi (+ Rp 50.000)</option>
                        </select>
                    </div>
                </div>

                <!-- Voucher Diskon -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                        <div>
                            <label for="co_voucher_code" class="block text-xs font-semibold text-slate-700 mb-1">Kode Voucher Diskon (Opsional)</label>
                            <input type="text" id="co_voucher_code" name="voucher_code" data-input="recalculateCatalogOrder"
                                   placeholder="Contoh: FAFA10 / DISKON25"
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs sm:text-sm uppercase text-slate-900 focus:border-[#1D4ED8] outline-none">
                        </div>
                        <div class="text-[11px] text-slate-500">
                            <span id="co_voucher_feedback" class="font-semibold text-slate-600">Masukkan kode promo jika tersedia.</span>
                        </div>
                    </div>

                    @auth
                        @if (auth()->user()->free_service_voucher > 0)
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#10B981] cursor-pointer pt-1">
                                <input type="checkbox" id="co_use_free_voucher" name="use_free_voucher" value="1" data-change="recalculateCatalogOrder"
                                       class="rounded border-slate-300 text-[#10B981] focus:ring-[#10B981]">
                                <span>Gunakan Voucher Loyalty Gratis Pemasangan (Tersedia: {{ auth()->user()->free_service_voucher }})</span>
                            </label>
                        @endif
                    @endauth
                </div>

                <!-- Data Pembeli -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                               placeholder="Budi Santoso"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp <span class="text-rose-500">*</span></label>
                        <input type="text" name="customer_wa" required value="{{ old('customer_wa', auth()->user()->phone_wa ?? '') }}"
                               placeholder="081234567890"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    </div>
                    <div id="co_laptop_wrapper">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Merk &amp; Seri Laptop <span class="text-rose-500">*</span></label>
                        <input type="text" id="co_laptop_brand_series" name="laptop_brand_series" required value="{{ old('laptop_brand_series') }}"
                               placeholder="ASUS ROG G14"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    </div>
                </div>

                <!-- Metode Penyerahan & Jadwal (Hanya untuk Produk Fisik) -->
                <div id="co_delivery_schedule_wrapper" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Pengambilan <span class="text-rose-500">*</span></label>
                        <select id="co_delivery_method" name="delivery_method" data-change="toggleCatalogDelivery" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                            @if ($pickupServiceEnabled ?? true)
                                <option value="pickup_courier">Kurir fafakomputer</option>
                            @endif
                            <option value="drop_off_delivery" @selected(! ($pickupServiceEnabled ?? true))>Kirim Mandiri / Ambil di Lokasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal <span class="text-rose-500">*</span></label>
                        <input type="date" id="co_scheduled_date" name="scheduled_date" required min="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Slot Waktu <span class="text-rose-500">*</span></label>
                        <select id="co_scheduled_time_slot" name="scheduled_time_slot" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                            <option value="09:00 - 12:00">09:00 - 12:00</option>
                            <option value="13:00 - 16:00">13:00 - 16:00</option>
                            <option value="16:00 - 19:00">16:00 - 19:00</option>
                        </select>
                    </div>
                </div>

                <!-- Alamat Kurir -->
                <div id="co_pickup_wrapper">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <label for="co_pickup_address" class="block text-xs font-semibold text-slate-700">Alamat Pengiriman / Kurir fafakomputer <span class="text-rose-500">*</span></label>
                        <a href="https://wa.me/62895365035256?text=Halo%20kurir%20fafakomputer%2C%20saya%20ingin%20koordinasi%20pengiriman%20pesanan%20katalog." target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold border border-emerald-200">
                            <span>Hubungi Kurir</span> <span>↗</span>
                        </a>
                    </div>
                    <input type="text" id="co_pickup_address" name="pickup_address" placeholder="Masukkan alamat lengkap tujuan..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>

                <!-- Lokasi fafa komputer -->
                <div id="co_dropoff_wrapper" class="hidden rounded-2xl bg-slate-50 border border-slate-200/80 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-[#0A1120]">Lokasi fafa komputer</p>
                        <p class="text-[11px] text-slate-600 mt-0.5">Silakan ambil atau pasang barang sesuai jadwal di lokasi kami.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="https://maps.app.goo.gl/n2UxrmZsGAYsXcbs7" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-semibold">
                            <span>Buka Google Maps</span> <span>↗</span>
                        </a>
                        <a href="https://wa.me/62895365035256?text=Halo%20admin%20fafakomputer%2C%20saya%20ingin%20koordinasi%20pesanan%20katalog." target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold">
                            <span>Hubungi Admin</span> <span>↗</span>
                        </a>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div>
                    <label for="co_payment_method" class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Pembayaran <span class="text-rose-500">*</span></label>
                    <select id="co_payment_method" name="payment_method" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
                        <option value="transfer_qris">Transfer Bank / QRIS (via WhatsApp)</option>
                        <option value="cod_courier">Bayar di Tempat / COD Kurir</option>
                        <option value="pay_at_workshop">Bayar di Workshop</option>
                    </select>
                </div>

                <!-- Catatan Opsional -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Pembelian (Opsional)</label>
                    <textarea name="customer_notes" rows="2" placeholder="Catatan tambahan (misal: minta cek kecocokan part, email akun tujuan untuk produk digital, dll)..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none"></textarea>
                </div>

                <!-- Ringkasan Harga -->
                <div class="rounded-2xl bg-[#0A1120] text-white p-4 sm:p-5 flex items-center justify-between gap-4">
                    <div class="text-xs space-y-0.5">
                        <p class="text-slate-400">Subtotal: <span id="co_summary_subtotal" class="text-white font-semibold">Rp 0</span></p>
                        <p class="text-slate-400">Diskon Voucher: <span id="co_summary_discount" class="text-[#10B981] font-semibold">- Rp 0</span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total Pembayaran</p>
                        <p id="co_summary_total" class="text-xl font-extrabold text-white">Rp 0</p>
                    </div>
                </div>

                <!-- Info Alur Pembayaran WhatsApp -->
                <div class="rounded-2xl bg-emerald-50/80 border border-emerald-200/80 px-4 py-3 text-[11px] text-emerald-950 leading-relaxed">
                    <strong>Alur Transaksi via WhatsApp:</strong> Setelah klik tombol di bawah, pesanan Anda tercatat dengan kode <code class="font-bold text-[#047857]">ORD-...</code> dan Anda langsung diarahkan ke WhatsApp Admin beserta rincian pesanan untuk menerima QRIS / nomor rekening pembayaran.
                </div>

                @include('partials.privacy-consent', ['purpose' => 'proses pesanan, pengiriman, dan konfirmasi pembayaran'])

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" data-click="closeCatalogOrderModal" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="co_submit_btn" class="px-6 py-2.5 rounded-xl bg-[#059669] hover:bg-[#047857] disabled:bg-slate-400 disabled:cursor-not-allowed text-white text-xs sm:text-sm font-bold shadow-sm cursor-pointer">
                        Pesan &amp; Lanjut ke WhatsApp ↗
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script nonce="{{ Vite::cspNonce() }}">
        let currentCatalogItem = null;

        function formatIdr(val) {
            return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        }

        function openCatalogOrderModal(item) {
            currentCatalogItem = item;
            document.getElementById('co_catalog_item_id').value = item.id;
            document.getElementById('co_item_subtitle').textContent = `${item.name} • Garansi ${item.warranty_days} Hari`;

            const qtyInput = document.getElementById('co_quantity');
            const submitBtn = document.getElementById('co_submit_btn');
            const outOfStock = item.stock !== null && Number(item.stock) <= 0;
            qtyInput.value = outOfStock ? 0 : 1;
            qtyInput.min = outOfStock ? 0 : 1;
            qtyInput.max = item.stock !== null ? Number(item.stock) : 100;
            qtyInput.disabled = outOfStock;
            if (submitBtn) {
                submitBtn.disabled = outOfStock;
                submitBtn.textContent = outOfStock ? 'Stok Habis' : 'Pesan & Lanjut ke WhatsApp ↗';
            }
            document.getElementById('co_stock_info').textContent = item.stock !== null
                ? (outOfStock ? '(Stok Habis)' : `(Stok: ${item.stock})`)
                : '';

            const subWrapper = document.getElementById('co_subcategory_wrapper');
            const subSelect = document.getElementById('co_subcategory_name');
            subSelect.innerHTML = '';

            if (Array.isArray(item.subcategories) && item.subcategories.length > 0) {
                item.subcategories.forEach(sub => {
                    const isCustom = Boolean(sub.is_custom_price) || sub.price === null || sub.price === '';
                    const opt = document.createElement('option');
                    opt.value = sub.name;
                    opt.textContent = `${sub.name} - ${isCustom ? 'Tergantung harga' : formatIdr(sub.price)}`;
                    opt.setAttribute('data-price', isCustom ? item.price_min : sub.price);
                    subSelect.appendChild(opt);
                });
                subWrapper.classList.remove('hidden');
                subSelect.disabled = false;
            } else {
                subWrapper.classList.add('hidden');
                subSelect.disabled = true;
            }

            const isDigital = (item.product_type || 'physical') === 'digital';
            const typeLabel = isDigital ? 'Produk Digital' : 'Produk Fisik';
            const warrantyLabel = Number(item.warranty_days || 0) > 0
                ? `Garansi ${item.warranty_days} Hari`
                : (isDigital ? 'Aktivasi Digital' : 'Non-Garansi');
            document.getElementById('co_item_subtitle').textContent = `${item.name} • ${typeLabel} • ${warrantyLabel}`;

            document.getElementById('co_installation_wrapper').classList.toggle('hidden', isDigital);
            document.getElementById('co_installation').disabled = isDigital;

            document.getElementById('co_laptop_wrapper').classList.toggle('hidden', isDigital);
            const laptopInput = document.getElementById('co_laptop_brand_series');
            laptopInput.required = !isDigital;
            laptopInput.disabled = isDigital;

            document.getElementById('co_delivery_schedule_wrapper').classList.toggle('hidden', isDigital);
            document.getElementById('co_delivery_method').disabled = isDigital;
            document.getElementById('co_scheduled_date').disabled = isDigital;
            document.getElementById('co_scheduled_time_slot').disabled = isDigital;

            const freeVoucherCb = document.getElementById('co_use_free_voucher');
            if (freeVoucherCb && freeVoucherCb.closest('label')) {
                freeVoucherCb.closest('label').classList.toggle('hidden', isDigital);
                if (isDigital) freeVoucherCb.checked = false;
            }

            toggleCatalogDelivery();
            recalculateCatalogOrder();

            const modal = document.getElementById('catalogOrderModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeCatalogOrderModal() {
            const modal = document.getElementById('catalogOrderModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function clampCatalogQty() {
            const input = document.getElementById('co_quantity');
            if (input.disabled) return;
            const max = parseInt(input.max || '100', 10);
            const raw = parseInt(input.value || '1', 10);
            if (!isNaN(raw)) {
                if (raw > max) input.value = max;
                if (raw < 1) input.value = 1;
            }
            recalculateCatalogOrder();
        }

        function adjustCatalogQty(delta) {
            const input = document.getElementById('co_quantity');
            if (input.disabled) return;
            const max = parseInt(input.max || '100', 10);
            const next = Math.max(1, Math.min(max, (parseInt(input.value || '1', 10) + delta)));
            input.value = next;
            recalculateCatalogOrder();
        }

        function updatePaymentOptions() {
            const select = document.getElementById('co_payment_method');
            if (!select) return;
            const isDigital = currentCatalogItem && (currentCatalogItem.product_type || 'physical') === 'digital';
            const method = document.getElementById('co_delivery_method')?.value;
            const isCourier = method === 'pickup_courier';

            Array.from(select.options).forEach(opt => {
                if (opt.value === 'transfer_qris') {
                    opt.hidden = false;
                    opt.disabled = false;
                } else if (opt.value === 'cod_courier') {
                    const show = !isDigital && isCourier;
                    opt.hidden = !show;
                    opt.disabled = !show;
                } else if (opt.value === 'pay_at_workshop') {
                    const show = !isDigital && !isCourier;
                    opt.hidden = !show;
                    opt.disabled = !show;
                }
            });

            if (select.options[select.selectedIndex]?.disabled) {
                select.value = 'transfer_qris';
            }
        }

        function toggleCatalogDelivery() {
            const isDigital = currentCatalogItem && (currentCatalogItem.product_type || 'physical') === 'digital';
            const pickup = document.getElementById('co_pickup_wrapper');
            const dropoff = document.getElementById('co_dropoff_wrapper');
            const addressInput = document.getElementById('co_pickup_address');

            if (isDigital) {
                pickup.classList.add('hidden');
                dropoff.classList.add('hidden');
                addressInput.required = false;
                updatePaymentOptions();
                return;
            }

            const method = document.getElementById('co_delivery_method').value;
            const isCourier = method === 'pickup_courier';
            pickup.classList.toggle('hidden', !isCourier);
            dropoff.classList.toggle('hidden', isCourier);
            addressInput.required = isCourier;
            updatePaymentOptions();
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeCatalogOrderModal();
                const successModal = document.getElementById('catalogOrderSuccessModal');
                if (successModal) successModal.classList.add('hidden');
            }
        });

        let voucherTimer = null;

        function recalculateCatalogOrder() {
            if (!currentCatalogItem) return;

            const isDigital = (currentCatalogItem.product_type || 'physical') === 'digital';
            let unitPrice = parseFloat(currentCatalogItem.price_min || 0);
            const subSelect = document.getElementById('co_subcategory_name');
            if (!subSelect.disabled && subSelect.options.length > 0) {
                const opt = subSelect.options[subSelect.selectedIndex];
                const subPrice = parseFloat(opt.getAttribute('data-price') || unitPrice);
                if (!isNaN(subPrice)) unitPrice = subPrice;
            }

            const qty = Math.max(1, parseInt(document.getElementById('co_quantity').value || '1', 10));
            const installOpt = document.getElementById('co_installation').value;
            const freeVoucherCb = document.getElementById('co_use_free_voucher');
            const useFreeInstall = freeVoucherCb ? freeVoucherCb.checked : false;
            const installFee = (!isDigital && installOpt === 'with_installation' && !useFreeInstall) ? 50000 : 0;

            const subtotal = (unitPrice * qty) + installFee;
            document.getElementById('co_summary_subtotal').textContent = formatIdr(subtotal);

            const voucherInput = (document.getElementById('co_voucher_code').value || '').trim().toUpperCase();
            const feedback = document.getElementById('co_voucher_feedback');

            if (voucherInput === '') {
                feedback.textContent = 'Masukkan kode promo jika tersedia.';
                feedback.className = 'font-semibold text-slate-500';
                document.getElementById('co_summary_discount').textContent = '- Rp 0';
                document.getElementById('co_summary_total').textContent = formatIdr(subtotal);
                return;
            }

            feedback.textContent = 'Mengecek kode voucher...';
            feedback.className = 'font-semibold text-slate-500';
            document.getElementById('co_summary_discount').textContent = '- Rp 0';
            document.getElementById('co_summary_total').textContent = formatIdr(subtotal);

            clearTimeout(voucherTimer);
            voucherTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`{{ route('catalog.check-voucher') }}?code=${encodeURIComponent(voucherInput)}&subtotal=${subtotal}`);
                    const data = await res.json();
                    const latestInput = (document.getElementById('co_voucher_code').value || '').trim().toUpperCase();
                    if (latestInput !== voucherInput) return;

                    const discount = data.valid ? Number(data.discount_amount || 0) : 0;
                    feedback.textContent = data.message || '';
                    feedback.className = data.valid ? 'font-semibold text-[#10B981]' : 'font-semibold text-rose-500';
                    document.getElementById('co_summary_discount').textContent = '- ' + formatIdr(discount);
                    document.getElementById('co_summary_total').textContent = formatIdr(Math.max(0, subtotal - discount));
                } catch (e) {
                    // Abaikan jika network error; server tetap memvalidasi saat submit
                }
            }, 250);
        }

        async function copyCatalogText(text, btn) {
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
            const orig = btn.textContent;
            btn.textContent = 'Tersalin ✓';
            setTimeout(() => { btn.textContent = orig; }, 1600);
        }
    </script>

@endsection
