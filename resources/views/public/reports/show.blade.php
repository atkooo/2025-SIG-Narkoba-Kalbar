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
                                        <p class="mb-0">{{ $report->case->case_date->format('d F Y') }}</p>
                                    </div>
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
@endsection
