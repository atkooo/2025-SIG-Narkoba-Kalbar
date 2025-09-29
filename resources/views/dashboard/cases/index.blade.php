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

        <x-slot name="filters">
            <x-filter-form :action="route('dashboard.cases.index')">
                <x-form-field 
                    label="Pencarian" 
                    name="search" 
                    :value="request('search')" 
                    placeholder="No. kasus, lokasi..."
                />
                
                <x-form-field 
                    label="Status" 
                    name="status" 
                    type="select"
                    placeholder="Semua Status"
                    :value="request('status')"
                    :options="['dilaporkan' => 'Dilaporkan', 'investigasi' => 'Investigasi', 'pengembangan' => 'Pengembangan', 'kasasi' => 'Kasasi', 'ditutup' => 'Ditutup']"
                />
                
                <x-form-field 
                    label="Tanggal Mulai" 
                    name="start_date" 
                    type="date"
                    :value="request('start_date')"
                />
            </x-filter-form>
        </x-slot>

        <x-slot name="content">
            <div class="modern-table">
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

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTables for cases table
    $('#casesTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[1, 'desc']], // Sort by date descending
        columnDefs: [
            { orderable: false, targets: -1 } // Disable sorting on action column
        ],
        responsive: true,
        dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
        layout: {
            topStart: 'length',
            topEnd: 'search',
            bottomStart: 'paging',
            bottomEnd: 'info'
        }
    });
});
</script>
@endpush