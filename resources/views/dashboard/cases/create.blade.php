@extends('layouts.app')
@section('title', 'Tambah Kasus Baru')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.cases.index') }}">
            <i class="fas fa-clipboard-list"></i> Kasus
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-plus"></i> Tambah Kasus Baru
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-plus text-primary"></i> Tambah Kasus Baru</h1>
        <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-clipboard text-primary"></i> Form Kasus Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.cases.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="incident_date" class="form-label">
                                <i class="fas fa-calendar text-primary"></i> Tanggal Kejadian <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('incident_date') is-invalid @enderror" 
                                   id="incident_date" name="incident_date" value="{{ old('incident_date') }}" required>
                            @error('incident_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="incident_time" class="form-label">
                                <i class="fas fa-clock text-primary"></i> Jam Kejadian <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control @error('incident_time') is-invalid @enderror" 
                                   id="incident_time" name="incident_time" value="{{ old('incident_time') }}" required>
                            @error('incident_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt text-primary"></i> Lokasi Utama <span class="text-danger">*</span>
                                <small class="text-muted ms-2">Pilih lokasi utama terkait kasus</small>
                            </label>
                            
                            <!-- Location Type Selection -->
                            <div class="mb-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="location_type" id="existing_location" value="existing" 
                                           {{ old('location_type', 'existing') == 'existing' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="existing_location">
                                        <i class="fas fa-list me-1"></i>Pilih Lokasi yang Sudah Ada
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="location_type" id="new_location" value="new"
                                           {{ old('location_type') == 'new' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="new_location">
                                        <i class="fas fa-plus me-1"></i>Buat Lokasi Baru
                                    </label>
                                </div>
                            </div>

                            <!-- Existing Location Selection -->
                            <div id="existing-location-section">
                                <select class="form-select @error('location_id') is-invalid @enderror" 
                                        id="location_id" name="location_id">
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->location_id }}" {{ old('location_id') == $location->location_id ? 'selected' : '' }}>
                                            {{ $location->location_name }} - {{ $location->district }}, {{ $location->regency }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- New Location Form -->
                            <div id="new-location-section" style="display: {{ old('location_type') == 'new' ? 'block' : 'none' }};">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="new_province_id" class="form-label">Provinsi <span class="text-danger">*</span></label>
                                            <select class="form-select @error('new_province_id') is-invalid @enderror" 
                                                    id="new_province_id" name="new_province_id" required>
                                                <option value="">Pilih Provinsi</option>
                                                <option value="61" selected>KALIMANTAN BARAT</option>
                                            </select>
                                            @error('new_province_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="new_regency_id" class="form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                                            <select class="form-select @error('new_regency_id') is-invalid @enderror" 
                                                    id="new_regency_id" name="new_regency_id" required disabled>
                                                <option value="">Pilih Kabupaten/Kota</option>
                                            </select>
                                            @error('new_regency_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="new_district_id" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                            <select class="form-select @error('new_district_id') is-invalid @enderror" 
                                                    id="new_district_id" name="new_district_id" required disabled>
                                                <option value="">Pilih Kecamatan</option>
                                            </select>
                                            @error('new_district_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="new_location_name" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('new_location_name') is-invalid @enderror" 
                                                   id="new_location_name" name="new_location_name" 
                                                   value="{{ old('new_location_name') }}" placeholder="Masukkan nama lokasi">
                                            @error('new_location_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="new_address" class="form-label">Alamat <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('new_address') is-invalid @enderror" 
                                                   id="new_address" name="new_address" 
                                                   value="{{ old('new_address') }}" placeholder="Masukkan alamat lengkap">
                                            @error('new_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Hidden fields untuk menyimpan nama wilayah -->
                                <input type="hidden" id="new_province" name="new_province" value="KALIMANTAN BARAT">
                                <input type="hidden" id="new_regency" name="new_regency">
                                <input type="hidden" id="new_district" name="new_district">

                                <!-- Map Coordinate Picker -->
                                <div class="mb-3">
                                    <x-map-coordinate-picker 
                                        latitude-field="new_latitude"
                                        longitude-field="new_longitude"
                                        latitude="{{ old('new_latitude') }}"
                                        longitude="{{ old('new_longitude') }}"
                                        height="300px"
                                        map-id="new-location-map"
                                    />
                                    @error('new_latitude')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    @error('new_longitude')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="source" class="form-label">
                                <i class="fas fa-source text-primary"></i> Sumber Laporan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('source') is-invalid @enderror" 
                                    id="source" name="source" required>
                                <option value="">Pilih Sumber</option>
                                <option value="laporan" {{ old('source') == 'laporan' ? 'selected' : '' }}>Laporan Masyarakat</option>
                                <option value="internal" {{ old('source') == 'internal' ? 'selected' : '' }}>Laporan Internal</option>
                            </select>
                            @error('source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="reported_by" class="form-label">
                                <i class="fas fa-user text-primary"></i> Pelapor <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('reported_by') is-invalid @enderror" 
                                    id="reported_by" name="reported_by" required>
                                <option value="">Pilih Pelapor</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->user_id }}" {{ old('reported_by') == $user->user_id ? 'selected' : '' }}>
                                        {{ $user->full_name }} ({{ ucfirst($user->role) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('reported_by')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-flag text-primary"></i> Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">Pilih Status</option>
                                <option value="dilaporkan" {{ old('status') == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                                <option value="investigasi" {{ old('status') == 'investigasi' ? 'selected' : '' }}>Investigasi</option>
                                <option value="ditutup" {{ old('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-file-alt text-primary"></i> Deskripsi Kasus <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Deskripsikan detail kasus secara lengkap" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Locations Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-map-marker-alt text-success"></i> Lokasi Terkait 
                                    <small class="text-muted">(lokasi tambahan terkait kasus)</small>
                                    <button type="button" class="btn btn-sm btn-success float-end" id="add-location">
                                        <i class="fas fa-plus"></i> Tambah Lokasi
                                    </button>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="locations-container">
                                    <!-- Location fields will be added here dynamically -->
                                </div>
                                <div class="text-muted text-center" id="no-locations-message">
                                    <i class="fas fa-map-marker-alt fa-2x mb-2"></i>
                                    <p>Belum ada lokasi yang ditambahkan. Klik tombol "Tambah Lokasi" untuk menambahkan lokasi terkait kasus.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Simpan Kasus
                    </button>
                    <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary btn-lg ms-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let locationCount = 0;

// API Configuration
const API_BASE_URL = 'https://atkooo.github.io/api-wilayah-indonesia/api';

document.addEventListener('DOMContentLoaded', function() {
    // Initialize API integration for new location form
    initializeLocationAPI();
    const existingLocationRadio = document.getElementById('existing_location');
    const newLocationRadio = document.getElementById('new_location');
    const existingLocationSection = document.getElementById('existing-location-section');
    const newLocationSection = document.getElementById('new-location-section');
    const locationIdSelect = document.getElementById('location_id');

    function toggleLocationSections() {
        if (existingLocationRadio.checked) {
            existingLocationSection.style.display = 'block';
            newLocationSection.style.display = 'none';
            locationIdSelect.required = true;
            
            clearNewLocationValidation();
        } else {
            existingLocationSection.style.display = 'none';
            newLocationSection.style.display = 'block';
            locationIdSelect.required = false;
            
            clearExistingLocationValidation();
        }
    }

    function clearNewLocationValidation() {
        const newLocationFields = ['new_location_name', 'new_address', 'new_district_id', 'new_regency_id', 'new_province_id', 'new_latitude', 'new_longitude'];
        newLocationFields.forEach(fieldName => {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.required = false;
                field.classList.remove('is-invalid');
            }
        });
    }

    function clearExistingLocationValidation() {
        locationIdSelect.classList.remove('is-invalid');
    }

    function setNewLocationValidation() {
        const newLocationFields = ['new_location_name', 'new_address', 'new_district_id', 'new_regency_id', 'new_province_id', 'new_latitude', 'new_longitude'];
        newLocationFields.forEach(fieldName => {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.required = true;
            }
        });
    }

    
    existingLocationRadio.addEventListener('change', toggleLocationSections);
    newLocationRadio.addEventListener('change', toggleLocationSections);

    
    const checkedRadio = document.querySelector('input[name="location_type"]:checked');
    if (checkedRadio && checkedRadio.value === 'new') {
        newLocationSection.style.display = 'block';
        existingLocationSection.style.display = 'none';
        locationIdSelect.required = false;
        clearExistingLocationValidation();
        setNewLocationValidation();
    } else {
        toggleLocationSections();
    }

    
    document.querySelector('form').addEventListener('submit', function(e) {
        if (newLocationRadio.checked) {
            setNewLocationValidation();
            
            
            const latitude = document.querySelector('[name="new_latitude"]').value;
            const longitude = document.querySelector('[name="new_longitude"]').value;
            
            if (!latitude || !longitude) {
                e.preventDefault();
                showError('Koordinat Belum Dipilih', 'Silakan pilih koordinat lokasi di peta terlebih dahulu.');
                return false;
            }
        }
        
        // Show loading alert for form submission
        showLoading('Menyimpan Kasus Baru...', 'Mohon tunggu sebentar');
    });
});

document.getElementById('add-location').addEventListener('click', function() {
    const container = document.getElementById('locations-container');
    const noMessage = document.getElementById('no-locations-message');
    
    
    noMessage.style.display = 'none';
    
    
    const locationGroup = document.createElement('div');
    locationGroup.className = 'location-group border rounded p-3 mb-3';
    locationGroup.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                <select class="form-select location-select" name="locations[${locationCount}][location_id]" required>
                    <option value="">Pilih Lokasi</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->location_id }}">
                            {{ $location->location_name }} - {{ $location->district }}, {{ $location->regency }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Peran Lokasi <span class="text-danger">*</span></label>
                <select class="form-select" name="locations[${locationCount}][location_role]" required>
                    <option value="">Pilih Peran</option>
                    <option value="tempat_kejadian">Tempat Kejadian</option>
                    <option value="tempat_penyimpanan">Tempat Penyimpanan</option>
                    <option value="tempat_penangkapan">Tempat Penangkapan</option>
                    <option value="tempat_lainnya">Tempat Lainnya</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Deskripsi</label>
                <input type="text" class="form-control" name="locations[${locationCount}][description]" 
                       placeholder="Deskripsi tambahan (opsional)">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-location">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(locationGroup);
    locationCount++;
    
    
    locationGroup.querySelector('.remove-location').addEventListener('click', function() {
        locationGroup.remove();
        
        
        if (container.children.length === 0) {
            noMessage.style.display = 'block';
        }
    });
});

// API Integration Functions
async function initializeLocationAPI() {
    try {
        // Load regencies for Kalimantan Barat (province ID: 61)
        await loadRegencies('61');
    } catch (error) {
        console.error('Error initializing location API:', error);
        showError('Error', 'Gagal memuat data wilayah. Silakan refresh halaman.');
    }
}

async function loadRegencies(provinceId) {
    try {
        const response = await fetch(`${API_BASE_URL}/regencies/${provinceId}.json`);
        const regencies = await response.json();
        
        const regencySelect = document.getElementById('new_regency_id');
        
        // Clear existing options
        regencySelect.innerHTML = '<option value="">Pilih Kabupaten/Kota...</option>';
        
        // Add regency options
        regencies.forEach(regency => {
            const option = document.createElement('option');
            option.value = regency.id;
            option.textContent = regency.name;
            regencySelect.appendChild(option);
        });
        
        // Enable regency select
        regencySelect.disabled = false;
        
        // Set up event listener for regency change
        regencySelect.addEventListener('change', function() {
            if (this.value) {
                loadDistricts(this.value);
                // Update hidden field
                document.getElementById('new_regency').value = this.options[this.selectedIndex].textContent;
            } else {
                resetDistricts();
            }
        });
        
    } catch (error) {
        console.error('Error loading regencies:', error);
        showError('Error', 'Gagal memuat data kabupaten/kota');
    }
}

async function loadDistricts(regencyId) {
    try {
        const response = await fetch(`${API_BASE_URL}/districts/${regencyId}.json`);
        const districts = await response.json();
        
        const districtSelect = document.getElementById('new_district_id');
        
        // Clear existing options
        districtSelect.innerHTML = '<option value="">Pilih Kecamatan...</option>';
        
        // Add district options
        districts.forEach(district => {
            const option = document.createElement('option');
            option.value = district.id;
            option.textContent = district.name;
            districtSelect.appendChild(option);
        });
        
        // Enable district select
        districtSelect.disabled = false;
        
        // Set up event listener for district change
        districtSelect.addEventListener('change', function() {
            if (this.value) {
                // Update hidden field
                document.getElementById('new_district').value = this.options[this.selectedIndex].textContent;
            }
        });
        
    } catch (error) {
        console.error('Error loading districts:', error);
        showError('Error', 'Gagal memuat data kecamatan');
    }
}

function resetDistricts() {
    const districtSelect = document.getElementById('new_district_id');
    districtSelect.innerHTML = '<option value="">Pilih Kecamatan...</option>';
    districtSelect.disabled = true;
    document.getElementById('new_district').value = '';
}

// Utility functions
function showError(title, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'error',
            title: title,
            text: message,
            confirmButtonText: 'OK'
        });
    } else {
        alert(`${title}: ${message}`);
    }
}

function showLoading(title, text) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: title,
            text: text,
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });
    }
}
</script>
@endpush
