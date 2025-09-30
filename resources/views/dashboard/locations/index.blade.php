@extends('layouts.app')
@section('title', 'Manajemen Lokasi')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-map-marker-alt"></i> Lokasi
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Manajemen Lokasi" 
        icon="fas fa-map-marker-alt"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.locations.create') }}" variant="primary" icon="fas fa-plus">
                Tambah Lokasi
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Total Lokasi"
                :value="$stats['total'] ?? 0"
                icon="fas fa-map-marker-alt"
                icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Rumah"
                :value="$stats['rumah'] ?? 0"
                icon="fas fa-home"
                icon-color="linear-gradient(135deg, #10b981, #059669)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Kantor"
                :value="$stats['kantor'] ?? 0"
                icon="fas fa-building"
                icon-color="linear-gradient(135deg, #3b82f6, #2563eb)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Tempat Umum"
                :value="$stats['tempat_umum'] ?? 0"
                icon="fas fa-map"
                icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
            />
        </div>
        <div class="col-lg-4 col-md-4 mb-3">
            <x-stats-card 
                title="Dengan Koordinat"
                :value="$stats['with_coordinates'] ?? 0"
                icon="fas fa-crosshairs"
                icon-color="linear-gradient(135deg, #1f2937, #111827)"
            />
        </div>
    </div>

    <!-- Locations Table with Filters -->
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
                        <small class="text-muted">Find locations easily using the filters below</small>
                    </div>
                </div>
            </div>
        
            <div class="card-body pt-0">
                <div class="search-filters">
                    <div class="row g-4">
                        <!-- Primary Search Input -->
                        <div class="col-xl-3 col-lg-6 col-md-12">
                            <div class="form-floating">
                                <input type="text" id="liveSearch" class="form-control" 
                                       placeholder="Type to search locations..."
                                       style="height: 3.5rem;">
                                <label for="liveSearch" class="fw-semibold">
                                    <i class="fas fa-search me-2 text-primary"></i>Search...
                                </label>
                            </div>
                        </div>
                        
                        <!-- Advanced Search Input -->
                        <div class="col-xl-3 col-lg-6 col-md-12">
                            <div class="form-floating">
                                <input type="text" id="advancedSearch" class="form-control" 
                                       placeholder="Advanced search..."
                                       style="height: 3.5rem;">
                                <label for="advancedSearch" class="fw-semibold">
                                    <i class="fas fa-search-plus me-2 text-primary"></i>Advanced Search...
                                </label>
                            </div>
                        </div>
                        
                        <!-- Location Type Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="locationTypeFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Types</option>
                                    <option value="rumah">🏠 Rumah</option>
                                    <option value="kantor">🏢 Kantor</option>
                                    <option value="tempat_umum">🏛️ Tempat Umum</option>
                                    <option value="lainnya">📍 Lainnya</option>
                                </select>
                                <label for="locationTypeFilter" class="fw-semibold">
                                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>Location Type
                                </label>
                            </div>
                        </div>
                        
                        <!-- Province Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="provinceFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Provinces</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province }}">{{ $province }}</option>
                                    @endforeach
                                </select>
                                <label for="provinceFilter" class="fw-semibold">
                                    <i class="fas fa-map me-2 text-primary"></i>Province Filter
                                </label>
                            </div>
                        </div>
                        
                        <!-- Coordinate Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="coordinateFilter" class="form-select" style="height: 3.5rem;">
                                    <option value="">All Locations</option>
                                    <option value="has-coordinates">Has Coordinates</option>
                                    <option value="no-coordinates">No Coordinates</option>
                                </select>
                                <label for="coordinateFilter" class="fw-semibold">
                                    <i class="fas fa-crosshairs me-2 text-primary"></i>Coordinates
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
                @if($locations->count() > 0)
                    <div class="table-responsive">
                        <table id="locationsTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID Lokasi</th>
                                    <th>Nama Lokasi</th>
                                    <th>Tipe</th>
                                    <th>Alamat</th>
                                    <th>Provinsi</th>
                                    <th>Koordinat</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($locations as $location)
                                    <tr>
                                        <td><strong>#{{ $location->location_id }}</strong></td>
                                        <td><strong>{{ $location->location_name }}</strong></td>
                                        <td>
                                            @php
                                                $typeColors = [
                                                    'rumah' => 'success',
                                                    'kantor' => 'info',
                                                    'tempat_umum' => 'warning',
                                                    'lainnya' => 'secondary'
                                                ];
                                                $typeLabels = [
                                                    'rumah' => '🏠 Rumah',
                                                    'kantor' => '🏢 Kantor',
                                                    'tempat_umum' => '🏛️ Tempat Umum',
                                                    'lainnya' => '📍 Lainnya'
                                                ];
                                            @endphp
                                            <x-modern-badge variant="{{ $typeColors[$location->location_type] ?? 'secondary' }}">
                                                {{ $typeLabels[$location->location_type] ?? ucfirst($location->location_type) }}
                                            </x-modern-badge>
                                        </td>
                                        <td>{{ Str::limit($location->address, 30) }}</td>
                                        <td>{{ Str::limit($location->province ?? 'N/A', 20) }}</td>
                                        <td>
                                            @if($location->latitude && $location->longitude)
                                                <small class="text-muted">{{ $location->latitude }}, {{ $location->longitude }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($location->latitude && $location->longitude)
                                                <x-modern-badge variant="success">Aktif</x-modern-badge>
                                            @else
                                                <x-modern-badge variant="warning">Belum Lengkap</x-modern-badge>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <x-action-group>
                                                <a href="{{ route('dashboard.locations.show', $location->location_id) }}" 
                                                   class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('dashboard.locations.edit', $location->location_id) }}" 
                                                   class="btn btn-outline-success btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="https://maps.google.com/?q={{ $location->latitude }},{{ $location->longitude }}" 
                                                   target="_blank" class="btn btn-outline-info btn-sm" title="Lihat di Maps">
                                                    <i class="fas fa-map"></i>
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
                            <i class="fas fa-map-marker-alt text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
            </div>
                        <h5 class="text-muted mb-2">No locations yet</h5>
                        <p class="text-muted mb-4">Start by adding your first location or adjust your search filters</p>
                        <x-modern-button href="{{ route('dashboard.locations.create') }}" variant="primary" icon="fas fa-plus">
                            Add New Location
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
    if ($('#locationsTable').length) {
        try {
            table = $('#locationsTable').DataTable({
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
            searching: true, // Enable built-in search for live filtering
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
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
    
    // Advanced search functionality
    $('#advancedSearch').on('keyup', function() {
        const searchValue = this.value;
        if (table) {
            // Advanced search across multiple columns
            if (searchValue === '') {
                table.search('').draw();
            } else {
                // Search in name, address, and province columns
                const searchPattern = searchValue;
                table.columns([1, 3, 4]).search(searchPattern).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Location Type filter
    $('#locationTypeFilter').on('change', function() {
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
    
    // Province filter
    $('#provinceFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(4).search('').draw();
            } else {
                table.column(4).search(value).draw();
            }
        }
        updateActiveFilters();
    });
    
    // Coordinate filter
    $('#coordinateFilter').on('change', function() {
        const value = this.value;
        if (table) {
            if (value === '') {
                table.column(5).search('').draw();
            } else if (value === 'has-coordinates') {
                table.column(5).search('^(?!.*-).*$', true, false).draw(); // Not just "-"
            } else if (value === 'no-coordinates') {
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
        
        // Advanced search filter
        const advancedSearchValue = $('#advancedSearch').val();
        if (advancedSearchValue) {
            badges.push(`<span class="filter-badge">
                <span>Advanced: "${advancedSearchValue}"</span>
                <button type="button" class="remove-filter" data-filter="advancedSearch">&times;</button>
            </span>`);
        }
        
        // Location Type filter
        const locationTypeValue = $('#locationTypeFilter').val();
        if (locationTypeValue) {
            const typeText = {
                'rumah': '🏠 Rumah',
                'kantor': '🏢 Kantor',
                'tempat_umum': '🏛️ Tempat Umum',
                'lainnya': '📍 Lainnya'
            }[locationTypeValue] || locationTypeValue;
            badges.push(`<span class="filter-badge">
                <span>Type: ${typeText}</span>
                <button type="button" class="remove-filter" data-filter="locationType">&times;</button>
            </span>`);
        }
        
        // Province filter
        const provinceValue = $('#provinceFilter').val();
        if (provinceValue) {
            badges.push(`<span class="filter-badge">
                <span>Province: ${provinceValue}</span>
                <button type="button" class="remove-filter" data-filter="province">&times;</button>
            </span>`);
        }
        
        // Coordinate filter
        const coordinateValue = $('#coordinateFilter').val();
        if (coordinateValue) {
            const coordinateText = {
                'has-coordinates': 'Has Coordinates',
                'no-coordinates': 'No Coordinates'
            }[coordinateValue] || coordinateValue;
            badges.push(`<span class="filter-badge">
                <span>Coordinates: ${coordinateText}</span>
                <button type="button" class="remove-filter" data-filter="coordinate">&times;</button>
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
            case 'advancedSearch':
                $('#advancedSearch').val('');
                if (table) table.columns([1, 3, 4]).search('').draw();
                break;
            case 'locationType':
                $('#locationTypeFilter').val('');
                if (table) table.column(2).search('').draw();
                break;
            case 'province':
                $('#provinceFilter').val('');
                if (table) table.column(4).search('').draw();
                break;
            case 'coordinate':
                $('#coordinateFilter').val('');
                if (table) table.column(5).search('').draw();
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#advancedSearch').val('');
        $('#locationTypeFilter').val('');
        $('#provinceFilter').val('');
        $('#coordinateFilter').val('');
        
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
        
        // Ctrl/Cmd + Shift + K to focus advanced search
        if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'K') {
            e.preventDefault();
            $('#advancedSearch').focus();
        }
        
        // Escape to clear search
        if (e.key === 'Escape' && ($('#liveSearch').is(':focus') || $('#advancedSearch').is(':focus'))) {
            if ($('#liveSearch').is(':focus')) {
                $('#liveSearch').val('');
                if (table) table.search('').draw();
            } else if ($('#advancedSearch').is(':focus')) {
                $('#advancedSearch').val('');
                if (table) table.columns([1, 3, 4]).search('').draw();
            }
            updateActiveFilters();
        }
    });
});
</script>
@endpush