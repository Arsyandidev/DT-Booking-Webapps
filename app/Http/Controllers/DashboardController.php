<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pendapatan: sum of amount for approved bookings
        $totalPendapatan = \App\Models\DTLandingBooking::where('status', 1)
            ->whereNotNull('amount')
            ->sum('amount');

        // Pendapatan bulanan: group by month, sum amount
        $monthlyPendapatan = \App\Models\DTLandingBooking::where('status', 1)
            ->whereNotNull('amount')
            ->selectRaw('DATE_FORMAT(booking_date, "%Y-%m") as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Chart: Pendapatan bulanan (line)
        $chartPendapatanBulanan = [
            'labels' => $monthlyPendapatan->pluck('month')->map(function($m) {
                return \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y');
            }),
            'data' => $monthlyPendapatan->pluck('total'),
        ];

        // Chart: Top layanan (pie)
        $topLayananRaw = \App\Models\DTLandingBooking::selectRaw('package_id, COUNT(*) as total')
            ->where('status', 1)
            ->whereNotNull('package_id')
            ->groupBy('package_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        $topLayananPie = [
            'labels' => $topLayananRaw->map(function($row) {
                $package = \App\Models\DTLandingPackage::find($row->package_id);
                return $package ? $package->name : 'Unknown';
            }),
            'data' => $topLayananRaw->pluck('total'),
        ];

        // Chart: Jumlah booking per kategori (bar)
        $kategoriBooking = \App\Models\DTLandingBooking::selectRaw('category_id, COUNT(*) as total')
            ->where('status', 1)
            ->whereNotNull('category_id')
            ->groupBy('category_id')
            ->get();
        $kategoriLabels = $kategoriBooking->map(function($row) {
            $cat = \App\Models\DTCategory::find($row->category_id);
            return $cat ? $cat->name : 'Unknown';
        });
        $chartBookingKategori = [
            'labels' => $kategoriLabels,
            'data' => $kategoriBooking->pluck('total'),
        ];

        // Chart: Pendapatan per layanan (bar)
        $pendapatanPerLayananRaw = \App\Models\DTLandingBooking::where('status', 1)
            ->whereNotNull('package_id')
            ->whereNotNull('amount')
            ->selectRaw('package_id, SUM(amount) as total')
            ->groupBy('package_id')
            ->orderByDesc('total')
            ->get();
        $chartPendapatanLayanan = [
            'labels' => $pendapatanPerLayananRaw->map(function($row) {
                $package = \App\Models\DTLandingPackage::find($row->package_id);
                return $package ? $package->name : 'Unknown';
            }),
            'data' => $pendapatanPerLayananRaw->pluck('total'),
        ];

        // Chart: Tren jumlah booking (line)
        $bookingTrend = \App\Models\DTLandingBooking::selectRaw('DATE_FORMAT(booking_date, "%Y-%m") as month, COUNT(*) as total')
            ->where('status', 1)
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();
        $chartBookingTrend = [
            'labels' => $bookingTrend->pluck('month')->map(function($m) {
                return \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y');
            }),
            'data' => $bookingTrend->pluck('total'),
        ];

        $jumlahBookingDisetujui = \App\Models\DTLandingBooking::where('status', 1)->count();

        $jumlahBookingDitolak = \App\Models\DTLandingBooking::where('status', 2)->count();

        $topLayanan = \App\Models\DTLandingBooking::selectRaw('package_id, COUNT(*) as total')
            ->where('status', 1)
            ->whereNotNull('package_id')
            ->groupBy('package_id')
            ->orderByDesc('total')
            ->limit(3)
            ->get();

        // Get package names for top layanan
        $topLayanan = $topLayanan->map(function($row) {
            $package = \App\Models\DTLandingPackage::find($row->package_id);
            return [
                'name' => $package ? $package->name : 'Unknown',
                'count' => $row->total,
            ];
        });

        return view('dashboard.index', [
            'totalPendapatan' => $totalPendapatan,
            'monthlyPendapatan' => $monthlyPendapatan,
            'jumlahBookingDisetujui' => $jumlahBookingDisetujui,
            'jumlahBookingDitolak' => $jumlahBookingDitolak,
            'topLayanan' => $topLayananRaw,
            'chartPendapatanBulanan' => $chartPendapatanBulanan,
            'chartTopLayananPie' => $topLayananPie,
            'chartBookingKategori' => $chartBookingKategori,
            'chartPendapatanLayanan' => $chartPendapatanLayanan,
            'chartBookingTrend' => $chartBookingTrend,
        ]);
    }

    public function toast()
    {
        return view('dashboard.toast');
    }
}
