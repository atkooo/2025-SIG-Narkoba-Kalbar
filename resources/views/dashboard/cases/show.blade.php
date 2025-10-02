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
                        <div class="col-md-6">
                            <h5 class="mb-2">Status Kasus</h5>
                            <span class="badge bg-primary fs-6">{{ ucfirst($case->status) }}</span>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                Dibuat: {{ $case->created_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                    @if($case->location)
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

    <!-- Locations Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-map-marker-alt text-success"></i> Lokasi Terkait
                <span class="badge bg-success ms-2">{{ $case->caseLocations->count() }}</span>
            </h5>
        </div>
        <div class="card-body">
            @if($case->caseLocations->count() > 0)
                <div class="row">
                    @foreach($case->caseLocations as $caseLocation)
                        <div class="col-md-6 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-map-marker-alt text-success"></i> 
                                            {{ $caseLocation->location->location_name }}
                                        </h6>
                                        <span class="badge bg-{{ $caseLocation->location_role == 'crime_scene' ? 'danger' : ($caseLocation->location_role == 'arrest_location' ? 'warning' : 'info') }}">
                                            {{ ucfirst(str_replace('_', ' ', $caseLocation->location_role)) }}
                                        </span>
                                    </div>
                                    <p class="card-text">
                                        <strong>Alamat:</strong> {{ $caseLocation->location->address }}<br>
                                        <strong>Daerah:</strong> {{ $caseLocation->location->district }}, {{ $caseLocation->location->regency }}, {{ $caseLocation->location->province }}<br>
                                        <strong>Jenis:</strong> {{ ucfirst(str_replace('_', ' ', $caseLocation->location->location_type)) }}
                                        @if($caseLocation->description)
                                            <br><strong>Deskripsi:</strong> {{ $caseLocation->description }}
                                        @endif
                                        @if($caseLocation->location->latitude && $caseLocation->location->longitude)
                                            <br><strong>Koordinat:</strong> 
                                            <a href="https://maps.google.com/?q={{ $caseLocation->location->latitude }},{{ $caseLocation->location->longitude }}" 
                                               target="_blank" class="text-decoration-none">
                                                {{ $caseLocation->location->latitude }}, {{ $caseLocation->location->longitude }}
                                                <i class="fas fa-external-link-alt ms-1"></i>
                                            </a>
                                        @endif
                                    </p>
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ route('dashboard.locations.show', $caseLocation->location->location_id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Lihat Detail Lokasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada lokasi terkait</h5>
                    <p class="text-muted">Lokasi terkait kasus ini belum ditambahkan.</p>
                    <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Lokasi
                    </a>
                </div>
            @endif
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
@endsection