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
                <!-- Advanced Search Form -->
                <div class="search-form mb-4">
                    <div class="card border-0 shadow-sm bg-gradient-light">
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
                            <form action="{{ route('dashboard.cases.index') }}" method="GET" class="needs-validation" novalidate>
                                <div class="row g-4">
                                    <!-- Search Input -->
                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                        <div class="form-floating">
                                            <input type="text" name="search" id="search" class="form-control" 
                                                   value="{{ request('search') }}" placeholder="No. kasus, lokasi, pelapor..."
                                                   style="height: 3.5rem;">
                                            <label for="search" class="fw-semibold">
                                                <i class="fas fa-search me-2 text-primary"></i>Kata Kunci Pencarian
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Status Filter -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="form-floating">
                                            <select name="status" id="status" class="form-select" style="height: 3.5rem;">
                                                <option value="">Pilih Status</option>
                                                <option value="dilaporkan" {{ request('status') == 'dilaporkan' ? 'selected' : '' }}>📋 Dilaporkan</option>
                                                <option value="investigasi" {{ request('status') == 'investigasi' ? 'selected' : '' }}>🔍 Investigasi</option>
                                                <option value="pengembangan" {{ request('status') == 'pengembangan' ? 'selected' : '' }}>📈 Pengembangan</option>
                                                <option value="kasasi" {{ request('status') == 'kasasi' ? 'selected' : '' }}>⚖️ Kasasi</option>
                                                <option value="ditutup" {{ request('status') == 'ditutup' ? 'selected' : '' }}>✅ Ditutup</option>
                                            </select>
                                            <label for="status" class="fw-semibold">
                                                <i class="fas fa-tasks me-2 text-primary"></i>Status Kasus
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Date Filter -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="form-floating">
                                            <input type="date" name="start_date" id="start_date" class="form-control" 
                                                   value="{{ request('start_date') }}" style="height: 3.5rem;">
                                            <label for="start_date" class="fw-semibold">
                                                <i class="fas fa-calendar me-2 text-primary"></i>Tanggal Kejadian
                                            </label>
                                        </div>
                                    </div>
                                    
                                   
                                </div>
                                
                                <!-- Active Filters Display -->
                                @if(request('search') || request('status') || request('start_date'))
                                <div class="mt-4 pt-3 border-top">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="text-muted fw-semibold me-2">Filter Aktif:</span>
                                        @if(request('search'))
                                        <span class="badge bg-primary text-white px-3 py-2">
                                            <i class="fas fa-search me-1"></i>{{ request('search') }}
                                            <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="ms-2 text-decoration-none text-white opacity-75">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </span>
                                        @endif
                                        @if(request('status'))
                                        <span class="badge bg-info text-white px-3 py-2">
                                            <i class="fas fa-tasks me-1"></i>{{ ucfirst(request('status')) }}
                                            <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" class="ms-2 text-decoration-none text-white opacity-75">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </span>
                                        @endif
                                        @if(request('start_date'))
                                        <span class="badge bg-success text-white px-3 py-2">
                                            <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}
                                            <a href="{{ request()->fullUrlWithQuery(['start_date' => null]) }}" class="ms-2 text-decoration-none text-white opacity-75">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
                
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
                            @forelse($cases as $case)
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
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <h5>Belum ada kasus</h5>
                                        <p>Mulai dengan menambahkan kasus pertama</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-slot>
    </x-page-layout>
@endsection

@push('styles')
<style>
/* Custom Search Form Styles */
.search-form .card {
    border-radius: 1rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    transition: all 0.3s ease;
}

.search-form .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

.search-form .form-floating > .form-control:focus ~ label,
.search-form .form-floating > .form-select:focus ~ label {
    color: var(--bs-primary);
    transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
}

.search-form .form-floating > label {
    padding: 1rem 0.75rem;
    color: #6c757d;
    transition: all 0.2s ease-in-out;
}

.search-form .form-control,
.search-form .form-select {
    border: 2px solid #e9ecef;
    border-radius: 0.75rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.search-form .form-control:focus,
.search-form .form-select:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-1px);
}

.search-form .btn {
    border-radius: 0.75rem;
    transition: all 0.3s ease;
}

/* Active Filters Badge Styles */
.search-form .badge {
    border-radius: 1rem;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s ease;
    border: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.search-form .badge:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.search-form .badge a {
    transition: all 0.2s ease;
}

.search-form .badge a:hover {
    transform: scale(1.1);
}

/* Header Icon Animation */
.search-form .bg-primary.bg-opacity-10 {
    transition: all 0.3s ease;
}

.search-form .card:hover .bg-primary.bg-opacity-10 {
    background-color: rgba(var(--bs-primary-rgb), 0.2) !important;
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
    // Check if table has proper structure before initializing DataTables
    if ($('#casesTable tbody tr').length === 0 || $('#casesTable tbody tr.empty-state').length > 0) {
        // Table is empty or has empty state, initialize with minimal configuration
        var table = $('#casesTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            responsive: true,
            autoWidth: false,
            destroy: true,
            searching: false, // Disable built-in search for empty tables
            paging: false, // Disable paging for empty tables
            info: false, // Disable info for empty tables
            language: {
                emptyTable: "Tidak ada data yang tersedia",
                zeroRecords: "Tidak ditemukan data yang sesuai"
            }
        });
    } else {
        // Initialize DataTables for cases table with full configuration
        var table = $('#casesTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[1, 'desc']], // Sort by date descending
            columnDefs: [
                { orderable: false, targets: -1 } // Disable sorting on action column
            ],
            responsive: true,
            autoWidth: false,
            destroy: true, // Allow reinitialization
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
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
    }

    // Enhanced search form interactions
    const searchForm = $('.search-form form');
    const submitBtn = searchForm.find('button[type="submit"]');
    
    // Add loading state to submit button and reinitialize DataTables after form submission
    searchForm.on('submit', function() {
        submitBtn.addClass('loading').prop('disabled', true);
        
        // Destroy existing DataTable before page reload
        if ($.fn.DataTable.isDataTable('#casesTable')) {
            table.destroy();
        }
        
        // Re-enable after 3 seconds (fallback)
        setTimeout(function() {
            submitBtn.removeClass('loading').prop('disabled', false);
        }, 3000);
    });
    
    // Auto-submit on status change
    $('#status').on('change', function() {
        if ($(this).val()) {
            searchForm.submit();
        }
    });
    
    // Auto-submit on date change
    $('#start_date').on('change', function() {
        if ($(this).val()) {
            searchForm.submit();
        }
    });
    
    // Clear individual filters
    $('.search-form .badge a').on('click', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        window.location.href = url;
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
            $('#search').focus();
        }
        
        // Escape to clear search
        if (e.key === 'Escape' && $('#search').is(':focus')) {
            $('#search').val('').focus();
        }
    });
    
    // Add tooltip to filter badges
    $('.search-form .badge').tooltip({
        title: 'Klik untuk menghapus filter',
        placement: 'top'
    });
});
</script>
@endpush