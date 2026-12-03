@php
    $isSparepartSection = ($sectionCategory ?? 'service') === 'sparepart';
    $pageTitle = $isSparepartSection ? 'Katalog' : 'Layanan Treatment';
    $pageSubtitle = $isSparepartSection
        ? 'Kelola barang & sparepart katalog yang ditampilkan di halaman /katalog.'
        : 'Kelola layanan treatment, deep clean, repasta, dan perbaikan lab.';
    $addButtonLabel = $isSparepartSection ? '+ Tambah Barang Katalog' : '+ Tambah Layanan';
@endphp

@extends('layouts.admin', ['title' => $pageTitle . ' — fafakomputer.'])

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">{{ $pageTitle }}</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ $pageSubtitle }}</p>
        </div>
        <button type="button" onclick="openCatalogModal()"
                class="inline-flex items-center justify-center gap-2 bg-[#0A1120] hover:bg-black text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold shadow-sm hover:shadow-md transition-all cursor-pointer self-start sm:self-auto">
            <span>{{ $addButtonLabel }}</span>
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                        <th class="py-3.5 px-5">No</th>
                        <th class="py-3.5 px-4">Foto</th>
                        <th class="py-3.5 px-4">Nama Item</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Badge Label</th>
                        <th class="py-3.5 px-4">Harga</th>
                        <th class="py-3.5 px-4">Garansi (Hari)</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse ($items as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-5 font-semibold text-slate-500">{{ $items->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4">
                                @if ($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-[#0A1120] text-white flex items-center justify-center text-[10px] font-bold">
                                        {{ $item->category === 'service' ? 'SRV' : 'PRT' }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-[#0A1120]">{{ $item->name }}</div>
                                @if ($item->category === 'sparepart' && !is_null($item->stock))
                                    <div class="text-[11px] text-[#64748B] mt-0.5">Stok: {{ $item->stock }} unit</div>
                                @endif
                                @if (!empty($item->subcategories))
                                    <div class="mt-1.5 flex flex-wrap gap-1">
                                        @foreach ($item->subcategories as $sub)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-[#1D4ED8] text-[10px] font-semibold">
                                                {{ $sub['name'] }}: {{ !empty($sub['is_custom_price']) || is_null($sub['price']) ? 'Tergantung harga' : 'Rp ' . number_format($sub['price'], 0, ',', '.') }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $item->category === 'service' ? 'bg-blue-50 text-[#1D4ED8]' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $item->category === 'service' ? 'Service' : 'Sparepart' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($item->badge_label)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $item->badge_label }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-[#0A1120]">
                                Rp {{ number_format($item->price_min, 0, ',', '.') }}
                                @if ($item->price_max && $item->price_max > $item->price_min)
                                    <span class="font-normal text-xs text-[#64748B]">– Rp {{ number_format($item->price_max, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-700 font-medium">
                                {{ $item->warranty_days }} Hari
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($item->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#10B981]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            onclick='openEditCatalogModal(@json($item))'
                                            class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.catalog.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-14 text-center text-sm text-[#64748B]">
                                Belum ada layanan atau sparepart
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $items->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Item -->
    <div id="catalogModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-2xl my-8 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-[#0A1120] text-white">
                <h3 id="catalogModalTitle" class="text-base font-bold">Tambah Item Katalog</h3>
                <button type="button" onclick="closeCatalogModal()" class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">&times;</button>
            </div>

            <form id="catalogForm" action="{{ route('admin.catalog.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="hidden" id="catalogMethod" name="_method" value="POST" disabled>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Item <span class="text-rose-500">*</span></label>
                        <input type="text" id="cat_name" name="name" required placeholder="Contoh: Deep Clean & Repasta PTM7950"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select id="cat_category" name="category" onchange="toggleStockField()" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none bg-white">
                            <option value="service">Service (Perawatan / Repasta)</option>
                            <option value="sparepart">Sparepart (Baterai / NVMe SSD / RAM DDR5)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Label</label>
                        <input type="text" id="cat_badge" name="badge_label" placeholder="Contoh: Spare Part Asli / Performa Ekstrem"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Highlight Metric</label>
                        <input type="text" id="cat_metric" name="highlight_metric" placeholder="Contoh: -18°C / ORIGINAL CELL 100%"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi / Spesifikasi Singkat <span class="text-rose-500">*</span></label>
                    <textarea id="cat_description" name="description" rows="3" required placeholder="Jelaskan detail layanan atau spesifikasi sparepart..."
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Mulai (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" id="cat_price_min" name="price_min" min="0" required placeholder="250000"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Maksimal (Opsional)</label>
                        <input type="number" id="cat_price_max" name="price_max" min="0" placeholder="350000"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Garansi (Hari) <span class="text-rose-500">*</span></label>
                        <input type="number" id="cat_warranty" name="warranty_days" min="0" value="7" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                    <div id="stockFieldWrapper" class="hidden">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Sparepart</label>
                        <input type="number" id="cat_stock" name="stock" min="0" value="10"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Gambar (Opsional)</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>
                </div>

                <!-- Subkategori & Harga per Varian -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h4 class="text-xs font-bold text-[#0A1120]">Subkategori &amp; Harga Varian (Opsional)</h4>
                            <p class="text-[11px] text-[#64748B]">Atur harga berbeda per subkategori (misal: Pasta dari kami Rp 75.000, Pasta dari pelanggan Rp 50.000, Custom tergantung harga).</p>
                        </div>
                        <button type="button" onclick="addSubcategoryRow()"
                                class="px-3 py-1.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-[11px] font-semibold shrink-0 cursor-pointer">
                            + Subkategori
                        </button>
                    </div>
                    <div id="subcategoriesContainer" class="space-y-2.5"></div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="cat_active" name="is_active" value="1" checked class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                    <label for="cat_active" class="text-xs font-semibold text-slate-700">Tampilkan di Katalog (Aktif)</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeCatalogModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-semibold shadow-sm cursor-pointer">
                        Simpan Item
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const catalogModal = document.getElementById('catalogModal');
    const catalogForm = document.getElementById('catalogForm');
    const catalogMethod = document.getElementById('catalogMethod');

    function toggleStockField() {
        const category = document.getElementById('cat_category').value;
        const wrapper = document.getElementById('stockFieldWrapper');
        wrapper.classList.toggle('hidden', category !== 'sparepart');
    }

    function addSubcategoryRow(data = { name: '', price: '', is_custom_price: false }) {
        const container = document.getElementById('subcategoriesContainer');
        const index = container.children.length;
        const isCustom = Boolean(data.is_custom_price);
        const priceVal = !isCustom && data.price !== null && data.price !== undefined && data.price !== '' ? parseInt(data.price) : '';

        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-white p-2.5 rounded-xl border border-slate-200';
        row.innerHTML = `
            <div class="sm:col-span-5">
                <input type="text" name="subcategories[${index}][name]" value="${(data.name || '').replace(/"/g, '&quot;')}"
                       placeholder="Nama subkategori (misal: Pasta dari kami)"
                       class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs outline-none focus:border-[#1D4ED8]">
            </div>
            <div class="sm:col-span-3">
                <input type="number" min="0" name="subcategories[${index}][price]" value="${priceVal}"
                       placeholder="Harga (Rp)" ${isCustom ? 'disabled' : ''}
                       class="sub-price-input w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs outline-none focus:border-[#1D4ED8] disabled:bg-slate-100 disabled:text-slate-400">
            </div>
            <div class="sm:col-span-3 flex items-center gap-1.5">
                <input type="checkbox" name="subcategories[${index}][is_custom_price]" value="1" ${isCustom ? 'checked' : ''}
                       onchange="const p = this.closest('.grid').querySelector('.sub-price-input'); p.disabled = this.checked; if (this.checked) p.value = '';"
                       class="rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]">
                <span class="text-[11px] text-slate-700 font-medium">Tergantung harga</span>
            </div>
            <div class="sm:col-span-1 text-right">
                <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-1 cursor-pointer">&times;</button>
            </div>
        `;
        container.appendChild(row);
    }

    function openCatalogModal() {
        document.getElementById('catalogModalTitle').textContent = '{{ $isSparepartSection ? "Tambah Barang Katalog" : "Tambah Layanan Treatment" }}';
        catalogForm.action = "{{ route('admin.catalog.store') }}";
        catalogMethod.disabled = true;
        catalogForm.reset();
        document.getElementById('subcategoriesContainer').innerHTML = '';
        document.getElementById('cat_category').value = '{{ $sectionCategory ?? "service" }}';
        document.getElementById('cat_active').checked = true;
        toggleStockField();
        catalogModal.classList.remove('hidden');
        catalogModal.classList.add('flex');
    }

    function openEditCatalogModal(item) {
        document.getElementById('catalogModalTitle').textContent = 'Edit Item Katalog';
        catalogForm.action = `/admin/catalog/${item.id}`;
        catalogMethod.value = 'PUT';
        catalogMethod.disabled = false;

        document.getElementById('cat_name').value = item.name || '';
        document.getElementById('cat_category').value = item.category || 'service';
        document.getElementById('cat_badge').value = item.badge_label || '';
        document.getElementById('cat_metric').value = item.highlight_metric || '';
        document.getElementById('cat_description').value = item.description || '';
        document.getElementById('cat_price_min').value = parseInt(item.price_min || 0);
        document.getElementById('cat_price_max').value = item.price_max ? parseInt(item.price_max) : '';
        document.getElementById('cat_warranty').value = item.warranty_days ?? 7;
        document.getElementById('cat_stock').value = item.stock ?? 0;
        document.getElementById('cat_active').checked = Boolean(item.is_active);

        const container = document.getElementById('subcategoriesContainer');
        container.innerHTML = '';
        if (Array.isArray(item.subcategories)) {
            item.subcategories.forEach(sub => addSubcategoryRow(sub));
        }

        toggleStockField();
        catalogModal.classList.remove('hidden');
        catalogModal.classList.add('flex');
    }

    function closeCatalogModal() {
        catalogModal.classList.add('hidden');
        catalogModal.classList.remove('flex');
    }
</script>
@endpush
