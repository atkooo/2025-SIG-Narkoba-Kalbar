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

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-filter me-2"></i>
                        Filter Data
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('public.statistics') }}" id="filterForm">
                        <div class="row g-3">
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label for="year" class="form-label">Tahun</label>
                                <select name="year" id="year" class="form-select">
                                    <option value="">Semua Tahun</option>
                                    @foreach($years as $y)
                                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label for="month" class="form-label">Bulan</label>
                                <select name="month" id="month" class="form-select">
                                    <option value="">Semua Bulan</option>
                                    @foreach($months as $key => $monthName)
                                        <option value="{{ $key }}" {{ $month == $key ? 'selected' : '' }}>{{ $monthName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    @foreach($statusOptions as $key => $statusName)
                                        <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>{{ $statusName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <label for="location" class="form-label">Lokasi</label>
                                <select name="location" id="location" class="form-select">
                                    <option value="">Semua Lokasi</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->location_id }}" {{ $location == $loc->location_id ? 'selected' : '' }}>{{ $loc->location_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6">
                                <label for="drug_type" class="form-label">Jenis Obat</label>
                                <select name="drug_type" id="drug_type" class="form-select">
                                    <option value="">Semua Jenis</option>
                                    @foreach($drugTypes as $drug)
                                        <option value="{{ $drug->drug_type_id }}" {{ $drugType == $drug->drug_type_id ? 'selected' : '' }}>{{ $drug->drug_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-1 col-md-12 col-sm-6">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary" id="filterBtn">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @if($year || $month || $status || $location || $drugType)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-primary">Filter Aktif:</span>
                                    @if($year)
                                        <span class="badge bg-secondary">Tahun: {{ $year }}</span>
                                    @endif
                                    @if($month)
                                        <span class="badge bg-secondary">Bulan: {{ $months[$month] }}</span>
                                    @endif
                                    @if($status && $status !== 'all')
                                        <span class="badge bg-secondary">Status: {{ $statusOptions[$status] }}</span>
                                    @endif
                                    @if($location)
                                        <span class="badge bg-secondary">Lokasi: {{ $locations->where('location_id', $location)->first()->location_name ?? 'Unknown' }}</span>
                                    @endif
                                    @if($drugType)
                                        <span class="badge bg-secondary">Obat: {{ $drugTypes->where('drug_type_id', $drugType)->first()->drug_name ?? 'Unknown' }}</span>
                                    @endif
                                    <a href="{{ route('public.statistics') }}" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-times"></i> Reset Filter
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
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
                    <h3 class="chart-title">
                        @if(!$year && !$month)
                            Statistik Tahunan
                        @else
                            Statistik Bulanan
                        @endif
                        @if($year && !$month)
                            - Tahun {{ $year }}
                        @elseif($year && $month)
                            - {{ $months[$month] }} {{ $year }}
                        @elseif(!$year && !$month)
                            - Semua Tahun ({{ $yearsAsc[0] ?? 'N/A' }} - {{ end($yearsAsc) ?? 'N/A' }})
                        @endif
                    </h3>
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
                    <h3 class="chart-title">
                        Distribusi Status Kasus
                        @if($year || $month || $status || $location)
                            (Filtered)
                        @endif
                    </h3>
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
                    <h3 class="chart-title">
                        Barang Bukti Berdasarkan Jenis Narkoba
                        @if($drugType || $year || $month || $location)
                            (Filtered)
                        @endif
                    </h3>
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
    // Auto-submit filter form when filters change
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const filterSelects = filterForm.querySelectorAll('select');
        const filterBtn = document.getElementById('filterBtn');
        
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                // Show loading state
                filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                filterBtn.disabled = true;
                
                // Add a small delay to prevent multiple rapid submissions
                setTimeout(() => {
                    filterForm.submit();
                }, 100);
            });
        });
    });
</script>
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
