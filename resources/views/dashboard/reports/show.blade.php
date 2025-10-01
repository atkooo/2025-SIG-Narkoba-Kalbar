@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.reports.index') }}">
            <i class="fas fa-file-alt"></i> Laporan
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-eye"></i> Detail Laporan #{{ $report->report_id }}
    </li>
@endsection

@section('styles')
<style>
/* Override Bootstrap form controls for formal government design */
.reports-page .form-control,
.reports-page .form-control-lg {
    border-radius: 0 !important;
    border: 1px solid #ccc !important;
}

.reports-page .btn {
    border-radius: 0 !important;
    border: 1px solid #ccc !important;
}

.reports-page .btn-primary {
    border-color: var(--primary-blue) !important;
}

.reports-page .btn-outline-secondary {
    border-color: #ccc !important;
}

.reports-page .badge {
    border-radius: 0 !important;
}

.reports-page .card {
    border-radius: 0 !important;
    border: 1px solid #ddd !important;
}

.reports-page .form-select {
    border-radius: 0 !important;
    border: 1px solid #ccc !important;
}
</style>
@endsection

@section('content')
<div class="container py-4 reports-page">
    <!-- Header Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-file-alt text-info"></i> Detail Laporan #{{ $report->report_id }}</h1>
        <div>
            @if($report->status === 'pending')
                <a href="{{ route('dashboard.reports.edit', $report->report_id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            @endif
            <a href="{{ route('dashboard.reports.pdf', $report->report_id) }}" class="btn btn-info" target="_blank">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
            <a href="{{ route('dashboard.reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Report Information -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-info-circle me-2"></i>Informasi Laporan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">ID Laporan:</td>
                                    <td>#{{ $report->report_id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tipe Laporan:</td>
                                    <td>
                                        <span class="badge bg-info">
                                            @switch($report->report_type)
                                                @case('investigasi')
                                                    Investigasi
                                                    @break
                                                @case('pengawasan')
                                                    Pengawasan
                                                    @break
                                                @case('penutup')
                                                    Penutup
                                                    @break
                                                @case('statistik')
                                                    Statistik
                                                    @break
                                                @case('community_report')
                                                    Laporan Masyarakat
                                                    @break
                                                @default
                                                    {{ ucfirst($report->report_type) }}
                                            @endswitch
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-warning',
                                                'approved' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                'need_info' => 'bg-info'
                                            ];
                                            $statusLabels = [
                                                'pending' => 'Menunggu',
                                                'approved' => 'Disetujui',
                                                'rejected' => 'Ditolak',
                                                'need_info' => 'Perlu Info'
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusColors[$report->status] ?? 'bg-secondary' }}">
                                            {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Submit:</td>
                                    <td>{{ $report->submitted_at ? \Carbon\Carbon::parse($report->submitted_at)->format('d F Y, H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Kejadian:</td>
                                    <td>{{ $report->getFormattedIncidentDateTime() }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status Kerahasiaan:</td>
                                    <td>
                                        <span class="badge bg-{{ $report->getConfidentialityColor() }}">
                                            {{ $report->getConfidentialityLabel() }}
                                        </span>
                                    </td>
                                </tr>
                                @if($report->needsInfo())
                                <tr>
                                    <td class="fw-bold">Info Diminta:</td>
                                    <td>{{ $report->info_requested_at ? \Carbon\Carbon::parse($report->info_requested_at)->format('d F Y, H:i') : '-' }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Pelapor:</td>
                                    <td>{{ $report->reporter->full_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">No. Kasus:</td>
                                    <td>
                                        @if($report->case)
                                            <a href="{{ route('dashboard.cases.show', $report->case->case_id) }}" class="text-decoration-none">
                                                {{ $report->case->case_number }}
                                            </a>
                                        @else
                                            <span class="text-muted">
                                                <i class="fas fa-clock me-1"></i>Belum Dikaitkan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @if($report->approved_by)
                                <tr>
                                    <td class="fw-bold">Disetujui Oleh:</td>
                                    <td>{{ $report->approver->full_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Persetujuan:</td>
                                    <td>{{ $report->approved_at ? \Carbon\Carbon::parse($report->approved_at)->format('d F Y, H:i') : '-' }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Report Content -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-file-text me-2"></i>Isi Laporan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="report-content">
                        {!! nl2br(e($report->report_content)) !!}
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            @if($report->hasLocation())
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-map-marker-alt me-2"></i>Informasi Lokasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat Detail:</label>
                                <div class="border p-3 rounded bg-light">
                                    {{ $report->detailed_address }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Koordinat:</label>
                                <div class="border p-3 rounded bg-light">
                                    <strong>Latitude:</strong> {{ $report->latitude }}<br>
                                    <strong>Longitude:</strong> {{ $report->longitude }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map Display -->
                    <div class="mt-3">
                        <label class="form-label fw-bold">Peta Lokasi:</label>
                        <div id="map" style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #ddd;"></div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Attachment -->
            @if($report->attachment)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-paperclip me-2"></i>Lampiran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file fa-2x text-muted me-3"></i>
                        <div>
                            <h6 class="mb-1">{{ basename($report->attachment) }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i>
                                <a href="{{ Storage::url($report->attachment) }}" target="_blank" class="text-decoration-none">
                                    Download Lampiran
                                </a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Requested Information -->
            @if($report->needsInfo() && $report->requested_info)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-question-circle me-2"></i>Informasi yang Diminta
                    </h5>
                </div>
                <div class="card-body">
                    <div class="requested-info">
                        {!! nl2br(e($report->requested_info)) !!}
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Diminta pada: {{ $report->info_requested_at ? \Carbon\Carbon::parse($report->info_requested_at)->format('d F Y, H:i') : '-' }}
                    </small>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Case Information -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-clipboard-list me-2"></i>Informasi Kasus
                    </h5>
                </div>
                <div class="card-body">
                    @if($report->case)
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="fw-bold">No. Kasus:</td>
                                <td>{{ $report->case->case_number }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Kejadian:</td>
                                <td>{{ \Carbon\Carbon::parse($report->case->incident_date)->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Lokasi:</td>
                                <td>{{ $report->case->district }}, {{ $report->case->regency }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status Kasus:</td>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($report->case->status) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Penangani:</td>
                                <td>{{ $report->case->handler->full_name ?? '-' }}</td>
                            </tr>
                        </table>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Laporan ini belum dikaitkan dengan kasus. Admin dapat mengaitkan dengan kasus yang ada atau membuat kasus baru.
                        </div>
                    @endif
                    <div class="mt-3">
                        @if($report->case)
                            <a href="{{ route('dashboard.cases.show', $report->case->case_id) }}" class="btn btn-outline-success btn-sm w-100">
                                <i class="fas fa-eye me-1"></i>Lihat Detail Kasus
                            </a>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Laporan ini belum dikaitkan dengan kasus. Admin dapat mengaitkan atau membuat kasus baru dari laporan ini.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Admin Actions -->
            @if(in_array($report->status, ['pending', 'need_info']) && auth()->user()->role === 'admin')
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-cogs me-2"></i>Aksi Admin
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dashboard.reports.approve', $report->report_id) }}" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Catatan Admin (Opsional)</label>
                            <textarea class="form-control" name="admin_notes" rows="3" 
                                placeholder="Tambahkan catatan untuk persetujuan...">{{ old('admin_notes') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100" 
                            onclick="return confirm('Setujui laporan ini?')">
                            <i class="fas fa-check me-1"></i>Setujui Laporan
                        </button>
                    </form>

                    <!-- Request Additional Information -->
                    <form method="POST" action="{{ route('dashboard.reports.request-info', $report->report_id) }}" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Informasi Tambahan yang Diminta</label>
                            <textarea class="form-control @error('requested_info') is-invalid @enderror" 
                                name="requested_info" rows="3" required 
                                placeholder="Jelaskan informasi tambahan yang dibutuhkan...">{{ old('requested_info') }}</textarea>
                            @error('requested_info')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-info w-100" 
                            onclick="return confirm('Kirim permintaan informasi tambahan?')">
                            <i class="fas fa-question-circle me-1"></i>Request Info Tambahan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('dashboard.reports.reject', $report->report_id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                                name="admin_notes" rows="3" required 
                                placeholder="Berikan alasan penolakan...">{{ old('admin_notes') }}</textarea>
                            @error('admin_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100" 
                            onclick="return confirm('Tolak laporan ini?')">
                            <i class="fas fa-times me-1"></i>Tolak Laporan
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Admin Notes -->
            @if($report->admin_notes)
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-sticky-note me-2"></i>Catatan Admin
                    </h5>
                </div>
                <div class="card-body">
                    <div class="admin-notes">
                        {!! nl2br(e($report->admin_notes)) !!}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.report-content {
    line-height: 1.6;
    font-size: 14px;
}

.admin-notes {
    line-height: 1.6;
    font-size: 14px;
    background-color: #f8f9fa;
    padding: 15px;
    border-left: 4px solid #17a2b8;
}

.requested-info {
    line-height: 1.6;
    font-size: 14px;
    background-color: #e7f3ff;
    padding: 15px;
    border-left: 4px solid #0dcaf0;
    border-radius: 4px;
}
</style>

@if($report->hasLocation())
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    const map = L.map('map').setView([{{ $report->latitude }}, {{ $report->longitude }}], 15);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add marker for the incident location
    const marker = L.marker([{{ $report->latitude }}, {{ $report->longitude }}]).addTo(map);
    marker.bindPopup(`
        <strong>Lokasi Kejadian</strong><br>
        {{ $report->detailed_address }}<br>
        <small>Koordinat: {{ $report->latitude }}, {{ $report->longitude }}</small>
    `).openPopup();
});
</script>
@endif
@endsection

