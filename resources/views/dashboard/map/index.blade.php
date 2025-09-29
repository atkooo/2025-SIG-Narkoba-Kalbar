@extends('layouts.app')

@section('title', 'Peta Penyebaran Narkoba')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-map-marked-alt mr-2"></i>
                        Peta Penyebaran Narkoba
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Controls -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="dateFrom">Tanggal Mulai:</label>
                            <input type="date" id="dateFrom" class="form-control" />
                        </div>
                        <div class="col-md-3">
                            <label for="dateTo">Tanggal Akhir:</label>
                            <input type="date" id="dateTo" class="form-control" />
                        </div>
                        <div class="col-md-3">
                            <label for="statusFilter">Status Kasus:</label>
                            <select id="statusFilter" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="dilaporkan">Dilaporkan</option>
                                <option value="investigasi">Investigasi</option>
                                <option value="pengembangan">Pengembangan</option>
                                <option value="kasasi">Kasasi</option>
                                <option value="ditutup">Ditutup</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="provinceFilter">Provinsi:</label>
                            <select id="provinceFilter" class="form-control">
                                <option value="">Semua Provinsi</option>
                                <option value="Kalimantan Barat">Kalimantan Barat</option>
                                <!-- Add more provinces as needed -->
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <button id="applyFilters" class="btn btn-primary">
                                <i class="fas fa-filter mr-1"></i> Terapkan Filter
                            </button>
                            <button id="resetFilters" class="btn btn-secondary ml-2">
                                <i class="fas fa-undo mr-1"></i> Reset Filter
                            </button>
                            <button id="toggleClusters" class="btn btn-info ml-2">
                                <i class="fas fa-layer-group mr-1"></i> Toggle Clustering
                            </button>
                        </div>
                    </div>

                    <!-- Map Container -->
                    <div id="map" style="height: 600px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-map-marker-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Kasus</span>
                    <span class="info-box-number" id="totalCases">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-layer-group"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Cluster</span>
                    <span class="info-box-number" id="totalClusters">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-pills"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Kuantitas</span>
                    <span class="info-box-number" id="totalQuantity">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-chart-line"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kasus Aktif</span>
                    <span class="info-box-number" id="activeCases">0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Case Details Modal -->
<div class="modal fade" id="caseModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Kasus</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="caseModalBody">
                <!-- Case details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Cluster Details Modal -->
<div class="modal fade" id="clusterModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Cluster</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="clusterModalBody">
                <!-- Cluster details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<style>
    .custom-popup {
        min-width: 200px;
    }
    .cluster-popup {
        min-width: 300px;
    }
    .case-info {
        font-size: 14px;
    }
    .case-info strong {
        color: #007bff;
    }
    .drug-badge {
        display: inline-block;
        padding: 2px 6px;
        margin: 1px;
        background-color: #dc3545;
        color: white;
        border-radius: 3px;
        font-size: 11px;
    }
    .status-badge {
        display: inline-block;
        padding: 2px 6px;
        margin: 1px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }
    .status-dilaporkan { background-color: #ffc107; color: #000; }
    .status-investigasi { background-color: #17a2b8; color: #fff; }
    .status-pengembangan { background-color: #fd7e14; color: #fff; }
    .status-kasasi { background-color: #6f42c1; color: #fff; }
    .status-ditutup { background-color: #28a745; color: #fff; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script>
$(document).ready(function() {
    let map;
    let markers = [];
    let clusters = [];
    let markerClusterGroup;
    let isClusteringEnabled = true;
    let currentData = null;

    // Initialize map
    function initMap() {
        // Center on Kalimantan Barat
        map = L.map('map').setView([-0.7893, 113.9213], 7);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Initialize marker cluster group
        markerClusterGroup = L.markerClusterGroup({
            chunkedLoading: true,
            maxClusterRadius: 50,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
            zoomToBoundsOnClick: true
        });

        map.addLayer(markerClusterGroup);
    }

    // Load case data
    function loadCaseData() {
        const filters = {
            date_from: $('#dateFrom').val(),
            date_to: $('#dateTo').val(),
            status: $('#statusFilter').val(),
            province: $('#provinceFilter').val()
        };

        $.ajax({
            url: '{{ route("dashboard.map.data") }}',
            method: 'GET',
            data: filters,
            success: function(response) {
                if (response.success) {
                    currentData = response.data;
                    updateMap(response.data);
                    updateStatistics(response.data.stats);
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal memuat data peta', 'error');
            }
        });
    }

    // Update map with new data
    function updateMap(data) {
        // Clear existing markers
        markerClusterGroup.clearLayers();
        markers = [];
        clusters = [];

        if (isClusteringEnabled && data.clusters.length > 0) {
            // Show clusters
            data.clusters.forEach(function(cluster) {
                const clusterMarker = createClusterMarker(cluster);
                markerClusterGroup.addLayer(clusterMarker);
                clusters.push(clusterMarker);
            });
        } else {
            // Show individual cases
            data.cases.forEach(function(caseData) {
                const marker = createCaseMarker(caseData);
                markerClusterGroup.addLayer(marker);
                markers.push(marker);
            });
        }
    }

    // Create cluster marker
    function createClusterMarker(cluster) {
        const clusterIcon = L.divIcon({
            className: 'custom-cluster-icon',
            html: `<div style="
                background-color: #dc3545;
                color: white;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                border: 3px solid white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.3);
            ">${cluster.count}</div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 20]
        });

        const marker = L.marker([cluster.latitude, cluster.longitude], {
            icon: clusterIcon
        });

        const popupContent = createClusterPopupContent(cluster);
        marker.bindPopup(popupContent, {
            className: 'cluster-popup',
            maxWidth: 400
        });

        marker.on('click', function() {
            $('#clusterModalBody').html(createClusterModalContent(cluster));
            $('#clusterModal').modal('show');
        });

        return marker;
    }

    // Create case marker
    function createCaseMarker(caseData) {
        const statusColors = {
            'dilaporkan': '#ffc107',
            'investigasi': '#17a2b8',
            'pengembangan': '#fd7e14',
            'kasasi': '#6f42c1',
            'ditutup': '#28a745'
        };

        const caseIcon = L.divIcon({
            className: 'custom-case-icon',
            html: `<div style="
                background-color: ${statusColors[caseData.status] || '#6c757d'};
                color: white;
                border-radius: 50%;
                width: 25px;
                height: 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                border: 2px solid white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.3);
            ">${caseData.case_number.charAt(caseData.case_number.length - 1)}</div>`,
            iconSize: [25, 25],
            iconAnchor: [12.5, 12.5]
        });

        const marker = L.marker([caseData.latitude, caseData.longitude], {
            icon: caseIcon
        });

        const popupContent = createCasePopupContent(caseData);
        marker.bindPopup(popupContent, {
            className: 'custom-popup',
            maxWidth: 300
        });

        marker.on('click', function() {
            $('#caseModalBody').html(createCaseModalContent(caseData));
            $('#caseModal').modal('show');
        });

        return marker;
    }

    // Create cluster popup content
    function createClusterPopupContent(cluster) {
        const drugTypesHtml = cluster.drug_types.map(drug => 
            `<span class="drug-badge">${drug}</span>`
        ).join('');

        const statusesHtml = cluster.statuses.map(status => 
            `<span class="status-badge status-${status}">${status}</span>`
        ).join('');

        return `
            <div class="cluster-popup">
                <h6><strong>Cluster Area</strong></h6>
                <p><strong>Jumlah Kasus:</strong> ${cluster.count}</p>
                <p><strong>Total Kuantitas:</strong> ${cluster.total_quantity.toFixed(2)}</p>
                <p><strong>Jenis Narkoba:</strong><br>${drugTypesHtml}</p>
                <p><strong>Status:</strong><br>${statusesHtml}</p>
                <button class="btn btn-sm btn-primary" onclick="showClusterDetails('${cluster.latitude}', '${cluster.longitude}')">
                    Lihat Detail
                </button>
            </div>
        `;
    }

    // Create case popup content
    function createCasePopupContent(caseData) {
        const drugTypesHtml = caseData.drug_types.map(drug => 
            `<span class="drug-badge">${drug}</span>`
        ).join('');

        return `
            <div class="case-info">
                <h6><strong>${caseData.case_number}</strong></h6>
                <p><strong>Tanggal:</strong> ${new Date(caseData.incident_date).toLocaleDateString('id-ID')}</p>
                <p><strong>Status:</strong> <span class="status-badge status-${caseData.status}">${caseData.status}</span></p>
                <p><strong>Lokasi:</strong> ${caseData.location_name}</p>
                <p><strong>Kuantitas:</strong> ${caseData.total_quantity.toFixed(2)}</p>
                <p><strong>Jenis:</strong><br>${drugTypesHtml}</p>
                <button class="btn btn-sm btn-primary" onclick="showCaseDetails('${caseData.case_id}')">
                    Lihat Detail
                </button>
            </div>
        `;
    }

    // Create cluster modal content
    function createClusterModalContent(cluster) {
        const casesHtml = cluster.cases.map(caseData => `
            <tr>
                <td>${caseData.case_number}</td>
                <td>${new Date(caseData.incident_date).toLocaleDateString('id-ID')}</td>
                <td><span class="status-badge status-${caseData.status}">${caseData.status}</span></td>
                <td>${caseData.total_quantity.toFixed(2)}</td>
                <td>${caseData.drug_types.join(', ')}</td>
            </tr>
        `).join('');

        return `
            <div class="table-responsive">
                <h6><strong>Detail Cluster</strong></h6>
                <p><strong>Koordinat:</strong> ${cluster.latitude}, ${cluster.longitude}</p>
                <p><strong>Total Kasus:</strong> ${cluster.count}</p>
                <p><strong>Total Kuantitas:</strong> ${cluster.total_quantity.toFixed(2)}</p>
                
                <h6 class="mt-3"><strong>Daftar Kasus dalam Cluster:</strong></h6>
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>No. Kasus</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Kuantitas</th>
                            <th>Jenis Narkoba</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${casesHtml}
                    </tbody>
                </table>
            </div>
        `;
    }

    // Create case modal content
    function createCaseModalContent(caseData) {
        const drugTypesHtml = caseData.drug_types.map(drug => 
            `<span class="drug-badge">${drug}</span>`
        ).join('');

        return `
            <div class="case-details">
                <h6><strong>${caseData.case_number}</strong></h6>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tanggal Kejadian:</strong><br>${new Date(caseData.incident_date).toLocaleDateString('id-ID')}</p>
                        <p><strong>Status:</strong><br><span class="status-badge status-${caseData.status}">${caseData.status}</span></p>
                        <p><strong>Lokasi:</strong><br>${caseData.location_name}</p>
                        <p><strong>Alamat:</strong><br>${caseData.district}, ${caseData.regency}, ${caseData.province}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Kuantitas:</strong><br>${caseData.total_quantity.toFixed(2)}</p>
                        <p><strong>Jumlah Tersangka:</strong><br>${caseData.suspect_count}</p>
                        <p><strong>Jumlah Bukti:</strong><br>${caseData.evidence_count}</p>
                        <p><strong>Jenis Narkoba:</strong><br>${drugTypesHtml}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p><strong>Deskripsi:</strong><br>${caseData.description}</p>
                    </div>
                </div>
            </div>
        `;
    }

    // Update statistics
    function updateStatistics(stats) {
        $('#totalCases').text(stats.total_cases);
        $('#totalClusters').text(stats.total_clusters);
        $('#totalQuantity').text(stats.total_quantity.toFixed(2));
        $('#activeCases').text(stats.total_cases - (currentData?.cases.filter(c => c.status === 'ditutup').length || 0));
    }

    // Event handlers
    $('#applyFilters').click(function() {
        loadCaseData();
    });

    $('#resetFilters').click(function() {
        $('#dateFrom').val('');
        $('#dateTo').val('');
        $('#statusFilter').val('');
        $('#provinceFilter').val('');
        loadCaseData();
    });

    $('#toggleClusters').click(function() {
        isClusteringEnabled = !isClusteringEnabled;
        $(this).html(isClusteringEnabled ? 
            '<i class="fas fa-layer-group mr-1"></i> Toggle Clustering' : 
            '<i class="fas fa-map-marker-alt mr-1"></i> Toggle Clustering'
        );
        
        if (currentData) {
            updateMap(currentData);
        }
    });

    // Global functions for popup buttons
    window.showClusterDetails = function(lat, lng) {
        $('#clusterModal').modal('show');
    };

    window.showCaseDetails = function(caseId) {
        $('#caseModal').modal('show');
    };

    // Initialize
    initMap();
    loadCaseData();
});
</script>
@endpush
