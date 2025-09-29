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
            <x-modern-button href="{{ route('dashboard.cases.create') }}" variant="primary" icon="fas fa-plus">
                Tambah Kasus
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
                                    <h6 class="mb-0 fw-bold text-dark">Filter & Pencarian</h6>
                                    <small class="text-muted">Temukan kasus dengan mudah menggunakan filter di bawah ini</small>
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
                                               placeholder="Ketik untuk mencari kasus..."
                                                   style="height: 3.5rem;">
                                        <label for="liveSearch" class="fw-semibold">
                                            <i class="fas fa-search me-2 text-primary"></i>Pencarian...
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Status Filter -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="form-floating">
                                        <select id="statusFilter" class="form-select" style="height: 3.5rem;">
                                            <option value="">Semua Status</option>
                                            <option value="dilaporkan">📋 Dilaporkan</option>
                                            <option value="investigasi">🔍 Investigasi</option>
                                            <option value="pengembangan">📈 Pengembangan</option>
                                            <option value="kasasi">⚖️ Kasasi</option>
                                            <option value="ditutup">✅ Ditutup</option>
                                            </select>
                                        <label for="statusFilter" class="fw-semibold">
                                            <i class="fas fa-tasks me-2 text-primary"></i>Filter Status
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Date Filter -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="form-floating">
                                        <input type="date" id="dateFilter" class="form-control" 
                                               style="height: 3.5rem;">
                                        <label for="dateFilter" class="fw-semibold">
                                            <i class="fas fa-calendar me-2 text-primary"></i>Filter Tanggal
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Active Filters Display -->
                            <div id="activeFilters" class="mt-4 pt-3 border-top" style="display: none;">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="text-muted fw-semibold me-2 align-self-center">Filter Aktif:</span>
                                    <div id="filterBadges" class="d-flex align-items-center flex-wrap gap-2"></div>
                                    <button id="clearAllFilters" class="btn btn-outline-secondary ms-2 align-self-center" style="padding: 0.375rem 0.75rem; font-size: 0.85rem;">
                                        <i class="fas fa-times me-1"></i>Hapus Semua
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
                                <th>Tanggal Kejadian</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Pelapor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                                    @foreach($cases as $case)
                                <tr>
                                    <td><strong>{{ $case->case_number }}</strong></td>
                                    <td>{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('d M Y') : '-' }}</td>
                                    <td>{{ $case->regency }}, {{ $case->district }}</td>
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
                                        <x-action-group>
                                            <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('dashboard.cases.pdf', $case->case_id) }}" class="btn btn-outline-info btn-sm">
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
                                <i class="fas fa-clipboard-list text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                            <h5 class="text-muted mb-2">Belum ada kasus</h5>
                            <p class="text-muted mb-4">Mulai dengan menambahkan kasus pertama atau sesuaikan filter pencarian Anda</p>
                            <x-modern-button href="{{ route('dashboard.cases.create') }}" variant="primary" icon="fas fa-plus">
                                Tambah Kasus Baru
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
    transition: all 0.2s ease;
    border: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: inline-flex;
    align-items: center;
    vertical-align: middle;
    line-height: 1;
}

#filterBadges .badge:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

#filterBadges .badge .btn-close {
    transition: all 0.2s ease;
    line-height: 1;
    vertical-align: middle;
}

#filterBadges .badge .btn-close:hover {
    transform: scale(1.1);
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
    transition: all 0.2s ease;
    height: auto;
    display: inline-flex;
    align-items: center;
    border: 1px solid #6c757d;
}

#clearAllFilters:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Only initialize DataTables if table exists and has data
    if ($('#casesTable').length > 0) {
        try {
            var table = $('#casesTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[1, 'desc']], // Sort by date descending
        columnDefs: [
                    { orderable: false, targets: -1 }, // Disable sorting on action column
                    { targets: '_all', defaultContent: '' } // Handle missing data gracefully
        ],
        responsive: true,
                autoWidth: false,
                destroy: true, // Allow reinitialization
                searching: true, // Enable built-in search for live filtering
                dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
        layout: {
            topStart: 'length',
            bottomStart: 'paging',
            bottomEnd: 'info'
                },
                language: {
                    emptyTable: "Tidak ada data yang tersedia",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                    infoFiltered: "(disaring dari _MAX_ total entri)",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    loadingRecords: "Memuat...",
                    processing: "Sedang memproses...",
                    search: "Pencarian:",
                    zeroRecords: "Tidak ditemukan data yang sesuai",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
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
                table.search(searchTerm).draw();
                updateActiveFilters();
            }
        }, 300); // Debounce untuk performa
    });
    
    // Status filter
    $('#statusFilter').on('change', function() {
        const statusValue = $(this).val();
        if (table) {
            // Filter berdasarkan kolom status (kolom ke-3, index 3)
            table.column(3).search(statusValue).draw();
            updateActiveFilters();
        }
    });
    
    // Date filter
    $('#dateFilter').on('change', function() {
        const dateValue = $(this).val();
        if (table) {
            // Filter berdasarkan kolom tanggal (kolom ke-1, index 1)
            if (dateValue) {
                // Convert date format untuk search
                const formattedDate = new Date(dateValue).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short', 
                    year: 'numeric'
                });
                table.column(1).search(formattedDate).draw();
            } else {
                table.column(1).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // Update active filters display
    function updateActiveFilters() {
        const badges = [];
        const searchTerm = $('#liveSearch').val();
        const statusValue = $('#statusFilter').val();
        const dateValue = $('#dateFilter').val();
        
        if (searchTerm) {
            badges.push(`<span class="badge bg-primary text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1; min-width: 80px;">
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
        
        if (dateValue) {
            const formattedDate = new Date(dateValue).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long', 
                year: 'numeric'
            });
            badges.push(`<span class="badge bg-success text-white px-2 py-1" style="font-size: 0.85rem; display: inline-flex; align-items: center; line-height: 1;">
                <i class="fas fa-calendar me-1"></i>${formattedDate}
                <button type="button" class="btn-close btn-close-white ms-2" data-filter="date" style="font-size: 0.7rem; line-height: 1;"></button>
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
                if (table) table.column(3).search('').draw();
                break;
            case 'date':
                $('#dateFilter').val('');
                if (table) table.column(1).search('').draw();
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#statusFilter').val('');
        $('#dateFilter').val('');
        
        if (table) {
            table.search('').columns().search('').draw();
        }
        updateActiveFilters();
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
    });
});
</script>
@endpush