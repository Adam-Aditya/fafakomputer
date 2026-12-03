<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan Halaman Utama / Landing Page Modern Bento Grid fafakomputer.
     */
    public function index(): View
    {
        $catalogItems = CatalogItem::where('is_active', true)
            ->where('category', 'service')
            ->get();

        return view('pages.landing', compact('catalogItems'));
    }
}

