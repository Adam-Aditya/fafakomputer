@extends('layouts.app', ['title' => 'Lihat Katalog Layanan & Sparepart — fafakomputer.'])

@section('content')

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

                <!-- Kategori -->
                <div>
                    <p class="text-xs font-bold text-[#0A1120] mb-2.5">Kategori</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center justify-between cursor-pointer p-1.5 rounded-lg hover:bg-slate-50">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <input type="radio" name="category" value="" @checked(!request('category')) class="text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Semua Item</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">{{ $totalService + $totalSparepart }}</span>
                        </label>
                        <label class="flex items-center justify-between cursor-pointer p-1.5 rounded-lg hover:bg-slate-50">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <input type="radio" name="category" value="service" @checked(request('category') === 'service') class="text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Layanan Treatment</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[10px] font-bold text-[#1D4ED8]">{{ $totalService }}</span>
                        </label>
                        <label class="flex items-center justify-between cursor-pointer p-1.5 rounded-lg hover:bg-slate-50">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <input type="radio" name="category" value="sparepart" @checked(request('category') === 'sparepart') class="text-[#1D4ED8] focus:ring-[#1D4ED8]">
                                <span>Sparepart Original</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">{{ $totalSparepart }}</span>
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
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                    <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                    <span class="text-xs text-slate-500 font-medium">Urutkan:</span>
                    <select name="sort" onchange="this.form.submit()"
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
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->category === 'service' ? 'bg-blue-50 text-[#1D4ED8]' : 'bg-emerald-50 text-[#10B981]' }}">
                                        {{ $item->badge_label ?: ($item->category === 'service' ? 'Layanan Lab' : 'Original OEM') }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full bg-[#0A1120] text-white text-[10px] font-bold">
                                        {{ $item->warranty_days }} Hari Garansi
                                    </span>
                                </div>

                                <!-- Visual Preview Box / Image -->
                                @if ($item->image_path)
                                    <div class="w-full h-36 rounded-2xl overflow-hidden border border-slate-100 mb-3.5 bg-slate-50">
                                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-full h-36 rounded-2xl {{ $item->category === 'service' ? 'bg-[#091E42]' : 'bg-[#0F172A]' }} border border-slate-800 flex flex-col items-center justify-center p-4 text-center mb-3.5">
                                        <span class="text-xs font-black tracking-wider text-white uppercase">
                                            {{ $item->highlight_metric ?: ($item->category === 'service' ? 'ESD-SAFE LAB' : 'ORIGINAL PART') }}
                                        </span>
                                        <span class="text-[10px] text-blue-200/80 mt-1">
                                            {{ $item->category === 'service' ? 'Standar Laboratorium Presisi' : 'Teruji & Bergaransi Resmi' }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Title & Desc -->
                                <h3 class="text-sm font-extrabold text-[#0A1120] leading-snug">{{ $item->name }}</h3>
                                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                    {{ $item->description }}
                                </p>

                                <!-- Rating & Stamp Info -->
                                <div class="mt-3 flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                                    <span class="text-amber-500">★ 5.0</span>
                                    <span class="text-slate-300">•</span>
                                    <span>+{{ $item->stamp_reward }} Stamp Loyalty</span>
                                </div>
                            </div>

                            <!-- Bottom Price & CTA -->
                            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-sm sm:text-base font-extrabold text-[#1D4ED8]">
                                        Rp {{ number_format($item->price_min, 0, ',', '.') }}
                                    </span>
                                </div>
                                <a href="{{ route('home') }}?service={{ $item->id }}#katalog"
                                   onclick="event.preventDefault(); window.location.href='{{ route('home') }}';"
                                   class="px-3.5 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-bold transition-all whitespace-nowrap">
                                    Pilih Layanan
                                </a>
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

@endsection
