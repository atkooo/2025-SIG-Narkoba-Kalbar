@extends('layouts.app')

@section('title', 'Edit Laporan')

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
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.reports.show', $report->report_id) }}">
            <i class="fas fa-eye"></i> Detail Laporan #{{ $report->report_id }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Edit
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
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-edit me-2"></i>Edit Laporan #{{ $report->report_id }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Report Info -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong> Laporan untuk kasus <strong>{{ $report->case->case_number }}</strong> 
                        ({{ $report->case->district }}, {{ $report->case->regency }})
                    </div>

                    <form action="{{ route('dashboard.reports.update', $report->report_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="report_type" class="form-label fw-semibold">
                                <i class="fas fa-tags me-1 text-primary"></i>Tipe Laporan
                            </label>
                            <select class="form-select @error('report_type') is-invalid @enderror" 
                                id="report_type" name="report_type" required>
                                <option value="">-- Pilih Tipe Laporan --</option>
                                <option value="investigasi" {{ old('report_type', $report->report_type) == 'investigasi' ? 'selected' : '' }}>
                                    Laporan Investigasi
                                </option>
                                <option value="pengawasan" {{ old('report_type', $report->report_type) == 'pengawasan' ? 'selected' : '' }}>
                                    Laporan Pengawasan
                                </option>
                                <option value="penutup" {{ old('report_type', $report->report_type) == 'penutup' ? 'selected' : '' }}>
                                    Laporan Penutup
                                </option>
                                <option value="statistik" {{ old('report_type', $report->report_type) == 'statistik' ? 'selected' : '' }}>
                                    Laporan Statistik
                                </option>
                            </select>
                            @error('report_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="report_content" class="form-label fw-semibold">
                                <i class="fas fa-file-text me-1 text-primary"></i>Isi Laporan
                            </label>
                            <textarea class="form-control @error('report_content') is-invalid @enderror" 
                                id="report_content" name="report_content" rows="10" 
                                placeholder="Tuliskan isi laporan secara detail..." required>{{ old('report_content', $report->report_content) }}</textarea>
                            @error('report_content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Pastikan laporan ditulis dengan jelas dan lengkap sesuai dengan fakta yang ada.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="attachment" class="form-label fw-semibold">
                                <i class="fas fa-paperclip me-1 text-primary"></i>Lampiran
                            </label>
                            
                            @if($report->attachment)
                            <div class="mb-3">
                                <div class="alert alert-success">
                                    <i class="fas fa-file me-2"></i>
                                    <strong>Lampiran saat ini:</strong> {{ basename($report->attachment) }}
                                    <a href="{{ Storage::url($report->attachment) }}" target="_blank" class="btn btn-sm btn-outline-success ms-2">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                            @endif
                            
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                id="attachment" name="attachment" 
                                accept=".pdf,.doc,.docx,.xls,.xlsx">
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Format yang diperbolehkan: PDF, DOC, DOCX, XLS, XLSX (Maksimal 10MB)
                                @if($report->attachment)
                                <br><strong>Catatan:</strong> Upload file baru akan mengganti lampiran yang ada.
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.reports.show', $report->report_id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Report -->
            @if($report->status === 'pending')
            <div class="card mt-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>Zona Bahaya
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">
                        <i class="fas fa-info-circle me-1"></i>
                        Hapus laporan ini jika tidak diperlukan lagi. Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <form method="POST" action="{{ route('dashboard.reports.destroy', $report->report_id) }}" 
                        class="d-inline delete-report-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Hapus Laporan
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>

document.getElementById('report_content').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
});


document.querySelector('form').addEventListener('submit', function(e) {
    const reportType = document.getElementById('report_type').value;
    const reportContent = document.getElementById('report_content').value.trim();
    
    if (!reportType || !reportContent) {
        e.preventDefault();
        showError('Validasi Gagal', 'Mohon lengkapi semua field yang wajib diisi.');
        return false;
    }
    
    if (reportContent.length < 50) {
        e.preventDefault();
        showError('Validasi Gagal', 'Isi laporan minimal 50 karakter.');
        return false;
    }
});


document.getElementById('attachment').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const maxSize = 10 * 1024 * 1024; 
        if (file.size > maxSize) {
            showError('Validasi Gagal', 'Ukuran file terlalu besar. Maksimal 10MB.');
            this.value = '';
        }
    }
});

// Handle delete report confirmation
document.addEventListener('DOMContentLoaded', function() {
    const deleteForm = document.querySelector('.delete-report-form');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            showConfirm('Konfirmasi Hapus', 'Yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.', 'Ya, Hapus', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Menghapus Laporan...', 'Mohon tunggu sebentar');
                    this.submit();
                }
            });
        });
    }
});
</script>
@endpush
@endsection

