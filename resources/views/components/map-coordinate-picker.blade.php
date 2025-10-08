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
<style>
    /* Map Coordinate Picker Styles - Scoped to prevent conflicts */
    .map-coordinate-picker {
        position: relative;
        z-index: 1;
    }
    
    .map-coordinate-picker .leaflet-container {
        border-radius: 8px;
        position: relative;
        z-index: 1;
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
    
    /* Ensure map doesn't interfere with sidebar/navbar */
    .map-coordinate-picker .leaflet-popup {
        z-index: 1000 !important;
    }
    
    .map-coordinate-picker .leaflet-control-container {
        z-index: 1000 !important;
    }
</style>
@endpush

@push('scripts')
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
    
    
    const map = L.map(mapId).setView([centerLat, centerLng], zoom);
    
    
    window[`mapInstance_${mapId}`] = map;
    
    
    const kalbarBounds = L.latLngBounds(
        [bounds.south, bounds.west], 
        [bounds.north, bounds.east]   
    );
    map.setMaxBounds(kalbarBounds);
    
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxBounds: kalbarBounds
    }).addTo(map);
    
    
    loadKalbarBoundary(map);
    
    
    if (showExistingLocations && existingLocationsUrl) {
        loadExistingLocations(map, existingLocationsUrl);
    }
    
    
    const mapContainer = document.getElementById(mapId);
    if (mapContainer) {
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    
                    setTimeout(() => {
                        map.invalidateSize();
                    }, 100);
                }
            });
        });
        
        observer.observe(mapContainer);
    }
    
    let marker = null;
    
    
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        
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
        
        
        document.getElementById(mapId + '-' + latitudeField).value = lat;
        document.getElementById(mapId + '-' + longitudeField).value = lng;
        
        
        if (marker) {
            map.removeLayer(marker);
        }
        
        
        marker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker-new',
                html: '<div class="marker-inner"></div>',
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            })
        }).addTo(map);
        
        
        marker.bindPopup(`<strong>Koordinat Terpilih</strong><br>Lat: ${lat.toFixed(6)}<br>Lng: ${lng.toFixed(6)}`).openPopup();
        
        
        const coordinatesDisplay = document.getElementById(mapId + '-coordinates-display');
        const coordinatesText = document.getElementById(mapId + '-coordinates-text');
        coordinatesText.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        coordinatesDisplay.style.display = 'block';
        
        
        map.setView([lat, lng], 15);
        
        
        const event = new CustomEvent('coordinatesSelected', {
            detail: { lat: lat, lng: lng, mapId: mapId }
        });
        document.dispatchEvent(event);
    });
    
    
    const existingLat = document.getElementById(mapId + '-' + latitudeField).value;
    const existingLng = document.getElementById(mapId + '-' + longitudeField).value;
    
    if (existingLat && existingLng) {
        
        const existingMarkerIcon = L.divIcon({
            className: 'custom-marker-new',
            html: '<div class="marker-inner"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });
        
        map.setView([existingLat, existingLng], 15);
        marker = L.marker([existingLat, existingLng], { icon: existingMarkerIcon }).addTo(map);
        marker.bindPopup(`Koordinat Lokasi: ${existingLat}, ${existingLng}`).openPopup();
        
        
        const coordinatesDisplay = document.getElementById(mapId + '-coordinates-display');
        const coordinatesText = document.getElementById(mapId + '-coordinates-text');
        coordinatesText.textContent = `${existingLat}, ${existingLng}`;
        coordinatesDisplay.style.display = 'block';
    }
});


let kalbarBoundaryData = null;


function loadKalbarBoundary(map) {
    fetch('/geojson/kalbar.geojson')
        .then(response => response.json())
        .then(data => {
            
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


function addExistingLocationMarker(map, location) {
    const marker = L.marker([location.lat, location.lng], {
        icon: L.divIcon({
            className: 'custom-marker-existing',
            html: '<div class="marker-inner"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        })
    }).addTo(map);
    
    
    const circle = L.circle([location.lat, location.lng], {
        color: '#28a745',
        fillColor: '#28a745',
        fillOpacity: 0.1,
        radius: location.radius || 100
    }).addTo(map);
    
    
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


function isWithinKalbarBounds(lat, lng, bounds) {
    
    if (lat < bounds.south || lat > bounds.north || lng < bounds.west || lng > bounds.east) {
        return false;
    }
    
    
    if (!kalbarBoundaryData) {
        return true;
    }
    
    
    try {
        const isInside = isPointInKalbarBoundary(lat, lng);
        return isInside;
    } catch (error) {
        console.error('Error in point-in-polygon check:', error);
        return false;
    }
}


function isPointInKalbarBoundary(lat, lng) {
    if (!kalbarBoundaryData || !kalbarBoundaryData.features) {
        return false;
    }
    
    
    for (let feature of kalbarBoundaryData.features) {
        if (isPointInFeature(lat, lng, feature)) {
            return true;
        }
    }
    
    return false;
}


function isPointInFeature(lat, lng, feature) {
    if (!feature.geometry) return false;
    
    try {
        if (feature.geometry.type === 'MultiPolygon') {
            
            for (let polygon of feature.geometry.coordinates) {
                if (polygon && polygon[0] && isPointInPolygon(lat, lng, polygon[0])) {
                    return true;
                }
            }
        } else if (feature.geometry.type === 'Polygon') {
            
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


function isPointInPolygon(lat, lng, polygon) {
    let inside = false;
    
    for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
        
        const xi = polygon[i][0]; 
        const yi = polygon[i][1]; 
        const xj = polygon[j][0]; 
        const yj = polygon[j][1]; 
        
        if (((yi > lat) !== (yj > lat)) && (lng < (xj - xi) * (lat - yi) / (yj - yi) + xi)) {
            inside = !inside;
        }
    }
    
    return inside;
}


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


window.getMapInstance = function(mapId) {
    return window[`mapInstance_${mapId}`] || null;
};
</script>
@endpush
