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
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-file-alt text-info"></i> Manajemen Laporan</h1>
        <div>
            <a href="{{ route('dashboard.reports.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Laporan Baru
            </a>
            <a href="{{ route('dashboard.reports.monthly') }}?month={{ date('n') }}&year={{ date('Y') }}" class="btn btn-success">
                <i class="fas fa-download"></i> Laporan Bulanan
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['total'] ?? 0 }}</h5>
                    <p class="card-text">Total Laporan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['pending'] ?? 0 }}</h5>
                    <p class="card-text">Menunggu</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['approved'] ?? 0 }}</h5>
                    <p class="card-text">Disetujui</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['rejected'] ?? 0 }}</h5>
                    <p class="card-text">Ditolak</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 mb-3">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['this_month'] ?? 0 }}</h5>
                    <p class="card-text">Bulan Ini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Filter & Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.reports.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="No kasus, konten laporan...">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tipe Laporan</label>
                        <select class="form-select" name="report_type">
                            <option value="">Semua Tipe</option>
                            <option value="investigasi" {{ request('report_type') == 'investigasi' ? 'selected' : '' }}>Investigasi</option>
                            <option value="pengawasan" {{ request('report_type') == 'pengawasan' ? 'selected' : '' }}>Pengawasan</option>
                            <option value="penutup" {{ request('report_type') == 'penutup' ? 'selected' : '' }}>Penutup</option>
                            <option value="statistik" {{ request('report_type') == 'statistik' ? 'selected' : '' }}>Statistik</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tanggal Dari</label>
                        <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tanggal Sampai</label>
                        <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-1 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>No. Kasus</th>
                            <th>Tipe Laporan</th>
                            <th>Pelapor</th>
                            <th>Status</th>
                            <th>Tanggal Submit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                            <tr>
                                <td><strong>#{{ $report->report_id }}</strong></td>
                                <td>{{ $report->case->case_number ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst($report->report_type) }}
                                    </span>
                                </td>
                                <td>{{ $report->reporter->full_name ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-warning',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger'
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak'
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusColors[$report->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                                    </span>
                                </td>
                                <td>{{ $report->submitted_at ? \Carbon\Carbon::parse($report->submitted_at)->format('d M Y H:i') : '-' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('dashboard.reports.show', $report->report_id) }}" 
                                           class="btn btn-outline-primary" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($report->status === 'pending')
                                            <a href="{{ route('dashboard.reports.edit', $report->report_id) }}" 
                                               class="btn btn-outline-success" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('dashboard.reports.pdf', $report->report_id) }}" 
                                           class="btn btn-outline-info" title="Download PDF" target="_blank">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        @if($report->status === 'pending' && auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('dashboard.reports.approve', $report->report_id) }}" 
                                                  class="d-inline" onsubmit="return confirm('Setujui laporan ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success btn-sm" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($report->status === 'pending')
                                            <form method="POST" action="{{ route('dashboard.reports.destroy', $report->report_id) }}" 
                                                  class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-file-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Tidak ada laporan ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reports->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
