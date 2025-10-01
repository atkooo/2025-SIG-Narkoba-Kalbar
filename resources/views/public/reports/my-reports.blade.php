@extends('layouts.guest')

@section('title', 'Laporan Saya - SIG Narkoba Kalbar')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white py-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="card-title mb-0 d-flex align-items-center">
                                <i class="fas fa-file-alt me-3"></i>
                                Laporan Saya
                            </h3>
                            <p class="mb-0 mt-2 opacity-75">Daftar laporan yang telah Anda kirimkan</p>
                        </div>
                        <a href="{{ route('public.reports.create') }}" class="btn btn-light">
                            <i class="fas fa-plus me-1"></i> Buat Laporan Baru
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-2 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ $stats['total'] }}</h4>
                                    <small>Total Laporan</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ $stats['pending'] }}</h4>
                                    <small>Menunggu Review</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ $stats['need_info'] }}</h4>
                                    <small>Perlu Info</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ $stats['approved'] }}</h4>
                                    <small>Disetujui</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ $stats['rejected'] }}</h4>
                                    <small>Ditolak</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($reports->count() > 0)
                        <!-- Reports Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Laporan</th>
                                        <th>Judul Laporan</th>
                                        <th>Kasus</th>
                                        <th>Tipe Laporan</th>
                                        <th>Status</th>
                                        <th>Tanggal Submit</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reports as $report)
                                        <tr>
                                            <td>
                                                @if($report->report_number)
                                                    <strong>{{ $report->report_number }}</strong>
                                                    <br>
                                                    <small class="text-muted">#{{ $report->report_id }}</small>
                                                @else
                                                    <strong>#{{ $report->report_id }}</strong>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong class="text-primary">{{ $report->title ?? 'Tidak ada judul' }}</strong>
                                                    @if($report->title && strlen($report->title) > 50)
                                                        <br>
                                                        <small class="text-muted">{{ Str::limit($report->title, 50) }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    @if($report->case)
                                                        <strong>{{ $report->case->case_number }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $report->case->district }}, {{ $report->case->regency }}</small>
                                                    @else
                                                        <span class="text-muted">
                                                            <i class="fas fa-link me-1"></i>Belum Dikaitkan
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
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
                                            <td>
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
                                                    @case('need_info')
                                                        <span class="badge bg-info">
                                                            <i class="fas fa-info-circle me-1"></i>Perlu Info Tambahan
                                                        </span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-secondary">
                                                            {{ ucfirst($report->status) }}
                                                        </span>
                                                @endswitch
                                            </td>
                                            <td>
                                                {{ $report->submitted_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td>
                                                <a href="{{ route('public.reports.show', $report->report_id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i> Lihat Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Belum Ada Laporan</h4>
                            <p class="text-muted">Anda belum mengirimkan laporan apapun. Klik tombol di bawah untuk membuat laporan pertama Anda.</p>
                            <a href="{{ route('public.reports.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Buat Laporan Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
