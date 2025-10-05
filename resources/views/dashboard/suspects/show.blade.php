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
    <x-page-layout 
        title="Detail Tersangka" 
        icon="fas fa-eye"
        :breadcrumb="$breadcrumb ?? null"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" variant="warning" icon="fas fa-edit">
                Edit
            </x-modern-button>
            <x-modern-button href="{{ route('dashboard.suspects.index') }}" variant="secondary" icon="fas fa-arrow-left">
                Kembali
            </x-modern-button>
        </x-slot>

        <div class="row">
            <!-- Informasi Pribadi -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>
                            Informasi Pribadi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Nama Lengkap:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->full_name }}
                            </div>
                        </div>
                        <hr>

                        @if($suspect->alias)
                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Nama Alias:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->alias }}
                            </div>
                        </div>
                        <hr>
                        @endif

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>NIK:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->nik }}
                            </div>
                        </div>
                        <hr>

                        @if($suspect->father_name)
                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Nama Ayah:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->father_name }}
                            </div>
                        </div>
                        <hr>
                        @endif

                        @if($suspect->nationality)
                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Kewarganegaraan:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->nationality }}
                            </div>
                        </div>
                        <hr>
                        @endif

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Tanggal Lahir:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->date_of_birth ? $suspect->date_of_birth->format('d F Y') : '-' }}
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Tempat Lahir:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->birth_place }}
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Usia:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->age }} tahun
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Jenis Kelamin:</strong>
                            </div>
                            <div class="col-sm-8">
                                <span class="badge bg-{{ $suspect->gender == 'laki-laki' ? 'primary' : 'pink' }}">
                                    {{ ucfirst($suspect->gender) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Kontak & Pekerjaan -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-address-card me-2"></i>
                            Informasi Kontak & Pekerjaan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Alamat:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->address }}
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Pekerjaan:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->occupation }}
                            </div>
                        </div>
                        <hr>

                        @if($suspect->phone_number)
                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Nomor Telepon:</strong>
                            </div>
                            <div class="col-sm-8">
                                <a href="tel:{{ $suspect->phone_number }}" class="text-decoration-none">
                                    <i class="fas fa-phone me-1"></i>{{ $suspect->phone_number }}
                                </a>
                            </div>
                        </div>
                        <hr>
                        @endif

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Tanggal Dibuat:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->created_at->format('d F Y H:i') }}
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Terakhir Diupdate:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $suspect->updated_at->format('d F Y H:i') }}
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
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-gavel me-2"></i>
                            Kasus Terkait
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No. Kasus</th>
                                        <th>Judul Kasus</th>
                                        <th>Peran</th>
                                        <th>Status Kasus</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($suspect->caseSuspects as $caseSuspect)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">{{ $caseSuspect->case->case_number }}</span>
                                        </td>
                                        <td>{{ $caseSuspect->case->title }}</td>
                                        <td>
                                            <span class="badge bg-{{ $caseSuspect->role_in_case == 'pelaku' ? 'danger' : ($caseSuspect->role_in_case == 'terlapor' ? 'warning' : 'info') }}">
                                                {{ ucfirst($caseSuspect->role_in_case) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $caseSuspect->case->status == 'selesai' ? 'success' : ($caseSuspect->case->status == 'investigasi' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($caseSuspect->case->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $caseSuspect->case->created_at->format('d F Y') }}</td>
                                        <td>
                                            <a href="{{ route('dashboard.cases.show', $caseSuspect->case->case_id) }}" 
                                               class="btn btn-sm btn-outline-primary">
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

        <!-- Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Aksi</h6>
                                <small class="text-muted">Kelola data tersangka</small>
                            </div>
                            <div class="btn-group" role="group">
                                <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" 
                                   class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit
                                </a>
                                <button type="button" 
                                        class="btn btn-danger" 
                                        onclick="confirmDelete('{{ $suspect->suspect_id }}', '{{ $suspect->full_name }}')">
                                    <i class="fas fa-trash me-2"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-page-layout>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus tersangka <strong id="suspectName"></strong>?</p>
                    <p class="text-danger small">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function confirmDelete(suspectId, suspectName) {
    document.getElementById('suspectName').textContent = suspectName;
    document.getElementById('deleteForm').action = '{{ route("dashboard.suspects.destroy", ":id") }}'.replace(':id', suspectId);
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
@endpush
