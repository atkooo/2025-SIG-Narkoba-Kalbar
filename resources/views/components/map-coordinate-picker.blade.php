@props([
    'latitudeField' => 'latitude',
    'longitudeField' => 'longitude',
    'latitude' => null,
    'longitude' => null,
    'height' => '400px',
    'centerLat' => -0.7893,
    'centerLng' => 113.9213,
    'zoom' => 8,
    'bounds' => [
        'north' => 2.0,
        'south' => -3.0,
        'east' => 116.0,
        'west' => 107.0
    ],
    'showExistingLocations' => false,
    'existingLocationsUrl' => null,
    'mapId' => 'coordinateMap'
])

<div class="map-coordinate-picker" data-map-id="{{ $mapId }}">
    <div class="mb-3">
        <label class="form-label fw-semibold">
            <i class="fas fa-map-marker-alt me-1 text-primary"></i>Pilih Koordinat di Peta
        </label>
        
        <!-- Map Container -->
        <div id="{{ $mapId }}" style="height: {{ $height }}; border: 1px solid #ddd; border-radius: 8px;"></div>
        
        <!-- Instructions -->
        <div class="form-text mt-2">
            <i class="fas fa-info-circle me-1"></i>
            Klik pada peta untuk memilih koordinat
            <span class="text-success ms-3">●</span> Hijau = Lokasi yang sudah ada
        </div>
    </div>
    
    <!-- Coordinate Display -->
    <div class="alert alert-info" id="{{ $mapId }}-coordinates-display" style="display: none;">
        <i class="fas fa-crosshairs me-2"></i>
        <strong>Koordinat Terpilih:</strong> 
        <span id="{{ $mapId }}-coordinates-text">-</span>
    </div>
    
    <!-- Hidden inputs untuk koordinat -->
    <input type="hidden" id="{{ $mapId }}-{{ $latitudeField }}" name="{{ $latitudeField }}" value="{{ old($latitudeField, $latitude) }}">
    <input type="hidden" id="{{ $mapId }}-{{ $longitudeField }}" name="{{ $longitudeField }}" value="{{ old($longitudeField, $longitude) }}">
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .map-coordinate-picker .leaflet-container {
        border-radius: 8px;
    }
    
    .map-coordinate-picker .custom-marker-new {
        background-color: #007bff;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .map-coordinate-picker .custom-marker-existing {
        background-color: #28a745;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .map-coordinate-picker .marker-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background-color: inherit;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapId = '{{ $mapId }}';
    const latitudeField = '{{ $latitudeField }}';
    const longitudeField = '{{ $longitudeField }}';
    const centerLat = {{ $centerLat }};
    const centerLng = {{ $centerLng }};
    const zoom = {{ $zoom }};
    const bounds = @json($bounds);
    const showExistingLocations = {{ $showExistingLocations ? 'true' : 'false' }};
    const existingLocationsUrl = '{{ $existingLocationsUrl }}';
    
    // Initialize map
    const map = L.map(mapId).setView([centerLat, centerLng], zoom);
    
    // Store map instance globally for external access
    window[`mapInstance_${mapId}`] = map;
    
    // Set bounds for Kalimantan Barat
    const kalbarBounds = L.latLngBounds(
        [bounds.south, bounds.west], // Southwest corner
        [bounds.north, bounds.east]   // Northeast corner
    );
    map.setMaxBounds(kalbarBounds);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxBounds: kalbarBounds
    }).addTo(map);
    
    // Load Kalbar boundary
    loadKalbarBoundary(map);
    
    // Load existing locations if enabled
    if (showExistingLocations && existingLocationsUrl) {
        loadExistingLocations(map, existingLocationsUrl);
    }
    
    // Add event listener for when map becomes visible
    const mapContainer = document.getElementById(mapId);
    if (mapContainer) {
        // Use Intersection Observer to detect when map becomes visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Map is now visible, ensure it renders properly
                    setTimeout(() => {
                        map.invalidateSize();
                    }, 100);
                }
            });
        });
        
        observer.observe(mapContainer);
    }
    
    let marker = null;
    
    // Add click event to map
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        // Validate that click is within Kalimantan Barat bounds
        if (!isWithinKalbarBounds(lat, lng, bounds)) {
            Swal.fire({
                icon: 'error',
                title: 'Lokasi di Luar Area',
                text: 'Silakan pilih lokasi yang berada di dalam wilayah yang diizinkan.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545'
            });
            return;
        }
        
        // Update hidden inputs
        document.getElementById(mapId + '-' + latitudeField).value = lat;
        document.getElementById(mapId + '-' + longitudeField).value = lng;
        
        // Remove existing marker
        if (marker) {
            map.removeLayer(marker);
        }
        
        // Add new marker
        marker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker-new',
                html: '<div class="marker-inner"></div>',
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            })
        }).addTo(map);
        
        // Show coordinates in popup
        marker.bindPopup(`<strong>Koordinat Terpilih</strong><br>Lat: ${lat.toFixed(6)}<br>Lng: ${lng.toFixed(6)}`).openPopup();
        
        // Show coordinates display
        const coordinatesDisplay = document.getElementById(mapId + '-coordinates-display');
        const coordinatesText = document.getElementById(mapId + '-coordinates-text');
        coordinatesText.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        coordinatesDisplay.style.display = 'block';
        
        // Zoom to selected location
        map.setView([lat, lng], 15);
        
        // Trigger custom event for other components
        const event = new CustomEvent('coordinatesSelected', {
            detail: { lat: lat, lng: lng, mapId: mapId }
        });
        document.dispatchEvent(event);
    });
    
    // Set default location if coordinates exist
    const existingLat = document.getElementById(mapId + '-' + latitudeField).value;
    const existingLng = document.getElementById(mapId + '-' + longitudeField).value;
    
    if (existingLat && existingLng) {
        // Use custom icon for existing location marker
        const existingMarkerIcon = L.divIcon({
            className: 'custom-marker-new',
            html: '<div class="marker-inner"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });
        
        map.setView([existingLat, existingLng], 15);
        marker = L.marker([existingLat, existingLng], { icon: existingMarkerIcon }).addTo(map);
        marker.bindPopup(`Koordinat Lokasi: ${existingLat}, ${existingLng}`).openPopup();
        
        // Show coordinates display
        const coordinatesDisplay = document.getElementById(mapId + '-coordinates-display');
        const coordinatesText = document.getElementById(mapId + '-coordinates-text');
        coordinatesText.textContent = `${existingLat}, ${existingLng}`;
        coordinatesDisplay.style.display = 'block';
    }
});

// Store Kalbar boundary data globally for validation
let kalbarBoundaryData = null;

// Load Kalbar boundary from GeoJSON
function loadKalbarBoundary(map) {
    fetch('/geojson/kalbar.geojson')
        .then(response => response.json())
        .then(data => {
            // Store boundary data for validation
            kalbarBoundaryData = data;
            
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

// Load existing locations and display them on map
function loadExistingLocations(map, url) {
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.data.forEach(location => {
                    addExistingLocationMarker(map, location);
                });
            }
        })
        .catch(error => {
            console.error('Error loading existing locations:', error);
        });
}

// Add existing location marker to map
function addExistingLocationMarker(map, location) {
    const marker = L.marker([location.lat, location.lng], {
        icon: L.divIcon({
            className: 'custom-marker-existing',
            html: '<div class="marker-inner"></div>',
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
            </div>
        </div>
    `;
    
    marker.bindPopup(popupContent);
}

// Check if coordinates are within Kalimantan Barat boundaries - STRICT MODE
function isWithinKalbarBounds(lat, lng, bounds) {
    // Primary check: simple bounds for performance
    if (lat < bounds.south || lat > bounds.north || lng < bounds.west || lng > bounds.east) {
        return false;
    }
    
    // If boundary data is not loaded yet, use bounds check as fallback
    if (!kalbarBoundaryData) {
        return true;
    }
    
    // STRICT check: point-in-polygon is the final authority
    try {
        const isInside = isPointInKalbarBoundary(lat, lng);
        return isInside;
    } catch (error) {
        console.error('Error in point-in-polygon check:', error);
        return false;
    }
}

// Point-in-polygon algorithm for Kalbar boundary - STRICT MODE
function isPointInKalbarBoundary(lat, lng) {
    if (!kalbarBoundaryData || !kalbarBoundaryData.features) {
        return false;
    }
    
    // Check each feature (regency) in Kalbar
    for (let feature of kalbarBoundaryData.features) {
        if (isPointInFeature(lat, lng, feature)) {
            return true;
        }
    }
    
    return false;
}

// Check if point is within a specific feature
function isPointInFeature(lat, lng, feature) {
    if (!feature.geometry) return false;
    
    try {
        if (feature.geometry.type === 'MultiPolygon') {
            // Handle MultiPolygon geometry
            for (let polygon of feature.geometry.coordinates) {
                if (polygon && polygon[0] && isPointInPolygon(lat, lng, polygon[0])) {
                    return true;
                }
            }
        } else if (feature.geometry.type === 'Polygon') {
            // Handle Polygon geometry
            if (feature.geometry.coordinates && feature.geometry.coordinates[0]) {
                return isPointInPolygon(lat, lng, feature.geometry.coordinates[0]);
            }
        }
    } catch (error) {
        console.error('Error in isPointInFeature:', error);
        return false;
    }
    
    return false;
}

// Ray casting algorithm for point-in-polygon test
function isPointInPolygon(lat, lng, polygon) {
    let inside = false;
    
    for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
        // GeoJSON format: [longitude, latitude]
        const xi = polygon[i][0]; // longitude
        const yi = polygon[i][1]; // latitude
        const xj = polygon[j][0]; // longitude
        const yj = polygon[j][1]; // latitude
        
        if (((yi > lat) !== (yj > lat)) && (lng < (xj - xi) * (lat - yi) / (yj - yi) + xi)) {
            inside = !inside;
        }
    }
    
    return inside;
}

// Function to zoom to specific coordinates (can be called externally)
window.zoomToCoordinates = function(mapId, lat, lng, zoom = 13) {
    const map = window[`mapInstance_${mapId}`];
    if (map) {
        map.invalidateSize();
        map.setView([lat, lng], zoom, {
            animate: true,
            duration: 1.2
        });
        
        setTimeout(() => {
            map.invalidateSize();
        }, 200);
        
        setTimeout(() => {
            map.invalidateSize();
        }, 1000);
    }
};

// Function to get map instance (can be called externally)
window.getMapInstance = function(mapId) {
    return window[`mapInstance_${mapId}`] || null;
};
</script>
@endpush
