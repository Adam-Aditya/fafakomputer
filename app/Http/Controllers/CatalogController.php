<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = CatalogItem::where('is_active', true)
            ->where('category', 'sparepart');

        if ($request->filled('min_price')) {
            $query->where('price_min', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price_min', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'ilike', "%{$keyword}%")
                  ->orWhere('description', 'ilike', "%{$keyword}%");
            });
        }

        $sort = $request->input('sort', 'relevant');
        match ($sort) {
            'price_asc' => $query->orderBy('price_min', 'asc'),
            'price_desc' => $query->orderBy('price_min', 'desc'),
            default => $query->latest(),
        };

        $items = $query->paginate(9)->withQueryString();
        $totalService = CatalogItem::where('is_active', true)->where('category', 'service')->count();
        $totalSparepart = CatalogItem::where('is_active', true)->where('category', 'sparepart')->count();

        return view('pages.catalog', compact(
            'items',
            'totalService',
            'totalSparepart',
            'sort'
        ));
    }
}
