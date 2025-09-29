@extends('layouts.app')
@section('title', 'Edit Lokasi')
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
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.locations.show', $location->location_id) }}">
            {{ $location->location_name }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Edit
    </li>
@endsection
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit text-warning"></i> Edit Lokasi: {{ $location->location_name }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.locations.update', $location->location_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location_name" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('location_name') is-invalid @enderror" 
                                       id="location_name" name="location_name" 
                                       value="{{ old('location_name', $location->location_name) }}" required>
                                @error('location_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="location_type" class="form-label">Jenis Lokasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('location_type') is-invalid @enderror" 
                                        id="location_type" name="location_type" required>
                                    <option value="">Pilih Jenis Lokasi</option>
                                    <option value="crime_scene" {{ old('location_type', $location->location_type) == 'crime_scene' ? 'selected' : '' }}>TKP (Tempat Kejadian Perkara)</option>
                                    <option value="warehouse" {{ old('location_type', $location->location_type) == 'warehouse' ? 'selected' : '' }}>Gudang</option>
                                    <option value="court" {{ old('location_type', $location->location_type) == 'court' ? 'selected' : '' }}>Pengadilan</option>
                                    <option value="prison" {{ old('location_type', $location->location_type) == 'prison' ? 'selected' : '' }}>Lembaga Pemasyarakatan</option>
                                </select>
                                @error('location_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3" required>{{ old('address', $location->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="district" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('district') is-invalid @enderror" 
                                       id="district" name="district" 
                                       value="{{ old('district', $location->district) }}" required>
                                @error('district')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="regency" class="form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('regency') is-invalid @enderror" 
                                       id="regency" name="regency" 
                                       value="{{ old('regency', $location->regency) }}" required>
                                @error('regency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="province" class="form-label">Provinsi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('province') is-invalid @enderror" 
                                       id="province" name="province" 
                                       value="{{ old('province', $location->province) }}" required>
                                @error('province')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="latitude" class="form-label">Latitude</label>
                                <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror" 
                                       id="latitude" name="latitude" 
                                       value="{{ old('latitude', $location->latitude) }}" 
                                       placeholder="Contoh: -6.200000">
                                @error('latitude')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Opsional: Koordinat lintang (-90 sampai 90)</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="longitude" class="form-label">Longitude</label>
                                <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror" 
                                       id="longitude" name="longitude" 
                                       value="{{ old('longitude', $location->longitude) }}" 
                                       placeholder="Contoh: 106.816666">
                                @error('longitude')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Opsional: Koordinat bujur (-180 sampai 180)</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.locations.show', $location->location_id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Lokasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
