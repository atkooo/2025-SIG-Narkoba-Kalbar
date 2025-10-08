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
                                        @if($report->report_number)
                                            @php $reportInfo = $report->getReportNumberInfo(); @endphp
                                            <div class="border p-3 rounded bg-light">
                                                <h6 class="mb-1 text-primary fw-bold">{{ $reportInfo['readable'] }}</h6>
                                                <small class="text-muted">{{ $reportInfo['full'] }}</small>
                                                <br>
                                                <small class="text-muted">ID: #{{ $report->report_id }}</small>
                                            </div>
                                        @else
                                            <p class="mb-0">#{{ $report->report_id }}</p>
                                        @endif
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
                                            <span class="badge bg-{{ $report->getReportTypeColor() }}">
                                                {{ $report->getReportTypeLabel() }}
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
                                        <label class="form-label fw-semibold">Lokasi:</label>
                                        <div class="border p-3 rounded bg-light">
                                            @if($report->location)
                                                <strong>Nama:</strong> {{ $report->location->location_name }}<br>
                                                <strong>Alamat:</strong> {{ $report->location->address }}<br>
                                                <strong>Daerah:</strong> {{ $report->location->district }}, {{ $report->location->regency }}, {{ $report->location->province }}
                                            @else
                                                <span class="text-muted">Lokasi tidak tersedia</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Koordinat:</label>
                                        <div class="border p-3 rounded bg-light">
                                            @if($report->location && $report->location->latitude && $report->location->longitude)
                                                <strong>Latitude:</strong> {{ $report->location->latitude }}<br>
                                                <strong>Longitude:</strong> {{ $report->location->longitude }}
                                            @else
                                                <span class="text-muted">Koordinat tidak tersedia</span>
                                            @endif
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

                    <!-- Report Follow-ups -->
                    @if($report->hasFollowups())
                        <div class="card mt-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-reply me-2"></i>
                                    Informasi Tambahan yang Dikirim
                                </h5>
                            </div>
                            <div class="card-body">
                                @foreach($report->followups as $followup)
                                    <div class="followup-item mb-4 {{ !$loop->last ? 'border-bottom pb-4' : '' }}">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h6 class="mb-1 text-success">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $followup->submitted_at->format('d F Y, H:i') }}
                                                </h6>
                                                <small class="text-muted">
                                                    Dikirim oleh: {{ $followup->submitter->full_name ?? 'User' }}
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Informasi:</label>
                                            <div class="border p-3 rounded bg-light">
                                                {!! nl2br(e($followup->additional_info)) !!}
                                            </div>
                                        </div>

                                        @if($followup->hasAttachment())
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Lampiran:</label>
                                                <div class="border p-3 rounded bg-light">
                                                    @if($followup->isImage())
                                                        <!-- Image Preview -->
                                                        <div class="mb-3">
                                                            <img src="{{ $followup->getAttachmentUrl() }}" 
                                                                 alt="{{ $followup->getAttachmentName() }}"
                                                                 class="img-fluid rounded shadow-sm"
                                                                 style="max-height: 300px; max-width: 100%;"
                                                                 onclick="openImageModal('{{ $followup->getAttachmentUrl() }}', '{{ $followup->getAttachmentName() }}')">
                                                        </div>
                                                    @endif
                                                    
                                                    <!-- File Info -->
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file fa-2x text-muted me-3"></i>
                                                        <div class="flex-grow-1">
                                                            <h6 class="mb-1">{{ $followup->getAttachmentName() }}</h6>
                                                            <small class="text-muted">
                                                                Ukuran: {{ $followup->getAttachmentSize() }}
                                                                @if($followup->isImage())
                                                                    | <span class="text-success">Gambar</span>
                                                                @endif
                                                            </small>
                                                        </div>
                                                        <div>
                                                            <a href="{{ $followup->getAttachmentUrl() }}" 
                                                               target="_blank" 
                                                               class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-download me-1"></i> Download
                                                            </a>
                                                            @if($followup->isImage())
                                                                <button type="button" 
                                                                        class="btn btn-outline-info btn-sm ms-1"
                                                                        onclick="openImageModal('{{ $followup->getAttachmentUrl() }}', '{{ $followup->getAttachmentName() }}')">
                                                                    <i class="fas fa-eye me-1"></i> Lihat
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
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
                                        <button type="submit" class="btn btn-primary submit-additional-info-btn">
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
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const latitude = {{ $report->getLatitude() ?? 'null' }};
    const longitude = {{ $report->getLongitude() ?? 'null' }};
    
    
    if (latitude === null || longitude === null || isNaN(latitude) || isNaN(longitude)) {
        console.error('Invalid coordinates:', latitude, longitude);
        const mapElement = document.getElementById('map');
        if (mapElement) {
            mapElement.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted"><i class="fas fa-map-marker-alt me-2"></i>Peta tidak tersedia - koordinat tidak valid</div>';
        }
        return;
    }
    
    
    const map = L.map('map').setView([latitude, longitude], 15);
    
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    
    const marker = L.marker([latitude, longitude]).addTo(map);
    marker.bindPopup(`
        <strong>Lokasi Kejadian</strong><br>
        {{ $report->location->address ?? 'Alamat tidak tersedia' }}<br>
        <small>Koordinat: ${latitude}, ${longitude}</small>
    `).openPopup();
});
</script>
@endpush
@else
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const mapElement = document.getElementById('map');
    if (mapElement) {
        mapElement.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted"><i class="fas fa-map-marker-alt me-2"></i>Peta tidak tersedia - lokasi tidak tersedia</div>';
    }
});
</script>
@endpush
@endif
@endsection

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Preview Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid rounded">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a id="downloadImage" href="" download="" class="btn btn-primary">
                    <i class="fas fa-download me-1"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openImageModal(imageUrl, imageName) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('modalImage').alt = imageName;
    document.getElementById('downloadImage').href = imageUrl;
    document.getElementById('downloadImage').download = imageName;
    document.getElementById('imageModalLabel').textContent = imageName;
    
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}

// Handle submit additional info confirmation
document.addEventListener('DOMContentLoaded', function() {
    const submitBtn = document.querySelector('.submit-additional-info-btn');
    if (submitBtn) {
        submitBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showConfirm('Konfirmasi Kirim', 'Kirim informasi tambahan ini?', 'Ya, Kirim', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Mengirim Informasi...', 'Mohon tunggu sebentar');
                    this.closest('form').submit();
                }
            });
        });
    }
});
</script>
@endpush
