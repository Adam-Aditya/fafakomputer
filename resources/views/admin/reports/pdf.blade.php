<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Servis — fafakomputer.</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0A1120;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #0A1120;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #0A1120;
        }
        .brand span {
            color: #1D4ED8;
        }
        .subtitle {
            font-size: 11px;
            color: #64748B;
            margin-top: 2px;
        }
        .meta {
            margin-bottom: 16px;
            font-size: 10px;
            color: #475569;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 16px;
            border-collapse: collapse;
        }
        .summary-table td {
            width: 50%;
            padding: 10px 14px;
            border: 1px solid #E2E8F0;
            background-color: #F8FAFC;
        }
        .summary-label {
            font-size: 10px;
            color: #64748B;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #0A1120;
            margin-top: 4px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #0A1120;
            color: #FFFFFF;
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
        }
        .data-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 10px;
        }
        .text-right {
            text-align: right;
        }
        .empty {
            text-align: center;
            padding: 24px;
            color: #64748B;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">fafakomputer<span>.</span> — Laporan Dinamis Servis &amp; Sparepart</div>
        <div class="subtitle">Dicetak pada: {{ $filters['printed_at'] }}</div>
    </div>

    <div class="meta">
        <strong>Filter Aktif:</strong>
        Periode: {{ $filters['from_date'] ?: 'Awal' }} s/d {{ $filters['to_date'] ?: 'Sekarang' }} |
        Status: {{ $filters['status'] === 'all' ? 'Semua' : $filters['status'] }} |
        Metode: {{ $filters['delivery_method'] === 'all' ? 'Semua' : ($filters['delivery_method'] === 'pickup_courier' ? 'Kurir fafakomputer' : 'Kirim Mandiri') }}
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Booking</div>
                <div class="summary-value">{{ number_format($totalBooking, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Booking</th>
                <th>Pelanggan</th>
                <th>Layanan / Part</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $index => $booking)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $booking->ticket_code }}</strong></td>
                    <td>{{ $booking->customer_name }} ({{ $booking->isGuest() ? 'Guest' : 'Member' }})</td>
                    <td>{{ $booking->bookingItems->pluck('item_name_snapshot')->implode(', ') ?: $booking->laptop_brand_series }}</td>
                    <td>{{ $booking->delivery_method === 'pickup_courier' ? 'Kurir fafakomputer' : 'Kirim Mandiri' }}</td>
                    <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td>{{ $booking->status }}</td>
                    <td>{{ $booking->created_at?->locale('id')->translatedFormat('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
