@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-home"></i>
        Dashboard
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-chart-line text-primary"></i> Dashboard NarcWatch</h1>
        <div>
            <a href="{{ route('dashboard.cases.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Kasus
            </a>
            <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary">
                <i class="fas fa-clipboard-list"></i> Lihat Semua
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Kasus</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['total_cases'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Kasus Ditangani</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['cases_closed'] + $stats['cases_court'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Tersangka</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['total_suspects'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Sedang Investigasi</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['cases_investigation'] + $stats['cases_development'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-half fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Tabs -->
    <div class="card">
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-clipboard-list text-primary"></i> Daftar Kasus</h5>
                        <button class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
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
                                <tr>
                                    <td><strong>KLS-2025-001</strong></td>
                                    <td>15 Jan 2025</td>
                                    <td>Pontianak Utara</td>
                                    <td><span class="badge bg-warning">Investigasi</span></td>
                                    <td>Insp. Budi Santoso</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.cases.show', 1) }}" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('dashboard.cases.edit', 1) }}" class="btn btn-outline-success"><i class="fas fa-edit"></i></a>
                                            <button class="btn btn-outline-info"><i class="fas fa-file-pdf"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>KLS-2025-002</strong></td>
                                    <td>14 Jan 2025</td>
                                    <td>Sambas</td>
                                    <td><span class="badge bg-success">Ditutup</span></td>
                                    <td>Aiptu Hendra Wijaya</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.cases.show', 1) }}" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('dashboard.cases.edit', 1) }}" class="btn btn-outline-success"><i class="fas fa-edit"></i></a>
                                            <button class="btn btn-outline-info"><i class="fas fa-file-pdf"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>KLS-2025-003</strong></td>
                                    <td>13 Jan 2025</td>
                                    <td>Singkawang</td>
                                    <td><span class="badge bg-primary">Dilaporkan</span></td>
                                    <td>Ipda Rina Sari</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.cases.show', 1) }}" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('dashboard.cases.edit', 1) }}" class="btn btn-outline-success"><i class="fas fa-edit"></i></a>
                                            <button class="btn btn-outline-info"><i class="fas fa-file-pdf"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Suspects Tab -->
                <div class="tab-pane fade" id="suspects" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-user-times text-danger"></i> Tersangka Terbaru</h5>
                        <a href="{{ route('dashboard.suspects.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Lihat Semua
                        </a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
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
                                            <span class="badge {{ $suspect->gender == 'laki-laki' ? 'bg-primary' : 'bg-pink' }}">
                                                {{ ucfirst($suspect->gender) }}
                                            </span>
                                        </td>
                                        <td>{{ $suspect->occupation }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" class="btn btn-outline-success"><i class="fas fa-edit"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-user-slash fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">Belum ada tersangka</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reporting Tab -->
                <div class="tab-pane fade" id="reporting" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-file-alt text-info"></i> Laporan Terbaru</h5>
                        <a href="{{ route('dashboard.reports.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Lihat Semua
                        </a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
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
                                            <span class="badge bg-info">
                                                {{ ucfirst($report->report_type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-warning',
                                                    'approved' => 'bg-success',
                                                    'rejected' => 'bg-danger'
                                                ];
                                            @endphp
                                            <span class="badge {{ $statusColors[$report->status] ?? 'bg-secondary' }}">
                                                {{ ucfirst($report->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('dashboard.reports.show', $report->report_id) }}" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('dashboard.reports.pdf', $report->report_id) }}" class="btn btn-outline-info"><i class="fas fa-file-pdf"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-file-alt fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">Belum ada laporan</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Evidence Tab -->
                <div class="tab-pane fade" id="evidence" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-boxes text-warning"></i> Barang Bukti Terbaru</h5>
                        <a href="{{ route('dashboard.evidence.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Lihat Semua
                        </a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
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
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('dashboard.evidence.show', $item->evidence_id) }}" class="btn btn-outline-primary"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('dashboard.evidence.edit', $item->evidence_id) }}" class="btn btn-outline-success"><i class="fas fa-edit"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">Belum ada barang bukti</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="locations" role="tabpanel">
                    <h5><i class="fas fa-map-marker-alt text-success"></i> Daftar Lokasi</h5>
                    <p>Content untuk tab lokasi akan ditambahkan di sini...</p>
                </div>

                <div class="tab-pane fade" id="drug-types" role="tabpanel">
                    <h5><i class="fas fa-pills text-danger"></i> Jenis-jenis Narkoba</h5>
                    <p>Content untuk tab jenis jenis akan ditambahkan di sini...</p>
                </div>
            </div>
        </div>
    </div>

@endsection
