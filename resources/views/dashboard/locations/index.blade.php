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
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Total Lokasi"
                :value="$stats['total'] ?? 0"
                icon="fas fa-map-marker-alt"
                icon-color="linear-gradient(135deg, #10b981, #059669)"
            />
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Rumah"
                :value="$stats['rumah'] ?? 0"
                icon="fas fa-home"
                icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
            />
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Kantor"
                :value="$stats['kantor'] ?? 0"
                icon="fas fa-building"
                icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
            />
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <x-stats-card 
                title="Tempat Umum"
                :value="$stats['tempat_umum'] ?? 0"
                icon="fas fa-map"
                icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
            />
        </div>
    </div>

    <!-- Filters -->
    <x-filter-form :action="route('dashboard.locations.index')">
        <x-form-field 
            label="Pencarian" 
            name="search" 
            :value="request('search')" 
            placeholder="Nama lokasi, alamat..."
        />
        
        <x-form-field 
            label="Tipe Lokasi" 
            name="location_type" 
            type="select"
            placeholder="Semua Tipe"
            :value="request('location_type')"
            :options="['rumah' => 'Rumah', 'kantor' => 'Kantor', 'tempat_umum' => 'Tempat Umum', 'lainnya' => 'Lainnya']"
        />
        
        <x-form-field 
            label="Kecamatan" 
            name="district" 
            :value="request('district')" 
            placeholder="Nama kecamatan"
        />
    </x-filter-form>

    <!-- Locations Table -->
    <div class="dashboard-tabs">
        <div class="card-body">
            <div class="modern-table">
                <div class="table-responsive">
                    <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Lokasi</th>
                            <th>Tipe</th>
                            <th>Alamat</th>
                            <th>Koordinat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locations as $location)
                            <tr>
                                <td><strong>{{ $location->location_name }}</strong></td>
                                <td>
                                    <x-modern-badge variant="info">
                                        {{ ucfirst($location->location_type) }}
                                    </x-modern-badge>
                                </td>
                                <td>{{ Str::limit($location->address, 30) }}</td>
                                <td>
                                    @if($location->latitude && $location->longitude)
                                        <small class="text-muted">{{ $location->latitude }}, {{ $location->longitude }}</small>
                                    @else
                                        <span class="text-muted">-</span>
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
                                    </x-action-group>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Belum ada lokasi</h5>
                                    <p class="text-muted">Mulai dengan menambahkan lokasi pertama</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>

            @if($locations->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection