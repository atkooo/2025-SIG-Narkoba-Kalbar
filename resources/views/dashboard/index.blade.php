@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-home"></i>
        Dashboard
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Dashboard NarcWatch" 
        icon="fas fa-chart-line"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.cases.create') }}" variant="primary" icon="fas fa-plus">
                Tambah Kasus
            </x-modern-button>
            <x-modern-button href="{{ route('dashboard.cases.index') }}" variant="outline" icon="fas fa-clipboard-list">
                Lihat Semua Kasus
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card clickable-stats-card" data-route="{{ route('dashboard.cases.index') }}">
                <x-stats-card 
                    title="Total Kasus"
                    :value="$stats['total_cases']"
                    icon="fas fa-clipboard-list"
                    icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
                    change="Semua kasus yang tercatat"
                    change-type="positive"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card clickable-stats-card" data-route="{{ route('dashboard.cases.index') }}">
                <x-stats-card 
                    title="Kasus Ditangani"
                    :value="$stats['cases_closed'] + $stats['cases_court']"
                    icon="fas fa-check-circle"
                    icon-color="linear-gradient(135deg, #10b981, #059669)"
                    change="Kasus selesai & pengadilan"
                    change-type="positive"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card clickable-stats-card" data-route="{{ route('dashboard.suspects.index') }}">
                <x-stats-card 
                    title="Tersangka"
                    :value="$stats['total_suspects']"
                    icon="fas fa-user-times"
                    icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
                    change="Total tersangka terdaftar"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card clickable-stats-card" data-route="{{ route('dashboard.cases.index') }}">
                <x-stats-card 
                    title="Sedang Investigasi"
                    :value="$stats['cases_investigation'] + $stats['cases_development']"
                    icon="fas fa-hourglass-half"
                    icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
                    change="Kasus dalam proses"
                    change-type="neutral"
                />
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($quickActions as $action)
                            <div class="col-md-3 col-sm-6 mb-3">
                                <a href="{{ $action['route'] }}" class="btn btn-outline-primary w-100">
                                    <i class="{{ $action['icon'] }} me-2"></i>
                                    {{ $action['title'] }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Distributions Section -->
    <div class="row mb-5">
        <!-- Case Status Distribution -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-clipboard-list text-primary me-2"></i>
                        Case Status Distribution
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($caseStatusDistribution as $status => $count)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-capitalize">{{ $status }}</span>
                            <span class="badge bg-primary">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Evidence Status Distribution -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-boxes text-warning me-2"></i>
                        Evidence Status Distribution
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($evidenceStatusDistribution as $status => $count)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-capitalize">{{ $status }}</span>
                            <span class="badge bg-warning">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Report Status Distribution -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-file-alt text-info me-2"></i>
                        Report Status Distribution
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($reportStatusDistribution as $status => $count)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-capitalize">{{ $status }}</span>
                            <span class="badge bg-info">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Reports Section -->
    @if($pendingReports->count() > 0)
    <div class="row mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock text-warning me-2"></i>
                        Pending Reports
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingReports as $report)
                                    <tr>
                                        <td>{{ $report->title }}</td>
                                        <td>
                                            <span class="badge bg-warning">{{ ucfirst($report->status) }}</span>
                                        </td>
                                        <td>{{ $report->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('dashboard.reports.show', $report->report_id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Dashboard Tabs -->
    <div class="dashboard-tabs">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="dashboardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="cases-tab" data-bs-toggle="tab" data-bs-target="#cases" type="button" role="tab">
                        <i class="fas fa-clipboard-list"></i> Kasus
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="suspects-tab" data-bs-toggle="tab" data-bs-target="#suspects" type="button" role="tab">
                        <i class="fas fa-user-times"></i> Tersangka
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reporting-tab" data-bs-toggle="tab" data-bs-target="#reporting" type="button" role="tab">
                        <i class="fas fa-file-alt"></i> Laporan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="evidence-tab" data-bs-toggle="tab" data-bs-target="#evidence" type="button" role="tab">
                        <i class="fas fa-boxes"></i> Barang Bukti
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="locations-tab" data-bs-toggle="tab" data-bs-target="#locations" type="button" role="tab">
                        <i class="fas fa-map-marker-alt"></i> Lokasi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="drug-types-tab" data-bs-toggle="tab" data-bs-target="#drug-types" type="button" role="tab">
                        <i class="fas fa-pills"></i> Jenis Narkoba
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body">
            <!-- Dynamic Title Section -->
            <div class="tab-title-section mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="tab-title mb-1" id="tabTitle">
                            <i class="fas fa-clipboard-list text-primary me-2"></i>
                            Daftar Kasus Terbaru
                        </h4>
                        <p class="tab-description text-muted mb-0" id="tabDescription">
                            Menampilkan 5 kasus terbaru dengan informasi lengkap (tersangka, bukti, laporan)
                        </p>
                    </div>
                    <div class="tab-actions" id="tabActions">
                        <a href="{{ route('dashboard.cases.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>
                            Lihat Semua
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="tab-content" id="dashboardTabsContent">
                <!-- Cases Tab -->
                <div class="tab-pane fade show active" id="cases" role="tabpanel">
                    <div class="modern-table">
                        <div class="table-responsive">
                            <table id="casesTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Kasus</th>
                                        <th>Tanggal Kejadian</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Pelapor</th>
                                        <th>Detail</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentCases as $case)
                                        <tr>
                                            <td><strong>{{ $case->case_number }}</strong></td>
                                            <td>{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('d M Y') : '-' }}</td>
                                            <td>
                                                @php
                                                    $primaryLocation = $case->getPrimaryLocationFromReports();
                                                @endphp
                                                @if($primaryLocation)
                                                    {{ $primaryLocation->regency }}, {{ $primaryLocation->district }}
                                                    @if($case->getAllLocationsFromReports()->count() > 1)
                                                        <br><span class="badge bg-light text-dark">+{{ $case->getAllLocationsFromReports()->count() - 1 }} lokasi</span>
                                                    @endif
                                                @elseif($case->caseLocations->count() > 0)
                                                    {{ $case->caseLocations->first()->location->regency }}, {{ $case->caseLocations->first()->location->district }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'dilaporkan' => 'primary',
                                                        'investigasi' => 'warning',
                                                        'pengembangan' => 'info',
                                                        'kasasi' => 'secondary',
                                                        'ditutup' => 'success'
                                                    ];
                                                @endphp
                                                <x-modern-badge variant="{{ $statusColors[$case->status] ?? 'secondary' }}">
                                                    {{ ucfirst($case->status) }}
                                                </x-modern-badge>
                                            </td>
                                            <td>{{ $case->reporter->full_name ?? '-' }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @if($case->caseSuspects && $case->caseSuspects->count() > 0)
                                                        <span class="badge bg-info text-white">
                                                            <i class="fas fa-users me-1"></i>{{ $case->caseSuspects->count() }} tersangka
                                                        </span>
                                                    @endif
                                                    @if($case->evidence && $case->evidence->count() > 0)
                                                        <span class="badge bg-success text-white">
                                                            <i class="fas fa-pills me-1"></i>{{ $case->evidence->count() }} bukti
                                                        </span>
                                                    @endif
                                                    @if($case->reports_count > 0)
                                                        <span class="badge bg-primary text-white">
                                                            <i class="fas fa-file-alt me-1"></i>{{ $case->reports_count }} laporan
                                                        </span>
                                                    @endif
                                                    @if(($case->caseSuspects && $case->caseSuspects->count() == 0) && 
                                                        ($case->evidence && $case->evidence->count() == 0) && 
                                                        $case->reports_count == 0)
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <x-action-group>
                                                    <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" class="btn btn-outline-success btn-sm" title="Edit Kasus">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.cases.pdf', $case->case_id) }}" class="btn btn-outline-info btn-sm" title="Download PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger btn-sm delete-case-btn" 
                                                            data-case-id="{{ $case->case_id }}" 
                                                            data-case-number="{{ $case->case_number }}" 
                                                            title="Hapus Kasus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </x-action-group>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="empty-state">
                                                <i class="fas fa-clipboard-list"></i>
                                                <h5>Belum ada kasus</h5>
                                                <p>Mulai dengan menambahkan kasus pertama Anda</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Suspects Tab -->
                <div class="tab-pane fade" id="suspects" role="tabpanel">
                    <div class="modern-table">
                        <div class="table-responsive">
                            <table id="suspectsTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Umur</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Pekerjaan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $recentSuspects = \App\Models\Suspect::orderBy('created_at', 'desc')->limit(5)->get();
                                    @endphp
                                    @forelse($recentSuspects as $suspect)
                                        <tr>
                                            <td><strong>{{ $suspect->full_name }}</strong></td>
                                            <td><code>{{ $suspect->nik }}</code></td>
                                            <td>{{ $suspect->age }} thn</td>
                                            <td>
                                                <x-modern-badge variant="{{ $suspect->gender == 'laki-laki' ? 'primary' : 'pink' }}">
                                                    {{ ucfirst($suspect->gender) }}
                                                </x-modern-badge>
                                            </td>
                                            <td>{{ $suspect->occupation }}</td>
                                            <td>
                                                <x-action-group>
                                                    <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </x-action-group>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="empty-state">
                                                <i class="fas fa-user-slash"></i>
                                                <h5>Belum ada tersangka</h5>
                                                <p>Data tersangka akan muncul di sini setelah ditambahkan</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Reporting Tab -->
                <div class="tab-pane fade" id="reporting" role="tabpanel">
                    <div class="modern-table">
                        <div class="table-responsive">
                            <table id="reportsTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Kasus</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $recentReports = \App\Models\Report::with(['case', 'reporter'])
                                            ->orderBy('created_at', 'desc')->limit(5)->get();
                                    @endphp
                                    @forelse($recentReports as $report)
                                        <tr>
                                            <td><strong>#{{ $report->report_id }}</strong></td>
                                            <td>
                                                @if($report->case)
                                                    {{ $report->case->case_number }}
                                                @else
                                                    <span class="text-muted">
                                                        <i class="fas fa-clock me-1"></i>Belum Dikaitkan
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <x-modern-badge variant="info">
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
                                                </x-modern-badge>
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'approved' => 'success',
                                                        'rejected' => 'danger',
                                                        'need_info' => 'info'
                                                    ];
                                                @endphp
                                                <x-modern-badge variant="{{ $statusColors[$report->status] ?? 'secondary' }}">
                                                    {{ ucfirst($report->status) }}
                                                </x-modern-badge>
                                            </td>
                                            <td>
                                                <x-action-group>
                                                    <a href="{{ route('dashboard.reports.show', $report->report_id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.reports.pdf', $report->report_id) }}" class="btn btn-outline-info btn-sm">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                </x-action-group>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="empty-state">
                                                <i class="fas fa-file-alt"></i>
                                                <h5>Belum ada laporan</h5>
                                                <p>Laporan akan muncul di sini setelah dibuat</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Evidence Tab -->
                <div class="tab-pane fade" id="evidence" role="tabpanel">
                    <div class="modern-table">
                        <div class="table-responsive">
                            <table id="evidenceTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Kasus</th>
                                        <th>Jenis</th>
                                        <th>Jumlah</th>
                                        <th>Lokasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $recentEvidence = \App\Models\Evidence::with(['case', 'drugType'])
                                            ->orderBy('created_at', 'desc')->limit(5)->get();
                                    @endphp
                                    @forelse($recentEvidence as $item)
                                        <tr>
                                            <td><strong>#{{ $item->evidence_id }}</strong></td>
                                            <td>{{ $item->case->case_number ?? '-' }}</td>
                                            <td>{{ $item->drugType->drug_name ?? '-' }}</td>
                                            <td>{{ $item->quantity }} {{ $item->drugType->unit ?? 'gr' }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($item->storage_location, 15) }}</td>
                                            <td>
                                                <x-action-group>
                                                    <a href="{{ route('dashboard.evidence.show', $item->evidence_id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.evidence.edit', $item->evidence_id) }}" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </x-action-group>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="empty-state">
                                                <i class="fas fa-box-open"></i>
                                                <h5>Belum ada barang bukti</h5>
                                                <p>Barang bukti akan muncul di sini setelah ditambahkan</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="locations" role="tabpanel">
                    <div class="modern-table">
                        <div class="table-responsive">
                            <table id="locationsTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Lokasi</th>
                                        <th>Tipe</th>
                                        <th>Alamat</th>
                                        <th>Koordinat</th>
                                        <th>Aksi</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentLocations as $location)
                                        <tr>
                                            <td><strong>{{ $location->location_name ?? '-' }}</strong></td>
                                            <td>
                                                <x-modern-badge variant="info">
                                                    Lokasi
                                                </x-modern-badge>
                                            </td>
                                            <td>{{ \Illuminate\Support\Str::limit($location->address ?? '-', 30) }}</td>
                                            <td>
                                                @if($location->latitude && $location->longitude)
                                                    <small class="text-muted">{{ $location->latitude }}, {{ $location->longitude }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <x-action-group>
                                                    <a href="{{ route('dashboard.locations.show', $location->location_id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.locations.edit', $location->location_id) }}" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </x-action-group>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="empty-state">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <h5>Belum ada lokasi</h5>
                                                <p>Lokasi akan muncul di sini setelah ditambahkan</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="drug-types" role="tabpanel">
                    <div class="row">
                        @forelse($drugTypesStats as $drugType)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="stats-card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="stats-icon" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                                                <i class="fas fa-pills"></i>
                                            </div>
                                            <x-modern-badge variant="{{ $drugType->active ? 'success' : 'secondary' }}">
                                                {{ $drugType->active ? 'Aktif' : 'Non-Aktif' }}
                                            </x-modern-badge>
                                        </div>
                                        <h6 class="card-title text-danger mb-2 font-weight-bold">
                                            {{ $drugType->drug_name }}
                                        </h6>
                                        <div class="mb-2">
                                            <small class="text-muted">
                                                <strong>Kategori:</strong> {{ $drugType->category }}
                                            </small>
                                        </div>
                                        <div class="mb-2">
                                            <small class="text-muted">
                                                <strong>Satuan:</strong> {{ $drugType->unit }}
                                            </small>
                                        </div>
                                        @if($drugType->description)
                                            <p class="card-text small text-muted mb-3">
                                                {{ \Illuminate\Support\Str::limit($drugType->description, 80) }}
                                            </p>
                                        @endif
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ \Carbon\Carbon::parse($drugType->created_at)->format('d M Y') }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Referensi
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="empty-state">
                                    <i class="fas fa-pills"></i>
                                    <h5>Belum ada jenis narkoba</h5>
                                    <p>Data jenis narkoba akan muncul di sini setelah ditambahkan.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
<style>
/* Modern DataTables Pagination Styles */
.dataTables_wrapper .dataTables_paginate {
    margin-top: 1.5rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    margin: 0 3px;
    padding: 0.5rem 0.75rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fc 100%);
    color: #5a5c69;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white !important;
    border-color: #667eea;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    background: #f8f9fc;
    color: #adb5bd;
    border-color: #e3e6f0;
    cursor: not-allowed;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    background: #f8f9fc;
    color: #adb5bd;
    transform: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

/* Pagination Info Styling */
.dataTables_wrapper .dataTables_info {
    color: #5a5c69;
    font-size: 0.875rem;
    font-weight: 500;
    margin-top: 1rem;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
    border-radius: 0.5rem;
    border: 1px solid #e3e6f0;
}

/* Length Menu Styling */
.dataTables_wrapper .dataTables_length {
    margin-bottom: 1rem;
}

.dataTables_wrapper .dataTables_length select {
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: white;
    color: #5a5c69;
    font-weight: 500;
}

.dataTables_wrapper .dataTables_length select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
        margin: 0 1px;
    }
    
    .dataTables_wrapper .dataTables_info {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    
    const tables = {
        'casesTable': {
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            order: [[1, 'desc']], 
            columnDefs: [
                { orderable: false, targets: [5, 6] }, 
                { targets: '_all', defaultContent: '-' } 
            ],
            responsive: true,
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
                bottomStart: 'paging',
                bottomEnd: 'info'
            },
            pagingType: 'full_numbers',
            language: {
                emptyTable: "Tidak ada data kasus yang tersedia",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "<i class='fas fa-angle-double-left'></i>",
                    last: "<i class='fas fa-angle-double-right'></i>",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        },
        'suspectsTable': {
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            order: [[0, 'asc']], 
            columnDefs: [
                { orderable: false, targets: -1 }, 
                { targets: '_all', defaultContent: '-' } 
            ],
            responsive: true,
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
                bottomStart: 'paging',
                bottomEnd: 'info'
            },
            pagingType: 'full_numbers',
            language: {
                emptyTable: "Tidak ada data tersangka yang tersedia",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "<i class='fas fa-angle-double-left'></i>",
                    last: "<i class='fas fa-angle-double-right'></i>",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        },
        'reportsTable': {
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            order: [[0, 'desc']], 
            columnDefs: [
                { orderable: false, targets: -1 }, 
                { targets: '_all', defaultContent: '-' } 
            ],
            responsive: true,
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
                bottomStart: 'paging',
                bottomEnd: 'info'
            },
            pagingType: 'full_numbers',
            language: {
                emptyTable: "Tidak ada data laporan yang tersedia",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "<i class='fas fa-angle-double-left'></i>",
                    last: "<i class='fas fa-angle-double-right'></i>",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        },
        'evidenceTable': {
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            order: [[0, 'desc']], 
            columnDefs: [
                { orderable: false, targets: -1 }, 
                { targets: '_all', defaultContent: '-' } 
            ],
            responsive: true,
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
                bottomStart: 'paging',
                bottomEnd: 'info'
            },
            pagingType: 'full_numbers',
            language: {
                emptyTable: "Tidak ada data barang bukti yang tersedia",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "<i class='fas fa-angle-double-left'></i>",
                    last: "<i class='fas fa-angle-double-right'></i>",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        },
        'locationsTable': {
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            order: [[0, 'asc']], 
            columnDefs: [
                { orderable: false, targets: -1 }, 
                { targets: '_all', defaultContent: '-' } 
            ],
            responsive: true,
            dom: '<"dt-layout-row"<"dt-layout-cell dt-layout-start"l><"dt-layout-cell dt-layout-center"f>>rt<"dt-layout-row"<"dt-layout-cell dt-layout-start"p><"dt-layout-cell dt-layout-end"i>>',
            layout: {
                topStart: 'length',
                topEnd: 'search',
                bottomStart: 'paging',
                bottomEnd: 'info'
            },
            pagingType: 'full_numbers',
            language: {
                emptyTable: "Tidak ada data lokasi yang tersedia",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "<i class='fas fa-angle-double-left'></i>",
                    last: "<i class='fas fa-angle-double-right'></i>",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        }
    };

    
    Object.keys(tables).forEach(tableId => {
        if ($('#' + tableId).length) {
            try {
                
                const table = $('#' + tableId);
                const tbody = table.find('tbody');
                const hasData = tbody.find('tr').length > 0 && !tbody.find('tr').hasClass('empty-state');
                
                if (hasData) {
                    $('#' + tableId).DataTable(tables[tableId]);
                } else {
                    
                    $('#' + tableId).DataTable({
                        ...tables[tableId],
                        data: [],
                        columns: table.find('thead th').map(function() {
                            return { title: $(this).text() };
                        }).get()
                    });
                }
            } catch (error) {
                console.warn('Error initializing DataTable for ' + tableId + ':', error);
                
                try {
                    $('#' + tableId).DataTable({
                        pageLength: 5,
                        responsive: true,
                        language: {
                            emptyTable: "Tidak ada data yang tersedia"
                        }
                    });
                } catch (fallbackError) {
                    console.error('Failed to initialize fallback DataTable for ' + tableId + ':', fallbackError);
                }
            }
        }
    });

    
    const tabConfig = {
        'cases': {
            title: 'Daftar Kasus Terbaru',
            icon: 'fas fa-clipboard-list',
            iconColor: 'text-primary',
            description: 'Menampilkan 5 kasus terbaru dengan informasi lengkap (tersangka, bukti, laporan)',
            actionText: 'Lihat Semua',
            actionUrl: '{{ route("dashboard.cases.index") }}',
            actionIcon: 'fas fa-external-link-alt'
        },
        'suspects': {
            title: 'Daftar Tersangka',
            icon: 'fas fa-user-times',
            iconColor: 'text-danger',
            description: 'Menampilkan 5 tersangka terbaru yang terdaftar',
            actionText: 'Lihat Semua',
            actionUrl: '{{ route("dashboard.suspects.index") }}',
            actionIcon: 'fas fa-external-link-alt'
        },
        'reporting': {
            title: 'Daftar Laporan',
            icon: 'fas fa-file-alt',
            iconColor: 'text-info',
            description: 'Menampilkan 5 laporan terbaru yang telah dibuat',
            actionText: 'Lihat Semua',
            actionUrl: '{{ route("dashboard.reports.index") }}',
            actionIcon: 'fas fa-external-link-alt'
        },
        'evidence': {
            title: 'Daftar Barang Bukti',
            icon: 'fas fa-boxes',
            iconColor: 'text-warning',
            description: 'Menampilkan 5 barang bukti terbaru yang tersimpan',
            actionText: 'Lihat Semua',
            actionUrl: '{{ route("dashboard.evidence.index") }}',
            actionIcon: 'fas fa-external-link-alt'
        },
        'locations': {
            title: 'Daftar Lokasi',
            icon: 'fas fa-map-marker-alt',
            iconColor: 'text-success',
            description: 'Menampilkan lokasi-lokasi yang telah terdaftar',
            actionText: 'Lihat Semua',
            actionUrl: '{{ route("dashboard.locations.index") }}',
            actionIcon: 'fas fa-external-link-alt'
        },
        'drug-types': {
            title: 'Jenis-jenis Narkoba',
            icon: 'fas fa-pills',
            iconColor: 'text-danger',
            description: 'Data referensi jenis narkoba yang terdaftar',
            actionText: 'Lihat Detail',
            actionUrl: '#',
            actionIcon: 'fas fa-info-circle',
            actionDisabled: true
        }
    };

    
    function updateTabInfo(tabId) {
        const config = tabConfig[tabId];
        if (!config) return;

        const titleElement = $('#tabTitle');
        const descriptionElement = $('#tabDescription');
        const actionsElement = $('#tabActions');

        
        titleElement.html(`
            <i class="${config.icon} ${config.iconColor} me-2"></i>
            ${config.title}
        `);

        
        descriptionElement.text(config.description);

        
        if (config.actionDisabled) {
            actionsElement.html(`
                <button class="btn btn-outline-secondary btn-sm" disabled>
                    <i class="${config.actionIcon} me-1"></i>
                    ${config.actionText}
                </button>
            `);
        } else {
            actionsElement.html(`
                <a href="${config.actionUrl}" class="btn btn-outline-primary btn-sm">
                    <i class="${config.actionIcon} me-1"></i>
                    ${config.actionText}
                </a>
            `);
        }
    }

    
    $('#dashboardTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function(event) {
        const targetTab = $(event.target).attr('data-bs-target').substring(1); 
        updateTabInfo(targetTab);
    });

    
    updateTabInfo('cases');

    
    $('.clickable-stats-card').on('click', function() {
        const targetRoute = $(this).data('route');
        
        if (targetRoute) {
            
            $(this).addClass('clicked');
            
            
            setTimeout(() => {
                window.location.href = targetRoute;
            }, 150);
        }
    });
    
    
    $(document).on('click', '.delete-case-btn', function() {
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
