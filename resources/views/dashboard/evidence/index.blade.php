@extends('layouts.app')
@section('title', 'Manajemen Barang Bukti')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-boxes"></i> Barang Bukti
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Manajemen Barang Bukti" 
        icon="fas fa-boxes"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.evidence.create') }}" variant="primary" icon="fas fa-plus">
                Tambah Barang Bukti
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Total Bukti"
                :value="$stats['total'] ?? 0"
                icon="fas fa-boxes"
                icon-color="linear-gradient(135deg, #f59e0b, #d97706)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Aktif"
                :value="$stats['active'] ?? 0"
                icon="fas fa-check-circle"
                icon-color="linear-gradient(135deg, #10b981, #059669)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Diafkir"
                :value="$stats['disposed'] ?? 0"
                icon="fas fa-info-circle"
                icon-color="linear-gradient(135deg, #3b82f6, #2563eb)"
            />
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <x-stats-card 
                title="Dimusnahkan"
                :value="$stats['destroyed'] ?? 0"
                icon="fas fa-trash"
                icon-color="linear-gradient(135deg, #ef4444, #dc2626)"
            />
        </div>
        <div class="col-lg-4 col-md-4 mb-3">
            <x-stats-card 
                title="Total Nilai (gr)"
                :value="number_format($stats['total_value'] ?? 0, 2)"
                icon="fas fa-weight"
                icon-color="linear-gradient(135deg, #1f2937, #111827)"
            />
        </div>
    </div>

    <!-- Filters -->
    <x-filter-form :action="route('dashboard.evidence.index')">
        <x-form-field 
            label="Pencarian" 
            name="search" 
            :value="request('search')" 
            placeholder="Jenis narkoba, lokasi..."
        />
        
        <x-form-field 
            label="Jenis Narkoba" 
            name="drug_type_id" 
            type="select"
            placeholder="Semua Jenis"
            :value="request('drug_type_id')"
            :options="collect($drugTypes)->pluck('drug_name', 'drug_type_id')->toArray()"
        />
        
        <x-form-field 
            label="Status" 
            name="status" 
            type="select"
            placeholder="Semua Status"
            :value="request('status')"
            :options="['active' => 'Aktif', 'disposed' => 'Diafkir', 'destroyed' => 'Dimusnahkan']"
        />
    </x-filter-form>

    <!-- Evidence Table -->
    <div class="dashboard-tabs">
        <div class="card-body">
            <div class="modern-table">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID Bukti</th>
                                <th>No. Kasus</th>
                                <th>Jenis Narkoba</th>
                                <th>Jumlah</th>
                                <th>Deskripsi</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evidence as $item)
                                <tr>
                                    <td><strong>#{{ $item->evidence_id }}</strong></td>
                                    <td>{{ $item->case->case_number ?? '-' }}</td>
                                    <td>{{ $item->drugType->drug_name ?? '-' }}</td>
                                    <td>{{ $item->quantity }} {{ $item->drugType->unit ?? '' }}</td>
                                    <td>{{ Str::limit($item->description, 30) }}</td>
                                    <td>{{ Str::limit($item->storage_location, 20) }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'active' => 'success',
                                                'disposed' => 'info',
                                                'destroyed' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'active' => 'Aktif',
                                                'disposed' => 'Diafkir',
                                                'destroyed' => 'Dimusnahkan'
                                            ];
                                        @endphp
                                        <x-modern-badge variant="{{ $statusColors[$item->status] ?? 'secondary' }}">
                                            {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                        </x-modern-badge>
                                    </td>
                                    <td>
                                        <x-action-group>
                                            <a href="{{ route('dashboard.evidence.show', $item->evidence_id) }}" 
                                               class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.evidence.edit', $item->evidence_id) }}" 
                                               class="btn btn-outline-success btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('dashboard.evidence.label', $item->evidence_id) }}" 
                                               class="btn btn-outline-info btn-sm" title="Cetak Label">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <form method="POST" action="{{ route('dashboard.evidence.destroy', $item->evidence_id) }}" 
                                                  class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang bukti ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </x-action-group>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-box-open"></i>
                                        <h5>Tidak ada barang bukti ditemukan</h5>
                                        <p>Mulai dengan menambahkan barang bukti pertama</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($evidence->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $evidence->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
