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
        <div class="flex-grow-1 me-3">
            <h1 class="mb-1"><i class="fas fa-eye text-primary"></i> Detail Kasus</h1>
            <p class="mb-0 text-muted small">{{ $case->case_number }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Kasus
            </a>
            <a href="{{ route('dashboard.cases.update-evidence-suspects', $case->case_id) }}" class="btn btn-info">
                <i class="fas fa-pills"></i> Update Barang Bukti & Tersangka
            </a>
            <button type="button" class="btn btn-danger delete-case-btn" 
                    data-case-id="{{ $case->case_id }}" 
                    data-case-number="{{ $case->case_number }}">
                <i class="fas fa-trash"></i> Hapus Kasus
            </button>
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
                    <p><strong>Handled by:</strong> {{ $case->handler->full_name ?? 'Tidak diketahui' }}</p>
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
                    @elseif($case->caseLocations->count() > 0)
                        @php
                            $primaryLocation = $case->caseLocations->first()->location;
                        @endphp
                        <p><strong>Lokasi:</strong> {{ $primaryLocation->location_name }}</p>
                        <p><strong>Alamat:</strong> {{ $primaryLocation->address }}</p>
                        <p><strong>Daerah:</strong> {{ $primaryLocation->district }}, {{ $primaryLocation->regency }}, {{ $primaryLocation->province }}</p>
                        @if($case->caseLocations->count() > 1)
                            <p><strong>Total Lokasi:</strong> <span class="badge bg-info">{{ $case->caseLocations->count() }} lokasi</span></p>
                        @endif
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

    <!-- Case Locations Section -->
    @if($case->caseLocations && $case->caseLocations->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-map-marked-alt text-info"></i> Lokasi Terkait Kasus
                <span class="badge bg-info ms-2">{{ $case->caseLocations->count() }} lokasi</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($case->caseLocations as $caseLocation)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card border {{ $caseLocation->location_role == 'tempat_kejadian' ? 'border-danger' : ($caseLocation->location_role == 'tempat_penangkapan' ? 'border-warning' : 'border-info') }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-map-marker-alt {{ $caseLocation->location_role == 'tempat_kejadian' ? 'text-danger' : ($caseLocation->location_role == 'tempat_penangkapan' ? 'text-warning' : 'text-info') }}"></i>
                                        {{ $caseLocation->location->location_name }}
                                    </h6>
                                    <span class="badge bg-{{ $caseLocation->location_role == 'tempat_kejadian' ? 'danger' : ($caseLocation->location_role == 'tempat_penangkapan' ? 'warning' : 'info') }}">
                                        @switch($caseLocation->location_role)
                                            @case('tempat_kejadian')
                                                Tempat Kejadian
                                                @break
                                            @case('tempat_penyimpanan')
                                                Tempat Penyimpanan
                                                @break
                                            @case('tempat_penangkapan')
                                                Tempat Penangkapan
                                                @break
                                            @case('tempat_lainnya')
                                                Tempat Lainnya
                                                @break
                                            @default
                                                {{ ucfirst(str_replace('_', ' ', $caseLocation->location_role)) }}
                                        @endswitch
                                    </span>
                                </div>
                                
                                <div class="location-details">
                                    <p class="mb-1">
                                        <small class="text-muted"><strong>Alamat:</strong></small>
                                        <small>{{ $caseLocation->location->address }}</small>
                                    </p>
                                    <p class="mb-1">
                                        <small class="text-muted"><strong>Daerah:</strong></small>
                                        <small>{{ $caseLocation->location->district }}, {{ $caseLocation->location->regency }}</small>
                                    </p>
                                    <p class="mb-1">
                                        <small class="text-muted"><strong>Provinsi:</strong></small>
                                        <small>{{ $caseLocation->location->province }}</small>
                                    </p>
                                    @if($caseLocation->location->latitude && $caseLocation->location->longitude)
                                        <p class="mb-1">
                                            <small class="text-muted"><strong>Koordinat:</strong></small>
                                            <small>{{ $caseLocation->location->latitude }}, {{ $caseLocation->location->longitude }}</small>
                                        </p>
                                    @endif
                                    @if($caseLocation->description)
                                        <p class="mb-1">
                                            <small class="text-muted"><strong>Deskripsi:</strong></small>
                                            <small>{{ Str::limit($caseLocation->description, 50) }}</small>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Suspects Section -->
    @if(!$case->caseSuspects || $case->caseSuspects->count() == 0)
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-users text-warning"></i> Tersangka Terkait
                <span class="badge bg-secondary ms-2">0 tersangka</span>
            </h5>
            <a href="{{ route('dashboard.cases.update-evidence-suspects', $case->case_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-plus"></i> Tambah Tersangka
            </a>
        </div>
        <div class="card-body">
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada tersangka</h5>
                <p class="text-muted">Klik tombol "Tambah Tersangka" untuk menambahkan tersangka pertama.</p>
            </div>
        </div>
    </div>
    @else
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-users text-warning"></i> Tersangka Terkait
                <span class="badge bg-secondary ms-2">{{ $case->caseSuspects->count() }} tersangka</span>
            </h5>
            <a href="{{ route('dashboard.cases.update-evidence-suspects', $case->case_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Update Tersangka
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($case->caseSuspects as $caseSuspect)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card border {{ $caseSuspect->role_in_case == 'pelaku_utama' ? 'border-danger' : 'border-secondary' }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-user {{ $caseSuspect->role_in_case == 'pelaku_utama' ? 'text-danger' : 'text-secondary' }}"></i>
                                        {{ Str::limit($caseSuspect->suspect->full_name, 25) }}
                                    </h6>
                                    <span class="badge bg-{{ $caseSuspect->role_in_case == 'pelaku_utama' ? 'danger' : 'secondary' }}">
                                        {{ ucfirst(str_replace(['_', 'pelaku'], [' ', 'P'], $caseSuspect->role_in_case)) }}
                                    </span>
                                </div>
                                
                                <div class="suspect-details">
                                    <p class="mb-1">
                                        <small class="text-muted"><strong>NIK:</strong></small>
                                        <small>{{ $caseSuspect->suspect->nik ?? '-' }}</small>
                                    </p>
                                    <p class="mb-1">
                                        <small class="text-muted"><strong>Kewarganegaraan:</strong></small>
                                        <small>{{ $caseSuspect->suspect->nationality ?? '-' }}</small>
                                    </p>
                                    @if($caseSuspect->suspect->gender)
                                        <p class="mb-1">
                                            <small class="text-muted"><strong>J Kelamin:</strong></small>
                                            <small>{{ $caseSuspect->suspect->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</small>
                                        </p>
                                    @endif
                                    @if($caseSuspect->arrest_date)
                                        <p class="mb-1">
                                            <small class="text-muted"><strong>Tanggal Penangkapan:</strong></small>
                                            <small class="text-danger">{{ $caseSuspect->arrest_date->format('d M Y') }}</small>
                                        </p>
                                    @endif
                                    @if($caseSuspect->location)
                                        <p class="mb-1">
                                            <small class="text-muted"><strong>Lokasi Penangkapan:</strong></small>
                                            <small>{{ $caseSuspect->location->location_name }}</small>
                                        </p>
                                    @endif
                                    @if($caseSuspect->notes)
                                        <p class="mb-1">
                                            <small class="text-muted"><strong>Catatan:</strong></small>
                                            <small>{{ Str::limit($caseSuspect->notes, 50) }}</small>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Evidence Section -->
    @if(!$case->evidence || $case->evidence->count() == 0)
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-pills text-success"></i> Barang Bukti Terkait
                <span class="badge bg-secondary ms-2">0</span>
            </h5>
            <a href="{{ route('dashboard.cases.update-evidence-suspects', $case->case_id) }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Barang Bukti
            </a>
        </div>
        <div class="card-body">
            <div class="text-center py-4">
                <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada barang bukti</h5>
                <p class="text-muted">Klik tombol "Tambah Barang Bukti" untuk menambahkan barang bukti pertama.</p>
            </div>
        </div>
    </div>
    @else
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-pills text-success"></i> Barang Bukti Terkait
                <span class="badge bg-secondary ms-2">{{ $case->evidence->count() }}</span>
            </h5>
            <a href="{{ route('dashboard.cases.update-evidence-suspects', $case->case_id) }}" class="btn btn-success btn-sm">
                <i class="fas fa-edit"></i> Update Barang Bukti
            </a>
        </div>
        <div class="card-body">
            @php
                $evidenceByType = $case->evidence->groupBy('drugType.drug_name');
                $totalQuantity = $case->evidence->sum('quantity');
            @endphp
            
            <!-- Evidence Summary -->
            <div class="alert alert-info">
                <div class="row text-center">
                    <div class="col-md-3">
                        <h5 class="text-success mb-1">{{ $evidenceByType->count() }}</h5>
                        <small class="text-muted">Jenis Narkotika</small>
                    </div>
                    <div class="col-md-3">
                        <h5 class="text-primary mb-1">{{ number_format($totalQuantity, 1) }}</h5>
                        <small class="text-muted">Gram Total</small>
                    </div>
                    <div class="col-md-3">
                        <h5 class="text-warning mb-1">{{ $case->evidence->where('status', 'tersimpan')->count() }}</h5>
                        <small class="text-muted">Tersimpan</small>
                    </div>
                    <div class="col-md-3">
                        <h5 class="text-danger mb-1">{{ $case->evidence->whereIn('status', ['diproses', 'dihancurkan'])->count() }}</h5>
                        <small class="text-muted">Diproses/Lainnya</small>
                    </div>
                </div>
            </div>

            <!-- Evidence Details -->
            <div class="row">
                @foreach($evidenceByType as $drugName => $evidenceItems)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card border border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-pills me-2"></i>{{ $drugName }}
                                </h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $typeTotal = $evidenceItems->sum('quantity');
                                    $unitText = $evidenceItems->first()->drugType->unit ?? 'gram';
                                @endphp
                                
                                <div class="text-center mb-3">
                                    <h4 class="text-success mb-0">{{ number_format($typeTotal, 1) }}</h4>
                                    <small class="text-muted">{{ $unitText }}</small>
                                </div>
                                
                                <div class="evidence-list">
                                    @foreach($evidenceItems as $evidence)
                                        <div class="evidence-item border rounded p-2 mb-2 {{ $evidence->status == 'tersimpan' ? 'bg-light' : '' }}">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="fw-bold">{{ number_format($evidence->quantity, 1) }} {{ $unitText }}</small>
                                                <span class="badge bg-{{ $evidence->status == 'tersimpan' ? 'success' : ($evidence->status == 'diproses' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($evidence->status) }}
                                                </span>
                                            </div>
                                            
                                            @if($evidence->description)
                                                <small class="text-muted d-block">{{ Str::limit($evidence->description, 50) }}</small>
                                            @endif
                                            
                                            @if($evidence->location)
                                                <small class="text-info d-block">
                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $evidence->location->location_name }}
                                                </small>
                                            @endif
                                            
                                            @if($evidence->collected_at)
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-calendar me-1"></i>{{ $evidence->collected_at->format('d M Y') }}
                                                </small>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif



 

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

    <!-- Case Map -->
    @if($case->hasLocationsFromReports() || $case->caseLocations->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-map-marked-alt text-danger"></i> Peta Lokasi Kasus
            </h5>
        </div>
        <div class="card-body">
            <div id="caseMap" style="height: 400px; width: 100%;"></div>
            <div class="mt-3">
                <div class="row">
                    <div class="col-md-8">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Garis merah menunjukkan koneksi antara lokasi-lokasi terkait kasus ini.
                        </small>
                    </div>
                    <div class="col-md-4">
                        <div class="map-legend">
                            <small class="text-muted"><strong>Legenda:</strong></small><br>
                            <small><span class="badge bg-danger me-1">C</span> Lokasi Utama Kasus</small><br>
                            <small><span class="badge bg-success me-1">L</span> Lokasi Terkait</small><br>
                            <small><span class="badge bg-primary me-1">R</span> Lokasi Laporan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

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

/* Map styles */
.case-map-popup {
    min-width: 200px;
}

.case-map-popup .popup-title {
    font-weight: bold;
    color: #dc3545;
    margin-bottom: 8px;
}

.case-map-popup .popup-info {
    font-size: 12px;
    margin-bottom: 4px;
}

.case-map-popup .popup-reports {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #eee;
}

    .case-map-popup .report-item {
        font-size: 11px;
        margin-bottom: 2px;
        padding: 2px 4px;
        background: #f8f9fa;
        border-radius: 3px;
    }

    /* Suspects Section Styling */
    .suspect-details p {
        margin-bottom: 0.5rem;
    }

    .suspect-details .badge {
        font-size: 0.75rem;
    }

    /* Location Details Styling */
    .location-details p {
        margin-bottom: 0.5rem;
    }

    .location-details .badge {
        font-size: 0.75rem;
    }

    .card.border-danger .card-body {
        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
    }

    .card.border-warning .card-body {
        background: linear-gradient(135deg, #fffbf0 0%, #ffffff 100%);
    }

    .card.border-info .card-body {
        background: linear-gradient(135deg, #f0f8ff 0%, #ffffff 100%);
    }

    /* Map Legend Styling */
    .map-legend {
        text-align: right;
    }

    .card.border-secondary .card-body {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    }

    /* Evidence Section Styling */
    .evidence-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .evidence-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .evidence-item.bg-light {
        background: linear-gradient(135deg, #e3f2fd 0%, #ffffff 100%) !important;
        border-left: 4px solid #28a745;
    }

    .card.border-success .card-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    }

    /* Alert improvements */
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #ffffff 100%);
        border: 1px solid #bee5eb;
        border-radius: 0.75rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .suspect-details small {
            font-size: 0.8rem;
        }
        
        .evidence-item {
            padding: 0.75rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    @if($case->hasLocationsFromReports() || $case->caseLocations->count() > 0)
    
    function initCaseMap() {
        
        const map = L.map('caseMap').setView([-0.7893, 113.9213], 8);

        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        
        $.ajax({
            url: '{{ route("dashboard.cases.map-data", $case->case_id) }}',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    const geojson = data.geojson;
                    const locations = data.locations;

                    
                    L.geoJSON(geojson, {
                        style: function(feature) {
                            if (feature.geometry.type === 'LineString') {
                                return {
                                    color: feature.properties.color,
                                    weight: feature.properties.weight,
                                    opacity: feature.properties.opacity
                                };
                            }
                        }
                    }).addTo(map);

                    
                    locations.forEach(function(location) {
                        let markerColor = '#6c757d'; 
                        let iconText = 'L';
                        
                        if (location.type === 'case_primary') {
                            markerColor = '#dc3545'; 
                            iconText = 'C';
                        } else if (location.type === 'case_location') {
                            markerColor = '#28a745'; 
                            iconText = 'L';
                        } else if (location.type === 'report_location') {
                            markerColor = '#007bff'; 
                            iconText = 'R';
                        }

                        const customIcon = L.divIcon({
                            className: 'custom-case-marker',
                            html: `<div style="
                                background-color: ${markerColor};
                                color: white;
                                border-radius: 50%;
                                width: 30px;
                                height: 30px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-weight: bold;
                                border: 2px solid white;
                                box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                            ">${iconText}</div>`,
                            iconSize: [30, 30],
                            iconAnchor: [15, 15]
                        });

                        const marker = L.marker([location.latitude, location.longitude], {
                            icon: customIcon
                        });

                        
                        let popupContent = `
                            <div class="case-map-popup">
                                <div class="popup-title">${location.name}</div>
                                <div class="popup-info"><strong>Alamat:</strong> ${location.address}</div>
                                <div class="popup-info"><strong>Daerah:</strong> ${location.district}, ${location.regency}</div>
                                <div class="popup-info"><strong>Provinsi:</strong> ${location.province}</div>
                        `;
                        
                        // Add location role info for case locations
                        if (location.type === 'case_location' && location.location_role) {
                            let roleText = location.location_role;
                            switch(location.location_role) {
                                case 'tempat_kejadian':
                                    roleText = 'Tempat Kejadian';
                                    break;
                                case 'tempat_penyimpanan':
                                    roleText = 'Tempat Penyimpanan';
                                    break;
                                case 'tempat_penangkapan':
                                    roleText = 'Tempat Penangkapan';
                                    break;
                                case 'tempat_lainnya':
                                    roleText = 'Tempat Lainnya';
                                    break;
                            }
                            popupContent += `<div class="popup-info"><strong>Peran:</strong> ${roleText}</div>`;
                        }
                        
                        if (location.type === 'case_location' && location.description) {
                            popupContent += `<div class="popup-info"><strong>Deskripsi:</strong> ${location.description}</div>`;
                        }

                        if (location.reports && location.reports.length > 0) {
                            popupContent += `
                                <div class="popup-reports">
                                    <strong>Laporan (${location.reports.length}):</strong>
                            `;
                            location.reports.forEach(function(report) {
                                const statusColor = report.status === 'approved' ? 'success' : 
                                                  report.status === 'pending' ? 'warning' : 
                                                  report.status === 'rejected' ? 'danger' : 'info';
                                popupContent += `
                                    <div class="report-item">
                                        <span class="badge bg-${statusColor}">${report.status}</span>
                                        ${report.title || 'Laporan #' + report.report_id}
                                    </div>
                                `;
                            });
                            popupContent += '</div>';
                        }

                        popupContent += '</div>';

                        marker.bindPopup(popupContent, {
                            className: 'case-map-popup',
                            maxWidth: 300
                        });

                        marker.addTo(map);
                    });

                    
                    if (locations.length > 0) {
                        const group = new L.featureGroup();
                        locations.forEach(function(location) {
                            group.addLayer(L.marker([location.latitude, location.longitude]));
                        });
                        map.fitBounds(group.getBounds().pad(0.1));
                    }
                } else {
                    console.error('Failed to load case map data:', response.message);
                }
            },
            error: function(xhr) {
                console.error('Error loading case map data:', xhr);
            }
        });
    }

    
    initCaseMap();
    @endif
    
    
    $('.delete-case-btn').on('click', function() {
        const caseId = $(this).data('case-id');
        const caseNumber = $(this).data('case-number');
        
        Swal.fire({
            title: 'Konfirmasi Hapus Kasus',
            html: `
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                    <p>Apakah Anda yakin ingin menghapus kasus <strong>${caseNumber}</strong>?</p>
                    <div class="alert alert-warning text-start">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan dan akan menghapus:
                        <ul class="mb-0 mt-2">
                            <li>Data kasus dan semua informasi terkait</li>
                            <li>Riwayat status kasus</li>
                            <li>Lokasi terkait kasus</li>
                        </ul>
                    </div>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus Kasus',
            cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                
                Swal.fire({
                    title: 'Menghapus Kasus...',
                    text: 'Sedang memproses penghapusan kasus',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                
                const form = $('<form>', {
                    'method': 'POST',
                    'action': '{{ route("dashboard.cases.destroy", ":caseId") }}'.replace(':caseId', caseId)
                });
                
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_token',
                    'value': '{{ csrf_token() }}'
                }));
                
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_method',
                    'value': 'DELETE'
                }));
                
                $('body').append(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush
