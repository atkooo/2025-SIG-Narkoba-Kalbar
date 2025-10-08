@extends('layouts.app')
@section('title', 'Manajemen Role')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-user-shield"></i> Role Management
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Manajemen Role" 
        icon="fas fa-user-shield"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.roles.create') }}" variant="primary" icon="fas fa-plus">
                Role Baru
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Role Statistics -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Total Role"
                    :value="$roles->total()"
                    icon="fas fa-user-shield"
                    icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
                    change="Semua role yang tersedia"
                    change-type="neutral"
                />
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Role Aktif"
                    :value="$roles->where('is_active', true)->count()"
                    icon="fas fa-check-circle"
                    icon-color="linear-gradient(135deg, #10b981, #059669)"
                    change="Role yang sedang aktif"
                    change-type="positive"
                />
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Role Nonaktif"
                    :value="$roles->where('is_active', false)->count()"
                    icon="fas fa-times-circle"
                    icon-color="linear-gradient(135deg, #ef4444, #dc2626)"
                    change="Role yang dinonaktifkan"
                    change-type="negative"
                />
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Total Permission"
                    :value="\App\Models\Permission::count()"
                    icon="fas fa-key"
                    icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
                    change="Semua permission tersedia"
                    change-type="neutral"
                />
            </div>
        </div>
    </div>

    <!-- Roles Table with Filters -->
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
                        <small class="text-muted">Find roles easily using the filters below</small>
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
                                       placeholder="Search roles..." style="height: 3rem;">
                                <label for="liveSearch" class="fw-semibold">
                                    <i class="fas fa-search me-1 text-primary"></i>Search Roles
                                </label>
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="statusFilter" class="form-select" style="height: 3rem;">
                                    <option value="">All Status</option>
                                    <option value="Aktif">Active</option>
                                    <option value="Nonaktif">Inactive</option>
                                </select>
                                <label for="statusFilter" class="fw-semibold">
                                    <i class="fas fa-toggle-on me-1 text-success"></i>Status
                                </label>
                            </div>
                        </div>
                        
                        <!-- Permission Count Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="permissionFilter" class="form-select" style="height: 3rem;">
                                    <option value="">All Permissions</option>
                                    <option value="0">No Permissions</option>
                                    <option value="1-5">1-5 Permissions</option>
                                    <option value="6-10">6-10 Permissions</option>
                                    <option value="11+">11+ Permissions</option>
                                </select>
                                <label for="permissionFilter" class="fw-semibold">
                                    <i class="fas fa-key me-1 text-warning"></i>Permissions
                                </label>
                            </div>
                        </div>
                        
                        <!-- User Count Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <select id="userFilter" class="form-select" style="height: 3rem;">
                                    <option value="">All Users</option>
                                    <option value="0">No Users</option>
                                    <option value="1-5">1-5 Users</option>
                                    <option value="6-10">6-10 Users</option>
                                    <option value="11+">11+ Users</option>
                                </select>
                                <label for="userFilter" class="fw-semibold">
                                    <i class="fas fa-users me-1 text-info"></i>Users
                                </label>
                            </div>
                        </div>
                        
                        <!-- Date Range Filter -->
                        <div class="col-xl-2 col-lg-6 col-md-6">
                            <div class="form-floating">
                                <input type="date" id="dateFromFilter" class="form-control date-range-input" 
                                       style="height: 3rem;">
                                <label for="dateFromFilter" class="fw-semibold">
                                    <i class="fas fa-calendar-plus me-1 text-success"></i>From Date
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
                
                <!-- Table Section -->
                <div class="card-body pt-3">
            @if($roles->count() > 0)
                <div class="table-responsive">
                            <table id="rolesTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Display Name</th>
                                <th>Permissions</th>
                                <th>Users</th>
                                <th>Status</th>
                                        <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                                    <div class="role-avatar me-3">
                                                        <i class="fas fa-user-shield"></i>
                                            </div>
                                            <div>
                                                        <strong class="role-name">{{ $role->name }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                                <span class="display-name">{{ $role->display_name }}</span>
                                    </td>
                                    <td>
                                                <span class="badge bg-primary rounded-pill">
                                                    <i class="fas fa-key me-1"></i>
                                                    {{ $role->permissions->count() }}
                                        </span>
                                    </td>
                                    <td>
                                                <span class="badge bg-secondary rounded-pill">
                                                    <i class="fas fa-users me-1"></i>
                                                    {{ $role->users->count() }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($role->is_active)
                                                    <span class="badge bg-success rounded-pill">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Aktif
                                            </span>
                                        @else
                                                    <span class="badge bg-danger rounded-pill">
                                                        <i class="fas fa-times-circle me-1"></i>
                                                        Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                                <small class="text-muted">{{ $role->created_at->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('dashboard.roles.show', $role) }}" 
                                               class="btn btn-outline-info btn-sm" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.roles.edit', $role) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                                       title="Edit Role">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('dashboard.roles.toggle-status', $role) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-outline-{{ $role->is_active ? 'danger' : 'success' }} btn-sm"
                                                                title="{{ $role->is_active ? 'Nonaktifkan Role' : 'Aktifkan Role' }}"
                                                                onclick="return confirm('{{ $role->is_active ? 'Nonaktifkan' : 'Aktifkan' }} role ini?')">
                                                    <i class="fas fa-{{ $role->is_active ? 'times' : 'check' }}"></i>
                                                </button>
                                            </form>
                                            @if($role->users->count() == 0)
                                                <form action="{{ route('dashboard.roles.destroy', $role) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger btn-sm" 
                                                                    title="Hapus Role">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-shield fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada role</h5>
                    <p class="text-muted">Mulai dengan membuat role pertama Anda.</p>
                    <a href="{{ route('dashboard.roles.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Role Pertama
                    </a>
                </div>
            @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
/* Modern Table Container */
.modern-table {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Card Styling */
.card.bg-gradient-light {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
}

/* Filter Section */
.search-filters {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.form-floating {
    position: relative;
}

.form-floating.focused .form-control,
.form-floating.focused .form-select {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Table Styling */
.table {
    margin-bottom: 0;
}

.table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    border: none;
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f1f3f4;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.table tbody td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border: none;
}

/* Role Avatar */
.role-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.role-name {
    color: #2d3748;
    font-size: 1rem;
    font-weight: 600;
}

.display-name {
    color: #4a5568;
    font-weight: 500;
}

.description-text {
    color: #718096;
    line-height: 1.4;
}

/* Badge Enhancements */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.5rem 0.75rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.badge.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.badge.bg-success {
    background: linear-gradient(135deg, #48bb78 0%, #38a169 100%) !important;
}

.badge.bg-danger {
    background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%) !important;
}

.badge.bg-secondary {
    background: linear-gradient(135deg, #a0aec0 0%, #718096 100%) !important;
}

/* Action Group Styling */
.action-group {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.action-group .btn {
    border-radius: 6px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.action-group .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.btn-outline-info:hover {
    background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
    border-color: #4299e1;
    color: white;
}

.btn-outline-warning:hover {
    background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
    border-color: #ed8936;
    color: white;
}

.btn-outline-success:hover {
    background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
    border-color: #48bb78;
    color: white;
}

.btn-outline-danger:hover {
    background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
    border-color: #f56565;
    color: white;
}

/* Active Filters */
#activeFilters {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1rem;
}

#filterBadges .badge {
    cursor: pointer;
    transition: all 0.3s ease;
}

#filterBadges .badge:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #667eea 100%) !important;
    transform: translateY(-1px);
}

/* Stats Card Enhancements */
.stats-card {
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
}

/* Empty State */
.text-center.py-5 {
    background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    border-radius: 12px;
    margin: 2rem 0;
}

.text-center.py-5 i {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* DataTables Customization */
.dataTables_wrapper {
    padding: 0;
}

.dataTables_length,
.dataTables_filter,
.dataTables_info,
.dataTables_paginate {
    margin: 1rem 0;
}

.dataTables_filter input {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    transition: all 0.3s ease;
}

.dataTables_filter input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    outline: none;
}

.dataTables_paginate .paginate_button {
    border-radius: 6px !important;
    margin: 0 2px !important;
    transition: all 0.3s ease !important;
}

.dataTables_paginate .paginate_button:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
}

.dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .search-filters {
        padding: 1rem;
    }
    
    .table {
        font-size: 0.85rem;
    }
    
    .role-avatar {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.4rem 0.6rem;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        text-align: center;
        margin: 0.5rem 0;
    }
}

/* Animation for table rows */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.table tbody tr {
    animation: fadeInUp 0.5s ease forwards;
}

.table tbody tr:nth-child(1) { animation-delay: 0.1s; }
.table tbody tr:nth-child(2) { animation-delay: 0.2s; }
.table tbody tr:nth-child(3) { animation-delay: 0.3s; }
.table tbody tr:nth-child(4) { animation-delay: 0.4s; }
.table tbody tr:nth-child(5) { animation-delay: 0.5s; }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let table;
    
    // Initialize DataTable
    if ($('#rolesTable').length > 0) {
        try {
            table = $('#rolesTable').DataTable({
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[6, 'desc']], // Sort by Created date
                columnDefs: [
                    { orderable: false, targets: -1 }, // Actions column
                    { targets: '_all', defaultContent: '' }
                ],
                responsive: true,
                autoWidth: false,
                destroy: true,
                searching: true,
                search: {
                    regex: true,
                    smart: false
                },
                dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
                layout: {
                    topStart: 'length',
                    topEnd: 'search',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });
        } catch (error) {
            console.log('DataTables initialization error:', error);
        }
    }
    
    // Live search functionality
    let searchTimeout;
    $('#liveSearch').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val();
        
        searchTimeout = setTimeout(function() {
            if (table) {
                table.search(searchTerm, false, true).draw();
                updateActiveFilters();
            }
        }, 300);
    });
    
    // Status filter
    $('#statusFilter').on('change', function() {
        const statusValue = $(this).val();
        if (table) {
            if (statusValue) {
                table.column(5).search(statusValue, false, true).draw();
            } else {
                table.column(5).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // Permission count filter
    $('#permissionFilter').on('change', function() {
        const permissionValue = $(this).val();
        if (table) {
            if (permissionValue) {
                let searchPattern = '';
                switch(permissionValue) {
                    case '0':
                        searchPattern = '^0$';
                        break;
                    case '1-5':
                        searchPattern = '^[1-5]$';
                        break;
                    case '6-10':
                        searchPattern = '^([6-9]|10)$';
                        break;
                    case '11+':
                        searchPattern = '^(1[1-9]|[2-9][0-9]|[1-9][0-9][0-9]+)$';
                        break;
                }
                table.column(3).search(searchPattern, true, false).draw();
            } else {
                table.column(3).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // User count filter
    $('#userFilter').on('change', function() {
        const userValue = $(this).val();
        if (table) {
            if (userValue) {
                let searchPattern = '';
                switch(userValue) {
                    case '0':
                        searchPattern = '^0$';
                        break;
                    case '1-5':
                        searchPattern = '^[1-5]$';
                        break;
                    case '6-10':
                        searchPattern = '^([6-9]|10)$';
                        break;
                    case '11+':
                        searchPattern = '^(1[1-9]|[2-9][0-9]|[1-9][0-9][0-9]+)$';
                        break;
                }
                table.column(4).search(searchPattern, true, false).draw();
            } else {
                table.column(4).search('').draw();
            }
            updateActiveFilters();
        }
    });
    
    // Date filter
    $('#dateFromFilter').on('change', function() {
        applyDateFilter();
    });
    
    function applyDateFilter() {
        const dateFrom = $('#dateFromFilter').val();
        
        if (table) {
            $.fn.dataTable.ext.search.pop(); // Remove previous date filter
            
            if (dateFrom) {
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    const createdDate = data[6]; // Created column
                    if (!createdDate) return false;
                    
                    const roleDate = new Date(createdDate);
                    const fromDate = new Date(dateFrom);
                    
                    if (roleDate < fromDate) return false;
                    
                    return true;
                });
            }
            
            table.draw();
            updateActiveFilters();
        }
    }
    
    // Update active filters display
    function updateActiveFilters() {
        const activeFilters = [];
        
        // Check search
        if ($('#liveSearch').val()) {
            activeFilters.push({
                type: 'search',
                label: `Search: "${$('#liveSearch').val()}"`,
                icon: 'fas fa-search'
            });
        }
        
        // Check status filter
        if ($('#statusFilter').val()) {
            activeFilters.push({
                type: 'status',
                label: `Status: ${$('#statusFilter').val()}`,
                icon: 'fas fa-toggle-on'
            });
        }
        
        // Check permission filter
        if ($('#permissionFilter').val()) {
            activeFilters.push({
                type: 'permission',
                label: `Permissions: ${$('#permissionFilter').val()}`,
                icon: 'fas fa-key'
            });
        }
        
        // Check user filter
        if ($('#userFilter').val()) {
            activeFilters.push({
                type: 'user',
                label: `Users: ${$('#userFilter').val()}`,
                icon: 'fas fa-users'
            });
        }
        
        // Check date filter
        if ($('#dateFromFilter').val()) {
            activeFilters.push({
                type: 'date',
                label: `From: ${$('#dateFromFilter').val()}`,
                icon: 'fas fa-calendar'
            });
        }
        
        // Update display
        const activeFiltersDiv = $('#activeFilters');
        const filterBadgesDiv = $('#filterBadges');
        
        if (activeFilters.length > 0) {
            activeFiltersDiv.show();
            filterBadgesDiv.empty();
            
            activeFilters.forEach(filter => {
                const badge = $(`
                    <span class="badge bg-primary d-flex align-items-center gap-1" data-filter="${filter.type}">
                        <i class="${filter.icon}"></i>
                        ${filter.label}
                        <i class="fas fa-times cursor-pointer" style="cursor: pointer;"></i>
                    </span>
                `);
                filterBadgesDiv.append(badge);
            });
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
                if (table) table.column(5).search('').draw();
                break;
            case 'permission':
                $('#permissionFilter').val('');
                if (table) table.column(3).search('').draw();
                break;
            case 'user':
                $('#userFilter').val('');
                if (table) table.column(4).search('').draw();
                break;
            case 'date':
                $('#dateFromFilter').val('');
                if (table) {
                    $.fn.dataTable.ext.search.pop();
                    table.draw();
                }
                break;
        }
        updateActiveFilters();
    });
    
    // Clear all filters
    $('#clearAllFilters').on('click', function() {
        $('#liveSearch').val('');
        $('#statusFilter').val('');
        $('#permissionFilter').val('');
        $('#userFilter').val('');
        $('#dateFromFilter').val('');
        
        if (table) {
            table.search('').columns().search('').draw();
            $.fn.dataTable.ext.search.pop();
        }
        updateActiveFilters();
    });
    
    // Form floating labels focus/blur
    $('.search-filters .form-control, .search-filters .form-select').on('focus', function() {
        $(this).closest('.form-floating').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.form-floating').removeClass('focused');
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush
