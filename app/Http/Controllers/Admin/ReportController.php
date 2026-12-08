<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->buildFilteredQuery($request);

        $totalBooking = (clone $query)->count();
        $statusFilter = $request->input('status', 'all');
        $totalRevenue = $statusFilter === 'all'
            ? (clone $query)->where('status', 'completed')->sum('total_price')
            : (clone $query)->sum('total_price');
        $bookings = $query->latest()->paginate(20)->withQueryString();

        return view('admin.reports.index', compact(
            'bookings',
            'totalBooking',
            'totalRevenue'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        Carbon::setLocale('id');

        $query = $this->buildFilteredQuery($request);
        $bookings = $query->latest()->get();
        $totalBooking = $bookings->count();
        $statusFilter = $request->input('status', 'all');
        $totalRevenue = $statusFilter === 'all'
            ? $bookings->where('status', 'completed')->sum('total_price')
            : $bookings->sum('total_price');

        $filters = [
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
            'status' => $request->input('status', 'all'),
            'delivery_method' => $request->input('delivery_method', 'all'),
            'printed_at' => Carbon::now()->translatedFormat('d F Y, H:i'),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'bookings',
            'totalBooking',
            'totalRevenue',
            'filters'
        ))->setPaper('a4', 'landscape');

        $filename = 'laporan-fafakomputer-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    private function buildFilteredQuery(Request $request): Builder
    {
        $query = Booking::with(['user', 'bookingItems']);

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('delivery_method') && $request->input('delivery_method') !== 'all') {
            $query->where('delivery_method', $request->input('delivery_method'));
        }

        return $query;
    }
}
