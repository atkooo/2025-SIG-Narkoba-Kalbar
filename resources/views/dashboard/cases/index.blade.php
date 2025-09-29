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
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-clipboard-list text-primary"></i> Manajemen Kasus</h1>
        <a href="{{ route('dashboard.cases.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kasus Baru
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['total'] ?? 0 }}</h5>
                    <p class="card-text">Total Kasus</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['in_reported'] ?? 0 }}</h5>
                    <p class="card-text">Dilaporkan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['in_investigation'] ?? 0 }}</h5>
                    <p class="card-text">Investigasi</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['in_court'] ?? 0 }}</h5>
                    <p class="card-text">Kasasi</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['closed'] ?? 0 }}</h5>
                    <p class="card-text">Ditutup</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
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
            <form method="GET" action="{{ route('dashboard.cases.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari nomor kasus, deskripsi...">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">Semua Status</option>
                            <option value="dilaporkan" {{ request('status') == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                            <option value="investigasi" {{ request('status') == 'investigasi' ? 'selected' : '' }}>Investigasi</option>
                            <option value="pengembangan" {{ request('status') == 'pengembangan' ? 'selected' : '' }}>Pengembangan</option>
                            <option value="kasasi" {{ request('status') == 'kasasi' ? 'selected' : '' }}>Kasasi</option>
                            <option value="ditutup" {{ request('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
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
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Cases Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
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
                            @php
                                $statusColors = [
                                    'dilaporkan' => 'bg-info',
                                    'investigasi' => 'bg-warning', 
                                    'pengembangan' => 'bg-primary',
                                    'kasasi' => 'bg-secondary',
                                    'ditutup' => 'bg-success'
                                ];
                                $statusLabels = [
                                    'dilaporkan' => 'Dilaporkan',
                                    'investigasi' => 'Investigasi',
                                    'pengembangan' => 'Pengembangan',
                                    'kasasi' => 'Kasasi',
                                    'ditutup' => 'Ditutup'
                                ];
                            @endphp
                            <tr>
                                <td><strong>{{ $case->case_number }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($case->incident_date)->format('d M Y') }}</td>
                                <td>{{ $case->district }}, {{ $case->regency }}</td>
                                <td>
                                    <span class="badge {{ $statusColors[$case->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$case->status] ?? ucfirst($case->status) }}
                                    </span>
                                </td>
                                <td>{{ $case->reporter->full_name ?? '-' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('dashboard.cases.show', $case->case_id) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" 
                                           class="btn btn-outline-success">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('dashboard.cases.destroy', $case->case_id) }}" 
                                              class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kasus ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Tidak ada kasus ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($cases->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $cases->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
