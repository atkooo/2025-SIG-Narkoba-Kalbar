@extends('layouts.app')
@section('title', 'Manajemen Tersangka')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-user-times"></i> Tersangka
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Manajemen Tersangka" 
        icon="fas fa-user-times"
    >
        <x-slot name="actions">
            <div class="d-flex gap-2 align-items-center">
                <!-- Bulk Actions -->
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-danger btn-sm" id="bulkDeleteBtn" disabled>
                        <i class="fas fa-trash me-1"></i>Hapus Terpilih
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" id="bulkExportBtn" disabled>
                        <i class="fas fa-file-pdf me-1"></i>Export Terpilih
                    </button>
                </div>
                
                <!-- Separator -->
                <div class="vr"></div>
                
                <!-- Export Actions -->
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-1"></i>Export Semua
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('dashboard.suspects.export') }}">
                            <i class="fas fa-file-pdf me-2"></i>Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard.suspects.export', ['gender' => 'laki-laki']) }}">
                            <i class="fas fa-male me-2"></i>Export Laki-laki
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard.suspects.export', ['gender' => 'perempuan']) }}">
                            <i class="fas fa-female me-2"></i>Export Perempuan
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard.suspects.export', ['age_range' => 'young']) }}">
                            <i class="fas fa-child me-2"></i>Export Usia < 25
                        </a></li>
                    </ul>
                </div>
                
                <!-- Primary Action -->
                <x-modern-button href="{{ route('dashboard.suspects.create') }}" variant="primary" icon="fas fa-plus">
                    Tambah Tersangka
                </x-modern-button>
            </div>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Total Tersangka"
                    :value="$stats['total'] ?? 0"
                    icon="fas fa-user-times"
                    icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
                    change="Semua tersangka terdaftar"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Laki-laki"
                    :value="$stats['male'] ?? 0"
                    icon="fas fa-male"
                    icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
                    change="Tersangka laki-laki"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Perempuan"
                    :value="$stats['female'] ?? 0"
                    icon="fas fa-female"
                    icon-color="linear-gradient(135deg, #ec4899, #be185d)"
                    change="Tersangka perempuan"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Usia < 25"
                    :value="$stats['young'] ?? 0"
                    icon="fas fa-child"
                    icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
                    change="Tersangka usia muda"
                    change-type="neutral"
                />
            </div>
        </div>
    </div>

    <!-- Content Section -->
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
                                <small class="text-muted">Find suspects easily using the filters below</small>
                            </div>
                        </div>
                    </div>
                
                    <div class="card-body pt-0">
                        <!-- Select All Checkbox -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllSuspects">
                                    <label class="form-check-label fw-semibold" for="selectAllSuspects">
                                        <i class="fas fa-check-square me-2 text-primary"></i>Pilih Semua Tersangka
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="search-filters">
                            <div class="row g-4">
                                <!-- Search Input -->
                                <div class="col-xl-4 col-lg-6 col-md-12">
                                    <div class="form-floating">
                                        <input type="text" id="liveSearch" class="form-control" 
                                               placeholder="Type to search suspects..."
                                               style="height: 3.5rem;">
                                        <label for="liveSearch" class="fw-semibold">
                                            <i class="fas fa-search me-2 text-primary"></i>Search...
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Gender Filter -->
                                <div class="col-xl-3 col-lg-6 col-md-6">
                                    <div class="form-floating">
                                        <select id="genderFilter" class="form-select" style="height: 3.5rem;">
                                            <option value="">All Gender</option>
                                            <option value="male">♂ Laki-laki</option>
                                            <option value="female">♀ Perempuan</option>
                                        </select>
                                        <label for="genderFilter" class="fw-semibold">
                                            <i class="fas fa-venus-mars me-2 text-primary"></i>Gender Filter
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Age Filter -->
                                <div class="col-xl-3 col-lg-6 col-md-6">
                                    <div class="form-floating">
                                        <select id="ageFilter" class="form-select" style="height: 3.5rem;">
                                            <option value="">All Ages</option>
                                            <option value="18-25">18-25 tahun</option>
                                            <option value="26-35">26-35 tahun</option>
                                            <option value="36-50">36-50 tahun</option>
                                            <option value="50+">50+ tahun</option>
                                        </select>
                                        <label for="ageFilter" class="fw-semibold">
                                            <i class="fas fa-birthday-cake me-2 text-primary"></i>Age Filter
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Case Filter -->
                                <div class="col-xl-2 col-lg-6 col-md-6">
                                    <div class="form-floating">
                                        <select id="caseFilter" class="form-select" style="height: 3.5rem;">
                                            <option value="">All Cases</option>
                                            <option value="has-case">Has Case</option>
                                            <option value="no-case">No Case</option>
                                        </select>
                                        <label for="caseFilter" class="fw-semibold">
                                            <i class="fas fa-clipboard-list me-2 text-primary"></i>Case Status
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
                    
                    <!-- Card Grid Section -->
                    <div class="card-body pt-3">
                        @if($suspects->count() > 0)
                            <div id="suspectsGrid" class="row g-4">
                                        @foreach($suspects as $suspect)
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 suspect-card" 
                                         data-name="{{ strtolower($suspect->full_name) }}"
                                         data-gender="{{ $suspect->gender }}"
                                         data-age="{{ $suspect->age }}"
                                         data-cases="{{ $suspect->caseSuspects->count() > 0 ? 'has-case' : 'no-case' }}">
                                        <div class="card h-100 border-0 shadow-sm hover-card">
                                            <div class="card-body">
                                                <!-- Bulk Selection Checkbox -->
                                                <div class="form-check position-absolute" style="top: 15px; right: 15px;">
                                                    <input class="form-check-input suspect-checkbox" type="checkbox" 
                                                           value="{{ $suspect->suspect_id }}" 
                                                           id="suspect_{{ $suspect->suspect_id }}">
                                                    <label class="form-check-label" for="suspect_{{ $suspect->suspect_id }}">
                                                        <span class="visually-hidden">Pilih tersangka</span>
                                                    </label>
                                                </div>
                                                
                                                <!-- Header with Avatar and Name -->
                                                <div class="d-flex align-items-start mb-3">
                                                    <div class="flex-shrink-0">
                                                        <div class="suspect-avatar bg-{{ $suspect->gender == 'male' ? 'primary' : 'danger' }} text-white rounded-circle d-flex align-items-center justify-content-center">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="card-title mb-1 fw-bold text-dark">{{ $suspect->full_name }}</h6>
                                                        <p class="text-muted small mb-0">
                                                            <i class="fas fa-id-card me-1"></i>{{ $suspect->nik }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Details Grid -->
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <div class="detail-item">
                                                            <small class="text-muted d-block">Umur</small>
                                                            <span class="fw-semibold">{{ $suspect->age }} thn</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="detail-item">
                                                            <small class="text-muted d-block">Jenis Kelamin</small>
                                                            <span class="badge bg-{{ $suspect->gender == 'male' ? 'primary' : 'danger' }} badge-sm">
                                                        {{ $suspect->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                                                    </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Occupation -->
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Pekerjaan</small>
                                                    <span class="fw-semibold">{{ $suspect->occupation }}</span>
                                                </div>

                                                <!-- Cases -->
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Kasus</small>
                                                    @if($suspect->caseSuspects->count() > 0)
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach($suspect->caseSuspects as $caseSuspect)
                                                                <span class="badge bg-info badge-sm">
                                                                {{ $caseSuspect->case->case_number }}
                                                            </span>
                                                            @endforeach
                                                        </div>
                                                        <small class="text-muted">
                                                            @foreach($suspect->caseSuspects as $index => $caseSuspect)
                                                                @if($index > 0), @endif{{ $caseSuspect->role_in_case }}
                                                        @endforeach
                                                        </small>
                                                    @else
                                                        <span class="text-muted">Tidak ada kasus</span>
                                                    @endif
                                                </div>

                                                <!-- Actions -->
                                                <div class="d-flex gap-2 pt-2 border-top">
                                                    <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" 
                                                       class="btn btn-outline-primary btn-sm flex-fill">
                                                        <i class="fas fa-eye me-1"></i>Detail
                                                    </a>
                                                    <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" 
                                                       class="btn btn-outline-success btn-sm flex-fill">
                                                        <i class="fas fa-edit me-1"></i>Edit
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm flex-fill"
                                                            onclick="confirmDeleteSuspect('{{ $suspect->suspect_id }}', '{{ $suspect->full_name }}')">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                <nav aria-label="Suspects pagination">
                                    <ul class="pagination pagination-sm">
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                        <li class="page-item active">
                                            <span class="page-link">1</span>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">2</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">3</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        @else
                            <!-- Empty State Display -->
                            <div class="empty-state-container text-center py-5">
                                <div class="empty-state-icon mb-3">
                                    <i class="fas fa-user-times text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                                </div>
                                <h5 class="text-muted mb-2">No suspects yet</h5>
                                <p class="text-muted mb-4">Start by adding your first suspect or adjust your search filters</p>
                                <x-modern-button href="{{ route('dashboard.suspects.create') }}" variant="primary" icon="fas fa-plus">
                                    Add New Suspect
                                </x-modern-button>
                            </div>
                        @endif
                    </div>
                </div>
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
    
    /* Card-based Layout Styles */
    .suspect-card {
        transition: all 0.3s ease;
    }
    
    .suspect-card:hover {
        transform: translateY(-2px);
    }
    
    .hover-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef !important;
    }
    
    .hover-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        border-color: #0d6efd !important;
    }
    
    .suspect-avatar {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    
    .detail-item {
        padding: 0.5rem;
        background: rgba(0,0,0,0.02);
        border-radius: 0.375rem;
        border-left: 3px solid #0d6efd;
    }
    
    .badge-sm {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    
    /* Grid Responsive */
    @media (max-width: 768px) {
        .suspect-card {
            margin-bottom: 1rem;
        }
        
        .suspect-avatar {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }
    
    /* Filter and Search Styles for Cards */
    .suspect-card.hidden {
        display: none !important;
    }
    
    .suspect-card.fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Modern Pagination Styles */
    .pagination {
        margin-top: 1.5rem;
        justify-content: center;
    }

    .pagination .page-link {
        border: 1px solid #e3e6f0;
        border-radius: 0.5rem;
        margin: 0 3px;
        padding: 0.5rem 0.75rem;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fc 100%);
        color: #5a5c69;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        text-decoration: none;
    }

    .pagination .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        text-decoration: none;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white !important;
        border-color: #667eea;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .pagination .page-item.disabled .page-link {
        background: #f8f9fc;
        color: #adb5bd;
        border-color: #e3e6f0;
        cursor: not-allowed;
    }

    .pagination .page-item.disabled .page-link:hover {
        background: #f8f9fc;
        color: #adb5bd;
        transform: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Pagination Info */
    .pagination-info {
        text-align: center;
        margin-bottom: 1rem;
        padding: 0.75rem 1rem;
        background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
        border-radius: 0.5rem;
        border: 1px solid #e3e6f0;
        color: #5a5c69;
        font-weight: 500;
        font-size: 0.875rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .pagination .page-link {
            padding: 0.375rem 0.5rem;
            font-size: 0.875rem;
            margin: 0 1px;
        }
        
        .pagination-info {
            font-size: 0.8rem;
            padding: 0.5rem 0.75rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let allCards = $('.suspect-card');
    let visibleCards = allCards;
    let currentPage = 1;
    let cardsPerPage = 9; 
    
    
    function initializeCards() {
        updateCardDisplay();
    }
    
    
    function updateCardDisplay() {
        const startIndex = (currentPage - 1) * cardsPerPage;
        const endIndex = startIndex + cardsPerPage;
        
        // Remove fade-in class from all cards first
        allCards.removeClass('fade-in');
        
        allCards.hide();
        visibleCards.slice(startIndex, endIndex).show().addClass('fade-in');
        
        updatePagination();
    }
    
    
    function updatePagination() {
        const totalPages = Math.ceil(visibleCards.length / cardsPerPage);
        const pagination = $('.pagination');
        
        if (totalPages <= 1) {
            pagination.hide();
            return;
        }
        
        pagination.show();
        
        let paginationHtml = '';
        
        
        if (currentPage > 1) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage - 1}"><i class="fas fa-angle-left"></i> Previous</a></li>`;
        } else {
            paginationHtml += `<li class="page-item disabled"><span class="page-link"><i class="fas fa-angle-left"></i> Previous</span></li>`;
        }
        
        
        const maxVisiblePages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
        
        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }
        
        if (startPage > 1) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
            if (startPage > 2) {
                paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
        }
        
        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                paginationHtml += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
            }
        }
        
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
        }
        
        
        if (currentPage < totalPages) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage + 1}">Next <i class="fas fa-angle-right"></i></a></li>`;
        } else {
            paginationHtml += `<li class="page-item disabled"><span class="page-link">Next <i class="fas fa-angle-right"></i></span></li>`;
        }
        
        pagination.html(paginationHtml);
        
        
        updatePaginationInfo();
    }
    
    
    function updatePaginationInfo() {
        const startIndex = (currentPage - 1) * cardsPerPage + 1;
        const endIndex = Math.min(currentPage * cardsPerPage, visibleCards.length);
        const totalItems = visibleCards.length;
        
        // Remove existing pagination info to prevent stacking
        $('.pagination-info').remove();
        
        let infoHtml = `
            <div class="pagination-info">
                <i class="fas fa-info-circle text-primary me-2"></i>
                Showing ${startIndex} to ${endIndex} of ${totalItems} suspects
                <small class="d-block text-muted mt-1">Page ${currentPage} of ${Math.ceil(totalItems / cardsPerPage)}</small>
            </div>
        `;
        
        $('.pagination').before(infoHtml);
    }
    
    
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const page = parseInt($(this).data('page'));
        if (page && page !== currentPage) {
            currentPage = page;
            updateCardDisplay();
        }
    });
    
    
    initializeCards();
    
    
    $('#liveSearch').on('keyup', function() {
        filterCards();
        updateActiveFilters();
    });
    
    
    $('#genderFilter').on('change', function() {
        filterCards();
        updateActiveFilters();
    });
    
    
    $('#ageFilter').on('change', function() {
        filterCards();
        updateActiveFilters();
    });
    
    
    $('#caseFilter').on('change', function() {
        filterCards();
        updateActiveFilters();
    });
    
    
    function filterCards() {
        const searchTerm = $('#liveSearch').val().toLowerCase();
        const genderFilter = $('#genderFilter').val();
        const ageFilter = $('#ageFilter').val();
        const caseFilter = $('#caseFilter').val();
        
        visibleCards = allCards.filter(function() {
            const $card = $(this);
            const name = $card.data('name') || '';
            const gender = $card.data('gender') || '';
            const age = parseInt($card.data('age')) || 0;
            const cases = $card.data('cases') || '';
            
            
            if (searchTerm && !name.includes(searchTerm)) {
                return false;
            }
            
            
            if (genderFilter && gender !== genderFilter) {
                return false;
            }
            
            
            if (ageFilter) {
                switch(ageFilter) {
                    case '18-25':
                        if (age < 18 || age > 25) return false;
                        break;
                    case '26-35':
                        if (age < 26 || age > 35) return false;
                        break;
                    case '36-50':
                        if (age < 36 || age > 50) return false;
                        break;
                    case '50+':
                        if (age < 50) return false;
                        break;
                }
            }
    
    
            if (caseFilter && cases !== caseFilter) {
                return false;
            }
            
            return true;
        });
        
        currentPage = 1; 
        updateCardDisplay();
    }
    
    
    function updateActiveFilters() {
        const activeFiltersDiv = $('#activeFilters');
        const filterBadgesDiv = $('#filterBadges');
        const badges = [];
        
        
        const searchValue = $('#liveSearch').val();
        if (searchValue) {
            badges.push(`<span class="filter-badge">
                <span>Search: "${searchValue}"</span>
                <button type="button" class="remove-filter" data-filter="search">&times;</button>
            </span>`);
        }
        
        
        const genderValue = $('#genderFilter').val();
        if (genderValue) {
            const genderText = genderValue === 'male' ? 'Laki-laki' : 'Perempuan';
            badges.push(`<span class="filter-badge">
                <span>Gender: ${genderText}</span>
                <button type="button" class="remove-filter" data-filter="gender">&times;</button>
            </span>`);
        }
        
        
        const ageValue = $('#ageFilter').val();
        if (ageValue) {
            badges.push(`<span class="filter-badge">
                <span>Age: ${ageValue}</span>
                <button type="button" class="remove-filter" data-filter="age">&times;</button>
            </span>`);
        }
        
        
        const caseValue = $('#caseFilter').val();
        if (caseValue) {
            const caseText = caseValue === 'has-case' ? 'Has Case' : 'No Case';
            badges.push(`<span class="filter-badge">
                <span>Case: ${caseText}</span>
                <button type="button" class="remove-filter" data-filter="case">&times;</button>
            </span>`);
        }
        
        if (badges.length > 0) {
            filterBadgesDiv.html(badges.join(' '));
            activeFiltersDiv.show();
        } else {
            activeFiltersDiv.hide();
        }
    }
    
    
    $(document).on('click', '[data-filter]', function() {
        const filterType = $(this).data('filter');
        
        switch(filterType) {
            case 'search':
                $('#liveSearch').val('');
                break;
            case 'gender':
                $('#genderFilter').val('');
                break;
            case 'age':
                $('#ageFilter').val('');
                break;
            case 'case':
                $('#caseFilter').val('');
                break;
        }
        filterCards();
        updateActiveFilters();
    });
    
    
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#genderFilter').val('');
        $('#ageFilter').val('');
        $('#caseFilter').val('');
        
        filterCards();
        updateActiveFilters();
    });
    
    
    $('.search-filters .form-control, .search-filters .form-select').on('focus', function() {
        $(this).closest('.form-floating').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.form-floating').removeClass('focused');
    });
    
    
    $(document).on('keydown', function(e) {
        
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            $('#liveSearch').focus();
        }
        
        
        if (e.key === 'Escape' && $('#liveSearch').is(':focus')) {
            $('#liveSearch').val('');
            filterCards();
            updateActiveFilters();
        }
    });

    
    let selectedSuspects = [];
    
    
    $(document).on('change', '.suspect-checkbox', function() {
        const suspectId = $(this).val();
        const isChecked = $(this).is(':checked');
        
        if (isChecked) {
            if (!selectedSuspects.includes(suspectId)) {
                selectedSuspects.push(suspectId);
            }
        } else {
            selectedSuspects = selectedSuspects.filter(id => id !== suspectId);
        }
        
        updateBulkButtons();
        updateSelectAllCheckbox();
    });
    
    
    $('#selectAllSuspects').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.suspect-checkbox').prop('checked', isChecked);
        
        if (isChecked) {
            selectedSuspects = $('.suspect-checkbox').map(function() {
                return $(this).val();
            }).get();
        } else {
            selectedSuspects = [];
        }
        
        updateBulkButtons();
    });
    
    
    function updateSelectAllCheckbox() {
        const totalCheckboxes = $('.suspect-checkbox').length;
        const checkedCheckboxes = $('.suspect-checkbox:checked').length;
        
        if (checkedCheckboxes === 0) {
            $('#selectAllSuspects').prop('indeterminate', false).prop('checked', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#selectAllSuspects').prop('indeterminate', false).prop('checked', true);
        } else {
            $('#selectAllSuspects').prop('indeterminate', true);
        }
    }
    
    
    function updateBulkButtons() {
        const hasSelection = selectedSuspects.length > 0;
        $('#bulkDeleteBtn').prop('disabled', !hasSelection);
        $('#bulkExportBtn').prop('disabled', !hasSelection);
        
        if (hasSelection) {
            $('#bulkDeleteBtn').text(`Hapus Terpilih (${selectedSuspects.length})`);
            $('#bulkExportBtn').text(`Export Terpilih (${selectedSuspects.length})`);
        } else {
            $('#bulkDeleteBtn').text('Hapus Terpilih');
            $('#bulkExportBtn').text('Export Terpilih');
        }
    }
    
    
    $('#bulkDeleteBtn').on('click', function() {
        if (selectedSuspects.length === 0) return;
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: `Apakah Anda yakin ingin menghapus ${selectedSuspects.length} tersangka?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                performBulkAction('delete');
            }
        });
    });
    
    
    $('#bulkExportBtn').on('click', function() {
        if (selectedSuspects.length === 0) return;
        performBulkAction('export');
    });
    
    
    function performBulkAction(action) {
        const form = $('<form>', {
            method: 'POST',
            action: '{{ route("dashboard.suspects.bulk-action") }}'
        });
        
        form.append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: '{{ csrf_token() }}'
        }));
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'action',
            value: action
        }));
        
        selectedSuspects.forEach(function(suspectId) {
            form.append($('<input>', {
                type: 'hidden',
                name: 'suspect_ids[]',
                value: suspectId
            }));
        });
        
        $('body').append(form);
        form.submit();
    }
    
    
    window.confirmDeleteSuspect = function(suspectId, suspectName) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: `Apakah Anda yakin ingin menghapus tersangka "${suspectName}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("dashboard.suspects.destroy", ":id") }}'.replace(':id', suspectId)
                });
                
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));
                
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_method',
                    value: 'DELETE'
                }));
                
                $('body').append(form);
                form.submit();
            }
        });
    };
});
</script>
@endpush
