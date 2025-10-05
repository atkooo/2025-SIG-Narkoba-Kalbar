@extends('layouts.app')
@section('title', 'Manajemen Barang Bukti')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-boxes"></i> Barang Bukti
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Manajemen Barang Bukti" 
        icon="fas fa-boxes"
    >
        <x-slot name="actions">
            <x-action-group>
                <a href="{{ route('dashboard.evidence.export', ['format' => 'pdf']) }}" 
                   class="btn btn-outline-success" title="Export PDF">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
                <x-modern-button href="{{ route('dashboard.evidence.create') }}" variant="primary" icon="fas fa-plus">
                    Tambah Barang Bukti
                </x-modern-button>
            </x-action-group>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Total Bukti"
                :value="$stats['total'] ?? 0"
                icon="fas fa-boxes"
                icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Aktif"
                :value="$stats['active'] ?? 0"
                icon="fas fa-check-circle"
                icon-color="linear-gradient(135deg, #10b981, #059669)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Diafkir"
                :value="$stats['disposed'] ?? 0"
                icon="fas fa-info-circle"
                icon-color="linear-gradient(135deg, #3b82f6, #2563eb)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Dimusnahkan"
                :value="$stats['destroyed'] ?? 0"
                icon="fas fa-trash"
                icon-color="linear-gradient(135deg, #ef4444, #dc2626)"
            />
        </div>
        <div class="col-lg-4 col-md-4 mb-3">
            <x-stats-card 
                title="Total Nilai (gr)"
                :value="number_format($stats['total_value'] ?? 0, 2)"
                icon="fas fa-weight"
                icon-color="linear-gradient(135deg, #1f2937, #111827)"
            />
        </div>
    </div>

    <!-- Evidence Table with Filters -->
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
                        <small class="text-muted">Find evidence easily using the filters below</small>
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
                                       placeholder="Type to search evidence..."
                                       style="height: 3.5rem;">
                                <label for="liveSearch" class="fw-semibold">
                                    <i class="fas fa-search me-2 text-primary"></i>Search...
                                </label>
                            </div>
                        </div>
                        
                        <!-- Drug Type Filter -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="drugTypeFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Drug Types</option>
                                    @foreach($drugTypes as $drugType)
                                        <option value="{{ $drugType->drug_name }}">{{ $drugType->drug_name }}</option>
                                    @endforeach
                                </select>
                                <label for="drugTypeFilter" class="fw-semibold">
                                    <i class="fas fa-pills me-2 text-primary"></i>Drug Type Filter
                                </label>
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="statusFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Status</option>
                                    <option value="tersimpan">● Tersimpan</option>
                                    <option value="diproses">● Diproses</option>
                                    <option value="dihancurkan">● Dihancurkan</option>
                                </select>
                                <label for="statusFilter" class="fw-semibold">
                                    <i class="fas fa-check-circle me-2 text-primary"></i>Status Filter
                                </label>
                            </div>
                        </div>
                        
                        <!-- Quantity Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="quantityFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Quantities</option>
                                    <option value="low">< 10</option>
                                    <option value="medium">10-100</option>
                                    <option value="high">> 100</option>
                                </select>
                                <label for="quantityFilter" class="fw-semibold">
                                    <i class="fas fa-weight me-2 text-primary"></i>Quantity
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Advanced Filters Row -->
                    <div class="row g-4 mt-2">
                        <!-- Date Range Filter -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <input type="date" id="dateFrom" class="form-control" style="height: 3.5rem;">
                                <label for="dateFrom" class="fw-semibold">
                                    <i class="fas fa-calendar-alt me-2 text-primary"></i>Dari Tanggal
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <input type="date" id="dateTo" class="form-control" style="height: 3.5rem;">
                                <label for="dateTo" class="fw-semibold">
                                    <i class="fas fa-calendar-alt me-2 text-primary"></i>Sampai Tanggal
                                </label>
                            </div>
                        </div>
                        
                        <!-- Case Number Filter -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <input type="text" id="caseNumberFilter" class="form-control" 
                                       placeholder="Masukkan nomor kasus..." style="height: 3.5rem;">
                                <label for="caseNumberFilter" class="fw-semibold">
                                    <i class="fas fa-search me-2 text-primary"></i>Nomor Kasus
                                </label>
                            </div>
                        </div>
                        
                        <!-- Advanced Search Toggle -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center h-100">
                                <button type="button" class="btn btn-outline-primary" id="toggleAdvanced">
                                    <i class="fas fa-cog"></i> Filter Lanjutan
                                </button>
                                <button type="button" class="btn btn-outline-secondary ms-2" onclick="resetAllFilters()">
                                    <i class="fas fa-refresh"></i> Reset
                                </button>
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
            
            <!-- Bulk Actions -->
            <div class="card-body pt-3" id="bulk-actions" style="display: none;">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="text-muted">
                        <span id="selected-count">0</span> item dipilih
                    </span>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="bulkUpdateStatus()">
                            <i class="fas fa-edit"></i> Update Status
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="bulkDelete()">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card-body pt-3">
                @if($evidence->count() > 0)
                    <div class="table-responsive">
                        <table id="evidenceTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th>ID Bukti</th>
                                    <th>No. Kasus</th>
                                    <th>Jenis Narkoba</th>
                                    <th>Jumlah</th>
                                    <th>Deskripsi</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evidence as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input evidence-checkbox" 
                                                   value="{{ $item->evidence_id }}" data-id="{{ $item->evidence_id }}">
                                        </td>
                                        <td><strong>#{{ $item->evidence_id }}</strong></td>
                                        <td>{{ $item->case->case_number ?? '-' }}</td>
                                        <td>{{ $item->drugType->drug_name ?? '-' }}</td>
                                        <td>{{ $item->quantity }} {{ $item->drugType->unit ?? '' }}</td>
                                        <td>{{ Str::limit($item->description, 30) }}</td>
                                        <td>{{ Str::limit($item->storage_location, 20) }}</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'tersimpan' => 'success',
                                                    'diproses' => 'info',
                                                    'dihancurkan' => 'danger'
                                                ];
                                                $statusLabels = [
                                                    'tersimpan' => 'Tersimpan',
                                                    'diproses' => 'Diproses',
                                                    'dihancurkan' => 'Dihancurkan'
                                                ];
                                            @endphp
                                            <x-modern-badge variant="{{ $statusColors[$item->status] ?? 'secondary' }}">
                                                {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                            </x-modern-badge>
                                        </td>
                                        <td class="text-center">
                                            <x-action-group>
                                                <a href="{{ route('dashboard.evidence.show', $item->evidence_id) }}" 
                                                   class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('dashboard.evidence.edit', $item->evidence_id) }}" 
                                                   class="btn btn-outline-success btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('dashboard.evidence.label', $item->evidence_id) }}" 
                                                   class="btn btn-outline-info btn-sm" title="Cetak Label">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                                <form method="POST" action="{{ route('dashboard.evidence.destroy', $item->evidence_id) }}" 
                                                      class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang bukti ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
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
                            <i class="fas fa-box-open text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                        </div>
                        <h5 class="text-muted mb-2">No evidence yet</h5>
                        <p class="text-muted mb-4">Start by adding your first evidence or adjust your search filters</p>
                        <x-modern-button href="{{ route('dashboard.evidence.create') }}" variant="primary" icon="fas fa-plus">
                            Add New Evidence
                        </x-modern-button>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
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
    
    .table > :not(caption) > * > * {
        padding: 0.75rem 0.5rem;
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let table = null;
    
    // Initialize DataTable
    if ($('#evidenceTable').length) {
        try {
            table = $('#evidenceTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: -1 }, // Disable sorting on action column
                { targets: '_all', defaultContent: '' } // Handle missing data gracefully
            ],
            responsive: true,
            autoWidth: false,
            destroy: true, // Allow reinitialization
            searching: false, // Disable built-in search since we have custom search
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
    
    // Live search functionality
    $('#liveSearch').on('keyup', function() {
        if (table) {
            table.search(this.value).draw();
        }
        updateActiveFilters();
    });
    
    // Drug Type filter
    $('#drugTypeFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(2).search('').draw();
            } else {
                table.column(2).search(value).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Status filter
    $('#statusFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(6).search('').draw();
            } else {
                table.column(6).search(value).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Quantity filter
    $('#quantityFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(4).search('').draw();
            } else {
                let searchPattern = '';
                switch(value) {
                    case 'low':
                        searchPattern = '^([0-9](\\.\\d+)?|[0-9](\\.\\d+)?) ';
                        break;
                    case 'medium':
                        searchPattern = '^(1[0-9](\\.\\d+)?|[2-9][0-9](\\.\\d+)?|100(\\.0+)?) ';
                        break;
                    case 'high':
                        searchPattern = '^(1[0-9][1-9](\\.\\d+)?|[2-9][0-9][0-9](\\.\\d+)?|[1-9][0-9][0-9][0-9](\\.\\d+)?) ';
                        break;
                }
                table.column(4).search(searchPattern, true, false).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Date range filters
    $('#dateFrom, #dateTo').on('change', function() {
        applyDateFilter();
        updateActiveFilters();
    });
    
    // Case number filter
    $('#caseNumberFilter').on('keyup', function() {
        const value = this.value;
        if (table) {
            table.column(2).search(value).draw();
        }
        updateActiveFilters();
    });
    
    function applyDateFilter() {
        const dateFrom = $('#dateFrom').val();
        const dateTo = $('#dateTo').val();
        
        if (table) {
            $.fn.dataTable.ext.search.pop(); // Remove previous date filter
            
            if (dateFrom || dateTo) {
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    const collectedAt = data[8]; // Date column index
                    if (!collectedAt) return false;
                    
                    const evidenceDate = new Date(collectedAt);
                    const fromDate = dateFrom ? new Date(dateFrom) : null;
                    const toDate = dateTo ? new Date(dateTo) : null;
                    
                    if (fromDate && evidenceDate < fromDate) return false;
                    if (toDate && evidenceDate > toDate) return false;
                    
                    return true;
                });
            }
            
            table.draw();
        }
    }
    
    function resetAllFilters() {
        $('#liveSearch').val('');
        $('#drugTypeFilter').val('');
        $('#statusFilter').val('');
        $('#quantityFilter').val('');
        $('#dateFrom').val('');
        $('#dateTo').val('');
        $('#caseNumberFilter').val('');
        
        if (table) {
            table.search('').columns().search('').draw();
            $.fn.dataTable.ext.search.pop(); // Remove date filter
        }
        updateActiveFilters();
    }
    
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
        
        // Drug Type filter
        const drugTypeValue = $('#drugTypeFilter').val();
        if (drugTypeValue) {
            badges.push(`<span class="filter-badge">
                <span>Drug Type: ${drugTypeValue}</span>
                <button type="button" class="remove-filter" data-filter="drugType">&times;</button>
            </span>`);
        }
        
        // Status filter
        const statusValue = $('#statusFilter').val();
        if (statusValue) {
            badges.push(`<span class="filter-badge">
                <span>Status: ${statusValue}</span>
                <button type="button" class="remove-filter" data-filter="status">&times;</button>
            </span>`);
        }
        
        // Quantity filter
        const quantityValue = $('#quantityFilter').val();
        if (quantityValue) {
            const quantityText = {
                'low': '< 10',
                'medium': '10-100',
                'high': '> 100'
            }[quantityValue] || quantityValue;
            badges.push(`<span class="filter-badge">
                <span>Quantity: ${quantityText}</span>
                <button type="button" class="remove-filter" data-filter="quantity">&times;</button>
            </span>`);
        }
        
        // Date range filters
        const dateFrom = $('#dateFrom').val();
        const dateTo = $('#dateTo').val();
        if (dateFrom || dateTo) {
            const dateText = dateFrom && dateTo ? `${dateFrom} - ${dateTo}` : 
                           dateFrom ? `Dari ${dateFrom}` : `Sampai ${dateTo}`;
            badges.push(`<span class="filter-badge">
                <span>Tanggal: ${dateText}</span>
                <button type="button" class="remove-filter" data-filter="date">&times;</button>
            </span>`);
        }
        
        // Case number filter
        const caseNumberValue = $('#caseNumberFilter').val();
        if (caseNumberValue) {
            badges.push(`<span class="filter-badge">
                <span>Kasus: "${caseNumberValue}"</span>
                <button type="button" class="remove-filter" data-filter="caseNumber">&times;</button>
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
            case 'drugType':
                $('#drugTypeFilter').val('');
                if (table) table.column(2).search('').draw();
                break;
            case 'status':
                $('#statusFilter').val('');
                if (table) table.column(6).search('').draw();
                break;
            case 'quantity':
                $('#quantityFilter').val('');
                if (table) table.column(4).search('').draw();
                break;
            case 'date':
                $('#dateFrom').val('');
                $('#dateTo').val('');
                if (table) {
                    $.fn.dataTable.ext.search.pop();
                    table.draw();
                }
                break;
            case 'caseNumber':
                $('#caseNumberFilter').val('');
                if (table) table.column(2).search('').draw();
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        resetAllFilters();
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
    
    // Bulk actions functionality
    $('#select-all').on('change', function() {
        const isChecked = this.checked;
        $('.evidence-checkbox').prop('checked', isChecked);
        updateBulkActions();
    });
    
    $('.evidence-checkbox').on('change', function() {
        updateBulkActions();
    });
    
    function updateBulkActions() {
        const checkedBoxes = $('.evidence-checkbox:checked');
        const count = checkedBoxes.length;
        
        $('#selected-count').text(count);
        
        if (count > 0) {
            $('#bulk-actions').show();
            $('#select-all').prop('indeterminate', count > 0 && count < $('.evidence-checkbox').length);
        } else {
            $('#bulk-actions').hide();
            $('#select-all').prop('indeterminate', false);
        }
    }
    
    function clearSelection() {
        $('.evidence-checkbox, #select-all').prop('checked', false);
        updateBulkActions();
    }
    
    function bulkUpdateStatus() {
        const checkedIds = $('.evidence-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (checkedIds.length === 0) {
            alert('Pilih minimal satu item');
            return;
        }
        
        const statusOptions = {
            'tersimpan': 'Tersimpan',
            'diproses': 'Diproses',
            'dihancurkan': 'Dihancurkan'
        };
        
        const statusHtml = Object.keys(statusOptions).map(key => 
            `<option value="${key}">${statusOptions[key]}</option>`
        ).join('');
        
        Swal.fire({
            title: 'Update Status',
            html: `
                <p>Pilih status baru untuk ${checkedIds.length} item:</p>
                <select id="bulk-status" class="form-select">
                    ${statusHtml}
                </select>
            `,
            showCancelButton: true,
            confirmButtonText: 'Update',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const status = document.getElementById('bulk-status').value;
                if (!status) {
                    Swal.showValidationMessage('Pilih status');
                    return false;
                }
                return { status: status };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                performBulkAction('update_status', checkedIds, { status: result.value.status });
            }
        });
    }
    
    function bulkDelete() {
        const checkedIds = $('.evidence-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (checkedIds.length === 0) {
            alert('Pilih minimal satu item');
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: `Yakin ingin menghapus ${checkedIds.length} barang bukti?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                performBulkAction('delete', checkedIds);
            }
        });
    }
    
    function performBulkAction(action, evidenceIds, additionalData = {}) {
        const formData = {
            action: action,
            evidence_ids: evidenceIds,
            _token: $('meta[name="csrf-token"]').attr('content'),
            ...additionalData
        };
        
        $.ajax({
            url: '{{ route("dashboard.evidence.bulk-action") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                Swal.fire({
                    title: 'Berhasil',
                    text: response.message || 'Aksi berhasil dilakukan',
                    icon: 'success'
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                const errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({
                    title: 'Error',
                    text: errorMessage,
                    icon: 'error'
                });
            }
        });
    }
});
</script>
@endpush
