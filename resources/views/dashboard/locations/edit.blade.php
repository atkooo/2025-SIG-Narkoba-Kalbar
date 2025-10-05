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
                            <div class="col-md-12 mb-3">
                                <label for="location_name" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('location_name') is-invalid @enderror" 
                                       id="location_name" name="location_name" 
                                       value="{{ old('location_name', $location->location_name) }}" required>
                                @error('location_name')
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
                                <label for="province" class="form-label">Provinsi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="province" name="province" value="KALIMANTAN BARAT" readonly>
                                <input type="hidden" id="province_id" name="province_id" value="61">
                                <div class="form-text">Tidak dapat diubah</div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="regency_id" class="form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                                <select class="form-select @error('regency_id') is-invalid @enderror" 
                                        id="regency_id" name="regency_id" required disabled>
                                    <option value="">Pilih Kabupaten/Kota...</option>
                                </select>
                                <input type="hidden" id="regency" name="regency" value="{{ old('regency', $location->regency) }}">
                                @error('regency_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="district_id" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-select @error('district_id') is-invalid @enderror" 
                                        id="district_id" name="district_id" required disabled>
                                    <option value="">Pilih Kecamatan...</option>
                                </select>
                                <input type="hidden" id="district" name="district" value="{{ old('district', $location->district) }}">
                                @error('district_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Map Coordinate Picker -->
                        <div class="mb-4">
                            <x-map-coordinate-picker 
                                map-id="locationEditMap"
                                :show-existing-locations="true"
                                :existing-locations-url="'/dashboard/locations/api/existing-locations?exclude=' . $location->location_id"
                                :latitude="old('latitude', $location->latitude)"
                                :longitude="old('longitude', $location->longitude)"
                            />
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

@push('scripts')
<script>
// API Wilayah Indonesia
const API_BASE_URL = 'https://atkooo.github.io/api-wilayah-indonesia/api';

// Load provinces on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set province values
    document.getElementById('province').value = 'KALIMANTAN BARAT';
    document.getElementById('province_id').value = '61';
    
    // Load regencies (ID: 61)
    loadRegencies('61');
    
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
        const districtId = this.value;
        const districtName = this.options[this.selectedIndex].text;
        document.getElementById('district').value = districtName;
        
        // Zoom to selected district when changed
        if (districtId && districtName !== 'Pilih Kecamatan...') {
            // Show loading popup while processing district coordinates
            Swal.fire({
                title: 'Memproses Lokasi...',
                text: 'Sedang memuat peta dan mencari koordinat untuk ' + districtName,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            setTimeout(() => {
                zoomToDistrict(districtId);
            }, 500); // Short delay to ensure map is ready
        }
    });
});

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
        
        // Set current regency if exists
        const currentRegency = document.getElementById('regency').value;
        if (currentRegency) {
            const regencyOption = Array.from(regencySelect.options).find(option => 
                option.textContent.includes(currentRegency.toUpperCase())
            );
            if (regencyOption) {
                regencyOption.selected = true;
                loadDistricts(regencyOption.value);
            }
        }
        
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
        
        // Set current district if exists
        const currentDistrict = document.getElementById('district').value;
        if (currentDistrict) {
            const districtOption = Array.from(districtSelect.options).find(option => 
                option.textContent.includes(currentDistrict.toUpperCase())
            );
            if (districtOption) {
                districtOption.selected = true;
            }
        }
        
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

// Zoom to selected district coordinates
async function zoomToDistrict(districtId) {
    try {
        const response = await fetch('/dashboard/locations/api/district-coordinates', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                district_id: districtId
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Close loading popup
            Swal.close();
            
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Lokasi Ditemukan!',
                text: 'Peta telah dimuat dan akan zoom ke ' + data.data.district_name,
                timer: 2000,
                showConfirmButton: false
            });
            
            // Zoom to district coordinates with moderate zoom level
            setTimeout(() => {
                if (window.zoomToCoordinates) {
                    window.zoomToCoordinates('locationEditMap', data.data.latitude, data.data.longitude, 13);
                }
            }, 800);
        } else {
            // Close loading popup and show error
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal mendapatkan koordinat kecamatan: ' + data.message,
                confirmButtonText: 'OK'
            });
        }
    } catch (error) {
        // Close loading popup and show error
        Swal.close();
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat memproses koordinat: ' + error.message,
            confirmButtonText: 'OK'
        });
    }
}
</script>
@endpush
