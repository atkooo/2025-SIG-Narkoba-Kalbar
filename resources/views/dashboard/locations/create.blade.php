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
                                    <label for="province_id" class="form-label fw-semibold">
                                        <i class="fas fa-flag me-1 text-primary"></i>Provinsi
                                    </label>
                                    <select class="form-select @error('province_id') is-invalid @enderror" 
                                            id="province_id" name="province_id" required>
                                        <option value="">Pilih Provinsi...</option>
                                    </select>
                                    <input type="hidden" id="province" name="province" value="{{ old('province') }}">
                                    @error('province_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                            </div>
                            
                                <div class="col-md-4 mb-3">
                                    <label for="regency_id" class="form-label fw-semibold">
                                        <i class="fas fa-city me-1 text-primary"></i>Kabupaten/Kota
                                    </label>
                                    <select class="form-select @error('regency_id') is-invalid @enderror" 
                                            id="regency_id" name="regency_id" required disabled>
                                        <option value="">Pilih Kabupaten/Kota...</option>
                                    </select>
                                    <input type="hidden" id="regency" name="regency" value="{{ old('regency') }}">
                                    @error('regency_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                        </div>

                                <div class="col-md-4 mb-3">
                                    <label for="district_id" class="form-label fw-semibold">
                                        <i class="fas fa-building me-1 text-primary"></i>Kecamatan
                                    </label>
                                    <select class="form-select @error('district_id') is-invalid @enderror" 
                                            id="district_id" name="district_id" required disabled>
                                        <option value="">Pilih Kecamatan...</option>
                                    </select>
                                    <input type="hidden" id="district" name="district" value="{{ old('district') }}">
                                    @error('district_id')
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
// API Wilayah Indonesia
const API_BASE_URL = 'https://atkooo.github.io/api-wilayah-indonesia/api';

// Load provinces on page load
document.addEventListener('DOMContentLoaded', function() {
    loadProvinces();
    
    // Handle province selection
    document.getElementById('province_id').addEventListener('change', function() {
        const provinceId = this.value;
        const provinceName = this.options[this.selectedIndex].text;
        
        // Update hidden province field
        document.getElementById('province').value = provinceName;
        
        if (provinceId) {
            loadRegencies(provinceId);
        } else {
            resetRegencies();
        }
    });
    
    // Handle regency selection
    document.getElementById('regency_id').addEventListener('change', function() {
        const regencyId = this.value;
        const regencyName = this.options[this.selectedIndex].text;
        
        // Update hidden regency field
        document.getElementById('regency').value = regencyName;
        
        if (regencyId) {
            loadDistricts(regencyId);
        } else {
            resetDistricts();
        }
    });
    
    // Handle district selection
    document.getElementById('district_id').addEventListener('change', function() {
        const districtName = this.options[this.selectedIndex].text;
        document.getElementById('district').value = districtName;
    });
});

// Load provinces from API
async function loadProvinces() {
    try {
        const response = await fetch(`${API_BASE_URL}/provinces.json`);
        const provinces = await response.json();
        
        const provinceSelect = document.getElementById('province_id');
        
        // Clear existing options except the first one
        provinceSelect.innerHTML = '<option value="">Pilih Provinsi...</option>';
        
        // Add provinces to dropdown
        provinces.forEach(province => {
            const option = document.createElement('option');
            option.value = province.id;
            option.textContent = province.name;
            provinceSelect.appendChild(option);
        });
        
        // Set default to Kalimantan Barat if exists
        const kalbarOption = Array.from(provinceSelect.options).find(option => 
            option.textContent.includes('KALIMANTAN BARAT') || 
            option.textContent.includes('KALBAR')
        );
        if (kalbarOption) {
            kalbarOption.selected = true;
            document.getElementById('province').value = kalbarOption.textContent;
            loadRegencies(kalbarOption.value);
        }
        
    } catch (error) {
        console.error('Error loading provinces:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal memuat data provinsi',
            confirmButtonText: 'OK'
        });
    }
}

// Load regencies by province ID
async function loadRegencies(provinceId) {
    try {
        const response = await fetch(`${API_BASE_URL}/regencies/${provinceId}.json`);
        const regencies = await response.json();
        
        const regencySelect = document.getElementById('regency_id');
        
        // Clear existing options except the first one
        regencySelect.innerHTML = '<option value="">Pilih Kabupaten/Kota...</option>';
        
        // Add regencies to dropdown
        regencies.forEach(regency => {
            const option = document.createElement('option');
            option.value = regency.id;
            option.textContent = regency.name;
            regencySelect.appendChild(option);
        });
        
        // Enable regency dropdown
        regencySelect.disabled = false;
        
    } catch (error) {
        console.error('Error loading regencies:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal memuat data kabupaten/kota',
            confirmButtonText: 'OK'
        });
    }
}

// Load districts by regency ID
async function loadDistricts(regencyId) {
    try {
        const response = await fetch(`${API_BASE_URL}/districts/${regencyId}.json`);
        const districts = await response.json();
        
        const districtSelect = document.getElementById('district_id');
        
        // Clear existing options except the first one
        districtSelect.innerHTML = '<option value="">Pilih Kecamatan...</option>';
        
        // Add districts to dropdown
        districts.forEach(district => {
            const option = document.createElement('option');
            option.value = district.id;
            option.textContent = district.name;
            districtSelect.appendChild(option);
        });
        
        // Enable district dropdown
        districtSelect.disabled = false;
        
    } catch (error) {
        console.error('Error loading districts:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal memuat data kecamatan',
            confirmButtonText: 'OK'
        });
    }
}

// Reset regencies dropdown
function resetRegencies() {
    const regencySelect = document.getElementById('regency_id');
    regencySelect.innerHTML = '<option value="">Pilih Kabupaten/Kota...</option>';
    regencySelect.disabled = true;
    document.getElementById('regency').value = '';
    resetDistricts();
}

// Reset districts dropdown
function resetDistricts() {
    const districtSelect = document.getElementById('district_id');
    districtSelect.innerHTML = '<option value="">Pilih Kecamatan...</option>';
    districtSelect.disabled = true;
    document.getElementById('district').value = '';
}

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