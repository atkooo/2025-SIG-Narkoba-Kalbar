@extends('layouts.guest')

@php
    $pageClass = 'map-page';
@endphp

@section('title', 'Peta Interaktif - SIG Narkoba Kalbar')

@section('content')
<!-- Map Header Section -->
<div class="map-header-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="map-header-content">
                    <div class="map-badge mb-3">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        <span>Peta Interaktif Real-time</span>
                    </div>
                    
                    <h1 class="map-title">
                        <span class="text-gradient">Peta Kasus Narkoba</span>
                        <br><span class="map-subtitle-text">Kalimantan Barat</span>
                    </h1>
                    
                    <p class="map-description">
                        Pantau distribusi kasus narkoba secara real-time di seluruh Kalimantan Barat. 
                        Data diperbarui otomatis untuk memberikan informasi terkini tentang 
                        pola kejadian narkoba di wilayah ini. Informasi detail lokasi telah 
                        disamarkan untuk keamanan dan privasi.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="map-stats-summary">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $stats['total_cases'] }}</div>
                            <div class="stat-label">Total Kasus</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $stats['total_locations'] }}</div>
                            <div class="stat-label">Lokasi Aktif</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $stats['this_month'] }}</div>
                            <div class="stat-label">Bulan Ini</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Controls Section -->
<div class="map-controls-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="map-controls">
                    <div class="control-group">
                        <label for="statusFilter" class="control-label">
                            <i class="fas fa-filter me-2"></i>Filter Status:
                        </label>
                        <select id="statusFilter" class="form-select">
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <label for="dateFromFilter" class="control-label">
                            <i class="fas fa-calendar me-2"></i>Dari Tanggal:
                        </label>
                        <input type="date" id="dateFromFilter" class="form-control">
                    </div>
                    
                    <div class="control-group">
                        <label for="dateToFilter" class="control-label">
                            <i class="fas fa-calendar me-2"></i>Sampai Tanggal:
                        </label>
                        <input type="date" id="dateToFilter" class="form-control">
                    </div>
                    
                    <div class="control-group">
                        <button id="refreshData" class="btn btn-primary">
                            <i class="fas fa-sync-alt me-2"></i>Refresh Data
                        </button>
                    </div>
                    
                    <div class="control-group">
                        <div class="auto-refresh-control">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autoRefresh" checked>
                                <label class="form-check-label" for="autoRefresh">
                                    Auto Refresh (5 menit)
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="control-group">
                        <div class="boundary-control">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="showBoundary" checked>
                                <label class="form-check-label" for="showBoundary">
                                    <i class="fas fa-map-marked-alt me-2"></i>Tampilkan Batas Provinsi
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="control-group">
                        <div class="zoom-info">
                            <small class="text-muted">
                                <i class="fas fa-search-plus me-1"></i>Zoom Level: <span id="zoomLevel">7</span> (Max: 13)
                            </small>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>Heatmap: Ukuran minimum 25px
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Container -->
<div class="map-container-section">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-12">
                <div id="map" class="interactive-map">
                    <!-- Map Legend - Positioned inside map at top-right -->
                    <div class="map-legend-overlay">
                        <div class="map-legend">
                            <h6 class="legend-title">
                                <i class="fas fa-info-circle me-2"></i>Keterangan Peta
                            </h6>
                            <div class="legend-items">
                                <div class="legend-item">
                                    <div class="legend-marker heatmap-low"></div>
                                    <span>Aktivitas Rendah (1 laporan)</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-marker heatmap-medium"></div>
                                    <span>Aktivitas Sedang (2-3 laporan)</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-marker heatmap-high"></div>
                                    <span>Aktivitas Tinggi (4-5 laporan)</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-marker heatmap-very-high"></div>
                                    <span>Aktivitas Sangat Tinggi (>5 laporan)</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-marker boundary-marker"></div>
                                    <span>Batas Provinsi</span>
                                </div>
                            </div>
                            
                            <div class="legend-status">
                                <h6 class="legend-subtitle">Status Kasus:</h6>
                                <div class="status-legend">
                                    <span class="badge bg-warning">Dilaporkan</span>
                                    <span class="badge bg-info">Investigasi</span>
                                    <span class="badge bg-primary">Pengembangan</span>
                                    <span class="badge bg-secondary">Kasasi</span>
                                    <span class="badge bg-success">Ditutup</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Loading Overlay -->
<div id="mapLoadingOverlay" class="map-loading-overlay">
    <div class="loading-content">
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <h5 class="loading-title">Memuat Data Peta</h5>
        <p class="loading-text">Mengambil data kasus narkoba terbaru...</p>
        <div class="loading-progress">
            <div class="progress" style="height: 6px;">
                <div id="loadingProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" style="width: 0%"></div>
            </div>
        </div>
        <div class="loading-stats">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                <span id="loadingStatus">Menyiapkan peta...</span>
            </small>
        </div>
        <button id="hideLoadingBtn" class="btn btn-outline-light btn-sm mt-3" style="display: none;">
            <i class="fas fa-times me-1"></i>Tutup
        </button>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Map Page Specific Styles */

.map-header-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 2rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.map-badge {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 500;
}

.map-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.map-subtitle-text {
    font-size: 1.5rem;
    color: #6c757d;
    font-weight: 400;
}

.map-description {
    font-size: 1.1rem;
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 0;
}

.map-stats-summary {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

.map-controls-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 1.5rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.map-controls {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1.5rem;
}

.control-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.control-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #495057;
    margin: 0;
}

.form-select, .form-control {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: white;
}

.form-select:hover, .form-control:hover {
    border-color: #adb5bd;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.form-select:focus, .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 4px 12px rgba(102, 126, 234, 0.15);
    transform: translateY(-1px);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-primary:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #5a6fd8, #6a4190);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-primary:active {
    transform: translateY(0);
    box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
}

.auto-refresh-control {
    display: flex;
    align-items: center;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.map-container-section {
    position: relative;
    height: 70vh;
    min-height: 500px;
}

.interactive-map {
    width: 100%;
    height: 100%;
    border: none;
    border-radius: 0;
    min-height: 500px;
    background-color: #f8f9fa;
    position: relative;
}

/* Map Legend Overlay - Positioned inside map at top-right */
.map-legend-overlay {
    position: absolute;
    top: 20px;
    right: 20px;
    z-index: 1000;
    max-width: 300px;
    pointer-events: none;
}

.map-legend-overlay .map-legend {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 1rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(0, 0, 0, 0.1);
    pointer-events: auto;
}

/* Removed old legend section styles since legend is now inside map */

.legend-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0 0 0.75rem 0;
}

.legend-items {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    color: #6c757d;
}

.legend-marker {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

/* Legend marker styles are now defined above */

.boundary-marker {
    background: #2c3e50;
    border: 2px solid #3498db;
}

.legend-status {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.legend-subtitle {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
}

.status-legend {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.status-legend .badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}

.map-loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.map-loading-overlay.show {
    opacity: 1;
    visibility: visible;
}

.loading-content {
    background: white;
    padding: 2.5rem;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    min-width: 320px;
    max-width: 400px;
}

.loading-spinner {
    margin-bottom: 1.5rem;
}

.loading-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
}

.loading-text {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
    line-height: 1.5;
}

.loading-progress {
    margin-bottom: 1rem;
}

.loading-stats {
    margin-bottom: 1rem;
}

.loading-stats small {
    font-size: 0.8rem;
    color: #6c757d;
}

/* Responsive Design */
@media (max-width: 768px) {
    .map-title {
        font-size: 2rem;
    }
    
    .map-subtitle-text {
        font-size: 1.25rem;
    }
    
    .map-controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .control-group {
        width: 100%;
    }
    
    .map-legend-overlay {
        top: 10px;
        right: 10px;
        max-width: 250px;
    }
    
    .map-legend-overlay .map-legend {
        padding: 0.75rem;
    }
    
    .legend-title {
        font-size: 0.8rem;
    }
    
    .legend-item {
        font-size: 0.75rem;
    }
    
    .legend-subtitle {
        font-size: 0.75rem;
    }
    
    .status-legend .badge {
        font-size: 0.65rem;
        padding: 0.2rem 0.4rem;
    }
}

/* Custom Leaflet Popup Styles */
.leaflet-popup-content-wrapper {
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.leaflet-popup-content {
    margin: 0;
    padding: 0;
    border-radius: 12px;
    overflow: hidden;
}

.popup-content {
    min-width: 300px;
    max-width: 400px;
}

.popup-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.popup-header h6 {
    margin: 0;
    font-weight: 600;
    font-size: 1rem;
}

.popup-body {
    padding: 1rem;
    background: white;
}

.popup-body p {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    line-height: 1.4;
}

.popup-body p:last-child {
    margin-bottom: 0;
}

/* Custom Cluster Styles */
.marker-cluster-small {
    background-color: rgba(102, 126, 234, 0.6);
}

.marker-cluster-small div {
    background-color: rgba(102, 126, 234, 0.8);
}

.marker-cluster-medium {
    background-color: rgba(118, 75, 162, 0.6);
}

.marker-cluster-medium div {
    background-color: rgba(118, 75, 162, 0.8);
}

.marker-cluster-large {
    background-color: rgba(220, 53, 69, 0.6);
}

.marker-cluster-large div {
    background-color: rgba(220, 53, 69, 0.8);
}

/* Enhanced Heatmap Marker Styles */
.heatmap-marker {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.heatmap-marker:hover {
    transform: scale(1.1);
    z-index: 1000;
    filter: brightness(1.1);
}

.heatmap-marker div {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    will-change: transform, opacity;
}

.heatmap-marker:hover div {
    opacity: 1;
    transform: scale(1.05);
    animation: heatmapHover 0.3s ease-out forwards;
}

/* Enhanced heatmap pulse animation */
@keyframes heatmapPulse {
    0% {
        transform: scale(1);
        opacity: 0.7;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2), 0 0 30px rgba(0, 0, 0, 0.1);
    }
    50% {
        transform: scale(1.05);
        opacity: 0.9;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.3), 0 0 50px rgba(0, 0, 0, 0.15);
    }
    100% {
        transform: scale(1);
        opacity: 0.7;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2), 0 0 30px rgba(0, 0, 0, 0.1);
    }
}

/* Smooth hover animation for heatmap markers */
@keyframes heatmapHover {
    0% {
        transform: scale(1);
        opacity: 0.7;
    }
    100% {
        transform: scale(1.15);
        opacity: 1;
    }
}

/* Heatmap intensity levels for legend - Improved colors */
.heatmap-low {
    background: radial-gradient(circle, #10b981 0%, #10b98140 70%, transparent 100%);
    width: 20px;
    height: 20px;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
}

.heatmap-medium {
    background: radial-gradient(circle, #f59e0b 0%, #f59e0b40 70%, transparent 100%);
    width: 20px;
    height: 20px;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

.heatmap-high {
    background: radial-gradient(circle, #f97316 0%, #f9731640 70%, transparent 100%);
    width: 20px;
    height: 20px;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.3);
}

.heatmap-very-high {
    background: radial-gradient(circle, #ef4444 0%, #ef444440 70%, transparent 100%);
    width: 20px;
    height: 20px;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
}

/* Province Boundary Popup Styles */
.province-boundary-popup .leaflet-popup-content-wrapper {
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.province-popup h6 {
    color: #2c3e50;
    margin-bottom: 10px;
    border-bottom: 2px solid #3498db;
    padding-bottom: 5px;
}

.province-popup p {
    margin: 5px 0;
    font-size: 14px;
    line-height: 1.4;
}

.province-popup strong {
    color: #34495e;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if Leaflet is loaded
    if (typeof L === 'undefined') {
        console.error('Leaflet library not loaded!');
        return;
    }
    
    // Check if map container exists
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        console.error('Map container not found!');
        return;
    }
    
    // Initialize map
    const map = L.map('map').setView([-0.7893, 113.9213], 7); // Center on Kalimantan Barat
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 13 // Limit max zoom to keep heatmap visible
    }).addTo(map);
    
    // Set map zoom limits
    map.setMaxZoom(13);
    map.setMinZoom(6);
    
    // Initialize marker cluster group
    const markers = L.markerClusterGroup({
        chunkedLoading: true,
        maxClusterRadius: 50,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true
    });
    
    // Add cluster group to map
    map.addLayer(markers);
    
    // Initialize boundary layer
    let boundaryLayer = null;
    let isBoundaryVisible = true;
    
    // Force map to resize after a short delay to ensure proper rendering
    setTimeout(function() {
        map.invalidateSize();
    }, 100);
    
    // Loading overlay
    const loadingOverlay = document.getElementById('mapLoadingOverlay');
    
    // Enhanced loading with progress
    function showLoading() {
        loadingOverlay.classList.add('show');
        
        // Reset progress
        const progressBar = document.getElementById('loadingProgressBar');
        const loadingStatus = document.getElementById('loadingStatus');
        progressBar.style.width = '0%';
        
        // Simulate progress
        let progress = 0;
        const progressInterval = setInterval(function() {
            progress += Math.random() * 15;
            if (progress > 90) progress = 90;
            
            progressBar.style.width = progress + '%';
            
            // Update status messages
            if (progress < 30) {
                loadingStatus.textContent = 'Menyiapkan peta...';
            } else if (progress < 60) {
                loadingStatus.textContent = 'Memuat data kasus...';
            } else if (progress < 90) {
                loadingStatus.textContent = 'Mengatur marker...';
            }
        }, 200);
        
        // Store interval for cleanup
        loadingOverlay.progressInterval = progressInterval;
        
        // Show manual close button after 5 seconds
        setTimeout(function() {
            const hideBtn = document.getElementById('hideLoadingBtn');
            if (loadingOverlay.classList.contains('show')) {
                hideBtn.style.display = 'inline-block';
            }
        }, 5000);
    }
    
    // Hide loading with completion
    function hideLoading() {
        // Complete progress bar
        const progressBar = document.getElementById('loadingProgressBar');
        const loadingStatus = document.getElementById('loadingStatus');
        
        progressBar.style.width = '100%';
        loadingStatus.textContent = 'Selesai!';
        
        // Clear progress interval
        if (loadingOverlay.progressInterval) {
            clearInterval(loadingOverlay.progressInterval);
        }
        
        // Hide after short delay
        setTimeout(function() {
            loadingOverlay.classList.remove('show');
            document.getElementById('hideLoadingBtn').style.display = 'none';
        }, 500);
    }
    
    // Load Kalimantan Barat boundary
    function loadKalimantanBaratBoundary() {
        if (boundaryLayer) {
            map.removeLayer(boundaryLayer);
        }
        
        fetch('/geojson/kalbar.geojson')
            .then(response => response.json())
            .then(data => {
                // Styling untuk batas provinsi
                const boundaryStyle = {
                    color: '#2c3e50',
                    weight: 3,
                    opacity: 0.8,
                    fillColor: '#3498db',
                    fillOpacity: 0.1
                };
                
                // Hover style
                const hoverStyle = {
                    color: '#e74c3c',
                    weight: 4,
                    opacity: 1,
                    fillColor: '#e74c3c',
                    fillOpacity: 0.2
                };
                
                // Tambahkan GeoJSON layer ke peta
                boundaryLayer = L.geoJSON(data, {
                    style: boundaryStyle,
                    onEachFeature: function(feature, layer) {
                        // Popup informasi kabupaten/kota
                        const props = feature.properties;
                        const popupContent = `
                            <div class="province-popup">
                                <h6><strong>${props.NAME_2}</strong></h6>
                                <p><strong>Provinsi:</strong> ${props.NAME_1}</p>
                                <p><strong>Tipe:</strong> ${props.TYPE_2}</p>
                                <p><strong>Kode Wilayah:</strong> ${props.CC_2}</p>
                                <p><strong>HASC Code:</strong> ${props.HASC_2}</p>
                            </div>
                        `;
                        
                        layer.bindPopup(popupContent, {
                            maxWidth: 300,
                            className: 'province-boundary-popup'
                        });
                        
                        // Hover effects
                        layer.on('mouseover', function(e) {
                            this.setStyle(hoverStyle);
                        });
                        
                        layer.on('mouseout', function(e) {
                            this.setStyle(boundaryStyle);
                        });
                    }
                });
                
                // Tambahkan layer ke peta jika boundary visible
                if (isBoundaryVisible) {
                    map.addLayer(boundaryLayer);
                }
                
                console.log('Batas Kalimantan Barat berhasil dimuat');
            })
            .catch(error => {
                console.error('Error loading Kalimantan Barat boundary:', error);
            });
    }
    
    // Toggle boundary visibility
    function toggleBoundaryVisibility(show) {
        isBoundaryVisible = show;
        if (boundaryLayer) {
            if (show) {
                map.addLayer(boundaryLayer);
            } else {
                map.removeLayer(boundaryLayer);
            }
        }
    }
    
    // Store current map data for reuse
    let currentMapData = null;
    
    // Load map data
    function loadMapData() {
        showLoading();
        
        const statusFilter = document.getElementById('statusFilter').value;
        const dateFromFilter = document.getElementById('dateFromFilter').value;
        const dateToFilter = document.getElementById('dateToFilter').value;
        
        // Build query parameters
        const params = new URLSearchParams();
        if (statusFilter && statusFilter !== 'all') {
            params.append('status', statusFilter);
        }
        if (dateFromFilter) {
            params.append('date_from', dateFromFilter);
        }
        if (dateToFilter) {
            params.append('date_to', dateToFilter);
        }
        
        // Fetch GeoJSON data
        fetch(`/api/public/cases.geojson?${params.toString()}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Store data for reuse
                currentMapData = data;
                
                // Clear existing markers
                markers.clearLayers();
                
                // Add new markers
                if (data.features && data.features.length > 0) {
                    const geoJsonLayer = L.geoJSON(data, {
                        pointToLayer: function(feature, latlng) {
                            return createHeatmapMarker(feature, latlng);
                        },
                        onEachFeature: function(feature, layer) {
                            const props = feature.properties;
                            
                            // Add popup
                            if (props.popup_content) {
                                layer.bindPopup(props.popup_content, {
                                    maxWidth: 400,
                                    className: 'custom-popup'
                                });
                            }
                            
                            // Add click event
                            layer.on('click', function() {
                                // You can add additional click handling here
                            });
                        }
                    });
                    
                    markers.addLayer(geoJsonLayer);
                }
                
                // Always hide loading, regardless of whether we have data
                hideLoading();
            })
            .catch(error => {
                console.error('Error loading map data:', error);
                hideLoading();
                
                // Show error message
                alert('Gagal memuat data peta. Silakan coba lagi.');
            });
    }
    
    // Create heatmap marker
    function createHeatmapMarker(feature, latlng) {
        const props = feature.properties;
        
        // Enhanced heatmap colors based on report count
        let heatmapColor = '#10b981'; // Emerald green for low activity
        let intensity = 0.4;
        
        if (props.report_count) {
            const reportCount = parseInt(props.report_count);
            if (reportCount <= 1) {
                heatmapColor = '#10b981'; // Emerald green - low
                intensity = 0.4;
            } else if (reportCount <= 3) {
                heatmapColor = '#f59e0b'; // Amber - medium
                intensity = 0.6;
            } else if (reportCount <= 5) {
                heatmapColor = '#f97316'; // Orange - high
                intensity = 0.8;
            } else {
                heatmapColor = '#ef4444'; // Red - very high
                intensity = 1.0;
            }
        }
        
        // Heatmap sizing with minimum size limit - tidak mengecil saat zoom out
        const currentZoom = map.getZoom();
        const baseSize = 35; // Base size
        const minSize = 25; // Minimum size yang tetap terlihat
        const maxSize = 70; // Maximum size saat zoom in (dikurangi untuk zoom level 13)
        
        // Zoom factor dengan batas minimum
        let zoomFactor;
        if (currentZoom <= 7) {
            zoomFactor = 1.0; // Tetap ukuran normal saat zoom out
        } else if (currentZoom <= 9) {
            zoomFactor = 1.2; // Sedikit lebih besar
        } else if (currentZoom <= 11) {
            zoomFactor = 1.5; // Lebih besar lagi
        } else if (currentZoom <= 12) {
            zoomFactor = 1.8; // Hampir maksimum
        } else {
            zoomFactor = 2.0; // Maximum saat zoom in penuh (level 13)
        }
        
        const reportCount = parseInt(props.report_count) || 1;
        
        // Size multiplier berdasarkan report count
        let sizeMultiplier = 1;
        if (reportCount <= 1) {
            sizeMultiplier = 0.9;
        } else if (reportCount <= 3) {
            sizeMultiplier = 1.0;
        } else if (reportCount <= 5) {
            sizeMultiplier = 1.2;
        } else {
            sizeMultiplier = 1.4;
        }
        
        // Hitung ukuran dengan batas minimum dan maximum
        let heatmapSize = Math.round(baseSize * zoomFactor * sizeMultiplier);
        heatmapSize = Math.max(minSize, Math.min(maxSize, heatmapSize));
        
        const icon = L.divIcon({
            className: 'heatmap-marker',
            html: `<div style="
                background: radial-gradient(circle, ${heatmapColor}${Math.round(intensity * 255).toString(16).padStart(2, '0')} 0%, ${heatmapColor}${Math.round(intensity * 100).toString(16).padStart(2, '0')} 30%, ${heatmapColor}${Math.round(intensity * 50).toString(16).padStart(2, '0')} 60%, transparent 100%);
                width: ${heatmapSize}px;
                height: ${heatmapSize}px;
                border-radius: 50%;
                box-shadow: 0 0 ${heatmapSize/4}px ${heatmapColor}40, 0 0 ${heatmapSize/2}px ${heatmapColor}20;
                opacity: ${intensity};
                position: relative;
                animation: heatmapPulse 4s ease-in-out infinite;
                border: 2px solid rgba(255, 255, 255, 0.3);
            "></div>`,
            iconSize: [heatmapSize, heatmapSize],
            iconAnchor: [heatmapSize/2, heatmapSize/2]
        });
        
        return L.marker(latlng, { icon: icon });
    }
    
    // Update heatmap sizes without reloading data
    function updateHeatmapSizes() {
        if (!currentMapData || !currentMapData.features) {
            return;
        }
        
        // Clear existing markers
        markers.clearLayers();
        
        // Recreate markers with new sizes
        if (currentMapData.features.length > 0) {
            const geoJsonLayer = L.geoJSON(currentMapData, {
                pointToLayer: function(feature, latlng) {
                    return createHeatmapMarker(feature, latlng);
                },
                onEachFeature: function(feature, layer) {
                    const props = feature.properties;
                    
                    // Add popup
                    if (props.popup_content) {
                        layer.bindPopup(props.popup_content, {
                            maxWidth: 400,
                            className: 'custom-popup'
                        });
                    }
                    
                    // Add click event
                    layer.on('click', function() {
                        // You can add additional click handling here
                    });
                }
            });
            
            markers.addLayer(geoJsonLayer);
        }
    }
    
    // Event listeners
    document.getElementById('statusFilter').addEventListener('change', loadMapData);
    document.getElementById('dateFromFilter').addEventListener('change', loadMapData);
    document.getElementById('dateToFilter').addEventListener('change', loadMapData);
    document.getElementById('refreshData').addEventListener('click', loadMapData);
    document.getElementById('hideLoadingBtn').addEventListener('click', hideLoading);
    
    // Boundary toggle event listener
    document.getElementById('showBoundary').addEventListener('change', function() {
        toggleBoundaryVisibility(this.checked);
    });
    
    // Auto refresh functionality
    let autoRefreshInterval;
    const autoRefreshCheckbox = document.getElementById('autoRefresh');
    
    function startAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
        autoRefreshInterval = setInterval(loadMapData, 5 * 60 * 1000); // 5 minutes
    }
    
    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
            autoRefreshInterval = null;
        }
    }
    
    autoRefreshCheckbox.addEventListener('change', function() {
        if (this.checked) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });
    
    // Load initial data
    loadMapData();
    
    // Load boundary on page load
    loadKalimantanBaratBoundary();
    
    // Update heatmap size on zoom change
    map.on('zoomend', function() {
        // Update zoom level display
        document.getElementById('zoomLevel').textContent = map.getZoom();
        // Update existing heatmap sizes without reloading data
        updateHeatmapSizes();
    });
    
    // Update zoom level display on zoom start
    map.on('zoomstart', function() {
        document.getElementById('zoomLevel').textContent = map.getZoom();
    });
    
    // Start auto refresh if enabled
    if (autoRefreshCheckbox.checked) {
        startAutoRefresh();
    }
    
    // Fallback: Hide loading after 10 seconds if still showing
    setTimeout(function() {
        if (loadingOverlay.classList.contains('show')) {
            hideLoading();
        }
    }, 10000);
    
    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        stopAutoRefresh();
    });
});
</script>
@endpush
