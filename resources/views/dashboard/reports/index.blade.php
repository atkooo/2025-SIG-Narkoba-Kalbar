@extends('layouts.app')
@section('title', 'Manajemen Laporan')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-file-alt"></i> Laporan
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Manajemen Laporan" 
        icon="fas fa-file-alt"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.reports.create') }}" variant="primary" icon="fas fa-plus">
                Buat Laporan
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Total Laporan"
                :value="$stats['total'] ?? 0"
                icon="fas fa-file-alt"
                icon-color="linear-gradient(135deg, #3b82f6, #2563eb)"
            />
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Pending"
                :value="$stats['pending'] ?? 0"
                icon="fas fa-clock"
                icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
            />
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Disetujui"
                :value="$stats['approved'] ?? 0"
                icon="fas fa-check-circle"
                icon-color="linear-gradient(135deg, #10b981, #059669)"
            />
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Ditolak"
                :value="$stats['rejected'] ?? 0"
                icon="fas fa-times-circle"
                icon-color="linear-gradient(135deg, #ef4444, #dc2626)"
            />
        </div>
    </div>

    <!-- Reports Table with Filters -->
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
                        <small class="text-muted">Find reports easily using the filters below</small>
                    </div>
                </div>
            </div>
        
            <div class="card-body pt-0">
                <div class="search-filters">
                    <div class="row g-4">
                        <!-- Search Input -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-floating">
                                <input type="text" id="liveSearch" class="form-control" 
                                       placeholder="Type to search reports..."
                                       style="height: 3.5rem;">
                                <label for="liveSearch" class="fw-semibold">
                                    <i class="fas fa-search me-2 text-primary"></i>Search...
                                </label>
                            </div>
                        </div>
                        
                        <!-- Report Type Filter -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="reportTypeFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Types</option>
                                    <option value="investigasi">🔍 Investigasi</option>
                                    <option value="penyidikan">🕵️ Penyidikan</option>
                                    <option value="penuntutan">⚖️ Penuntutan</option>
                                    <option value="technical_report">📊 Technical Report</option>
                                    <option value="field_coordination">🤝 Field Coordination</option>
                                </select>
                                <label for="reportTypeFilter" class="fw-semibold">
                                    <i class="fas fa-file-alt me-2 text-primary"></i>Report Type
                                </label>
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="statusFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Status</option>
                                    <option value="Pending">⏳ Pending</option>
                                    <option value="Approved">✅ Approved</option>
                                    <option value="Rejected">❌ Rejected</option>
                                </select>
                                <label for="statusFilter" class="fw-semibold">
                                    <i class="fas fa-check-circle me-2 text-primary"></i>Status Filter
                                </label>
                            </div>
                        </div>
                        
                        <!-- Date Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="dateFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Dates</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="year">This Year</option>
                                </select>
                                <label for="dateFilter" class="fw-semibold">
                                    <i class="fas fa-calendar me-2 text-primary"></i>Date Range
                                </label>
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
                @if($reports->count() > 0)
                <div class="table-responsive">
                        <table id="reportsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID Laporan</th>
                                <th>No. Kasus</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach($reports as $report)
                                <tr>
                                    <td><strong>#{{ $report->report_id }}</strong></td>
                                    <td>{{ $report->case->case_number ?? '-' }}</td>
                                    <td>
                                        <x-modern-badge variant="info">
                                            {{ ucfirst($report->report_type) }}
                                        </x-modern-badge>
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'approved' => 'success',
                                                'rejected' => 'danger'
                                            ];
                                        @endphp
                                        <x-modern-badge variant="{{ $statusColors[$report->status] ?? 'secondary' }}">
                                            {{ ucfirst($report->status) }}
                                        </x-modern-badge>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($report->created_at)->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <x-action-group>
                                            <a href="{{ route('dashboard.reports.show', $report->report_id) }}" 
                                               class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.reports.edit', $report->report_id) }}" 
                                               class="btn btn-outline-success btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('dashboard.reports.pdf', $report->report_id) }}" 
                                               class="btn btn-outline-info btn-sm" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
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
                            <i class="fas fa-file-alt text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
            </div>
                        <h5 class="text-muted mb-2">No reports yet</h5>
                        <p class="text-muted mb-4">Start by creating your first report or adjust your search filters</p>
                        <x-modern-button href="{{ route('dashboard.reports.create') }}" variant="primary" icon="fas fa-plus">
                            Create New Report
                        </x-modern-button>
                </div>
            @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    .search-filters .form-floating.focused {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        border-radius: 0.375rem;
    }
    
    .filter-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    
    .filter-badge .remove-filter {
        background: rgba(255, 255, 255, 0.3);
        border: none;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        cursor: pointer;
    }
    
    .filter-badge .remove-filter:hover {
        background: rgba(255, 255, 255, 0.5);
    }
    
    .bg-gradient-light {
        background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
    }
    
    .dataTables_wrapper .dataTables_info {
        color: #6c757d;
        font-size: 0.875rem;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        margin: 0 2px;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #0d6efd;
        color: white !important;
        border-color: #0d6efd;
    }
    
    .table > :not(caption) > * > * {
        padding: 0.75rem 0.5rem;
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    let table = null;
    
    // Initialize DataTable
    if ($('#reportsTable').length) {
        table = $('#reportsTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: "",
                searchPlaceholder: "Search in table...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ reports",
                infoEmpty: "Showing 0 to 0 of 0 reports",
                infoFiltered: "(filtered from _MAX_ total reports)",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                emptyTable: "No reports available in table"
            },
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            order: [[0, 'desc']],
            columnDefs: [
                { targets: [5], orderable: false } // Action column
            ]
        });
        
        // Hide default search box
        $('.dataTables_filter').hide();
    }
    
    // Live search functionality
    $('#liveSearch').on('keyup', function() {
        if (table) {
            table.search(this.value).draw();
        }
        updateActiveFilters();
    });
    
    // Report Type filter
    $('#reportTypeFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(2).search('').draw();
            } else {
                const searchTerm = value.charAt(0).toUpperCase() + value.slice(1);
                table.column(2).search(searchTerm).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Status filter
    $('#statusFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(3).search('').draw();
            } else {
                table.column(3).search(value).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Date filter
    $('#dateFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(4).search('').draw();
            } else {
                const today = new Date();
                let searchPattern = '';
                
                switch(value) {
                    case 'today':
                        const todayStr = today.getDate().toString().padStart(2, '0') + ' ' + 
                                       today.toLocaleDateString('en-US', { month: 'short' }) + ' ' + 
                                       today.getFullYear();
                        searchPattern = '^' + todayStr + '$';
                        break;
                    case 'week':
                        const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                        searchPattern = '^(0[1-9]|[12][0-9]|3[01]) (Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec) (202[4-9]|203[0-9])$';
                        break;
                    case 'month':
                        const monthStr = today.toLocaleDateString('en-US', { month: 'short' }) + ' ' + today.getFullYear();
                        searchPattern = '.*' + monthStr + '$';
                        break;
                    case 'year':
                        const yearStr = today.getFullYear().toString();
                        searchPattern = '.*' + yearStr + '$';
                        break;
                }
                table.column(4).search(searchPattern, true, false).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Update active filters display
    function updateActiveFilters() {
        const activeFiltersDiv = $('#activeFilters');
        const filterBadgesDiv = $('#filterBadges');
        const badges = [];
        
        // Search filter
        const searchValue = $('#liveSearch').val();
        if (searchValue) {
            badges.push(`<span class="filter-badge">
                <span>Search: "${searchValue}"</span>
                <button type="button" class="remove-filter" data-filter="search">&times;</button>
            </span>`);
        }
        
        // Report Type filter
        const reportTypeValue = $('#reportTypeFilter').val();
        if (reportTypeValue) {
            const typeText = {
                'investigasi': '🔍 Investigasi',
                'penyidikan': '🕵️ Penyidikan',
                'penuntutan': '⚖️ Penuntutan',
                'technical_report': '📊 Technical Report',
                'field_coordination': '🤝 Field Coordination'
            }[reportTypeValue] || reportTypeValue;
            badges.push(`<span class="filter-badge">
                <span>Type: ${typeText}</span>
                <button type="button" class="remove-filter" data-filter="reportType">&times;</button>
            </span>`);
        }
        
        // Status filter
        const statusValue = $('#statusFilter').val();
        if (statusValue) {
            const statusText = {
                'Pending': '⏳ Pending',
                'Approved': '✅ Approved',
                'Rejected': '❌ Rejected'
            }[statusValue] || statusValue;
            badges.push(`<span class="filter-badge">
                <span>Status: ${statusText}</span>
                <button type="button" class="remove-filter" data-filter="status">&times;</button>
            </span>`);
        }
        
        // Date filter
        const dateValue = $('#dateFilter').val();
        if (dateValue) {
            const dateText = {
                'today': 'Today',
                'week': 'This Week',
                'month': 'This Month',
                'year': 'This Year'
            }[dateValue] || dateValue;
            badges.push(`<span class="filter-badge">
                <span>Date: ${dateText}</span>
                <button type="button" class="remove-filter" data-filter="date">&times;</button>
            </span>`);
        }
        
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
            case 'reportType':
                $('#reportTypeFilter').val('');
                if (table) table.column(2).search('').draw();
                break;
            case 'status':
                $('#statusFilter').val('');
                if (table) table.column(3).search('').draw();
                break;
            case 'date':
                $('#dateFilter').val('');
                if (table) table.column(4).search('').draw();
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#reportTypeFilter').val('');
        $('#statusFilter').val('');
        $('#dateFilter').val('');
        
        if (table) {
            table.search('').columns().search('').draw();
        }
        updateActiveFilters();
    });
    
    // Add focus effects
    $('.search-filters .form-control, .search-filters .form-select').on('focus', function() {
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
    });
});
</script>
@endpush