@extends('layouts.app')
@section('title', 'Detail Barang Bukti')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.evidence.index') }}">
            <i class="fas fa-boxes"></i> Barang Bukti
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-eye"></i> Detail Barang Bukti #{{ $evidence->evidence_id }}
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Detail Barang Bukti" 
        icon="fas fa-boxes"
        subtitle="ID Bukti: #{{ $evidence->evidence_id }}"
    >
        <x-slot name="actions">
            <x-action-group>
                <a href="{{ route('dashboard.evidence.edit', $evidence->evidence_id) }}" 
                   class="btn btn-outline-primary" title="Edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('dashboard.evidence.label', $evidence->evidence_id) }}" 
                   class="btn btn-outline-info" title="Cetak Label">
                    <i class="fas fa-print"></i> Cetak Label
                </a>
                <a href="{{ route('dashboard.evidence.history', $evidence->evidence_id) }}" 
                   class="btn btn-outline-warning" title="Lihat History">
                    <i class="fas fa-history"></i> History
                </a>
                <a href="{{ route('dashboard.evidence.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </x-action-group>
        </x-slot>
    </x-page-header>

    <div class="row">
        <!-- Main Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Informasi Barang Bukti
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-hashtag"></i> ID Bukti
                                </label>
                                <p class="form-control-plaintext">#{{ $evidence->evidence_id }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-clipboard-list"></i> Nomor Kasus
                                </label>
                                <p class="form-control-plaintext">
                                    <a href="{{ route('dashboard.cases.show', $evidence->case->case_id) }}" 
                                       class="text-decoration-none">
                                        {{ $evidence->case->case_number ?? '-' }}
                                    </a>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-pills"></i> Jenis Narkoba
                                </label>
                                <p class="form-control-plaintext">
                                    {{ $evidence->drugType->drug_name ?? '-' }}
                                    @if($evidence->drugType)
                                        <small class="text-muted">({{ ucfirst($evidence->drugType->category) }})</small>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-balance-scale"></i> Jumlah
                                </label>
                                <p class="form-control-plaintext">
                                    {{ number_format($evidence->quantity, 2) }} 
                                    {{ $evidence->drugType->unit ?? 'gram' }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-calendar"></i> Tanggal Ditemukan
                                </label>
                                <p class="form-control-plaintext">
                                    {{ $evidence->collected_at ? $evidence->collected_at->format('d F Y, H:i') : '-' }}
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-user"></i> Ditemukan Oleh
                                </label>
                                <p class="form-control-plaintext">
                                    {{ $evidence->collectedBy->name ?? '-' }}
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-map-marker-alt"></i> Lokasi Penyimpanan
                                </label>
                                <p class="form-control-plaintext">
                                    {{ $evidence->storage_location ?? '-' }}
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-flag"></i> Status
                                </label>
                                <p class="form-control-plaintext">
                                    @php
                                        $statusColors = [
                                            'tersimpan' => 'success',
                                            'diproses' => 'info',
                                            'dihancurkan' => 'danger'
                                        ];
                                        $statusLabels = [
                                            'tersimpan' => 'Tersimpan',
                                            'diproses' => 'Diproses',
                                            'dihancurkan' => 'Dihancurkan'
                                        ];
                                    @endphp
                                    <x-modern-badge variant="{{ $statusColors[$evidence->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$evidence->status] ?? ucfirst($evidence->status) }}
                                    </x-modern-badge>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-file-alt"></i> Deskripsi
                                </label>
                                <div class="form-control-plaintext bg-light p-3 rounded">
                                    {{ $evidence->description ?? '-' }}
                                </div>
                            </div>
                            
                            @if($evidence->notes)
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-sticky-note"></i> Catatan Tambahan
                                </label>
                                <div class="form-control-plaintext bg-light p-3 rounded">
                                    {{ $evidence->notes }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Photos and Actions -->
        <div class="col-lg-4">
            <!-- Photos Section -->
            @if($evidence->photos && count(json_decode($evidence->photos, true)) > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-camera"></i> Foto Barang Bukti
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach(json_decode($evidence->photos, true) as $photo)
                        <div class="col-6 mb-3">
                            <div class="position-relative">
                                <img src="{{ Storage::url($photo) }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="width: 100%; height: 120px; object-fit: cover;"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#photoModal{{ $loop->index }}"
                                     style="cursor: pointer;">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <button class="btn btn-sm btn-light rounded-circle" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#photoModal{{ $loop->index }}">
                                        <i class="fas fa-expand"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Photo Modal -->
                        <div class="modal fade" id="photoModal{{ $loop->index }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Foto Barang Bukti</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ Storage::url($photo) }}" 
                                             class="img-fluid rounded">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Case Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list"></i> Informasi Kasus
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-info">
                            <i class="fas fa-hashtag"></i> Nomor Kasus
                        </label>
                        <p class="form-control-plaintext">
                            <a href="{{ route('dashboard.cases.show', $evidence->case->case_id) }}" 
                               class="text-decoration-none">
                                {{ $evidence->case->case_number ?? '-' }}
                            </a>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-info">
                            <i class="fas fa-map-marker-alt"></i> Lokasi Kejadian
                        </label>
                        <p class="form-control-plaintext">
                            {{ $evidence->case->district ?? '-' }}
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-info">
                            <i class="fas fa-calendar"></i> Tanggal Kasus
                        </label>
                        <p class="form-control-plaintext">
                            {{ $evidence->case->incident_date ? $evidence->case->incident_date->format('d F Y') : '-' }}
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-info">
                            <i class="fas fa-user"></i> Penangan
                        </label>
                        <p class="form-control-plaintext">
                            {{ $evidence->case->handler->name ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt"></i> Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('dashboard.evidence.edit', $evidence->evidence_id) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit Barang Bukti
                        </a>
                        <a href="{{ route('dashboard.evidence.label', $evidence->evidence_id) }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-print"></i> Cetak Label
                        </a>
                        <a href="{{ route('dashboard.evidence.history', $evidence->evidence_id) }}" 
                           class="btn btn-outline-warning">
                            <i class="fas fa-history"></i> History
                        </a>
                        <a href="{{ route('dashboard.cases.show', $evidence->case->case_id) }}" 
                           class="btn btn-outline-success">
                            <i class="fas fa-clipboard-list"></i> Lihat Kasus
                        </a>
                        <form method="POST" action="{{ route('dashboard.evidence.destroy', $evidence->evidence_id) }}" 
                              class="d-inline delete-evidence-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash"></i> Hapus Barang Bukti
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .form-control-plaintext {
        padding: 0.375rem 0;
        margin-bottom: 0;
        line-height: 1.5;
        color: #212529;
        background-color: transparent;
        border: solid transparent;
        border-width: 1px 0;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
</style>
@endpush

@push('scripts')
<script>
// Handle delete evidence confirmation
document.addEventListener('DOMContentLoaded', function() {
    const deleteForm = document.querySelector('.delete-evidence-form');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            showConfirm('Konfirmasi Hapus', 'Yakin ingin menghapus barang bukti ini?', 'Ya, Hapus', 'Batal').then((result) => {
                if (result.isConfirmed) {
                    showLoading('Menghapus Barang Bukti...', 'Mohon tunggu sebentar');
                    this.submit();
                }
            });
        });
    }
});
</script>
@endpush
