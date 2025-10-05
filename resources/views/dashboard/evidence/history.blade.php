@extends('layouts.app')
@section('title', 'History Barang Bukti')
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
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.evidence.show', $evidence->evidence_id) }}">
            <i class="fas fa-eye"></i> Detail Barang Bukti
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-history"></i> History
    </li>
@endsection
@section('content')
    <x-page-header 
        title="History Barang Bukti" 
        icon="fas fa-history"
        subtitle="ID Bukti: #{{ $evidence->evidence_id }}"
    >
        <x-slot name="actions">
            <a href="{{ route('dashboard.evidence.show', $evidence->evidence_id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Detail
            </a>
        </x-slot>
    </x-page-header>

    <div class="row">
        <!-- Evidence Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Informasi Barang Bukti
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">ID Bukti</label>
                        <p class="form-control-plaintext">#{{ $evidence->evidence_id }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Nomor Kasus</label>
                        <p class="form-control-plaintext">
                            <a href="{{ route('dashboard.cases.show', $evidence->case->case_id) }}" 
                               class="text-decoration-none">
                                {{ $evidence->case->case_number ?? '-' }}
                            </a>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Jenis Narkoba</label>
                        <p class="form-control-plaintext">{{ $evidence->drugType->drug_name ?? '-' }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Jumlah</label>
                        <p class="form-control-plaintext">
                            {{ number_format($evidence->quantity, 2) }} {{ $evidence->drugType->unit ?? 'gram' }}
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Status Saat Ini</label>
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
        </div>
        
        <!-- History Timeline -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> Timeline Perubahan
                    </h5>
                </div>
                <div class="card-body">
                    @if($histories->count() > 0)
                        <div class="timeline">
                            @foreach($histories as $history)
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    @switch($history->action)
                                        @case('created')
                                            <i class="fas fa-plus-circle text-success"></i>
                                            @break
                                        @case('updated')
                                            <i class="fas fa-edit text-primary"></i>
                                            @break
                                        @case('deleted')
                                            <i class="fas fa-trash text-danger"></i>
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
                                        <h6 class="mb-1">
                                            @switch($history->action)
                                                @case('created')
                                                    Barang Bukti Dibuat
                                                    @break
                                                @case('updated')
                                                    Data Diperbarui
                                                    @break
                                                @case('deleted')
                                                    Barang Bukti Dihapus
                                                    @break
                                                @case('status_changed')
                                                    Status Diubah
                                                    @break
                                                @default
                                                    {{ ucfirst($history->action) }}
                                            @endswitch
                                        </h6>
                                        <small class="text-muted">
                                            {{ $history->created_at->format('d F Y, H:i') }} 
                                            @if($history->user)
                                                oleh {{ $history->user->name }}
                                            @endif
                                        </small>
                                    </div>
                                    
                                    @if($history->description)
                                        <p class="timeline-description mb-2">{{ $history->description }}</p>
                                    @endif
                                    
                                    @if($history->field_name && $history->old_value !== $history->new_value)
                                        <div class="timeline-changes">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small class="text-muted">Dari:</small>
                                                    <div class="change-old">{{ $history->old_value ?? '-' }}</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">Ke:</small>
                                                    <div class="change-new">{{ $history->new_value ?? '-' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($history->metadata)
                                        <div class="timeline-metadata mt-2">
                                            <small class="text-muted">
                                                @foreach($history->metadata as $key => $value)
                                                    <span class="badge bg-light text-dark me-1">
                                                        {{ $key }}: {{ $value }}
                                                    </span>
                                                @endforeach
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                            <h5 class="text-muted mt-3">Belum ada history</h5>
                            <p class="text-muted">History perubahan akan muncul di sini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -22px;
        top: 5px;
        width: 30px;
        height: 30px;
        background: white;
        border: 3px solid #667eea;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #667eea;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .timeline-header h6 {
        color: #333;
        font-weight: 600;
    }
    
    .timeline-description {
        color: #666;
        font-size: 0.9rem;
    }
    
    .timeline-changes {
        background: white;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e3e6f0;
    }
    
    .change-old {
        background: #f8d7da;
        color: #721c24;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.85rem;
        word-break: break-all;
    }
    
    .change-new {
        background: #d4edda;
        color: #155724;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.85rem;
        word-break: break-all;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
</style>
@endpush
