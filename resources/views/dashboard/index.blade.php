@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
    <div>
        <h4 class="py-2 mb-0">Dashboard</h4>
        <p>Monitoring dashboard Dua Transisi</p>
    </div>
</div>

<div class="row g-6">
    <!-- Widget: Total Pendapatan -->
    <div class="col-md-4">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title mb-2">Total Pendapatan</h5>
                <div class="d-flex align-items-center">
                    <span class="display-6 fw-bold text-success">{{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget: Jumlah Booking Disetujui -->
    <div class="col-md-4">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title mb-2">Jumlah Booking Disetujui</h5>
                <div class="d-flex align-items-center">
                    <span class="display-6 fw-bold text-primary">{{ $jumlahBookingDisetujui }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget: Jumlah Booking Ditolak -->
    <div class="col-md-4">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title mb-2">Jumlah Booking Ditolak</h5>
                <div class="d-flex align-items-center">
                    <span class="display-6 fw-bold text-danger">{{ $jumlahBookingDitolak }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-6">
        <!-- Chart: Pendapatan Bulanan (Line) -->
        <div class="col-md-6">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title mb-2">Grafik Pendapatan Bulanan</h5>
                    <div id="chart-pendapatan-bulanan"></div>
                </div>
            </div>
        </div>

        <!-- Chart: Top Layanan (Pie) -->
        <div class="col-md-6">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title mb-2">Grafik Top Layanan</h5>
                    <div id="chart-top-layanan-pie"></div>
                </div>
            </div>
        </div>

        <!-- Chart: Jumlah Booking Per Kategori (Bar) -->
        <div class="col-md-6">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title mb-2">Grafik Booking Per Kategori</h5>
                    <div id="chart-booking-kategori"></div>
                </div>
            </div>
        </div>

        <!-- Chart: Pendapatan Per Layanan (Bar) -->
        <div class="col-md-6">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title mb-2">Grafik Pendapatan Per Layanan</h5>
                    <div id="chart-pendapatan-layanan"></div>
                </div>
            </div>
        </div>

        <!-- Chart: Tren Jumlah Booking (Line) -->
        <div class="col-md-12">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title mb-2">Grafik Tren Jumlah Booking</h5>
                    <div id="chart-booking-trend"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        // Pendapatan Bulanan (Line)
        var chartPendapatanBulanan = {
            chart: { type: 'line', height: 300 },
            series: [{ name: 'Pendapatan', data: @json($chartPendapatanBulanan['data']) }],
            xaxis: { categories: @json($chartPendapatanBulanan['labels']) },
        };
        new ApexCharts(document.querySelector("#chart-pendapatan-bulanan"), chartPendapatanBulanan).render();

        // Top Layanan (Pie)
        var chartTopLayananPie = {
            chart: { type: 'pie', height: 300 },
            series: @json($chartTopLayananPie['data']),
            labels: @json($chartTopLayananPie['labels']),
        };
        new ApexCharts(document.querySelector("#chart-top-layanan-pie"), chartTopLayananPie).render();

        // Booking Per Kategori (Bar)
        var chartBookingKategori = {
            chart: { type: 'bar', height: 300 },
            series: [{ name: 'Jumlah Booking', data: @json($chartBookingKategori['data']) }],
            xaxis: { categories: @json($chartBookingKategori['labels']) },
        };
        new ApexCharts(document.querySelector("#chart-booking-kategori"), chartBookingKategori).render();

        // Pendapatan Per Layanan (Bar)
        var chartPendapatanLayanan = {
            chart: { type: 'bar', height: 300 },
            series: [{ name: 'Pendapatan', data: @json($chartPendapatanLayanan['data']) }],
            xaxis: { categories: @json($chartPendapatanLayanan['labels']) },
        };
        new ApexCharts(document.querySelector("#chart-pendapatan-layanan"), chartPendapatanLayanan).render();

        // Tren Jumlah Booking (Line)
        var chartBookingTrend = {
            chart: { type: 'line', height: 300 },
            series: [{ name: 'Jumlah Booking', data: @json($chartBookingTrend['data']) }],
            xaxis: { categories: @json($chartBookingTrend['labels']) },
        };
        new ApexCharts(document.querySelector("#chart-booking-trend"), chartBookingTrend).render();
    </script>
@endpush
