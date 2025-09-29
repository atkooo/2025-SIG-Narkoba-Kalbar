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
            <a href="#" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Kasus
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
                            <div class="h5 mb-0 font-weight-bold">156</div>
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
                            <div class="h5 mb-0 font-weight-bold">89</div>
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
                            <div class="h5 mb-0 font-weight-bold">234</div>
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
                            <div class="h5 mb-0 font-weight-bold">67</div>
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
                                            <button class="btn btn-outline-primary"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-outline-success"><i class="fas fa-edit"></i></button>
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
                                            <button class="btn btn-outline-primary"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-outline-success"><i class="fas fa-edit"></i></button>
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
                                            <button class="btn btn-outline-primary"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-outline-success"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-outline-info"><i class="fas fa-file-pdf"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Other tabs content will be added next -->
                <div class="tab-pane fade" id="suspects" role="tabpanel">
                    <h5><i class="fas fa-user-times text-danger"></i> Daftar Tersangka</h5>
                    <p>Content untuk tab tersangka akan ditambahkan di sini...</p>
                </div>

                <div class="tab-pane fade" id="reporting" role="tabpanel">
                    <h5><i class="fas fa-file-alt text-info"></i> Daftar Laporan</h5>
                    <p>Content untuk tab laporan akan ditambahkan di sini...</p>
                </div>

                <div class="tab-pane fade" id="evidence" role="tabpanel">
                    <h5><i class="fas fa-boxes text-warning"></i> Daftar Barang Bukti</h5>
                    <p>Content untuk tab barang Bukti akan ditambahkan di sini...</p>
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
