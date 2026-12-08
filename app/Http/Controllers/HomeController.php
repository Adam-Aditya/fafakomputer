<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\SiteSetting;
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

        $pickupServiceEnabled = SiteSetting::getBool('pickup_service_enabled', true);

        return view('pages.landing', compact('catalogItems', 'pickupServiceEnabled'));
    }
}

