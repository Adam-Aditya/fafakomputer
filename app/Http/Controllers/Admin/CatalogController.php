<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $sectionCategory = 'service';
        $items = CatalogItem::where('category', 'service')->latest()->paginate(15);

        return view('admin.catalog.index', compact('items', 'sectionCategory'));
    }

    public function katalog(): View
    {
        $sectionCategory = 'sparepart';
        $items = CatalogItem::where('category', 'sparepart')->latest()->paginate(15);
        // [Indeks KAMI 6.15] Data voucher hanya dimuat untuk role yang berhak mengelolanya.
        $vouchers = auth()->user()->can('manage-vouchers') ? Voucher::latest()->get() : collect();

        return view('admin.catalog.index', compact('items', 'sectionCategory', 'vouchers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:service,sparepart'],
            'product_type' => ['nullable', 'in:physical,digital'],
            'name' => ['required', 'string', 'max:255'],
            'badge_label' => ['nullable', 'string', 'max:100'],
            'highlight_metric' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price_min' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'gte:price_min'],
            'subcategories' => ['nullable', 'array'],
            'subcategories.*.name' => ['nullable', 'string', 'max:150'],
            'subcategories.*.price' => ['nullable', 'numeric', 'min:0'],
            'subcategories.*.is_custom_price' => ['nullable', 'boolean'],
            'warranty_days' => ['required', 'integer', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'stamp_reward' => ['nullable', 'integer', 'min:0', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $slugBase = Str::slug($validated['name']);
        $slug = $slugBase;
        $counter = 1;
        while (CatalogItem::where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.$counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('catalog', 'public');
        }

        $subcategories = $this->normalizeSubcategories($request->input('subcategories', []));
        [$priceMin, $priceMax] = $this->resolvePriceRange(
            $validated['price_min'] ?? null,
            $validated['price_max'] ?? null,
            $subcategories
        );

        CatalogItem::create([
            'category' => $validated['category'],
            'product_type' => $validated['category'] === 'sparepart' ? ($validated['product_type'] ?? 'physical') : 'physical',
            'name' => $validated['name'],
            'slug' => $slug,
            'image_path' => $imagePath,
            'badge_label' => $validated['badge_label'] ?? null,
            'highlight_metric' => $validated['highlight_metric'] ?? null,
            'description' => $validated['description'],
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'subcategories' => $subcategories,
            'warranty_days' => $validated['warranty_days'],
            'stock' => $validated['category'] === 'sparepart' ? ($validated['stock'] ?? 0) : null,
            'stamp_reward' => $validated['stamp_reward'] ?? 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $redirectRoute = $validated['category'] === 'sparepart' ? 'admin.katalog.index' : 'admin.catalog.index';

        return redirect()->route($redirectRoute)
            ->with('success', $validated['category'] === 'sparepart' ? 'Barang katalog berhasil ditambahkan.' : 'Layanan treatment berhasil ditambahkan.');
    }

    public function update(Request $request, CatalogItem $catalogItem): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:service,sparepart'],
            'product_type' => ['nullable', 'in:physical,digital'],
            'name' => ['required', 'string', 'max:255'],
            'badge_label' => ['nullable', 'string', 'max:100'],
            'highlight_metric' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price_min' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'gte:price_min'],
            'subcategories' => ['nullable', 'array'],
            'subcategories.*.name' => ['nullable', 'string', 'max:150'],
            'subcategories.*.price' => ['nullable', 'numeric', 'min:0'],
            'subcategories.*.is_custom_price' => ['nullable', 'boolean'],
            'warranty_days' => ['required', 'integer', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'stamp_reward' => ['nullable', 'integer', 'min:0', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($catalogItem->image_path) {
                Storage::disk('public')->delete($catalogItem->image_path);
            }
            $catalogItem->image_path = $request->file('image')->store('catalog', 'public');
        }

        $subcategories = $this->normalizeSubcategories($request->input('subcategories', []));
        [$priceMin, $priceMax] = $this->resolvePriceRange(
            $validated['price_min'] ?? null,
            $validated['price_max'] ?? null,
            $subcategories
        );

        $catalogItem->update([
            'category' => $validated['category'],
            'product_type' => $validated['category'] === 'sparepart' ? ($validated['product_type'] ?? 'physical') : 'physical',
            'name' => $validated['name'],
            'image_path' => $catalogItem->image_path,
            'badge_label' => $validated['badge_label'] ?? null,
            'highlight_metric' => $validated['highlight_metric'] ?? null,
            'description' => $validated['description'],
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'subcategories' => $subcategories,
            'warranty_days' => $validated['warranty_days'],
            'stock' => $validated['category'] === 'sparepart' ? ($validated['stock'] ?? 0) : null,
            'stamp_reward' => $validated['stamp_reward'] ?? 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        $redirectRoute = $validated['category'] === 'sparepart' ? 'admin.katalog.index' : 'admin.catalog.index';

        return redirect()->route($redirectRoute)
            ->with('success', $validated['category'] === 'sparepart' ? 'Barang katalog berhasil diperbarui.' : 'Layanan treatment berhasil diperbarui.');
    }

    public function destroy(CatalogItem $catalogItem): RedirectResponse
    {
        $category = $catalogItem->category;

        if ($catalogItem->image_path) {
            Storage::disk('public')->delete($catalogItem->image_path);
        }

        $catalogItem->delete();

        $redirectRoute = $category === 'sparepart' ? 'admin.katalog.index' : 'admin.catalog.index';

        return redirect()->route($redirectRoute)
            ->with('success', $category === 'sparepart' ? 'Barang katalog berhasil dihapus.' : 'Layanan treatment berhasil dihapus.');
    }

    /**
     * Bersihkan dan normalkan daftar subkategori beserta harganya.
     */
    private function normalizeSubcategories(array $rawSubcategories): ?array
    {
        $normalized = [];
        foreach ($rawSubcategories as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $isCustom = !empty($row['is_custom_price']);
            $price = (!$isCustom && isset($row['price']) && $row['price'] !== '')
                ? (float) $row['price']
                : null;

            $normalized[] = [
                'name' => $name,
                'price' => $price,
                'is_custom_price' => $isCustom,
            ];
        }

        return count($normalized) > 0 ? $normalized : null;
    }

    /**
     * Hitung price_min dan price_max otomatis dari subkategori jika tersedia.
     */
    private function resolvePriceRange(mixed $rawMin, mixed $rawMax, ?array $subcategories): array
    {
        if (!empty($subcategories)) {
            $prices = collect($subcategories)
                ->filter(fn ($sub) => empty($sub['is_custom_price']) && !is_null($sub['price']))
                ->pluck('price')
                ->map(fn ($p) => (float) $p);

            if ($prices->isNotEmpty()) {
                $min = $prices->min();
                $max = $prices->max();
                return [$min, $max > $min ? $max : null];
            }

            return [0, null];
        }

        return [(float) ($rawMin ?? 0), !is_null($rawMax) && $rawMax !== '' ? (float) $rawMax : null];
    }
}
