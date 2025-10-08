@extends('layouts.app')
@section('title', 'Detail Tersangka')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.suspects.index') }}">
            <i class="fas fa-user-times"></i> Tersangka
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-eye"></i> Detail Tersangka
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Detail Tersangka" 
        icon="fas fa-eye"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" variant="warning" icon="fas fa-edit">
                Edit
            </x-modern-button>
            <button type="button" 
                    class="btn btn-danger" 
                    onclick="confirmDeleteSuspect('{{ $suspect->suspect_id }}', '{{ $suspect->full_name }}')">
                <i class="fas fa-trash me-2"></i>Hapus
            </button>
            <x-modern-button href="{{ route('dashboard.suspects.index') }}" variant="secondary" icon="fas fa-arrow-left">
                Kembali
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Total Kasus"
                    :value="$suspect->caseSuspects->count()"
                    icon="fas fa-gavel"
                    icon-color="linear-gradient(135deg, #8b5cf6, #7c3aed)"
                    change="Kasus yang melibatkan tersangka"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Usia"
                    :value="$suspect->age . ' tahun'"
                    icon="fas fa-birthday-cake"
                    icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
                    change="Usia tersangka"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Jenis Kelamin"
                    :value="$suspect->gender == 'male' ? 'Laki-laki' : 'Perempuan'"
                    :icon="$suspect->gender == 'male' ? 'fas fa-male' : 'fas fa-female'"
                    :icon-color="$suspect->gender == 'male' ? 'linear-gradient(135deg, #3b82f6, #1d4ed8)' : 'linear-gradient(135deg, #ec4899, #be185d)'"
                    change="Gender tersangka"
                    change-type="neutral"
                />
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card">
                <x-stats-card 
                    title="Status"
                    :value="$suspect->caseSuspects->count() > 0 ? 'Aktif' : 'Tidak Aktif'"
                    :icon="$suspect->caseSuspects->count() > 0 ? 'fas fa-check-circle' : 'fas fa-times-circle'"
                    :icon-color="$suspect->caseSuspects->count() > 0 ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #ef4444, #dc2626)'"
                    change="Status aktivitas tersangka"
                    change-type="neutral"
                />
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="row g-4">
        <!-- Informasi Pribadi -->
        <div class="col-xl-6 col-lg-12">
            <div class="card border-0 shadow-sm bg-gradient-light h-100">
                <div class="card-header bg-transparent border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary rounded-circle p-2">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 fw-bold text-dark">Informasi Pribadi</h6>
                            <small class="text-muted">Data identitas tersangka</small>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                                <div class="info-grid">
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-user me-2 text-primary"></i>Nama Lengkap
                                        </div>
                                        <div class="info-value fw-semibold">{{ $suspect->full_name }}</div>
                                    </div>

                                    @if($suspect->alias)
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-user-tag me-2 text-primary"></i>Nama Alias
                                        </div>
                                        <div class="info-value">{{ $suspect->alias }}</div>
                                    </div>
                                    @endif

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-id-card me-2 text-primary"></i>NIK
                                        </div>
                                        <div class="info-value font-monospace">{{ $suspect->nik }}</div>
                                    </div>

                                    @if($suspect->father_name)
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-male me-2 text-primary"></i>Nama Ayah
                                        </div>
                                        <div class="info-value">{{ $suspect->father_name }}</div>
                                    </div>
                                    @endif

                                    @if($suspect->nationality)
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-flag me-2 text-primary"></i>Kewarganegaraan
                                        </div>
                                        <div class="info-value">{{ $suspect->nationality }}</div>
                                    </div>
                                    @endif

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-calendar me-2 text-primary"></i>Tanggal Lahir
                                        </div>
                                        <div class="info-value">{{ $suspect->date_of_birth ? $suspect->date_of_birth->format('d F Y') : '-' }}</div>
                                    </div>

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>Tempat Lahir
                                        </div>
                                        <div class="info-value">{{ $suspect->birth_place }}</div>
                                    </div>

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-birthday-cake me-2 text-primary"></i>Usia
                                        </div>
                                        <div class="info-value">{{ $suspect->age }} tahun</div>
                                    </div>

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-venus-mars me-2 text-primary"></i>Jenis Kelamin
                                        </div>
                                        <div class="info-value">
                                            <span class="badge bg-{{ $suspect->gender == 'male' ? 'primary' : 'danger' }} badge-sm">
                                                {{ $suspect->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                    </div>
                </div>
            </div>

                    <!-- Informasi Kontak & Pekerjaan -->
                    <div class="col-xl-6 col-lg-12">
                        <div class="card border-0 shadow-sm bg-gradient-light h-100">
                            <div class="card-header bg-transparent border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success rounded-circle p-2">
                                            <i class="fas fa-address-card text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 fw-bold text-dark">Informasi Kontak & Pekerjaan</h6>
                                        <small class="text-muted">Data kontak dan pekerjaan tersangka</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <div class="info-grid">
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-map-marker-alt me-2 text-success"></i>Alamat
                                        </div>
                                        <div class="info-value">{{ $suspect->address }}</div>
                                    </div>

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-briefcase me-2 text-success"></i>Pekerjaan
                                        </div>
                                        <div class="info-value fw-semibold">{{ $suspect->occupation }}</div>
                                    </div>

                                    @if($suspect->phone_number)
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-phone me-2 text-success"></i>Nomor Telepon
                                        </div>
                                        <div class="info-value">
                                            <a href="tel:{{ $suspect->phone_number }}" class="text-decoration-none text-primary">
                                                <i class="fas fa-phone me-1"></i>{{ $suspect->phone_number }}
                                            </a>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-calendar-plus me-2 text-success"></i>Tanggal Dibuat
                                        </div>
                                        <div class="info-value">{{ $suspect->created_at->format('d F Y H:i') }}</div>
                                    </div>

                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-calendar-check me-2 text-success"></i>Terakhir Diupdate
                                        </div>
                                        <div class="info-value">{{ $suspect->updated_at->format('d F Y H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>

                <!-- Informasi Kasus -->
                @if($suspect->caseSuspects->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm bg-gradient-light">
                            <div class="card-header bg-transparent border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-warning rounded-circle p-2">
                                            <i class="fas fa-gavel text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 fw-bold text-dark">Kasus Terkait</h6>
                                        <small class="text-muted">Daftar kasus yang melibatkan tersangka ini</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th><i class="fas fa-hashtag me-2"></i>No. Kasus</th>
                                                <th><i class="fas fa-file-alt me-2"></i>Judul Kasus</th>
                                                <th><i class="fas fa-user-tag me-2"></i>Peran</th>
                                                <th><i class="fas fa-info-circle me-2"></i>Status Kasus</th>
                                                <th><i class="fas fa-calendar me-2"></i>Tanggal Dibuat</th>
                                                <th><i class="fas fa-cog me-2"></i>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($suspect->caseSuspects as $caseSuspect)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary badge-sm">{{ $caseSuspect->case->case_number }}</span>
                                                </td>
                                                <td class="fw-semibold">{{ $caseSuspect->case->title }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $caseSuspect->role_in_case == 'pelaku' ? 'danger' : ($caseSuspect->role_in_case == 'terlapor' ? 'warning' : 'info') }} badge-sm">
                                                        {{ ucfirst($caseSuspect->role_in_case) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $caseSuspect->case->status == 'selesai' ? 'success' : ($caseSuspect->case->status == 'investigasi' ? 'warning' : 'secondary') }} badge-sm">
                                                        {{ ucfirst($caseSuspect->case->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $caseSuspect->case->created_at->format('d F Y') }}</td>
                                                <td>
                                                    <a href="{{ route('dashboard.cases.show', $caseSuspect->case->case_id) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i>Detail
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
                @else
                <!-- Empty State for Cases -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm bg-gradient-light">
                            <div class="card-body text-center py-5">
                                <div class="empty-state-icon mb-3">
                                    <i class="fas fa-gavel text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                                </div>
                                <h5 class="text-muted mb-2">Tidak Ada Kasus</h5>
                                <p class="text-muted mb-4">Tersangka ini belum terlibat dalam kasus apapun</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
    </div>
@endsection

@push('styles')
<style>
    .bg-gradient-light {
        background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
    }
    
    .info-grid {
        display: grid;
        gap: 1rem;
    }
    
    .info-item {
        padding: 0.75rem;
        background: rgba(0,0,0,0.02);
        border-radius: 0.5rem;
        border-left: 3px solid #0d6efd;
        transition: all 0.3s ease;
    }
    
    .info-item:hover {
        background: rgba(0,0,0,0.05);
        transform: translateX(2px);
    }
    
    .info-label {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        font-size: 1rem;
        color: #212529;
    }
    
    .badge-sm {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,0.05);
    }
    
    .empty-state-icon {
        opacity: 0.3;
    }
</style>
@endpush

@push('scripts')
<script>
function confirmDeleteSuspect(suspectId, suspectName) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus tersangka "${suspectName}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading alert
            Swal.fire({
                title: 'Menghapus Tersangka...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("dashboard.suspects.destroy", ":id") }}'.replace(':id', suspectId);
            
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = '{{ csrf_token() }}';
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            form.appendChild(tokenInput);
            form.appendChild(methodInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
