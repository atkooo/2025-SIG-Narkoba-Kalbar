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
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-map-marker-alt text-success"></i> Manajemen Lokasi</h1>
        <a href="{{ route('dashboard.locations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Lokasi Baru
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['total'] ?? 0 }}</h5>
                    <p class="card-text">Total Lokasi</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['crime_scene'] ?? 0 }}</h5>
                    <p class="card-text">TKP</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['warehouse'] ?? 0 }}</h5>
                    <p class="card-text">Gudang</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['court'] ?? 0 }}</h5>
                    <p class="card-text">Pengadilan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $stats['prison'] ?? 0 }}</h5>
                    <p class="card-text">Lembaga Pemasyarakatan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.locations.index') }}">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="search" class="form-label">Pencarian</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Nama lokasi, alamat, daerah...">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="location_type" class="form-label">Jenis Lokasi</label>
                        <select class="form-select" id="location_type" name="location_type">
                            <option value="">Semua Jenis</option>
                            @foreach($locationTypes as $type)
                                <option value="{{ $type }}" {{ request('location_type') == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="province" class="form-label">Provinsi</label>
                        <select class="form-select" id="province" name="province">
                            <option value="">Semua Provinsi</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province }}" {{ request('province') == $province ? 'selected' : '' }}>
                                    {{ $province }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('dashboard.locations.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Locations Table -->
    <div class="card">
        <div class="card-body">
            @if($locations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Lokasi</th>
                                <th>Alamat</th>
                                <th>Daerah</th>
                                <th>Jenis</th>
                                <th>Koordinat</th>
                                <th>Kasus Terkait</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($locations as $index => $location)
                                <tr>
                                    <td>{{ $locations->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $location->location_name }}</strong>
                                    </td>
                                    <td>{{ Str::limit($location->address, 50) }}</td>
                                    <td>
                                        {{ $location->district }}, {{ $location->regency }}<br>
                                        <small class="text-muted">{{ $location->province }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $location->location_type == 'crime_scene' ? 'danger' : ($location->location_type == 'warehouse' ? 'warning' : ($location->location_type == 'court' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst(str_replace('_', ' ', $location->location_type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($location->latitude && $location->longitude)
                                            <small>{{ $location->latitude }}, {{ $location->longitude }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $location->caseLocations->count() }} kasus</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('dashboard.locations.show', $location->location_id) }}" 
                                               class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.locations.edit', $location->location_id) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('dashboard.locations.destroy', $location->location_id) }}" 
                                                  method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $locations->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada lokasi</h5>
                    <p class="text-muted">Mulai dengan menambahkan lokasi pertama Anda.</p>
                    <a href="{{ route('dashboard.locations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Lokasi Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
