@extends('layouts.app')
@section('title', 'Detail Kasus')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-eye"></i> Detail Kasus
    </li>
@endsection
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-eye text-primary"></i> Detail Kasus {{ $case->case_number }}</h1>
        <div>
            <a href="{{ route('dashboard.cases.edit', $case->case_id) }}">
                <i class="fas fa-edit"></i> Edit Kasus
            </a>
        </div>
    </div>

    <!-- Case Status -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="mb-2">Status Kasus</h5>
                            <span class="badge bg-primary fs-6">{{ ucfirst($case->status) }}</span>
                        </div>
                        <div class="col-md-4">
                            <h5 class="mb-2">Status Berdasarkan Laporan</h5>
                            @php
                                $reportStatusColors = [
                                    'no_reports' => 'secondary',
                                    'investigated' => 'success',
                                    'under_review' => 'warning',
                                    'needs_info' => 'info',
                                    'in_progress' => 'primary'
                                ];
                                $reportStatusLabels = [
                                    'no_reports' => 'Belum Ada Laporan',
                                    'investigated' => 'Telah Diinvestigasi',
                                    'under_review' => 'Sedang Direview',
                                    'needs_info' => 'Perlu Info Tambahan',
                                    'in_progress' => 'Dalam Proses'
                                ];
                            @endphp
                            <span class="badge bg-{{ $reportStatusColors[$caseStatusFromReports] ?? 'secondary' }} fs-6">
                                {{ $reportStatusLabels[$caseStatusFromReports] ?? 'Tidak Diketahui' }}
                            </span>
                        </div>
                        <div class="col-md-4 text-end">
                            <small class="text-muted">
                                Dibuat: {{ $case->created_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Summary -->
    @if(isset($reportSummary) && $reportSummary['total'] > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar text-info"></i> Ringkasan Laporan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">{{ $reportSummary['total'] }}</h4>
                                <small class="text-muted">Total Laporan</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success">{{ $reportSummary['approved'] }}</h4>
                                <small class="text-muted">Disetujui</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-warning">{{ $reportSummary['pending'] }}</h4>
                                <small class="text-muted">Menunggu</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-info">{{ $reportSummary['public_reports'] }}</h4>
                                <small class="text-muted">Laporan Masyarakat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Case Details -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-info-circle text-primary"></i> Informasi Dasar</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>No. Kasus:</strong> {{ $case->case_number }}</p>
                    <p><strong>Tanggal:</strong> {{ $case->incident_date }}</p>
                    <p><strong>Sumber:</strong> {{ ucfirst($case->source) }}</p>
                </div>
                <div class="col-md-6">
                    @php
                        $primaryLocation = $case->getPrimaryLocationFromReports();
                        $allLocations = $case->getAllLocationsFromReports();
                    @endphp
                    
                    @if($primaryLocation)
                        <p><strong>Lokasi Utama:</strong> {{ $primaryLocation->location_name }}</p>
                        <p><strong>Alamat:</strong> {{ $primaryLocation->address }}</p>
                        <p><strong>Daerah:</strong> {{ $primaryLocation->district }}, {{ $primaryLocation->regency }}, {{ $primaryLocation->province }}</p>
                        @if($allLocations->count() > 1)
                            <p><strong>Total Lokasi:</strong> <span class="badge bg-info">{{ $allLocations->count() }} lokasi</span></p>
                        @endif
                    @elseif($case->location)
                        <p><strong>Lokasi:</strong> {{ $case->location->location_name }}</p>
                        <p><strong>Alamat:</strong> {{ $case->location->address }}</p>
                        <p><strong>Daerah:</strong> {{ $case->location->district }}, {{ $case->location->regency }}, {{ $case->location->province }}</p>
                    @else
                        <p><strong>Lokasi:</strong> <span class="text-muted">Tidak tersedia</span></p>
                    @endif
                </div>
            </div>
            <div class="mt-3">
                <strong>Deskripsi:</strong>
                <p>{{ $case->description }}</p>
            </div>
        </div>
    </div>



 

    <!-- Reports Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-file-alt text-info"></i> Laporan Terkait
                <span class="badge bg-info ms-2">{{ $case->reports->count() }}</span>
            </h5>
        </div>
        <div class="card-body">
            @if($case->reports->count() > 0)
                <div class="row">
                    @foreach($case->reports as $report)
                        <div class="col-md-6 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-file-alt text-info"></i> 
                                            @if($report->title)
                                                {{ Str::limit($report->title, 30) }}
                                            @else
                                                Laporan #{{ $report->report_id }}
                                            @endif
                                        </h6>
                                        <span class="badge bg-{{ $report->status === 'approved' ? 'success' : ($report->status === 'pending' ? 'warning' : ($report->status === 'rejected' ? 'danger' : 'info')) }}">
                                            {{ $report->status === 'approved' ? 'Disetujui' : ($report->status === 'pending' ? 'Pending' : ($report->status === 'rejected' ? 'Ditolak' : 'Perlu Info')) }}
                                        </span>
                                    </div>
                                    <p class="card-text">
                                        <strong>Tipe:</strong> 
                                        <span class="badge bg-secondary small">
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
                                        </span><br>
                                        <strong>Pelapor:</strong> 
                                        @if($report->is_anonymous)
                                            <span class="text-muted">Anonim</span>
                                        @else
                                            {{ $report->reporter->full_name ?? 'Tidak diketahui' }}
                                        @endif
                                        <br>
                                        <strong>Tanggal Submit:</strong> {{ $report->submitted_at ? $report->submitted_at->format('d M Y H:i') : '-' }}<br>
                                        @if($report->approved_at)
                                            <strong>Disetujui:</strong> {{ $report->approved_at->format('d M Y H:i') }}<br>
                                        @endif
                                        @if($report->admin_notes)
                                            <strong>Catatan Admin:</strong> {{ Str::limit($report->admin_notes, 50) }}<br>
                                        @endif
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            @if($report->is_confidential)
                                                <i class="fas fa-lock text-warning me-1"></i>Rahasia
                                            @elseif($report->is_anonymous)
                                                <i class="fas fa-user-secret text-secondary me-1"></i>Anonim
                                            @else
                                                <i class="fas fa-globe text-success me-1"></i>Publik
                                            @endif
                                        </small>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.reports.show', $report->report_id) }}" 
                                               class="btn btn-outline-primary" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.reports.pdf', $report->report_id) }}" 
                                               class="btn btn-outline-info" title="Download PDF" target="_blank">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada laporan terkait</h5>
                    <p class="text-muted">Laporan yang terkait dengan kasus ini belum ada.</p>
                    <a href="{{ route('dashboard.reports.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Laporan Baru
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Case Timeline -->
    @if(isset($caseTimeline) && count($caseTimeline) > 0)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-history text-warning"></i> Timeline Kasus
            </h5>
        </div>
        <div class="card-body">
            <div class="timeline">
                @foreach($caseTimeline as $item)
                    <div class="timeline-item">
                        <div class="timeline-marker">
                            @switch($item['type'])
                                @case('case_created')
                                    <i class="fas fa-plus-circle text-primary"></i>
                                    @break
                                @case('report_submitted')
                                    <i class="fas fa-file-upload text-info"></i>
                                    @break
                                @case('report_approved')
                                    <i class="fas fa-check-circle text-success"></i>
                                    @break
                                @case('status_changed')
                                    <i class="fas fa-exchange-alt text-warning"></i>
                                    @break
                                @default
                                    <i class="fas fa-circle text-secondary"></i>
                            @endswitch
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <h6 class="mb-1">{{ $item['title'] }}</h6>
                                <small class="text-muted">
                                    {{ $item['date']->format('d M Y H:i') }}
                                    @if(isset($item['user']) && $item['user'])
                                        • {{ $item['user']->full_name ?? 'Sistem' }}
                                    @endif
                                </small>
                            </div>
                            <p class="mb-1">{{ $item['description'] }}</p>
                            @if(isset($item['reason']) && $item['reason'])
                                <small class="text-muted">
                                    <i class="fas fa-comment me-1"></i>{{ $item['reason'] }}
                                </small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 1rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.25rem;
    width: 2rem;
    height: 2rem;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
}

.timeline-content {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    border-left: 3px solid #dee2e6;
}

.timeline-header h6 {
    color: #495057;
    font-weight: 600;
}

.timeline-item:last-child .timeline-marker {
    border-color: #28a745;
    background: #28a745;
    color: white;
}
</style>
@endpush