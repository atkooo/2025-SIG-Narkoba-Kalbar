@extends('layouts.guest')

@section('title', 'Detail Laporan - SIG Narkoba Kalbar')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white py-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="card-title mb-0 d-flex align-items-center">
                                <i class="fas fa-file-alt me-3"></i>
                                Detail Laporan #{{ $report->report_id }}
                            </h3>
                            @if($report->title)
                                <h5 class="mb-0 mt-2 text-white">{{ $report->title }}</h5>
                            @endif
                            <p class="mb-0 mt-2 opacity-75">Informasi lengkap laporan yang Anda kirimkan</p>
                        </div>
                        <a href="{{ route('public.reports.my-reports') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Report Status Alert -->
                    @switch($report->status)
                        @case('pending')
                            <div class="alert alert-warning" role="alert">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Status:</strong> Laporan Anda sedang menunggu review dari tim BNN Kalbar.
                            </div>
                            @break
                        @case('approved')
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Status:</strong> Laporan Anda telah disetujui dan akan diproses lebih lanjut.
                                @if($report->approved_at)
                                    <br><small>Disetujui pada: {{ $report->approved_at->format('d/m/Y H:i') }}</small>
                                @endif
                                @if($report->approver)
                                    <br><small>Oleh: {{ $report->approver->full_name }}</small>
                                @endif
                            </div>
                            @break
                        @case('rejected')
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-times-circle me-2"></i>
                                <strong>Status:</strong> Laporan Anda ditolak.
                                @if($report->approved_at)
                                    <br><small>Ditolak pada: {{ $report->approved_at->format('d/m/Y H:i') }}</small>
                                @endif
                                @if($report->approver)
                                    <br><small>Oleh: {{ $report->approver->full_name }}</small>
                                @endif
                            </div>
                            @break
                        @case('need_info')
                            <div class="alert alert-info" role="alert">
                                <i class="fas fa-question-circle me-2"></i>
                                <strong>Status:</strong> Tim BNN Kalbar memerlukan informasi tambahan dari Anda.
                                @if($report->info_requested_at)
                                    <br><small>Diminta pada: {{ $report->info_requested_at->format('d/m/Y H:i') }}</small>
                                @endif
                            </div>
                            @break
                    @endswitch

                    <!-- Report Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-info-circle me-2 text-primary"></i>
                                        Informasi Laporan
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nomor Laporan:</label>
                                        <p class="mb-0">#{{ $report->report_id }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Judul Laporan:</label>
                                        <div class="border p-3 rounded bg-light">
                                            <h6 class="mb-0 text-primary fw-bold">{{ $report->title ?? 'Tidak ada judul' }}</h6>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Tipe Laporan:</label>
                                        <p class="mb-0">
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
                                                    @default
                                                        {{ ucfirst($report->report_type) }}
                                                @endswitch
                                            </span>
                                        </p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Tanggal Submit:</label>
                                        <p class="mb-0">{{ $report->submitted_at->format('d F Y, H:i') }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Tanggal Kejadian:</label>
                                        <p class="mb-0">{{ $report->getFormattedIncidentDateTime() }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Status Kerahasiaan:</label>
                                        <p class="mb-0">
                                            <span class="badge bg-{{ $report->getConfidentialityColor() }}">
                                                {{ $report->getConfidentialityLabel() }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Status:</label>
                                        <p class="mb-0">
                                            @switch($report->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-clock me-1"></i>Menunggu Review
                                                    </span>
                                                    @break
                                                @case('approved')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check me-1"></i>Disetujui
                                                    </span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times me-1"></i>Ditolak
                                                    </span>
                                                    @break
                                                @case('need_info')
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-question-circle me-1"></i>Perlu Info
                                                    </span>
                                                    @break
                                            @endswitch
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-gavel me-2 text-primary"></i>
                                        Informasi Kasus
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($report->hasCase())
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nomor Kasus:</label>
                                            <p class="mb-0">{{ $report->case->case_number }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Lokasi:</label>
                                            <p class="mb-0">{{ $report->case->district }}, {{ $report->case->regency }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Status Kasus:</label>
                                            <p class="mb-0">
                                                <span class="badge bg-secondary">{{ ucfirst($report->case->status) }}</span>
                                            </p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Tanggal Kasus:</label>
                                            <p class="mb-0">{{ $report->case->incident_date->format('d F Y') }}</p>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                            <h6 class="text-muted">Laporan Belum Terkait dengan Kasus</h6>
                                            <p class="text-muted small">Admin akan meninjau laporan ini dan menentukan tindakan selanjutnya.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Report Content -->
                    <div class="card mt-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-file-alt me-2 text-primary"></i>
                                Isi Laporan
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
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>Informasi Lokasi
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Alamat Detail:</label>
                                        <div class="border p-3 rounded bg-light">
                                            {{ $report->detailed_address }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Koordinat:</label>
                                        <div class="border p-3 rounded bg-light">
                                            <strong>Latitude:</strong> {{ $report->latitude }}<br>
                                            <strong>Longitude:</strong> {{ $report->longitude }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Map Display -->
                            <div class="mt-3">
                                <label class="form-label fw-semibold">Peta Lokasi:</label>
                                <div id="map" style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #ddd;"></div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Attachment -->
                    @if($report->attachment)
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-paperclip me-2 text-primary"></i>
                                    Lampiran
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file fa-2x text-muted me-3"></i>
                                    <div>
                                        <p class="mb-0 fw-semibold">{{ basename($report->attachment) }}</p>
                                        <small class="text-muted">File lampiran</small>
                                    </div>
                                    <div class="ms-auto">
                                        <a href="{{ Storage::url($report->attachment) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Requested Information -->
                    @if($report->needsInfo() && $report->requested_info)
                        <div class="card mt-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-question-circle me-2"></i>
                                    Informasi Tambahan yang Diminta
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    {!! nl2br(e($report->requested_info)) !!}
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Diminta pada: {{ $report->info_requested_at->format('d F Y, H:i') }}
                                </small>
                            </div>
                        </div>

                        <!-- Submit Additional Information Form -->
                        <div class="card mt-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-plus-circle me-2"></i>
                                    Kirim Informasi Tambahan
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('public.reports.submit-additional-info', $report->report_id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="additional_info" class="form-label fw-semibold">
                                            <i class="fas fa-file-alt me-1 text-primary"></i>Informasi Tambahan
                                        </label>
                                        <textarea class="form-control @error('additional_info') is-invalid @enderror" 
                                            id="additional_info" name="additional_info" rows="6" required 
                                            placeholder="Silakan berikan informasi tambahan yang diminta...">{{ old('additional_info') }}</textarea>
                                        @error('additional_info')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="attachment" class="form-label fw-semibold">
                                            <i class="fas fa-paperclip me-1 text-primary"></i>Lampiran (Opsional)
                                        </label>
                                        <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                            id="attachment" name="attachment" 
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                                        <div class="form-text">
                                            Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG (Maksimal 10MB)
                                        </div>
                                        @error('attachment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-success btn-lg" 
                                            onclick="return confirm('Kirim informasi tambahan ini?')">
                                            <i class="fas fa-paper-plane me-2"></i>Kirim Informasi Tambahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Admin Notes (if any) -->
                    @if($report->admin_notes)
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-sticky-note me-2 text-primary"></i>
                                    Catatan Admin
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    {!! nl2br(e($report->admin_notes)) !!}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('public.reports.my-reports') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Laporan
                        </a>
                        <a href="{{ route('public.reports.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Buat Laporan Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
