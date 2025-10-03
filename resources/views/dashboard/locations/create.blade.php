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
                            <div class="col-md-6 mb-4">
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
                            
                            <div class="col-md-6 mb-4">
                                <label for="location_type" class="form-label fw-semibold">
                                    <i class="fas fa-tags me-1 text-primary"></i>Jenis Lokasi
                                </label>
                                <select class="form-select @error('location_type') is-invalid @enderror" 
                                        id="location_type" name="location_type" required>
                                    <option value="">-- Pilih Jenis Lokasi --</option>
                                    <option value="rumah" {{ old('location_type') == 'rumah' ? 'selected' : '' }}>Rumah</option>
                                    <option value="kantor" {{ old('location_type') == 'kantor' ? 'selected' : '' }}>Kantor</option>
                                    <option value="tempat_umum" {{ old('location_type') == 'tempat_umum' ? 'selected' : '' }}>Tempat Umum</option>
                                    <option value="lainnya" {{ old('location_type') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('location_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Interactive Map Section -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-map-marker-alt me-1 text-primary"></i>Lokasi di Peta
                            </label>
                            
                            <!-- Map Container -->
                            <div class="mb-3">
                                <div id="map" style="height: 400px; border: 1px solid #ddd; border-radius: 8px;"></div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <strong>Petunjuk:</strong> 
                                    <span class="text-success">●</span> Hijau = Lokasi yang sudah ada (klik langsung untuk memilih)
                                    <span class="text-primary ms-3">●</span> Biru = Lokasi baru (klik pada peta kosong)<br>
                                    <i class="fas fa-map-marked-alt me-1 text-warning"></i>
                                    <strong>Area:</strong> Peta dibatasi hanya untuk wilayah <strong>Kalimantan Barat</strong>
                                </div>
                            </div>
                            
                            <!-- Existing Location Selection -->
                            <div class="mb-3" id="existing-location-selection" style="display: none;">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi yang Sudah Ada Ditemukan
                                    </h6>
                                    <p class="mb-2">Kami menemukan lokasi yang sudah terdaftar di area ini:</p>
                                    <div id="existing-location-info" class="border p-3 rounded bg-light">
                                        <!-- Location info will be populated here -->
                                    </div>
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-success btn-sm me-2" id="use-existing-location">
                                            <i class="fas fa-check me-1"></i>Gunakan Lokasi Ini
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="create-new-location">
                                            <i class="fas fa-plus me-1"></i>Buat Lokasi Baru
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hidden inputs untuk koordinat -->
                            <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                            <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                            <input type="hidden" id="selected-location-id" name="selected_location_id" value="">
                            
                            <!-- Koordinat Display -->
                            <div class="alert alert-info" id="coordinates-display" style="display: none;">
                                <i class="fas fa-crosshairs me-2"></i>
                                <strong>Koordinat Terpilih:</strong> 
                                <span id="coordinates-text">-</span>
                            </div>
                        </div>

                        <!-- Automatic Location Detection Results -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-map me-1 text-primary"></i>Informasi Lokasi (Otomatis)
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="district" class="form-label fw-semibold">
                                        <i class="fas fa-building me-1 text-primary"></i>Kecamatan
                                    </label>
                                    <input type="text" class="form-control @error('district') is-invalid @enderror" 
                                           id="district" name="district" value="{{ old('district') }}" required>
                                    <div class="form-text">Otomatis terisi dari koordinat</div>
                                    @error('district')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="regency" class="form-label fw-semibold">
                                        <i class="fas fa-city me-1 text-primary"></i>Kabupaten/Kota
                                    </label>
                                    <input type="text" class="form-control @error('regency') is-invalid @enderror" 
                                           id="regency" name="regency" value="{{ old('regency') }}" required>
                                    <div class="form-text">Otomatis terisi dari koordinat</div>
                                    @error('regency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="province" class="form-label fw-semibold">
                                        <i class="fas fa-flag me-1 text-primary"></i>Provinsi
                                    </label>
                                    <input type="text" class="form-control @error('province') is-invalid @enderror" 
                                           id="province" name="province" value="{{ old('province') }}" required>
                                    <div class="form-text">Otomatis terisi dari koordinat</div>
                                    @error('province')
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
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// Initialize map when page loads
let map;
let marker;
let existingLocationMarkers = [];
let selectedExistingLocation = null;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize map centered on Kalimantan Barat
    map = L.map('map').setView([-0.7893, 113.9213], 8);
    
    // Set minimum/maximum bounds for Kalimantan Barat
    const kalbarBounds = L.latLngBounds(
        [-2.5, 108.0], // Southwest corner
        [1.5, 115.0]   // Northeast corner
    );
    map.setMaxBounds(kalbarBounds);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxBounds: kalbarBounds
    }).addTo(map);
    
    // Load Kalbar GeoJSON boundary
    loadKalbarBoundary();
    
    // Load existing locations
    loadExistingLocations();
    
    // Add click event to map
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        // Validate that click is within Kalimantan Barat bounds
        if (!isWithinKalbarBounds(lat, lng)) {
            Swal.fire({
                icon: 'warning',
                title: 'Lokasi di Luar Kalimantan Barat',
                text: 'Silakan pilih lokasi yang berada dalam wilayah Kalimantan Barat',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Check if click is on existing location marker
        if (isClickOnExistingLocation(e.latlng)) {
            return; // Don't create new marker if clicking on existing location
        }
        
        // Hide existing location selection
        hideExistingLocationSelection();
        
        // Update hidden inputs
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        document.getElementById('selected-location-id').value = '';
        
        // Remove existing marker
        if (marker) {
            map.removeLayer(marker);
        }
        
        // Add new marker
        marker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker-new',
                html: '<div style="background-color: #007bff; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            })
        }).addTo(map);
        
        // Show coordinates in popup
        marker.bindPopup(`<strong>Lokasi Baru</strong><br>Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`).openPopup();
        
        // Show coordinates display
        const coordinatesDisplay = document.getElementById('coordinates-display');
        const coordinatesText = document.getElementById('coordinates-text');
        coordinatesText.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        coordinatesDisplay.style.display = 'block';
        
        // Get location information automatically
        getLocationInfo(lat, lng);
        
        // Zoom to selected location
        map.setView([lat, lng], 15);
    });
    
    // Set default location if coordinates exist
    const existingLat = document.getElementById('latitude').value;
    const existingLng = document.getElementById('longitude').value;
    
    if (existingLat && existingLng) {
        map.setView([existingLat, existingLng], 15);
        marker = L.marker([existingLat, existingLng]).addTo(map);
        marker.bindPopup(`Koordinat: ${existingLat}, ${existingLng}`).openPopup();
        
        // Show coordinates display
        const coordinatesDisplay = document.getElementById('coordinates-display');
        const coordinatesText = document.getElementById('coordinates-text');
        coordinatesText.textContent = `${existingLat}, ${existingLng}`;
        coordinatesDisplay.style.display = 'block';
    }
});

// Load Kalbar boundary from GeoJSON
function loadKalbarBoundary() {
    fetch('/geojson/kalbar.geojson')
        .then(response => response.json())
        .then(data => {
            // Add Kalbar boundary to map
            L.geoJSON(data, {
                style: {
                    color: '#28a745',
                    weight: 3,
                    opacity: 0.8,
                    fillColor: '#28a745',
                    fillOpacity: 0.1
                }
            }).addTo(map);
        })
        .catch(error => {
            console.error('Error loading Kalbar boundary:', error);
        });
}

// Check if coordinates are within Kalimantan Barat bounds
function isWithinKalbarBounds(lat, lng) {
    // Approximate bounds for Kalimantan Barat
    // These bounds are conservative to ensure all of Kalbar is covered
    const kalbarBounds = {
        north: 1.5,    // Northernmost point
        south: -2.5,   // Southernmost point  
        east: 115.0,   // Easternmost point
        west: 108.0    // Westernmost point
    };
    
    return lat >= kalbarBounds.south && 
           lat <= kalbarBounds.north && 
           lng >= kalbarBounds.west && 
           lng <= kalbarBounds.east;
}

// Load existing locations and display them on map
function loadExistingLocations() {
    fetch('/dashboard/locations/api/existing-locations')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.data.forEach(location => {
                    addExistingLocationMarker(location);
                });
            }
        })
        .catch(error => {
            console.error('Error loading existing locations:', error);
        });
}

// Add existing location marker to map
function addExistingLocationMarker(location) {
    const marker = L.marker([location.lat, location.lng], {
        icon: L.divIcon({
            className: 'custom-marker-existing',
            html: '<div style="background-color: #28a745; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        })
    }).addTo(map);
    
    // Add radius circle
    const circle = L.circle([location.lat, location.lng], {
        color: '#28a745',
        fillColor: '#28a745',
        fillOpacity: 0.1,
        radius: location.radius || 100
    }).addTo(map);
    
    // Create popup content
    const popupContent = `
        <div style="min-width: 200px;">
            <h6 class="mb-2 text-success">
                <i class="fas fa-map-marker-alt me-1"></i>${location.name}
            </h6>
            <p class="mb-2 small">${location.address}</p>
            <div class="small text-muted mb-2">
                <div><strong>Kecamatan:</strong> ${location.district}</div>
                <div><strong>Kab/Kota:</strong> ${location.regency}</div>
                <div><strong>Provinsi:</strong> ${location.province}</div>
                <div><strong>Tipe:</strong> ${getLocationTypeLabel(location.type)}</div>
            </div>
            <button class="btn btn-success btn-sm w-100" onclick="selectExistingLocation(${location.id})">
                <i class="fas fa-check me-1"></i>Pilih Lokasi Ini
            </button>
        </div>
    `;
    
    marker.bindPopup(popupContent);
    
    // Store marker reference
    existingLocationMarkers.push({
        marker: marker,
        circle: circle,
        location: location
    });
}

// Check if click is on existing location marker
function isClickOnExistingLocation(clickedLatLng) {
    const tolerance = 0.0001; // Small tolerance for click detection
    
    for (let item of existingLocationMarkers) {
        const markerLatLng = item.marker.getLatLng();
        const distance = clickedLatLng.distanceTo(markerLatLng);
        
        if (distance < 50) { // 50 meters tolerance
            return true;
        }
    }
    
    return false;
}

// Select existing location
function selectExistingLocation(locationId) {
    const locationItem = existingLocationMarkers.find(item => item.location.id === locationId);
    
    if (locationItem) {
        selectedExistingLocation = locationItem.location;
        
        // Update hidden inputs
        document.getElementById('latitude').value = locationItem.location.lat;
        document.getElementById('longitude').value = locationItem.location.lng;
        document.getElementById('selected-location-id').value = locationItem.location.id;
        
        // Update form fields
        document.getElementById('district').value = locationItem.location.district;
        document.getElementById('regency').value = locationItem.location.regency;
        document.getElementById('province').value = locationItem.location.province;
        document.getElementById('address').value = locationItem.location.address;
        
        // Remove existing marker
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
        
        // Show existing location selection
        showExistingLocationSelection(locationItem.location);
        
        // Show coordinates display
        const coordinatesDisplay = document.getElementById('coordinates-display');
        const coordinatesText = document.getElementById('coordinates-text');
        coordinatesText.textContent = `${locationItem.location.lat.toFixed(6)}, ${locationItem.location.lng.toFixed(6)}`;
        coordinatesDisplay.style.display = 'block';
        
        // Zoom to location
        map.setView([locationItem.location.lat, locationItem.location.lng], 15);
    }
}

// Show existing location selection UI
function showExistingLocationSelection(location) {
    const selectionDiv = document.getElementById('existing-location-selection');
    const infoDiv = document.getElementById('existing-location-info');
    
    infoDiv.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <h6 class="text-success mb-2">
                    <i class="fas fa-map-marker-alt me-1"></i>${location.name}
                </h6>
                <p class="mb-2">${location.address}</p>
                <div class="small text-muted">
                    <div><strong>Kecamatan:</strong> ${location.district}</div>
                    <div><strong>Kab/Kota:</strong> ${location.regency}</div>
                    <div><strong>Provinsi:</strong> ${location.province}</div>
                    <div><strong>Tipe:</strong> ${getLocationTypeLabel(location.type)}</div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <div class="small text-muted">
                    <div><strong>Koordinat:</strong></div>
                    <div>${location.lat.toFixed(6)}, ${location.lng.toFixed(6)}</div>
                </div>
            </div>
        </div>
    `;
    
    selectionDiv.style.display = 'block';
}

// Hide existing location selection UI
function hideExistingLocationSelection() {
    const selectionDiv = document.getElementById('existing-location-selection');
    selectionDiv.style.display = 'none';
    selectedExistingLocation = null;
}

// Get location type label
function getLocationTypeLabel(type) {
    const labels = {
        'rumah': 'Rumah',
        'kantor': 'Kantor',
        'tempat_umum': 'Tempat Umum',
        'lainnya': 'Lainnya'
    };
    
    return labels[type] || type;
}

// Get location information from coordinates
function getLocationInfo(latitude, longitude) {
    // Show loading state
    const districtField = document.getElementById('district');
    const regencyField = document.getElementById('regency');
    const provinceField = document.getElementById('province');
    
    // You would typically call an API endpoint here
    // For now, we'll use the same logic as the report form
    
    // Make AJAX request to get location info
    fetch('/dashboard/locations/api/get-location-info', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            latitude: parseFloat(latitude),
            longitude: parseFloat(longitude)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            districtField.value = data.data.district || 'Tidak Diketahui';
            regencyField.value = data.data.regency || 'Tidak Diketahui';
            provinceField.value = data.data.province || 'Kalimantan Barat';
        } else {
            // Fallback: set defaults
            provinceField.value = 'Kalimantan Barat';
            regencyField.value = 'Tidak Diketahui';
            districtField.value = 'Tidak Diketahui';
        }
    })
    .catch(error => {
        console.error('Error getting location info:', error);
        // Fallback: set defaults
        provinceField.value = 'Kalimantan Barat';
        regencyField.value = 'Tidak Diketahui';
        districtField.value = 'Tidak Diketahui';
    });
}

// Event listeners for existing location selection buttons
document.getElementById('use-existing-location').addEventListener('click', function() {
    if (selectedExistingLocation) {
        // Location is already selected, just hide the selection UI
        hideExistingLocationSelection();
    }
});

document.getElementById('create-new-location').addEventListener('click', function() {
    // Clear selected location
    document.getElementById('selected-location-id').value = '';
    selectedExistingLocation = null;
    
    // Hide selection UI
    hideExistingLocationSelection();
    
    // Clear form fields
    document.getElementById('district').value = '';
    document.getElementById('regency').value = '';
    document.getElementById('province').value = '';
    document.getElementById('address').value = '';
    
    // Show message
    Swal.fire({
        icon: 'info',
        title: 'Lokasi Baru',
        text: 'Silakan klik pada peta untuk menentukan lokasi baru',
        timer: 2000,
        showConfirmButton: false
    });
});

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