@extends('layouts.app')
@section('title', 'Detail Lokasi')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.locations.index') }}">
            <i class="fas fa-map-marker-alt"></i> Lokasi
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-eye"></i> {{ $location->location_name }}
    </li>
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-8">
            <!-- Location Details -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-map-marker-alt text-success"></i> Detail Lokasi
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('dashboard.locations.edit', $location->location_id) }}" 
                           class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('dashboard.locations.destroy', $location->location_id) }}" 
                              method="POST" class="d-inline" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nama Lokasi:</strong></td>
                                    <td>{{ $location->location_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Lokasi:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $location->location_type == 'crime_scene' ? 'danger' : ($location->location_type == 'warehouse' ? 'warning' : ($location->location_type == 'court' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst(str_replace('_', ' ', $location->location_type)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat:</strong></td>
                                    <td>{{ $location->address }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kecamatan:</strong></td>
                                    <td>{{ $location->district }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Kabupaten/Kota:</strong></td>
                                    <td>{{ $location->regency }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Provinsi:</strong></td>
                                    <td>{{ $location->province }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Koordinat:</strong></td>
                                    <td>
                                        @if($location->latitude && $location->longitude)
                                            {{ $location->latitude }}, {{ $location->longitude }}
                                            <br><small class="text-muted">
                                                <a href="https://maps.google.com/?q={{ $location->latitude }},{{ $location->longitude }}" 
                                                   target="_blank" class="text-decoration-none">
                                                    <i class="fas fa-external-link-alt"></i> Lihat di Google Maps
                                                </a>
                                            </small>
                                        @else
                                            <span class="text-muted">Tidak tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat:</strong></td>
                                    <td>{{ $location->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Cases -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clipboard-list text-primary"></i> Kasus Terkait
                        <span class="badge bg-primary ms-2">{{ $location->caseLocations->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($location->caseLocations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Kasus</th>
                                        <th>Peran Lokasi</th>
                                        <th>Deskripsi</th>
                                        <th>Status Kasus</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($location->caseLocations as $index => $caseLocation)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $caseLocation->case->case_number }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $caseLocation->location_role == 'crime_scene' ? 'danger' : ($caseLocation->location_role == 'arrest_location' ? 'warning' : 'info') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $caseLocation->location_role)) }}
                                                </span>
                                            </td>
                                            <td>{{ Str::limit($caseLocation->description, 50) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $caseLocation->case->status == 'ditutup' ? 'success' : ($caseLocation->case->status == 'investigasi' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($caseLocation->case->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('dashboard.cases.show', $caseLocation->case->case_id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> Lihat Kasus
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada kasus yang terkait dengan lokasi ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning"></i> Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('dashboard.locations.edit', $location->location_id) }}" 
                           class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Lokasi
                        </a>
                        <a href="{{ route('dashboard.locations.index') }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-list"></i> Daftar Lokasi
                        </a>
                        @if($location->latitude && $location->longitude)
                            <a href="https://maps.google.com/?q={{ $location->latitude }},{{ $location->longitude }}" 
                               target="_blank" class="btn btn-info">
                                <i class="fas fa-map"></i> Lihat di Google Maps
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Location Stats -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar text-info"></i> Statistik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary">{{ $location->caseLocations->count() }}</h4>
                                <small class="text-muted">Total Kasus</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">{{ $location->caseLocations->where('location_role', 'crime_scene')->count() }}</h4>
                            <small class="text-muted">Sebagai TKP</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
