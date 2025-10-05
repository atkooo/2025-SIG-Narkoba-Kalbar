@extends('layouts.app')
@section('title', 'Tambah Lokasi Baru')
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
        <i class="fas fa-plus"></i> Tambah Lokasi
    </li>
@endsection
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-plus text-primary"></i> Tambah Lokasi Baru
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('dashboard.locations.store') }}" method="POST" id="locationForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label for="location_name" class="form-label fw-semibold">
                                    <i class="fas fa-signature me-1 text-primary"></i>Nama Lokasi
                                </label>
                                <input type="text" class="form-control @error('location_name') is-invalid @enderror" 
                                       id="location_name" name="location_name" value="{{ old('location_name') }}" 
                                       placeholder="Misal: Bank Mega Syariah" required>
                                <div class="form-text">
                                    Masukkan nama yang mudah dikenali untuk lokasi ini
                                </div>
                                @error('location_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Location Information -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-map me-1 text-primary"></i>Informasi Lokasi
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="district" class="form-label fw-semibold">
                                        <i class="fas fa-building me-1 text-primary"></i>Kecamatan
                                    </label>
                                    <input type="text" class="form-control @error('district') is-invalid @enderror" 
                                           id="district" name="district" value="{{ old('district') }}" 
                                           placeholder="Masukkan nama kecamatan" required>
                                    @error('district')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="regency" class="form-label fw-semibold">
                                        <i class="fas fa-city me-1 text-primary"></i>Kabupaten/Kota
                                    </label>
                                    <input type="text" class="form-control @error('regency') is-invalid @enderror" 
                                           id="regency" name="regency" value="{{ old('regency') }}" 
                                           placeholder="Masukkan nama kabupaten/kota" required>
                                    @error('regency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="province" class="form-label fw-semibold">
                                        <i class="fas fa-flag me-1 text-primary"></i>Provinsi
                                    </label>
                                    <input type="text" class="form-control @error('province') is-invalid @enderror" 
                                           id="province" name="province" value="{{ old('province', 'Kalimantan Barat') }}" 
                                           placeholder="Masukkan nama provinsi" required>
                                    @error('province')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Coordinates Input -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-crosshairs me-1 text-primary"></i>Koordinat Lokasi
                            </label>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="latitude" class="form-label fw-semibold">
                                        <i class="fas fa-map-pin me-1 text-primary"></i>Latitude
                                    </label>
                                    <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror" 
                                           id="latitude" name="latitude" value="{{ old('latitude') }}" 
                                           placeholder="Contoh: -0.789300" min="-90" max="90">
                                    <div class="form-text">Opsional: Koordinat lintang (-90 sampai 90)</div>
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="longitude" class="form-label fw-semibold">
                                        <i class="fas fa-map-pin me-1 text-primary"></i>Longitude
                                    </label>
                                    <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror" 
                                           id="longitude" name="longitude" value="{{ old('longitude') }}" 
                                           placeholder="Contoh: 113.921300" min="-180" max="180">
                                    <div class="form-text">Opsional: Koordinat bujur (-180 sampai 180)</div>
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Manual Address Input (Optional) -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">
                                <i class="fas fa-map-marker-alt me-1 text-primary"></i>Alamat Lengkap
                            </label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3" 
                                      placeholder="Masukkan alamat lengkap lokasi..." required>{{ old('address') }}</textarea>
                            <div class="form-text">
                                Berikan detail alamat yang akurat untuk referensi tambahan
                            </div>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.locations.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Lokasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Handle server-side validation errors
@if ($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        const errors = @json($errors->all());
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: errors.join('<br>'),
            confirmButtonText: 'OK'
        });
    });
@endif

// Handle success message from session
@if (session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
@endif
</script>
@endpush