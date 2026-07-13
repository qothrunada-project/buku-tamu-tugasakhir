@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-primary" role="alert">
                            <h4 class="alert-heading"> Selamat Datang, {{ Auth::user()->nama }}</h4>
                            di Website SILATAMU dengan hak akses yang anda miliki sebagai
                            <b>
                                @if (Auth::user()->role == 1)
                                    Petugas
                                @elseif(Auth::user()->role == 0)
                                    Super Admin
                                @endif
                            </b>
                            <hr>
                            <p class="mb-0">Dinas Lingkungan Hidup Kabupaten Tegal</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger"><i class="fa-solid fa-calendar-days text-white"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Tamu Hari Ini</h4>
                        </div>
                        <h5 class="font-weight-bold">{{ $totalTamuHariIni }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning"><i class="fa-solid fa-calendar-week text-white"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Tamu Minggu Ini</h4>
                        </div>
                        <h5 class="font-weight-bold">{{ $totalTamuMingguIni }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success"><i class="fa-solid fa-calendar text-white"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Tamu Bulan Ini</h4>
                        </div>
                        <h5 class="font-weight-bold">{{ $totalTamuBulanIni }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info"><i class="fa-solid fa-file text-white"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Tamu Tahun Ini</h4>
                        </div>
                        <h5 class="font-weight-bold">{{ $totalTamuTahunIni }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4>Statistik Tamu</h4>

                                    <div class="d-flex align-items-center">
                                        <button id="downloadChart" class="btn btn-success btn-sm mr-2">
                                            <i class="fas fa-image"></i>
                                            Unduh Statistik
                                        </button>

                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button"
                                                id="filterMenu" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                {{ ucfirst($filter) }}
                                            </button>

                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="filterMenu">

                                                <a class="dropdown-item"
                                                    href="{{ route('backend.beranda', ['filter' => 'hari']) }}">
                                                    Per-Hari (7 Hari)
                                                </a>

                                                <a class="dropdown-item"
                                                    href="{{ route('backend.beranda', ['filter' => 'minggu']) }}">
                                                    Per-Minggu (4 Minggu)
                                                </a>

                                                <a class="dropdown-item"
                                                    href="{{ route('backend.beranda', ['filter' => 'bulan']) }}">
                                                    Per-Bulan (Tahun Ini)
                                                </a>

                                                <a class="dropdown-item"
                                                    href="{{ route('backend.beranda', ['filter' => 'tahun']) }}">
                                                    Per-Tahun (5 Tahun)
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <canvas id="tamuChart" height="100"></canvas>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endsection

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const ctx = document.getElementById('tamuChart').getContext('2d');
                const tamuChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($labels),
                        datasets: [{
                            label: 'Jumlah Tamu',
                            data: @json($data),
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
                document.getElementById('downloadChart')
                    .addEventListener('click', function() {
                        const link = document.createElement('a');
                        link.download = 'statistik-tamu.png';
                        link.href = tamuChart.toBase64Image();
                        link.click();
                    });
            </script>
        @endpush
