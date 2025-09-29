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
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-user-times text-danger"></i> Manajemen Tersangka</h1>
        <a href="{{ route('dashboard.suspects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Tersangka Baru
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['total'] ?? 0 }}</h5>
                    <p class="card-text">Total Tersangka</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['male'] ?? 0 }}</h5>
                    <p class="card-text">Laki-laki</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-pink text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['female'] ?? 0 }}</h5>
                    <p class="card-text">Perempuan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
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
            <form method="GET" action="{{ route('dashboard.suspects.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Nama, NIK, alamat...">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select class="form-select" name="gender">
                            <option value="">Semua</option>
                            <option value="laki-laki" {{ request('gender') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ request('gender') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Umur Dari</label>
                        <input type="number" class="form-control" name="age_from" value="{{ request('age_from') }}" min="1" max="120">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Umur Sampai</label>
                        <input type="number" class="form-control" name="age_to" value="{{ request('age_to') }}" min="1" max="120">
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('dashboard.suspects.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Suspects Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Pekerjaan</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suspects as $suspect)
                            <tr>
                                <td><code>{{ $suspect->nik }}</code></td>
                                <td><strong>{{ $suspect->full_name }}</strong></td>
                                <td>{{ $suspect->age }} tahun</td>
                                <td>
                                    <span class="badge {{ $suspect->gender == 'laki-laki' ? 'bg-primary' : 'bg-pink' }}">
                                        {{ ucfirst($suspect->gender) }}
                                    </span>
                                </td>
                                <td>{{ $suspect->occupation }}</td>
                                <td>{{ Str::limit($suspect->address, 30) }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" 
                                           class="btn btn-outline-success">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('dashboard.suspects.destroy', $suspect->suspect_id) }}" 
                                              class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tersangka ini?')">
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
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">Tidak ada tersangka ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($suspects->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $suspects->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
