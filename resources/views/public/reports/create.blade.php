@extends('layouts.guest')

@section('title', 'Laporkan Kasus - SIG Narkoba Kalbar')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="card-title mb-0 d-flex align-items-center justify-content-center">
                        <i class="fas fa-exclamation-triangle me-3"></i>
                        Laporkan Kasus Narkoba
                    </h3>
                    <p class="mb-0 mt-2 opacity-75">Bantu kami memberantas peredaran narkoba di Kalimantan Barat</p>
                </div>
                <div class="card-body p-4">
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

                    {{-- Step Progress Component --}}
                    <x-step-progress 
                        :currentStep="$currentStep ?? 1" 
                        :totalSteps="3"
                        :labels="['Aduan', 'Data Diri', 'Review']"
                        class="public-step-progress"
                    />

                    <form action="{{ route('public.reports.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
                        @csrf
                        
                        <!-- Step 1: Aduan -->
                        <div class="public-form-step active" id="step1-content">
                            <h5 class="mb-4 text-primary">
                                <i class="fas fa-clipboard-list me-2"></i>Informasi Aduan
                            </h5>
                        
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">
                                    <i class="fas fa-heading me-1 text-primary"></i>Judul Laporan
                                </label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                    id="title" name="title" 
                                    value="{{ old('title') }}" 
                                    placeholder="Masukkan judul laporan yang singkat dan jelas..." required>
                                <div class="form-text">
                                    Judul harus menggambarkan inti dari laporan Anda (maksimal 100 karakter)
                                </div>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        <div class="mb-4">
                            <label for="report_content" class="form-label fw-semibold">
                                <i class="fas fa-file-alt me-1 text-primary"></i>Isi Laporan
                            </label>
                            <textarea class="form-control @error('report_content') is-invalid @enderror" 
                                id="report_content" name="report_content" rows="8" 
                                placeholder="Jelaskan detail laporan Anda..." required>{{ old('report_content') }}</textarea>
                            @error('report_content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="attachment" class="form-label fw-semibold">
                                <i class="fas fa-paperclip me-1 text-primary"></i>Lampiran (Opsional)
                            </label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                id="attachment" name="attachment" 
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                onchange="previewAttachment(this)">
                            <div class="form-text">
                                Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG (Maksimal 10MB)
                            </div>
                            <div id="attachment-preview-step1" class="mt-3" style="display: none;">
                                <div class="alert alert-info">
                                    <i class="fas fa-image me-2"></i>
                                    <strong>Preview Gambar:</strong>
                                </div>
                                <img id="attachment-image-step1" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 300px;">
                            </div>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal dan Waktu Kejadian -->
                        <div class="mb-4">
                            <label for="incident_datetime" class="form-label fw-semibold">
                                <i class="fas fa-calendar-alt me-1 text-primary"></i>Tanggal dan Waktu Kejadian
                            </label>
                            <input type="datetime-local" class="form-control @error('incident_datetime') is-invalid @enderror" 
                                id="incident_datetime" name="incident_datetime" 
                                value="{{ old('incident_datetime') }}" required>
                            @error('incident_datetime')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-map-marker-alt me-1 text-primary"></i>Lokasi Kejadian
                            </label>
                            
                            <!-- Peta Interaktif -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-map me-1 text-primary"></i>Pilih Lokasi di Peta
                                </label>
                                <div id="map" style="height: 400px; border: 1px solid #ddd; border-radius: 8px;"></div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <strong>Petunjuk:</strong> 
                                    <span class="text-success">●</span> Hijau = Lokasi yang sudah ada (klik untuk memilih)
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
                            
                            <!-- Alamat Detail -->
                            <div class="mb-3">
                                <label for="detailed_address" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>Alamat Detail
                                </label>
                                <textarea class="form-control @error('detailed_address') is-invalid @enderror" 
                                    id="detailed_address" name="detailed_address" rows="3" 
                                    placeholder="Masukkan alamat detail lokasi kejadian..." required>{{ old('detailed_address') }}</textarea>
                                <div class="form-text">
                                    Jelaskan alamat lengkap lokasi kejadian untuk memudahkan verifikasi
                                </div>
                                @error('detailed_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Koordinat Display -->
                            <div class="alert alert-info" id="coordinates-display" style="display: none;">
                                <i class="fas fa-crosshairs me-2"></i>
                                <strong>Koordinat Terpilih:</strong> 
                                <span id="coordinates-text">-</span>
                            </div>
                        </div>

                        <!-- Status Rahasia/Anonim -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-shield-alt me-1 text-primary"></i>Status Laporan
                            </label>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_confidential" name="is_confidential" 
                                            value="1" {{ old('is_confidential') ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="is_confidential">
                                            <i class="fas fa-lock me-1 text-warning"></i>Laporan Rahasia
                                        </label>
                                        <div class="form-text">Laporan akan dirahasiakan dan tidak akan dipublikasikan</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_anonymous" name="is_anonymous" 
                                            value="1" {{ old('is_anonymous') ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="is_anonymous">
                                            <i class="fas fa-user-secret me-1 text-secondary"></i>Laporan Anonim
                                        </label>
                                        <div class="form-text">Identitas pelapor akan disembunyikan</div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                            <div class="public-step-buttons">
                                <div></div>
                                <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Data Diri -->
                        <div class="public-form-step" id="step2-content">
                            <h5 class="mb-4 text-primary">
                                <i class="fas fa-user me-2"></i>Data Pelapor
                            </h5>
                            
                            <div class="mb-4">
                                <label for="reporter_name" class="form-label fw-semibold">
                                    <i class="fas fa-user me-1 text-primary"></i>Nama Lengkap
                                </label>
                                <input type="text" class="form-control @error('reporter_name') is-invalid @enderror" 
                                    id="reporter_name" name="reporter_name" 
                                    value="{{ old('reporter_name', auth()->user()->full_name ?? '') }}" required>
                                @error('reporter_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_phone" class="form-label fw-semibold">
                                    <i class="fas fa-phone me-1 text-primary"></i>Nomor Telepon
                                </label>
                                <input type="text" class="form-control @error('reporter_phone') is-invalid @enderror" 
                                    id="reporter_phone" name="reporter_phone" 
                                    value="{{ old('reporter_phone', auth()->user()->phone_number ?? '') }}" required>
                                @error('reporter_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-1 text-primary"></i>Email
                                </label>
                                <input type="email" class="form-control @error('reporter_email') is-invalid @enderror" 
                                    id="reporter_email" name="reporter_email" 
                                    value="{{ old('reporter_email', auth()->user()->email ?? '') }}" required>
                                @error('reporter_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_address" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>Alamat
                                </label>
                                <textarea class="form-control @error('reporter_address') is-invalid @enderror" 
                                    id="reporter_address" name="reporter_address" rows="3" 
                                    placeholder="Alamat lengkap pelapor..." required>{{ old('reporter_address') }}</textarea>
                                @error('reporter_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_relation" class="form-label fw-semibold">
                                    <i class="fas fa-link me-1 text-primary"></i>Hubungan dengan Kasus
                                </label>
                                <select class="form-select @error('reporter_relation') is-invalid @enderror" 
                                    id="reporter_relation" name="reporter_relation" required>
                                    <option value="">-- Pilih Hubungan --</option>
                                    <option value="witness" {{ old('reporter_relation') == 'witness' ? 'selected' : '' }}>
                                        Saksi Mata
                                    </option>
                                    <option value="victim" {{ old('reporter_relation') == 'victim' ? 'selected' : '' }}>
                                        Korban
                                    </option>
                                    <option value="family" {{ old('reporter_relation') == 'family' ? 'selected' : '' }}>
                                        Keluarga
                                    </option>
                                    <option value="neighbor" {{ old('reporter_relation') == 'neighbor' ? 'selected' : '' }}>
                                        Tetangga
                                    </option>
                                    <option value="community" {{ old('reporter_relation') == 'community' ? 'selected' : '' }}>
                                        Masyarakat Umum
                                    </option>
                                    <option value="other" {{ old('reporter_relation') == 'other' ? 'selected' : '' }}>
                                        Lainnya
                                    </option>
                                </select>
                                @error('reporter_relation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="public-step-buttons">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Review -->
                        <div class="public-form-step" id="step3-content">
                            <h5 class="mb-4 text-primary">
                                <i class="fas fa-check-circle me-2"></i>Review & Konfirmasi
                            </h5>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Perhatian:</strong> Silakan periksa kembali semua informasi yang telah Anda masukkan. 
                                Setelah dikirim, laporan tidak dapat diubah.
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Informasi Aduan</h6>
                                    <div class="mb-3">
                                        <strong>Judul Laporan:</strong>
                                        <div id="review-title" class="border p-2 rounded bg-light fw-semibold">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Tanggal & Waktu Kejadian:</strong>
                                        <span id="review-incident-datetime">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Alamat Detail:</strong>
                                        <div id="review-location" class="border p-2 rounded bg-light" style="max-height: 80px; overflow-y: auto;">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Koordinat:</strong>
                                        <span id="review-coordinates">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Provinsi:</strong>
                                        <span id="review-province">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Kabupaten/Kota:</strong>
                                        <span id="review-regency">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Kecamatan:</strong>
                                        <span id="review-district">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Isi Laporan:</strong>
                                        <div id="review-content" class="border p-2 rounded bg-light" style="max-height: 150px; overflow-y: auto;">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Lampiran:</strong>
                                        <div id="review-attachment">-</div>
                                        <div id="attachment-preview" class="mt-2" style="display: none;">
                                            <img id="attachment-image" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Data Pelapor</h6>
                                    <div class="mb-3">
                                        <strong>Nama:</strong>
                                        <span id="review-name">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Telepon:</strong>
                                        <span id="review-phone">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Email:</strong>
                                        <span id="review-email">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Alamat:</strong>
                                        <div id="review-address" class="border p-2 rounded bg-light" style="max-height: 100px; overflow-y: auto;">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Hubungan:</strong>
                                        <span id="review-relation">-</span>
                                    </div>
                                    
                                    <h6 class="text-primary mb-3 mt-4">Status Laporan</h6>
                                    <div class="mb-3">
                                        <strong>Kerahasiaan:</strong>
                                        <span id="review-confidentiality">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="public-step-buttons">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Laporan
                            </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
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
    fetch('{{ route("public.reports.existing-locations") }}')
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
        radius: location.radius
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
        
        // Update address field
        document.getElementById('detailed_address').value = locationItem.location.address;
        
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
        'tempat_kejadian': 'Tempat Kejadian',
        'tempat_penyimpanan': 'Tempat Penyimpanan',
        'tempat_penangkapan': 'Tempat Penangkapan',
        'tempat_lainnya': 'Tempat Lainnya'
    };
    
    return labels[type] || type;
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
    
    // Clear address field
    document.getElementById('detailed_address').value = '';
    
    // Show message
    Swal.fire({
        icon: 'info',
        title: 'Lokasi Baru',
        text: 'Silakan klik pada peta untuk menentukan lokasi baru',
        timer: 2000,
        showConfirmButton: false
    });
});

// Step navigation functions
function nextStep(currentStep) {
    if (currentStep === 1) {
        if (!validateStep1()) return;
    } else if (currentStep === 2) {
        if (!validateStep2()) return;
    }

    // Hide current step
    document.getElementById(`step${currentStep}-content`).classList.remove('active');
    // Show next step
    document.getElementById(`step${currentStep + 1}-content`).classList.add('active');
    
    // Update progress indicators - using component data attributes
    updateStepProgress(currentStep + 1);

    // Update review data if going to step 3
    if (currentStep === 2) {
        updateReviewData();
    }
}

function prevStep(currentStep) {
    // Hide current step
    document.getElementById(`step${currentStep}-content`).classList.remove('active');
    // Show previous step
    document.getElementById(`step${currentStep - 1}-content`).classList.add('active');
    
    // Update progress indicators - using component data attributes
    updateStepProgress(currentStep - 1);
}

function updateStepProgress(step) {
    // Get the step progress container
    const stepContainer = document.querySelector('.step-progress-container');
    if (!stepContainer) return;
    
    // Update data attribute
    stepContainer.setAttribute('data-current-step', step);
    
    // Update step progress class
    const stepProgress = stepContainer.querySelector('.step-progress');
    if (stepProgress) {
        // Remove all step classes
        stepProgress.classList.remove('step-1', 'step-2', 'step-3');
        // Add current step class
        stepProgress.classList.add(`step-${step}`);
        
        // Update individual step items using ID
        for (let i = 1; i <= 3; i++) {
            const stepElement = document.getElementById(`step${i}`);
            if (stepElement) {
                stepElement.classList.remove('active', 'completed');
                
                if (i < step) {
                    stepElement.classList.add('completed');
                } else if (i === step) {
                    stepElement.classList.add('active');
                }
            }
        }
    }
}

// Step progress is initialized by the component on page load

// Validation functions
function validateStep1() {
    const title = document.getElementById('title').value;
    const reportContent = document.getElementById('report_content').value;
    const incidentDatetime = document.getElementById('incident_datetime').value;
    const detailedAddress = document.getElementById('detailed_address').value;
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    
    if (!title || !reportContent || !incidentDatetime || !detailedAddress) {
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi semua field yang diperlukan',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (title.length < 5) {
        Swal.fire({
            icon: 'warning',
            title: 'Judul Terlalu Pendek',
            text: 'Judul laporan minimal 5 karakter',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (title.length > 100) {
        Swal.fire({
            icon: 'warning',
            title: 'Judul Terlalu Panjang',
            text: 'Judul laporan maksimal 100 karakter',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (reportContent.length < 10) {
        Swal.fire({
            icon: 'warning',
            title: 'Isi Laporan Terlalu Pendek',
            text: 'Isi laporan minimal 10 karakter',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (detailedAddress.length < 10) {
        Swal.fire({
            icon: 'warning',
            title: 'Alamat Terlalu Pendek',
            text: 'Alamat detail minimal 10 karakter',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!latitude || !longitude) {
        Swal.fire({
            icon: 'warning',
            title: 'Lokasi Belum Dipilih',
            text: 'Silakan klik pada peta untuk menentukan lokasi kejadian',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    return true;
}

function validateStep2() {
    const reporterName = document.getElementById('reporter_name').value;
    const reporterPhone = document.getElementById('reporter_phone').value;
    const reporterEmail = document.getElementById('reporter_email').value;
    const reporterAddress = document.getElementById('reporter_address').value;
    const reporterRelation = document.getElementById('reporter_relation').value;
    
    if (!reporterName || !reporterPhone || !reporterEmail || !reporterAddress || !reporterRelation) {
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi semua field yang diperlukan',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!isValidEmail(reporterEmail)) {
        Swal.fire({
            icon: 'error',
            title: 'Email Tidak Valid',
            text: 'Silakan masukkan alamat email yang valid',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!isValidPhoneNumber(reporterPhone)) {
        Swal.fire({
            icon: 'error',
            title: 'Nomor Telepon Tidak Valid',
            text: 'Silakan masukkan nomor telepon yang valid (10-13 digit)',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    return true;
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhoneNumber(phone) {
    return /^[0-9]{10,13}$/.test(phone.replace(/[-\s]/g, ''));
}

// Update review data
function updateReviewData() {
    // Get title
    const title = document.getElementById('title').value;
    document.getElementById('review-title').textContent = title || '-';
    
    // Get report content
    const reportContent = document.getElementById('report_content').value;
    document.getElementById('review-content').textContent = reportContent || '-';
    
    // Get attachment
    const attachment = document.getElementById('attachment').files[0];
    const attachmentPreview = document.getElementById('attachment-preview');
    const attachmentImage = document.getElementById('attachment-image');
    
    if (attachment) {
        document.getElementById('review-attachment').textContent = attachment.name;
        
        // Check if it's an image file
        if (attachment.type.startsWith('image/')) {
            // Show image preview
            const reader = new FileReader();
            reader.onload = function(e) {
                attachmentImage.src = e.target.result;
                attachmentPreview.style.display = 'block';
            };
            reader.readAsDataURL(attachment);
        } else {
            // Hide image preview for non-image files
            attachmentPreview.style.display = 'none';
        }
    } else {
        document.getElementById('review-attachment').textContent = 'Tidak ada lampiran';
        attachmentPreview.style.display = 'none';
    }
    
    // Get incident datetime
    const incidentDatetime = document.getElementById('incident_datetime').value;
    document.getElementById('review-incident-datetime').textContent = incidentDatetime ? new Date(incidentDatetime).toLocaleString('id-ID') : '-';
    
    // Get location data
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    const detailedAddress = document.getElementById('detailed_address').value;
    document.getElementById('review-location').textContent = detailedAddress || '-';
    document.getElementById('review-coordinates').textContent = (latitude && longitude) ? `${parseFloat(latitude).toFixed(6)}, ${parseFloat(longitude).toFixed(6)}` : '-';
    
    // Get location info from coordinates
    if (latitude && longitude) {
        getLocationInfoForPreview(latitude, longitude);
    } else {
        // Reset location info if no coordinates
        document.getElementById('review-province').textContent = '-';
        document.getElementById('review-regency').textContent = '-';
        document.getElementById('review-district').textContent = '-';
    }
    
    // Get confidentiality status
    const isConfidential = document.getElementById('is_confidential').checked;
    const isAnonymous = document.getElementById('is_anonymous').checked;
    
    let confidentialityStatus = 'Publik';
    if (isAnonymous) {
        confidentialityStatus = 'Anonim';
    } else if (isConfidential) {
        confidentialityStatus = 'Rahasia';
    }
    
    document.getElementById('review-confidentiality').textContent = confidentialityStatus;
    
    // Get reporter data
    document.getElementById('review-name').textContent = document.getElementById('reporter_name').value || '-';
    document.getElementById('review-phone').textContent = document.getElementById('reporter_phone').value || '-';
    document.getElementById('review-email').textContent = document.getElementById('reporter_email').value || '-';
    document.getElementById('review-address').textContent = document.getElementById('reporter_address').value || '-';
    
    // Get reporter relation
    const relationSelect = document.getElementById('reporter_relation');
    const selectedRelation = relationSelect.options[relationSelect.selectedIndex];
    document.getElementById('review-relation').textContent = selectedRelation.text || '-';
}

// Get location info from coordinates for preview
function getLocationInfoForPreview(latitude, longitude) {
    // Show loading state
    document.getElementById('review-province').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
    document.getElementById('review-regency').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
    document.getElementById('review-district').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
    
    // Make AJAX request to get location info
    fetch('{{ route("public.reports.get-location-info") }}', {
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
            document.getElementById('review-province').textContent = data.data.province || 'Tidak Diketahui';
            document.getElementById('review-regency').textContent = data.data.regency || 'Tidak Diketahui';
            document.getElementById('review-district').textContent = data.data.district || 'Tidak Diketahui';
        } else {
            // Show error state
            document.getElementById('review-province').textContent = 'Gagal memuat';
            document.getElementById('review-regency').textContent = 'Gagal memuat';
            document.getElementById('review-district').textContent = 'Gagal memuat';
        }
    })
    .catch(error => {
        console.error('Error getting location info:', error);
        // Show error state
        document.getElementById('review-province').textContent = 'Gagal memuat';
        document.getElementById('review-regency').textContent = 'Gagal memuat';
        document.getElementById('review-district').textContent = 'Gagal memuat';
    });
}

// Handle form submission with SweetAlert
document.getElementById('reportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate all steps before submission
    if (!validateStep1() || !validateStep2()) {
        return false;
    }
    
    // Show confirmation dialog
    Swal.fire({
        title: 'Kirim Laporan?',
        text: 'Pastikan semua informasi sudah benar',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Kirim!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Mengirim Laporan...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit form
            this.submit();
        }
    });
});

// Prevent form submission on enter key
document.getElementById('reportForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
    }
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

// Handle error message from session
@if (session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK'
        });
    });
@endif

// Function to preview attachment in step 1
function previewAttachment(input) {
    const previewContainer = document.getElementById('attachment-preview-step1');
    const previewImage = document.getElementById('attachment-image-step1');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Check if it's an image file
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            // Hide preview for non-image files
            previewContainer.style.display = 'none';
        }
    } else {
        previewContainer.style.display = 'none';
    }
}
</script>
@endpush