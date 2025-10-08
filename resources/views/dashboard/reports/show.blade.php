@extends('layouts.app')

@section('title', $report->title ? 'Detail Laporan: ' . $report->title : 'Detail Laporan')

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
        <i class="fas fa-eye"></i> 
        @if($report->title)
            {{ Str::limit($report->title, 30) }} #{{ $report->report_id }}
        @else
            Detail Laporan #{{ $report->report_id }}
        @endif
    </li>
@endsection

@push('styles')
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
@endpush

@section('content')
<div class="container py-4 reports-page">
    <!-- Header Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <i class="fas fa-file-alt text-info"></i> 
            @if($report->title)
                {{ $report->title }}
                <small class="text-muted">#{{ $report->report_id }}</small>
            @else
                Detail Laporan #{{ $report->report_id }}
            @endif
        </h1>
        <div>
            @if($report->status === 'pending' && $report->reporter_id === auth()->id())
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
                    @if($report->title)
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">
                            <i class="fas fa-heading me-2"></i>{{ $report->title }}
                        </h4>
                    </div>
                    @endif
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
                                    <td>
                                        @if($report->is_anonymous)
                                            <span class="text-muted">
                                                <i class="fas fa-user-secret me-1"></i>Anonim
                                            </span>
                                        @else
                                            {{ $report->reporter->full_name ?? '-' }}
                                        @endif
                                    </td>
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
                                <label class="form-label fw-bold">Lokasi:</label>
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
                                <label class="form-label fw-bold">Koordinat:</label>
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

            <!-- Report Follow-ups -->
            @if($report->hasFollowups())
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-reply me-2"></i>Informasi Tambahan yang Dikirim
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
                                <label class="form-label fw-bold">Informasi:</label>
                                <div class="border p-3 rounded bg-light">
                                    {!! nl2br(e($followup->additional_info)) !!}
                                </div>
                            </div>

                            @if($followup->hasAttachment())
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Lampiran:</label>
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
                            
                            @if(auth()->user()->role === 'admin' && $report->isApproved())
                            <!-- Case Association Actions -->
                            <div class="mt-3">
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#associateCaseModal">
                                        <i class="fas fa-link me-1"></i>Kaitkan dengan Kasus Existing
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#createCaseModal">
                                        <i class="fas fa-plus me-1"></i>Buat Kasus Baru
                                    </button>
                                </div>
                            </div>
                            @endif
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
                    <!-- Action Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Pilih Aksi:</label>
                        <div class="btn-group w-100" role="group" aria-label="Admin Actions">
                            <input type="radio" class="btn-check" name="adminAction" id="actionApprove" value="approve">
                            <label class="btn btn-outline-success" for="actionApprove">
                                <i class="fas fa-check me-1"></i>Setujui
                            </label>

                            <input type="radio" class="btn-check" name="adminAction" id="actionNeedInfo" value="need_info">
                            <label class="btn btn-outline-info" for="actionNeedInfo">
                                <i class="fas fa-question-circle me-1"></i>Perlu Info
                            </label>

                            <input type="radio" class="btn-check" name="adminAction" id="actionReject" value="reject">
                            <label class="btn btn-outline-danger" for="actionReject">
                                <i class="fas fa-times me-1"></i>Tolak
                            </label>
                        </div>
                    </div>

                    <!-- Approval Form -->
                    <div id="approveForm" class="action-form" style="display: none;">
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Konfirmasi Persetujuan</strong><br>
                            <small>Anda akan menyetujui laporan ini. Tambahkan catatan jika diperlukan.</small>
                        </div>
                        <form method="POST" action="{{ route('dashboard.reports.approve', $report->report_id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Catatan Admin (Opsional)</label>
                                <textarea class="form-control" name="admin_notes" rows="3" 
                                    placeholder="Tambahkan catatan untuk persetujuan...">{{ old('admin_notes') }}</textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success flex-fill approve-report-btn">
                                    <i class="fas fa-check me-1"></i>Konfirmasi Setujui
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="resetActionForm()">
                                    <i class="fas fa-times me-1"></i>Batal
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Need More Info Form -->
                    <div id="needInfoForm" class="action-form" style="display: none;">
                        <div class="alert alert-info">
                            <i class="fas fa-question-circle me-2"></i>
                            <strong>Permintaan Informasi Tambahan</strong><br>
                            <small>Kirim permintaan informasi tambahan kepada pelapor.</small>
                        </div>
                        <form method="POST" action="{{ route('dashboard.reports.request-info', $report->report_id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Informasi Tambahan yang Diminta <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('requested_info') is-invalid @enderror" 
                                    name="requested_info" rows="4" required 
                                    placeholder="Jelaskan informasi tambahan yang dibutuhkan...">{{ old('requested_info') }}</textarea>
                                @error('requested_info')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pastikan permintaan informasi jelas dan spesifik.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-warning flex-fill need-info-btn">
                                    <i class="fas fa-paper-plane me-1"></i>Kirim Permintaan
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="resetActionForm()">
                                    <i class="fas fa-times me-1"></i>Batal
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Rejection Form -->
                    <div id="rejectForm" class="action-form" style="display: none;">
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Penolakan Laporan</strong><br>
                            <small>Berikan alasan yang jelas untuk penolakan laporan ini.</small>
                        </div>
                        <form method="POST" action="{{ route('dashboard.reports.reject', $report->report_id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('rejection_reason') is-invalid @enderror" 
                                    name="rejection_reason" rows="4" required 
                                    placeholder="Berikan alasan penolakan yang jelas dan konstruktif...">{{ old('rejection_reason') }}</textarea>
                                @error('rejection_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Alasan penolakan akan dikirim kepada pelapor.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-danger flex-fill reject-btn">
                                    <i class="fas fa-times me-1"></i>Konfirmasi Tolak
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="resetActionForm()">
                                    <i class="fas fa-times me-1"></i>Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- JavaScript for form switching -->
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const actionRadios = document.querySelectorAll('input[name="adminAction"]');
                const actionForms = document.querySelectorAll('.action-form');
                
                actionRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        
                        actionForms.forEach(form => {
                            form.style.display = 'none';
                        });
                        
                        
                        let formId = this.value;
                        if (formId === 'need_info') {
                            formId = 'needInfo';
                        }
                        const selectedForm = document.getElementById(formId + 'Form');
                        if (selectedForm) {
                            selectedForm.style.display = 'block';
                        }
                    });
                });
            });
            
            function resetActionForm() {
                
                document.querySelectorAll('input[name="adminAction"]').forEach(radio => {
                    radio.checked = false;
                });
                
                
                document.querySelectorAll('.action-form').forEach(form => {
                    form.style.display = 'none';
                });
            }
            </script>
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

/* Admin Action Forms Styling */
.action-form {
    animation: fadeIn 0.3s ease-in-out;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    background-color: #f8f9fa;
    margin-top: 15px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.btn-group .btn-check:checked + .btn {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.btn-group .btn {
    transition: all 0.2s ease-in-out;
}

.btn-group .btn:hover {
    transform: translateY(-1px);
}

.action-form .alert {
    border-radius: 6px;
    border: none;
    margin-bottom: 20px;
}

.action-form .form-control {
    border-radius: 6px;
    border: 1px solid #ced4da;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.action-form .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.action-form .btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.2s ease-in-out;
}

.action-form .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.form-text {
    font-size: 0.875rem;
    color: #6c757d;
    margin-top: 5px;
}
</style>

@if($report->hasLocation())
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const latitude = {{ $report->location->latitude ?? 'null' }};
    const longitude = {{ $report->location->longitude ?? 'null' }};
    
    
    if (latitude && longitude) {
        
        const map = L.map('map').setView([latitude, longitude], 15);
        
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        
        const marker = L.marker([latitude, longitude]).addTo(map);
        marker.bindPopup(`
            <strong>Lokasi Kejadian</strong><br>
            {{ $report->location->location_name ?? 'Lokasi tidak tersedia' }}<br>
            <small>Koordinat: ${latitude}, ${longitude}</small>
        `).openPopup();
    } else {
        
        document.getElementById('map').innerHTML = '<div class="alert alert-warning text-center"><i class="fas fa-exclamation-triangle me-2"></i>Koordinat lokasi tidak tersedia</div>';
    }
});
</script>
@endpush
@endif
@endsection

<!-- Associate Case Modal -->
<div class="modal fade" id="associateCaseModal" tabindex="-1" aria-labelledby="associateCaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="associateCaseModalLabel">
                    <i class="fas fa-link me-2"></i>Kaitkan dengan Kasus Existing
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('dashboard.reports.associate-case', $report->report_id) }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong> Pilih kasus yang sudah ada untuk dikaitkan dengan laporan ini.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Kasus <span class="text-danger">*</span></label>
                        <select class="form-select @error('case_id') is-invalid @enderror" name="case_id" required>
                            <option value="">-- Pilih Kasus --</option>
                            @if(isset($cases) && $cases->count() > 0)
                                @foreach($cases as $case)
                                    <option value="{{ $case->case_id }}" {{ old('case_id') == $case->case_id ? 'selected' : '' }}>
                                        {{ $case->case_number }} - {{ $case->district }}, {{ $case->regency }}
                                    </option>
                                @endforeach
                            @else
                                <option value="" disabled>Tidak ada kasus yang tersedia</option>
                            @endif
                        </select>
                        @error('case_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Hanya kasus dengan status investigasi, pengembangan, atau kasasi yang dapat dipilih.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary link-case-btn">
                        <i class="fas fa-link me-1"></i>Kaitkan Kasus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Case Modal -->
<div class="modal fade" id="createCaseModal" tabindex="-1" aria-labelledby="createCaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createCaseModalLabel">
                    <i class="fas fa-plus me-2"></i>Buat Kasus Baru dari Laporan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('dashboard.reports.create-case', $report->report_id) }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Informasi:</strong> Kasus baru akan dibuat dan otomatis dikaitkan dengan laporan ini.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Kejadian <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('incident_date') is-invalid @enderror" 
                                       name="incident_date" value="{{ old('incident_date', $report->incident_datetime ? $report->incident_datetime->format('Y-m-d') : '') }}" required>
                                @error('incident_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-control @error('location_id') is-invalid @enderror" 
                                       name="location_id" required>
                                    <option value="">-- Pilih Lokasi --</option>
                                    @foreach(\App\Models\Location::orderBy('location_name')->get() as $location)
                                        <option value="{{ $location->location_id }}" {{ old('location_id', $report->location_id) == $location->location_id ? 'selected' : '' }}>
                                            {{ $location->location_name }} - {{ $location->address }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Kasus <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  name="description" rows="4" required 
                                  placeholder="Jelaskan detail kasus berdasarkan laporan...">{{ old('description', $report->report_content) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Deskripsi akan digunakan sebagai informasi awal kasus.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success create-case-btn">
                        <i class="fas fa-plus me-1"></i>Buat Kasus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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

// Handle report action confirmations
document.addEventListener('DOMContentLoaded', function() {
    // Approve report
    const approveBtn = document.querySelector('.approve-report-btn');
    if (approveBtn) {
        approveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const formData = new FormData(form);
            
            showConfirm('Konfirmasi Persetujuan', 'Setujui laporan ini?', 'Ya, Setujui', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Memproses Persetujuan...', 'Mohon tunggu sebentar');
                    
                    // Submit form via fetch
                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        closeAlert(); // Close loading
                        if (response.ok) {
                            return response.json();
                        }
                        throw new Error('Network response was not ok');
                    })
                    .then(data => {
                        if (data.success) {
                            showSuccess('Berhasil!', data.message);
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            showError('Terjadi Kesalahan', data.message || 'Gagal menyetujui laporan');
                        }
                    })
                    .catch(error => {
                        closeAlert(); // Close loading
                        showError('Terjadi Kesalahan', 'Gagal menyetujui laporan. Silakan coba lagi.');
                        console.error('Error:', error);
                    });
                }
            });
        });
    }
    
    // Need more info button
    const needInfoBtn = document.querySelector('.need-info-btn');
    if (needInfoBtn) {
        needInfoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const formData = new FormData(form);
            
            showConfirm('Konfirmasi Permintaan', 'Kirim permintaan informasi tambahan?', 'Ya, Kirim', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Mengirim Permintaan...', 'Mohon tunggu sebentar');
                    
                    // Debug form data
                    console.log('Need Info Form action:', form.action);
                    console.log('Need Info Form data entries:');
                    for (let [key, value] of formData.entries()) {
                        console.log(key, value);
                    }
                    
                    // Submit form via fetch
                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        closeAlert(); // Close loading
                        console.log('Need Info Response status:', response.status);
                        console.log('Need Info Response ok:', response.ok);
                        
                        if (response.ok) {
                            return response.json();
                        } else {
                            return response.text().then(text => {
                                console.error('Need Info Error response text:', text);
                                throw new Error(`HTTP ${response.status}: ${text}`);
                            });
                        }
                    })
                    .then(data => {
                        console.log('Need Info Response data:', data);
                        if (data.success) {
                            showSuccess('Berhasil!', data.message);
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            showError('Terjadi Kesalahan', data.message || 'Gagal mengirim permintaan');
                        }
                    })
                    .catch(error => {
                        closeAlert(); // Close loading
                        console.error('Need Info Error Details:', error);
                        console.error('Need Info Error Response:', error.response);
                        showError('Terjadi Kesalahan', 'Gagal mengirim permintaan. Silakan coba lagi. Error: ' + error.message);
                    });
                }
            });
        });
    }
    
    // Reject button
    const rejectBtn = document.querySelector('.reject-btn');
    if (rejectBtn) {
        rejectBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const formData = new FormData(form);
            
            showConfirm('Konfirmasi Penolakan', 'Tolak laporan ini?', 'Ya, Tolak', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Memproses Penolakan...', 'Mohon tunggu sebentar');
                    
                    // Debug form data
                    console.log('Form action:', form.action);
                    console.log('Form data entries:');
                    for (let [key, value] of formData.entries()) {
                        console.log(key, value);
                    }
                    
                    // Submit form via fetch
                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        closeAlert(); // Close loading
                        console.log('Response status:', response.status);
                        console.log('Response ok:', response.ok);
                        
                        if (response.ok) {
                            return response.json();
                        } else {
                            return response.text().then(text => {
                                console.error('Error response text:', text);
                                throw new Error(`HTTP ${response.status}: ${text}`);
                            });
                        }
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.success) {
                            showSuccess('Berhasil!', data.message);
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            showError('Terjadi Kesalahan', data.message || 'Gagal menolak laporan');
                        }
                    })
                    .catch(error => {
                        closeAlert(); // Close loading
                        console.error('Reject Error Details:', error);
                        console.error('Error Response:', error.response);
                        showError('Terjadi Kesalahan', 'Gagal menolak laporan. Silakan coba lagi. Error: ' + error.message);
                    });
                }
            });
        });
    }
    
    // Link case button
    const linkCaseBtn = document.querySelector('.link-case-btn');
    if (linkCaseBtn) {
        linkCaseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showConfirm('Konfirmasi Kaitan', 'Kaitkan laporan dengan kasus yang dipilih?', 'Ya, Kaitkan', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Mengaitkan Kasus...', 'Mohon tunggu sebentar');
                    this.closest('form').submit();
                }
            });
        });
    }
    
    // Create case button
    const createCaseBtn = document.querySelector('.create-case-btn');
    if (createCaseBtn) {
        createCaseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showConfirm('Konfirmasi Pembuatan', 'Buat kasus baru dari laporan ini?', 'Ya, Buat', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Membuat Kasus...', 'Mohon tunggu sebentar');
                    this.closest('form').submit();
                }
            });
        });
    }
    
    // Other action buttons can be added here
});
</script>
@endpush

