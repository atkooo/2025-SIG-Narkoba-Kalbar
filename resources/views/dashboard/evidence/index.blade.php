@extends('layouts.app')
@section('title', 'Manajemen Barang Bukti')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-boxes"></i> Barang Bukti
    </li>
@endsection
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-boxes text-warning"></i> Manajemen Barang Bukti</h1>
        <a href="{{ route('dashboard.evidence.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Barang Bukti
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['total'] ?? 0 }}</h5>
                    <p class="card-text">Total Bukti</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['active'] ?? 0 }}</h5>
                    <p class="card-text">Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['disposed'] ?? 0 }}</h5>
                    <p class="card-text">Diafkir</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['destroyed'] ?? 0 }}</h5>
                    <p class="card-text">Dimusnahkan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 mb-3">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ number_format($stats['total_value'] ?? 0, 2) }}</h5>
                    <p class="card-text">Total Nilai (gr)</p>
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
            <form method="GET" action="{{ route('dashboard.evidence.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Jenis narkoba, lokasi...">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jenis Narkoba</label>
                        <select class="form-select" name="drug_type_id">
                            <option value="">Semua Jenis</option>
                            @foreach($drugTypes as $drugType)
                                <option value="{{ $drugType->drug_type_id }}" {{ request('drug_type_id') == $drugType->drug_type_id ? 'selected' : '' }}>
                                    {{ $drugType->drug_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Diafkir</option>
                            <option value="destroyed" {{ request('status') == 'destroyed' ? 'selected' : '' }}>Dimusnahkan</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('dashboard.evidence.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Evidence Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Bukti</th>
                            <th>No. Kasus</th>
                            <th>Jenis Narkoba</th>
                            <th>Jumlah</th>
                            <th>Deskripsi</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evidence as $item)
                            <tr>
                                <td><strong>#{{ $item->evidence_id }}</strong></td>
                                <td>{{ $item->case->case_number ?? '-' }}</td>
                                <td>{{ $item->drugType->drug_name ?? '-' }}</td>
                                <td>{{ $item->quantity }} {{ $item->drugType->unit ?? '' }}</td>
                                <td>{{ Str::limit($item->description, 30) }}</td>
                                <td>{{ Str::limit($item->storage_location, 20) }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'active' => 'bg-success',
                                            'disposed' => 'bg-info',
                                            'destroyed' => 'bg-danger'
                                        ];
                                        $statusLabels = [
                                            'active' => 'Aktif',
                                            'disposed' => 'Diafkir',
                                            'destroyed' => 'Dimusnahkan'
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusColors[$item->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('dashboard.evidence.show', $item->evidence_id) }}" 
                                           class="btn btn-outline-primary" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('dashboard.evidence.edit', $item->evidence_id) }}" 
                                           class="btn btn-outline-success" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('dashboard.evidence.label', $item->evidence_id) }}" 
                                           class="btn btn-outline-info" title="Cetak Label">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <form method="POST" action="{{ route('dashboard.evidence.destroy', $item->evidence_id) }}" 
                                              class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang bukti ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Tidak ada barang bukti ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($evidence->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $evidence->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
