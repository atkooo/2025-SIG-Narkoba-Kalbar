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
    @php
        $statsData = [
            [
                'title' => 'Total Tersangka',
                'value' => $stats['total'] ?? 0,
                'icon' => 'fas fa-user-times',
                'iconColor' => 'linear-gradient(135deg, #8b5cf6, #7c3aed)'
            ],
            [
                'title' => 'Laki-laki',
                'value' => $stats['male'] ?? 0,
                'icon' => 'fas fa-male',
                'iconColor' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)'
            ],
            [
                'title' => 'Perempuan',
                'value' => $stats['female'] ?? 0,
                'icon' => 'fas fa-female',
                'iconColor' => 'linear-gradient(135deg, #ec4899, #be185d)'
            ],
            [
                'title' => 'Usia < 25',
                'value' => $stats['young'] ?? 0,
                'icon' => 'fas fa-child',
                'iconColor' => 'linear-gradient(135deg, #f59e0b, #d97706)'
            ]
        ];
    @endphp

    <x-page-layout 
        title="Manajemen Tersangka" 
        icon="fas fa-user-times"
        :breadcrumb="$breadcrumb ?? null"
        :stats="$statsData"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.suspects.create') }}" variant="primary" icon="fas fa-plus">
                Tambah Tersangka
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
                                <small class="text-muted">Find suspects easily using the filters below</small>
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
                    
                    <!-- Table Section -->
                    <div class="card-body pt-3">
                        @if($suspects->count() > 0)
                            <div class="table-responsive">
                                <table id="suspectsTable" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>NIK</th>
                                            <th>Umur</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Pekerjaan</th>
                                            <th>Kasus</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($suspects as $suspect)
                                            <tr>
                                                <td><strong>{{ $suspect->full_name }}</strong></td>
                                                <td><code>{{ $suspect->nik }}</code></td>
                                                <td>{{ $suspect->age }} thn</td>
                                                <td>
                                                    <span class="badge bg-{{ $suspect->gender == 'male' ? 'primary' : 'danger' }}">
                                                        {{ $suspect->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                                                    </span>
                                                </td>
                                                <td>{{ $suspect->occupation }}</td>
                                                <td>
                                                    @if($suspect->caseSuspects->count() > 0)
                                                        @foreach($suspect->caseSuspects as $index => $caseSuspect)
                                                            @if($index > 0)<br>@endif
                                                            <span class="badge bg-info me-1">
                                                                {{ $caseSuspect->case->case_number }}
                                                            </span>
                                                            <small class="text-muted">({{ $caseSuspect->role_in_case }})</small>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <x-action-group>
                                                        <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" class="btn btn-outline-success btn-sm">
                                                            <i class="fas fa-edit"></i>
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
        </x-slot>
    </x-page-layout>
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
    if ($('#suspectsTable').length) {
        table = $('#suspectsTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: "",
                searchPlaceholder: "Search in table...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ suspects",
                infoEmpty: "Showing 0 to 0 of 0 suspects",
                infoFiltered: "(filtered from _MAX_ total suspects)",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                emptyTable: "No suspects available in table"
            },
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            order: [[0, 'asc']],
            columnDefs: [
                { targets: [6], orderable: false }, // Action column
                { targets: [5], orderable: false }  // Case column (complex content)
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
    
    // Gender filter
    $('#genderFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(3).search('').draw();
            } else {
                const searchTerm = value === 'male' ? 'Laki-laki' : 'Perempuan';
                table.column(3).search(searchTerm).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Age filter
    $('#ageFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(2).search('').draw();
            } else {
                let searchPattern = '';
                switch(value) {
                    case '18-25':
                        searchPattern = '^(1[8-9]|2[0-5]) thn$';
                        break;
                    case '26-35':
                        searchPattern = '^(2[6-9]|3[0-5]) thn$';
                        break;
                    case '36-50':
                        searchPattern = '^(3[6-9]|4[0-9]|50) thn$';
                        break;
                    case '50+':
                        searchPattern = '^(5[0-9]|[6-9][0-9]|[1-9][0-9][0-9]) thn$';
                        break;
                }
                table.column(2).search(searchPattern, true, false).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Case filter
    $('#caseFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(5).search('').draw();
            } else if (value === 'has-case') {
                table.column(5).search('^(?!.*-).*$', true, false).draw(); // Not just "-"
            } else if (value === 'no-case') {
                table.column(5).search('^-$', true, false).draw(); // Exactly "-"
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
        
        // Gender filter
        const genderValue = $('#genderFilter').val();
        if (genderValue) {
            const genderText = genderValue === 'male' ? 'Laki-laki' : 'Perempuan';
            badges.push(`<span class="filter-badge">
                <span>Gender: ${genderText}</span>
                <button type="button" class="remove-filter" data-filter="gender">&times;</button>
            </span>`);
        }
        
        // Age filter
        const ageValue = $('#ageFilter').val();
        if (ageValue) {
            badges.push(`<span class="filter-badge">
                <span>Age: ${ageValue}</span>
                <button type="button" class="remove-filter" data-filter="age">&times;</button>
            </span>`);
        }
        
        // Case filter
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
    
    // Clear individual filters
    $(document).on('click', '[data-filter]', function() {
        const filterType = $(this).data('filter');
        
        switch(filterType) {
            case 'search':
                $('#liveSearch').val('');
                if (table) table.search('').draw();
                break;
            case 'gender':
                $('#genderFilter').val('');
                if (table) table.column(3).search('').draw();
                break;
            case 'age':
                $('#ageFilter').val('');
                if (table) table.column(2).search('').draw();
                break;
            case 'case':
                $('#caseFilter').val('');
                if (table) table.column(5).search('').draw();
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#genderFilter').val('');
        $('#ageFilter').val('');
        $('#caseFilter').val('');
        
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