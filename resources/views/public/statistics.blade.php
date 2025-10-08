@extends('layouts.guest')

@php
    $pageClass = 'statistics-page';
@endphp

@section('title', 'Statistik - SIG Narkoba Kalbar')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="page-header text-center mb-5">
                <h1 class="page-title">Statistik</h1>
                <p class="page-subtitle">Data dan analisis kasus narkoba di Kalimantan Barat</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['total_cases'] }}</div>
                    <div class="stat-label">Total Kasus</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['total_locations'] }}</div>
                    <div class="stat-label">Total Lokasi</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['active_cases'] }}</div>
                    <div class="stat-label">Kasus Aktif</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['closed_cases'] }}</div>
                    <div class="stat-label">Kasus Ditutup</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4">
        <!-- Monthly Statistics Chart -->
        <div class="col-lg-6">
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Statistik Bulanan</h3>
                </div>
                <div class="chart-body">
                    <canvas id="monthlyStatsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Case Status Distribution Chart -->
        <div class="col-lg-6">
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Distribusi Status Kasus</h3>
                </div>
                <div class="chart-body">
                    <canvas id="caseStatusDistributionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Evidence by Drug Type Chart -->
        <div class="col-lg-12">
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Barang Bukti Berdasarkan Jenis Narkoba</h3>
                </div>
                <div class="chart-body">
                    <canvas id="evidenceByDrugTypeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Statistics Chart
    const monthlyStatsData = @json($monthlyStats);
    const monthlyStatsCtx = document.getElementById('monthlyStatsChart').getContext('2d');
    new Chart(monthlyStatsCtx, {
        type: 'line',
        data: {
            labels: monthlyStatsData.map(item => item.month),
            datasets: [{
                label: 'Kasus',
                data: monthlyStatsData.map(item => item.cases),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'monthlyStats'
                }
            }
        }
    });

    // Case Status Distribution Chart
    const caseStatusData = @json($caseStatusDistribution);
    const caseStatusCtx = document.getElementById('caseStatusDistributionChart').getContext('2d');
    new Chart(caseStatusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(caseStatusData),
            datasets: [{
                data: Object.values(caseStatusData),
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'caseStatusDistribution'
                }
            }
        }
    });

    // Evidence by Drug Type Chart
    const evidenceData = @json($evidenceByDrugType);
    const evidenceCtx = document.getElementById('evidenceByDrugTypeChart').getContext('2d');
    new Chart(evidenceCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(evidenceData),
            datasets: [{
                label: 'Jumlah Barang Bukti',
                data: Object.values(evidenceData),
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'evidenceByDrugType'
                }
            }
        }
    });
</script>
@endpush
@endsection
