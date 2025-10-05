@extends('layouts.app')
@section('title', 'Manajemen Kasus')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-clipboard-list"></i> Kasus
    </li>
@endsection
@section('content')
    @php
        $statsData = [
            [
                'title' => 'Total Kasus',
                'value' => $stats['total'] ?? 0,
                'icon' => 'fas fa-clipboard-list',
                'iconColor' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)'
            ],
            [
                'title' => 'Kasus Aktif',
                'value' => $stats['active'] ?? 0,
                'icon' => 'fas fa-hourglass-half',
                'iconColor' => 'linear-gradient(135deg, #f59e0b, #d97706)'
            ],
            [
                'title' => 'Kasus Selesai',
                'value' => $stats['completed'] ?? 0,
                'icon' => 'fas fa-check-circle',
                'iconColor' => 'linear-gradient(135deg, #10b981, #059669)'
            ],
            [
                'title' => 'Kasus Pengadilan',
                'value' => $stats['court'] ?? 0,
                'icon' => 'fas fa-gavel',
                'iconColor' => 'linear-gradient(135deg, #8b5cf6, #7c3aed)'
            ]
        ];
    @endphp

    <x-page-layout 
        title="Manajemen Kasus" 
        icon="fas fa-clipboard-list"
        :breadcrumb="$breadcrumb ?? null"
        :stats="$statsData"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.cases.create') }}" variant="primary" icon="fas fa-plus">Kasus Baru
            </x-modern-button>
        </x-slot>

        <x-slot name="content">
            <div class="modern-table">
                <!-- Unified Card for Filter and Table -->
                    <div class="card border-0 shadow-sm bg-gradient-light">
                    <!-- Filter Section -->
                        <div class="card-header bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle p-2">
                                    <i class="fas fa-filter text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 fw-bold text-dark">Filter & Search</h6>
                                    <small class="text-muted">Find cases easily using the filters below</small>
                                </div>
                            </div>
                        </div>
                    
                        <div class="card-body pt-0">
                        <div class="search-filters">
                                <!-- Compact Filter Row -->
                                <div class="compact-filter-row">
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <!-- Search Input -->
                                        <div class="filter-item search-item">
                                        <div class="form-floating">
                                                <input type="text" id="liveSearch" class="form-control compact-input" 
                                                       placeholder="Type to search cases...">
                                        <label for="liveSearch" class="fw-semibold">
                                            <i class="fas fa-search me-2 text-primary"></i>Search...
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Status Filter -->
                                        <div class="filter-item status-item">
                                        <div class="form-floating">
                                                <select id="statusFilter" class="form-select compact-input">
                                            <option value="">All Status</option>
                                            <option value="dilaporkan">● Reported</option>
                                            <option value="investigasi">● Investigation</option>
                                            <option value="pengembangan">● Development</option>
                                            <option value="kasasi">● Court</option>
                                            <option value="ditutup">● Closed</option>
                                            </select>
                                        <label for="statusFilter" class="fw-semibold">
                                                    <i class="fas fa-tasks me-2 text-primary"></i>Status
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Report Status Filter -->
                                        <div class="filter-item report-status-item">
                                        <div class="form-floating">
                                                <select id="reportStatusFilter" class="form-select compact-input">
                                                    <option value="">All Reports</option>
                                            <option value="pending">● Pending</option>
                                            <option value="approved">● Approved</option>
                                            <option value="rejected">● Rejected</option>
                                            <option value="need_info">● Need Info</option>
                                            </select>
                                        <label for="reportStatusFilter" class="fw-semibold">
                                                    <i class="fas fa-file-alt me-2 text-primary"></i>Reports
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Has Reports Filter -->
                                        <div class="filter-item has-reports-item">
                                        <div class="form-floating">
                                                <select id="hasReportsFilter" class="form-select compact-input">
                                            <option value="">All Cases</option>
                                            <option value="yes">● With Reports</option>
                                            <option value="no">● Without Reports</option>
                                            </select>
                                        <label for="hasReportsFilter" class="fw-semibold">
                                            <i class="fas fa-list me-2 text-primary"></i>Has Reports
                                            </label>
                                        </div>
                                    </div>
                                    
                                        <!-- Date Range Filter -->
                                        <div class="filter-item date-range-item">
                                            <button type="button" class="btn btn-outline-primary compact-date-btn" id="dateRangeToggle">
                                                <i class="fas fa-calendar-alt me-2"></i>
                                                <span class="date-range-text">Date Range</span>
                                                <i class="fas fa-chevron-down ms-2 expand-icon"></i>
                                            </button>
                                        </div>
                                        
                                        <!-- Clear All Button -->
                                        <div class="filter-item clear-item">
                                            <button type="button" class="btn btn-outline-secondary compact-clear-btn" id="clearAllFilters">
                                                <i class="fas fa-times me-1"></i>Clear All
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Expandable Date Range Panel -->
                                <div class="expandable-panel" id="dateRangePanel">
                                    <div class="date-range-container">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary rounded-circle p-2 me-3 shadow-sm">
                                                <i class="fas fa-calendar-alt text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark">
                                                    <i class="fas fa-calendar-range me-2 text-primary"></i>Date Range Filter
                                                </h6>
                                                <small class="text-muted">Select date range for filtering cases</small>
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                        <div class="form-floating">
                                                    <input type="date" id="dateFromFilter" class="form-control date-range-input" 
                                                           style="height: 3rem;">
                                                    <label for="dateFromFilter" class="fw-semibold">
                                                        <i class="fas fa-calendar-plus me-1 text-success"></i>From Date
                                            </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-floating">
                                                    <input type="date" id="dateToFilter" class="form-control date-range-input" 
                                                           style="height: 3rem;">
                                                    <label for="dateToFilter" class="fw-semibold">
                                                        <i class="fas fa-calendar-minus me-1 text-danger"></i>To Date
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary quick-date-btn" data-range="today">
                                                    <i class="fas fa-calendar-day me-1"></i>Today
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary quick-date-btn" data-range="week">
                                                    <i class="fas fa-calendar-week me-1"></i>This Week
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary quick-date-btn" data-range="month">
                                                    <i class="fas fa-calendar me-1"></i>This Month
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary quick-date-btn" data-range="clear">
                                                    <i class="fas fa-times me-1"></i>Clear
                                                </button>
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Leave empty to show all dates in that direction
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Active Filters Display -->
                            <div id="activeFilters" class="mt-4 pt-3 border-top" style="display: none;">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="text-muted fw-semibold me-2 align-self-center">Active Filters:</span>
                                    <div id="filterBadges" class="d-flex align-items-center flex-wrap gap-2"></div>
                                    <button id="clearAllFilters" class="btn btn-outline-secondary ms-2 align-self-center" style="padding: 0.375rem 0.75rem; font-size: 0.85rem;">
                                        <i class="fas fa-times me-1"></i>Clear All
                                    </button>
                                </div>
                        </div>
                    </div>
                </div>
                
                    <!-- Table Section -->
                    <div class="card-body pt-3">
                        @if($cases->count() > 0)
                <div class="table-responsive">
                    <table id="casesTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Kasus</th>
                                <th>Tanggal & Lokasi</th>
                                <th>Status</th>
                                <th>Pelapor</th>
                                <th>Detail</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                                    @foreach($cases as $case)
                                <tr>
                                    <td><strong>{{ $case->case_number }}</strong></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark">
                                                {{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('d M Y') : '-' }}
                                            </span>
                                            @php
                                                $primaryLocation = $case->getPrimaryLocationFromReports();
                                            @endphp
                                            @if($primaryLocation)
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    {{ $primaryLocation->regency }}, {{ $primaryLocation->district }}
                                                    @if($case->getAllLocationsFromReports()->count() > 1)
                                                        <br><span class="badge bg-light text-dark">+{{ $case->getAllLocationsFromReports()->count() - 1 }} lokasi</span>
                                                    @endif
                                                </small>
                                            @elseif($case->location)
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    {{ $case->location->regency }}, {{ $case->location->district }}
                                                </small>
                                            @else
                                                <small class="text-muted">-</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'dilaporkan' => 'primary',
                                                'investigasi' => 'warning',
                                                'pengembangan' => 'info',
                                                'kasasi' => 'secondary',
                                                'ditutup' => 'success'
                                            ];
                                        @endphp
                                        <x-modern-badge variant="{{ $statusColors[$case->status] ?? 'secondary' }}">
                                            {{ ucfirst($case->status) }}
                                        </x-modern-badge>
                                    </td>
                                    <td>{{ $case->reporter->full_name ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @if($case->caseSuspects && $case->caseSuspects->count() > 0)
                                                <span class="badge bg-info text-white">
                                                    <i class="fas fa-users me-1"></i>{{ $case->caseSuspects->count() }} tersangka
                                                </span>
                                            @endif
                                            @if($case->evidence && $case->evidence->count() > 0)
                                                <span class="badge bg-success text-white">
                                                    <i class="fas fa-pills me-1"></i>{{ $case->evidence->count() }} bukti
                                                </span>
                                            @endif
                                            @if($case->reports_count > 0)
                                                <span class="badge bg-primary text-white">
                                                    <i class="fas fa-file-alt me-1"></i>{{ $case->reports_count }} laporan
                                                </span>
                                            @endif
                                            @if(($case->caseSuspects && $case->caseSuspects->count() == 0) && 
                                                ($case->evidence && $case->evidence->count() == 0) && 
                                                $case->reports_count == 0)
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <x-action-group>
                                            <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" class="btn btn-outline-success btn-sm" title="Edit Kasus">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('dashboard.cases.pdf', $case->case_id) }}" class="btn btn-outline-info btn-sm" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm delete-case-btn" 
                                                    data-case-id="{{ $case->case_id }}" 
                                                    data-case-number="{{ $case->case_number }}" 
                                                    title="Hapus Kasus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </x-action-group>
                                    </td>
                                </tr>
                                    @endforeach
                        </tbody>
                    </table>
                        </div>
                        @else
                        <!-- Empty State Display -->
                        <div class="empty-state-container text-center py-5">
                            <div class="empty-state-icon mb-3">
                                <i class="fas fa-clipboard-list text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                            <h5 class="text-muted mb-2">No cases yet</h5>
                            <p class="text-muted mb-4">Start by adding your first case or adjust your search filters</p>
                            <x-modern-button href="{{ route('dashboard.cases.create') }}" variant="primary" icon="fas fa-plus">
                                Add New Case
                            </x-modern-button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </x-slot>
    </x-page-layout>
@endsection

@push('styles')
<style>
/* Custom Unified Card Styles */
.modern-table .card {
    border-radius: 1rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    transition: all 0.3s ease;
}

.modern-table .card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

/* Compact Filter Row Styles */
.compact-filter-row {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fc 100%);
    border: 2px solid #e9ecef;
    border-radius: 1rem;
    padding: 1rem 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
}

.compact-filter-row::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--bs-primary), var(--bs-info), var(--bs-success));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.compact-filter-row:hover {
    border-color: var(--bs-primary);
    box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-2px);
}

.compact-filter-row:hover::before {
    opacity: 1;
}

.filter-item {
    flex: 0 0 auto;
    min-width: 0;
}

.search-item {
    flex: 1 1 300px;
    min-width: 250px;
}

.status-item, .report-status-item, .has-reports-item {
    flex: 0 0 180px;
    min-width: 150px;
}

.date-range-item, .clear-item {
    flex: 0 0 auto;
}

.compact-input {
    height: 2.75rem !important;
    border: 2px solid #e9ecef;
    border-radius: 0.75rem;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.compact-input:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-1px);
}

.compact-date-btn, .compact-clear-btn {
    height: 2.75rem;
    border-radius: 0.75rem;
    font-weight: 500;
    transition: all 0.3s ease;
    padding: 0.5rem 1rem;
    border-width: 2px;
}

.compact-date-btn:hover, .compact-clear-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.expand-icon {
    transition: transform 0.3s ease;
}

.compact-date-btn.active .expand-icon {
    transform: rotate(180deg);
}

/* Expandable Panel Styles */
.expandable-panel {
    max-height: 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
    transform: translateY(-10px);
}

.expandable-panel.expanded {
    max-height: 500px;
    opacity: 1;
    transform: translateY(0);
    margin-bottom: 1rem;
}

.modern-table .form-floating > .form-control:focus ~ label,
.modern-table .form-floating > .form-select:focus ~ label {
    color: var(--bs-primary);
    transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
}

.modern-table .form-floating > label {
    padding: 1rem 0.75rem;
    color: #6c757d;
    transition: all 0.2s ease-in-out;
}

.modern-table .form-control,
.modern-table .form-select {
    border: 2px solid #e9ecef;
    border-radius: 0.75rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.modern-table .form-control:focus,
.modern-table .form-select:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-1px);
}

.search-form .btn {
    border-radius: 0.75rem;
    transition: all 0.3s ease;
}

/* Active Filters Badge Styles */
#filterBadges .badge {
    border-radius: 1rem;
    font-size: 0.85rem;
    font-weight: 500;
    border: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: inline-flex;
    align-items: center;
    vertical-align: middle;
    line-height: 1;
}


#filterBadges .badge .btn-close {
    line-height: 1;
    vertical-align: middle;
}


/* Header Icon Animation */
.modern-table .bg-primary {
    transition: all 0.3s ease;
}

.modern-table .card:hover .bg-primary {
    background-color: rgba(var(--bs-primary-rgb), 0.9) !important;
    transform: rotate(5deg);
}

/* Button Layout Improvements */
.search-form .btn {
    height: 3.5rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem 1rem;
}

/* Button Container Improvements */
.search-form .col-xl-2 {
    padding-bottom: 0;
}

.search-form .col-xl-2 .d-flex.gap-2 {
    gap: 0.5rem !important;
    padding: 0 0.5rem;
}

.search-form .btn-primary {
    background: linear-gradient(135deg, var(--bs-primary) 0%, #0056b3 100%);
    border: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.search-form .btn-primary:hover {
    background: linear-gradient(135deg, #0056b3 0%, var(--bs-primary) 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.search-form .btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
    background: transparent;
}

.search-form .btn-outline-secondary:hover {
    background: #6c757d;
    border-color: #6c757d;
    color: white;
    transform: translateY(-1px);
}

/* Button refresh icon animation */
.search-form .btn .fa-refresh {
    transition: transform 0.3s ease;
}

.search-form .btn:hover .fa-refresh {
    transform: rotate(180deg);
}

/* Clear All Filters Button Styling */
#clearAllFilters {
    border-radius: 1rem;
    font-weight: 500;
    height: auto;
    display: inline-flex;
    align-items: center;
    border: 1px solid #6c757d;
}



/* Responsive Improvements */
@media (max-width: 768px) {
    .search-form .card-body {
        padding: 1rem;
    }
    
    .search-form .form-floating > .form-control,
    .search-form .form-floating > .form-select {
        height: 3rem !important;
    }
    
    .search-form .btn {
        font-size: 0.9rem;
        padding: 0.75rem 1rem;
        height: 3rem;
    }
    
}

@media (min-width: 1200px) {
    .search-form .col-xl-2 {
        display: flex;
        align-items: end;
    }
    
    .search-form .d-flex.gap-2 {
        flex-direction: row;
    }
}

@media (max-width: 1199px) {
    .search-form .col-xl-2 {
        margin-top: 1rem;
    }
    
    .search-form .col-xl-2 .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.75rem !important;
        padding: 0 !important;
    }
    
    .search-form .btn {
        width: 100% !important;
    }
}

/* Loading State */
.search-form .btn.loading {
    position: relative;
    color: transparent;
}

.search-form .btn.loading::after {
    content: "";
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin-left: -8px;
    margin-top: -8px;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Modern DataTables Pagination Styles */
.dataTables_wrapper .dataTables_paginate {
    margin-top: 1.5rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    margin: 0 3px;
    padding: 0.5rem 0.75rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fc 100%);
    color: #5a5c69;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white !important;
    border-color: #667eea;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    background: #f8f9fc;
    color: #adb5bd;
    border-color: #e3e6f0;
    cursor: not-allowed;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    background: #f8f9fc;
    color: #adb5bd;
    transform: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

/* Pagination Info Styling */
.dataTables_wrapper .dataTables_info {
    color: #5a5c69;
    font-size: 0.875rem;
    font-weight: 500;
    margin-top: 1rem;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
    border-radius: 0.5rem;
    border: 1px solid #e3e6f0;
}

/* Length Menu Styling */
.dataTables_wrapper .dataTables_length {
    margin-bottom: 1rem;
}

.dataTables_wrapper .dataTables_length select {
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: white;
    color: #5a5c69;
    font-weight: 500;
}

.dataTables_wrapper .dataTables_length select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
        margin: 0 1px;
    }
    
    .dataTables_wrapper .dataTables_info {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
    }
}

/* Date Range Filter Styling */
.date-range-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border: 2px solid #e9ecef;
    border-radius: 1.25rem;
    padding: 1.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
}

.date-range-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--bs-primary), var(--bs-info), var(--bs-success));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.date-range-container:hover {
    border-color: var(--bs-primary);
    box-shadow: 0 8px 25px rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-3px);
}

.date-range-container:hover::before {
    opacity: 1;
}

.date-range-input {
    border: 2px solid #e9ecef;
    border-radius: 0.75rem;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    background: rgba(255, 255, 255, 0.8);
}

.date-range-input:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-2px);
    background: white;
}

.date-range-input:hover {
    border-color: #ced4da;
    background: white;
}

.date-range-container .form-floating > label {
    padding: 0.75rem 0.75rem;
    color: #6c757d;
    transition: all 0.2s ease-in-out;
    font-size: 0.85rem;
}

.date-range-container .form-floating > .form-control:focus ~ label,
.date-range-container .form-floating > .form-control:not(:placeholder-shown) ~ label {
    color: var(--bs-primary);
    transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
}

/* Icon animations */
.date-range-container .bg-primary {
    transition: all 0.3s ease;
}

.date-range-container:hover .bg-primary {
    background-color: rgba(var(--bs-primary-rgb), 0.9) !important;
    transform: rotate(5deg) scale(1.05);
}

/* Quick Date Buttons Styling */
.quick-date-btn {
    border-radius: 0.5rem;
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.375rem 0.75rem;
    transition: all 0.3s ease;
    border-width: 1px;
}

.quick-date-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.quick-date-btn.btn-outline-primary:hover {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    color: white;
}

.quick-date-btn.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

/* Responsive adjustments for compact filter */
@media (max-width: 1200px) {
    .compact-filter-row .d-flex {
        flex-wrap: wrap;
        gap: 1rem !important;
    }
    
    .search-item {
        flex: 1 1 100%;
        min-width: 100%;
    }
    
    .status-item, .report-status-item, .has-reports-item {
        flex: 1 1 calc(33.333% - 1rem);
        min-width: 150px;
    }
    
    .date-range-item, .clear-item {
        flex: 0 0 auto;
    }
}

@media (max-width: 768px) {
    .compact-filter-row {
        padding: 0.75rem 1rem;
    }
    
    .compact-filter-row .d-flex {
        flex-direction: column;
        gap: 0.75rem !important;
    }
    
    .filter-item {
        width: 100%;
    }
    
    .search-item, .status-item, .report-status-item, .has-reports-item {
        flex: 1 1 100%;
        min-width: 100%;
    }
    
    .compact-input {
        height: 2.5rem !important;
        font-size: 0.85rem;
    }
    
    .compact-date-btn, .compact-clear-btn {
        height: 2.5rem;
        font-size: 0.85rem;
        width: 100%;
    }
    
    .date-range-container {
        padding: 1rem;
        margin-top: 1rem;
    }
    
    .date-range-container .row.g-2 {
        gap: 0.5rem !important;
    }
    
    .date-range-input {
        height: 2.75rem !important;
        font-size: 0.85rem;
    }
    
    .date-range-container .form-floating > label {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
    }
    
    .quick-date-btn {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
}

</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Only initialize DataTables if table exists and has data
    if ($('#casesTable').length > 0) {
        try {
            var table = $('#casesTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[1, 'desc']], // Sort by date descending
        columnDefs: [
                    { orderable: false, targets: -1 }, // Disable sorting on action column
                    { targets: '_all', defaultContent: '' }, // Handle missing data gracefully
                    { type: 'date', targets: 1 } // Specify date type for column 1
        ],
        responsive: true,
                autoWidth: false,
                destroy: true, // Allow reinitialization
                searching: true, // Enable built-in search for global search
                search: {
                    regex: true, // Enable regex search
                    smart: false // Disable smart search for more precise filtering
                },
                dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
        layout: {
            topStart: 'length',
            bottomStart: 'paging',
            bottomEnd: 'info'
                },
                pagingType: 'full_numbers',
                language: {
                    emptyTable: "No data available in table",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    lengthMenu: "Show _MENU_ entries",
                    loadingRecords: "Loading...",
                    processing: "Processing...",
                    search: "Search:",
                    zeroRecords: "No matching records found",
                    paginate: {
                        first: "<i class='fas fa-angle-double-left'></i>",
                        last: "<i class='fas fa-angle-double-right'></i>",
                        next: "<i class='fas fa-angle-right'></i>",
                        previous: "<i class='fas fa-angle-left'></i>"
                    }
                }
            });
        } catch (error) {
            console.log('DataTables initialization error:', error);
        }
    }

    // Live Search Implementation
    let searchTimeout;
    
    // Live search functionality
    $('#liveSearch').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val();
        
        searchTimeout = setTimeout(function() {
            if (table) {
                // Use global search for live search
                table.search(searchTerm, false, true).draw();
                updateActiveFilters();
            }
        }, 300); // Debounce for performance
    });
    
    // Status filter
    $('#statusFilter').on('change', function() {
        const statusValue = $(this).val();
        if (table) {
            // Filter based on status column (column 2, index 2)
            if (statusValue) {
                table.column(2).search(statusValue, false, true).draw();
            } else {
                table.column(2).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // Report Status filter
    $('#reportStatusFilter').on('change', function() {
        const reportStatusValue = $(this).val();
        if (table) {
            // Filter based on report status - we need to search in the detail column (column 4, index 4)
            if (reportStatusValue) {
                // Search for report status badges in the detail column
                table.column(4).search(reportStatusValue, false, true).draw();
            } else {
                table.column(4).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // Has Reports filter
    $('#hasReportsFilter').on('change', function() {
        const hasReportsValue = $(this).val();
        if (table) {
            // Filter based on whether cases have reports - search in detail column (column 4, index 4)
            if (hasReportsValue === 'yes') {
                // Search for cases with report badges
                table.column(4).search('laporan', false, true).draw();
            } else if (hasReportsValue === 'no') {
                // Search for cases without report badges (those showing '-')
                table.column(4).search('^-$', true, true).draw();
            } else {
                table.column(4).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // Date From filter
    $('#dateFromFilter').on('change', function() {
        applyDateRangeFilter();
    });
    
    // Date To filter
    $('#dateToFilter').on('change', function() {
        applyDateRangeFilter();
    });
    
    // Date Range Toggle Button
    $('#dateRangeToggle').on('click', function() {
        const panel = $('#dateRangePanel');
        const button = $(this);
        
        if (panel.hasClass('expanded')) {
            // Collapse
            panel.removeClass('expanded');
            button.removeClass('active');
            button.find('.date-range-text').text('Date Range');
        } else {
            // Expand
            panel.addClass('expanded');
            button.addClass('active');
            
            // Update button text if dates are selected
            const dateFrom = $('#dateFromFilter').val();
            const dateTo = $('#dateToFilter').val();
            
            if (dateFrom || dateTo) {
                if (dateFrom && dateTo) {
                    const fromDate = new Date(dateFrom).toLocaleDateString('en-US', {
                    day: 'numeric',
                        month: 'short'
                    });
                    const toDate = new Date(dateTo).toLocaleDateString('en-US', {
                        day: 'numeric',
                        month: 'short'
                    });
                    button.find('.date-range-text').text(`${fromDate} - ${toDate}`);
                } else if (dateFrom) {
                    const fromDate = new Date(dateFrom).toLocaleDateString('en-US', {
                        day: 'numeric',
                        month: 'short'
                    });
                    button.find('.date-range-text').text(`From ${fromDate}`);
                } else if (dateTo) {
                    const toDate = new Date(dateTo).toLocaleDateString('en-US', {
                        day: 'numeric',
                        month: 'short'
                    });
                    button.find('.date-range-text').text(`Until ${toDate}`);
                }
            } else {
                button.find('.date-range-text').text('Date Range');
            }
        }
    });
    
    // Quick date buttons
    $('.quick-date-btn').on('click', function() {
        const range = $(this).data('range');
        const today = new Date();
        
        switch(range) {
            case 'today':
                const todayStr = today.toISOString().split('T')[0];
                $('#dateFromFilter').val(todayStr);
                $('#dateToFilter').val(todayStr);
                break;
            case 'week':
                const weekStart = new Date(today);
                weekStart.setDate(today.getDate() - today.getDay());
                const weekEnd = new Date(weekStart);
                weekEnd.setDate(weekStart.getDate() + 6);
                
                $('#dateFromFilter').val(weekStart.toISOString().split('T')[0]);
                $('#dateToFilter').val(weekEnd.toISOString().split('T')[0]);
                break;
            case 'month':
                const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
                const monthEnd = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                
                $('#dateFromFilter').val(monthStart.toISOString().split('T')[0]);
                $('#dateToFilter').val(monthEnd.toISOString().split('T')[0]);
                break;
            case 'clear':
                $('#dateFromFilter').val('');
                $('#dateToFilter').val('');
                break;
        }
        
        applyDateRangeFilter();
    });
    
    // Function to apply date range filter
    function applyDateRangeFilter() {
        const dateFrom = $('#dateFromFilter').val();
        const dateTo = $('#dateToFilter').val();
        
        if (table) {
            // Clear existing custom date range filters first
            $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
                return fn.toString().indexOf('dateRangeFilter') === -1;
            });
            
            if (dateFrom || dateTo) {
                // Apply custom filter for date range
                $.fn.dataTable.ext.search.push(function dateRangeFilter(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'casesTable') {
                        return true;
                    }
                    
                    const dateColumn = data[1]; // Date column is at index 1
                    if (!dateColumn) return true;
                    
                    // Extract date from the date column (format: "DD MMM YYYY")
                    const dateMatch = dateColumn.match(/(\d{1,2})\s+(\w{3})\s+(\d{4})/);
                    if (!dateMatch) return true;
                    
                    const day = parseInt(dateMatch[1]);
                    const monthName = dateMatch[2];
                    const year = parseInt(dateMatch[3]);
                    
                    // Convert month name to number
                    const monthMap = {
                        'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'May': 4, 'Jun': 5,
                        'Jul': 6, 'Aug': 7, 'Sep': 8, 'Oct': 9, 'Nov': 10, 'Dec': 11
                    };
                    const month = monthMap[monthName];
                    
                    const rowDate = new Date(year, month, day);
                    
                    if (dateFrom && dateTo) {
                        const fromDate = new Date(dateFrom);
                        const toDate = new Date(dateTo);
                        return rowDate >= fromDate && rowDate <= toDate;
                    } else if (dateFrom) {
                        const fromDate = new Date(dateFrom);
                        return rowDate >= fromDate;
                    } else if (dateTo) {
                        const toDate = new Date(dateTo);
                        return rowDate <= toDate;
                    }
                    
                    return true;
                });
            }
            
            table.draw();
            updateActiveFilters();
            updateDateRangeButtonText();
        }
    }
    
    // Function to update date range button text
    function updateDateRangeButtonText() {
        const button = $('#dateRangeToggle');
        const dateFrom = $('#dateFromFilter').val();
        const dateTo = $('#dateToFilter').val();
        
        if (dateFrom || dateTo) {
            if (dateFrom && dateTo) {
                const fromDate = new Date(dateFrom).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short'
                });
                const toDate = new Date(dateTo).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short'
                });
                button.find('.date-range-text').text(`${fromDate} - ${toDate}`);
            } else if (dateFrom) {
                const fromDate = new Date(dateFrom).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short'
                });
                button.find('.date-range-text').text(`From ${fromDate}`);
            } else if (dateTo) {
                const toDate = new Date(dateTo).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short'
                });
                button.find('.date-range-text').text(`Until ${toDate}`);
            }
        } else {
            button.find('.date-range-text').text('Date Range');
        }
    }
    
    // Update active filters display
    function updateActiveFilters() {
        const badges = [];
        const searchTerm = $('#liveSearch').val();
        const statusValue = $('#statusFilter').val();
        const reportStatusValue = $('#reportStatusFilter').val();
        const hasReportsValue = $('#hasReportsFilter').val();
        const dateFromValue = $('#dateFromFilter').val();
        const dateToValue = $('#dateToFilter').val();
        
        if (searchTerm) {
            badges.push(`<span class="badge bg-info text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1; min-width: 80px;">
                <i class="fas fa-search me-1"></i>${searchTerm}
                <button type="button" class="btn-close btn-close-white ms-2" data-filter="search" style="font-size: 0.7rem; line-height: 1;"></button>
            </span>`);
        }
        
        if (statusValue) {
            const statusText = $('#statusFilter option:selected').text();
            badges.push(`<span class="badge bg-info text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1;">
                <i class="fas fa-tasks me-1"></i>${statusText}
                <button type="button" class="btn-close btn-close-white ms-2" data-filter="status" style="font-size: 0.7rem; line-height: 1;"></button>
            </span>`);
        }
        
        if (reportStatusValue) {
            const reportStatusText = $('#reportStatusFilter option:selected').text();
            badges.push(`<span class="badge bg-info text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1;">
                <i class="fas fa-file-alt me-1"></i>${reportStatusText}
                <button type="button" class="btn-close btn-close-white ms-2" data-filter="reportStatus" style="font-size: 0.7rem; line-height: 1;"></button>
            </span>`);
        }
        
        if (hasReportsValue) {
            const hasReportsText = $('#hasReportsFilter option:selected').text();
            badges.push(`<span class="badge bg-info text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1;">
                <i class="fas fa-list me-1"></i>${hasReportsText}
                <button type="button" class="btn-close btn-close-white ms-2" data-filter="hasReports" style="font-size: 0.7rem; line-height: 1;"></button>
            </span>`);
        }
        
        if (dateFromValue || dateToValue) {
            let dateRangeText = '';
            if (dateFromValue && dateToValue) {
                const fromDate = new Date(dateFromValue).toLocaleDateString('en-US', {
                day: 'numeric',
                    month: 'short', 
                year: 'numeric'
            });
                const toDate = new Date(dateToValue).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short', 
                    year: 'numeric'
                });
                dateRangeText = `${fromDate} - ${toDate}`;
            } else if (dateFromValue) {
                const fromDate = new Date(dateFromValue).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short', 
                    year: 'numeric'
                });
                dateRangeText = `From ${fromDate}`;
            } else if (dateToValue) {
                const toDate = new Date(dateToValue).toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'short', 
                    year: 'numeric'
                });
                dateRangeText = `Until ${toDate}`;
            }
            
            badges.push(`<span class="badge bg-info text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1;">
                <i class="fas fa-calendar me-1"></i>${dateRangeText}
                <button type="button" class="btn-close btn-close-white ms-2" data-filter="dateRange" style="font-size: 0.7rem; line-height: 1;"></button>
            </span>`);
        }
        
        const activeFiltersDiv = $('#activeFilters');
        const filterBadgesDiv = $('#filterBadges');
        
        if (badges.length > 0) {
            filterBadgesDiv.html(badges.join(' '));
            activeFiltersDiv.show();
        } else {
            activeFiltersDiv.hide();
        }
    }
    
    // Clear individual filters
    $(document).on('click', '[data-filter]', function() {
        const filterType = $(this).data('filter');
        
        switch(filterType) {
            case 'search':
                $('#liveSearch').val('');
                if (table) table.search('').draw();
                break;
            case 'status':
                $('#statusFilter').val('');
                if (table) table.column(2).search('').draw();
                break;
            case 'reportStatus':
                $('#reportStatusFilter').val('');
                if (table) table.column(4).search('').draw();
                break;
            case 'hasReports':
                $('#hasReportsFilter').val('');
                if (table) table.column(4).search('').draw();
                break;
            case 'dateRange':
                $('#dateFromFilter').val('');
                $('#dateToFilter').val('');
                // Clear custom date range filter
                $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
                    return fn.toString().indexOf('dateRangeFilter') === -1;
                });
                if (table) table.draw();
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#statusFilter').val('');
        $('#reportStatusFilter').val('');
        $('#hasReportsFilter').val('');
        $('#dateFromFilter').val('');
        $('#dateToFilter').val('');
        
        if (table) {
            table.search('').columns().search('').draw();
            // Clear custom date range filter
            $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
                return fn.toString().indexOf('dateRangeFilter') === -1;
            });
            table.draw();
        }
        updateActiveFilters();
    });
    
    // Debug function to check table state
    function debugTableState() {
        if (table) {
            console.log('Table info:', table.info());
            console.log('Current search:', table.search());
            console.log('Column searches:', table.columns().search());
        }
    }
    
    // Add debug button (remove in production)
    if (typeof console !== 'undefined') {
        window.debugTable = debugTableState;
    }
    
    // Delete case functionality
    $(document).on('click', '.delete-case-btn', function() {
        const caseId = $(this).data('case-id');
        const caseNumber = $(this).data('case-number');
        
        Swal.fire({
            title: 'Konfirmasi Hapus Kasus',
            html: `
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                    <p>Apakah Anda yakin ingin menghapus kasus <strong>${caseNumber}</strong>?</p>
                    <div class="alert alert-warning text-start">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan dan akan menghapus:
                        <ul class="mb-0 mt-2">
                            <li>Data kasus dan semua informasi terkait</li>
                            <li>Riwayat status kasus</li>
                            <li>Lokasi terkait kasus</li>
                        </ul>
                    </div>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus Kasus',
            cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Menghapus Kasus...',
                    text: 'Sedang memproses penghapusan kasus',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Create form and submit
                const form = $('<form>', {
                    'method': 'POST',
                    'action': '{{ route("dashboard.cases.destroy", ":caseId") }}'.replace(':caseId', caseId)
                });
                
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_token',
                    'value': '{{ csrf_token() }}'
                }));
                
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_method',
                    'value': 'DELETE'
                }));
                
                $('body').append(form);
                form.submit();
            }
        });
    });
    
    // Add focus effects
    $('.search-form .form-control, .search-form .form-select').on('focus', function() {
        $(this).closest('.form-floating').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.form-floating').removeClass('focused');
    });
    
    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl/Cmd + K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            $('#liveSearch').focus();
        }
        
        // Escape to clear search
        if (e.key === 'Escape' && $('#liveSearch').is(':focus')) {
            $('#liveSearch').val('');
            if (table) table.search('').draw();
            updateActiveFilters();
        }
        
        // Escape to clear date filters when focused
        if (e.key === 'Escape' && ($('#dateFromFilter').is(':focus') || $('#dateToFilter').is(':focus'))) {
            $('#dateFromFilter').val('');
            $('#dateToFilter').val('');
            applyDateRangeFilter();
        }
    });
});
</script>
@endpush