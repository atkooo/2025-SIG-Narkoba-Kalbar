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

    <!-- Filters -->
    <x-filter-form :action="route('dashboard.reports.index')">
        <x-form-field 
            label="Pencarian" 
            name="search" 
            :value="request('search')" 
            placeholder="No. kasus, tipe laporan..."
        />
        
        <x-form-field 
            label="Tipe Laporan" 
            name="report_type" 
            type="select"
            placeholder="Semua Tipe"
            :value="request('report_type')"
            :options="['investigasi' => 'Investigasi', 'penyidikan' => 'Penyidikan', 'penuntutan' => 'Penuntutan']"
        />
        
        <x-form-field 
            label="Status" 
            name="status" 
            type="select"
            placeholder="Semua Status"
            :value="request('status')"
            :options="['pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak']"
        />
    </x-filter-form>

    <!-- Reports Table -->
    <div class="dashboard-tabs">
        <div class="card-body">
            <div class="modern-table">
                <div class="table-responsive">
                    <table class="table table-hover">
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
                            @forelse($reports as $report)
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
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fas fa-file-alt"></i>
                                        <h5>Belum ada laporan</h5>
                                        <p>Mulai dengan membuat laporan pertama</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($reports->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection