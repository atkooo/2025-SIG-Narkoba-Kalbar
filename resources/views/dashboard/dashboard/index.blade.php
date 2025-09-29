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
            <x-stats-card 
                title="Total Kasus"
                :value="$stats['total_cases']"
                icon="fas fa-clipboard-list"
                icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
                change="Semua kasus yang tercatat"
                change-type="positive"
            />
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <x-stats-card 
                title="Kasus Ditangani"
                :value="$stats['cases_closed'] + $stats['cases_court']"
                icon="fas fa-check-circle"
                icon-color="linear-gradient(135deg, #10b981, #059669)"
                change="Kasus selesai & pengadilan"
                change-type="positive"
            />
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <x-stats-card 
                title="Tersangka"
                :value="$stats['total_suspects']"
                icon="fas fa-user-times"
                icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
                change="Total tersangka terdaftar"
                change-type="neutral"
            />
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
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
            <div class="tab-content" id="dashboardTabsContent">
                <!-- Cases Tab -->
                <div class="tab-pane fade show active" id="cases" role="tabpanel">
                    <div class="modern-table">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Kasus</th>
                                        <th>Tanggal Kejadian</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Pelapor</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentCases as $case)
                                        <tr>
                                            <td><strong>{{ $case->case_number }}</strong></td>
                                            <td>{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('d M Y') : '-' }}</td>
                                            <td>{{ $case->regency }}, {{ $case->district }}</td>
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
                                                <x-action-group>
                                                    <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.cases.edit', $case->case_id) }}" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.cases.pdf', $case->case_id) }}" class="btn btn-outline-info btn-sm">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                </x-action-group>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="empty-state">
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
                            <table class="table table-hover">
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
                            <table class="table table-hover">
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
                                            <td>{{ $report->case->case_number ?? '-' }}</td>
                                            <td>
                                                <x-modern-badge variant="info">
                                                    {{ ucfirst($report->report_type) }}
                                                </x-modern-badge>
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'approved' => 'success',
                                                        'rejected' => 'danger'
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
                            <table class="table table-hover">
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
                            <table class="table table-hover">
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
                                            <td><strong>{{ $location->location_name }}</strong></td>
                                            <td>
                                                <x-modern-badge variant="info">
                                                    {{ ucfirst($location->location_type) }}
                                                </x-modern-badge>
                                            </td>
                                            <td>{{ \Illuminate\Support\Str::limit($location->address, 30) }}</td>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5><i class="fas fa-pills text-danger"></i> Jenis-jenis Narkoba</h5>
                        <x-modern-badge variant="info">Data Referensi</x-modern-badge>
                    </div>
                    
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
