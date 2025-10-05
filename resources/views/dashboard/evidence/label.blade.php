@extends('layouts.app')
@section('title', 'Cetak Label Barang Bukti')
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
        <i class="fas fa-print"></i> Cetak Label
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-print text-primary"></i> Cetak Label Barang Bukti #{{ $evidence->evidence_id }}</h1>
        <div>
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="fas fa-print"></i> Cetak Label
            </button>
            <a href="{{ route('dashboard.evidence.show', $evidence->evidence_id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Print Preview -->
    <div class="card" id="print-area">
        <div class="card-body">
            <!-- Header -->
            <div class="text-center mb-4">
                <h2 class="mb-1">BADAN NARKOTIKA NASIONAL</h2>
                <h3 class="mb-1">PROVINSI KALIMANTAN BARAT</h3>
                <h4 class="mb-3">LABEL BARANG BUKTI</h4>
                <hr class="border-primary">
            </div>

            <!-- Evidence Information -->
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td class="fw-bold" style="width: 40%;">ID Bukti:</td>
                            <td><strong>#{{ $evidence->evidence_id }}</strong></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Nomor Kasus:</td>
                            <td>{{ $evidence->case->case_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jenis Narkoba:</td>
                            <td>{{ $evidence->drugType->drug_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jumlah:</td>
                            <td>{{ number_format($evidence->quantity, 2) }} {{ $evidence->drugType->unit ?? 'gram' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td class="fw-bold" style="width: 40%;">Tanggal Ditemukan:</td>
                            <td>{{ $evidence->collected_at ? $evidence->collected_at->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Ditemukan Oleh:</td>
                            <td>{{ $evidence->collectedBy->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Lokasi Penyimpanan:</td>
                            <td>{{ $evidence->storage_location ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status:</td>
                            <td>
                                @php
                                    $statusLabels = [
                                        'tersimpan' => 'Tersimpan',
                                        'diproses' => 'Diproses',
                                        'dihancurkan' => 'Dihancurkan'
                                    ];
                                @endphp
                                {{ $statusLabels[$evidence->status] ?? ucfirst($evidence->status) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h5 class="fw-bold">Deskripsi Barang Bukti:</h5>
                <div class="border p-3 rounded">
                    {{ $evidence->description ?? '-' }}
                </div>
            </div>

            <!-- Notes -->
            @if($evidence->notes)
            <div class="mb-4">
                <h5 class="fw-bold">Catatan:</h5>
                <div class="border p-3 rounded">
                    {{ $evidence->notes }}
                </div>
            </div>
            @endif

            <!-- Photos Section -->
            @if($evidence->photos && count(json_decode($evidence->photos, true)) > 0)
            <div class="mb-4">
                <h5 class="fw-bold">Foto Barang Bukti:</h5>
                <div class="row">
                    @foreach(json_decode($evidence->photos, true) as $photo)
                    <div class="col-md-3 mb-3">
                        <img src="{{ Storage::url($photo) }}" 
                             class="img-fluid border rounded" 
                             style="max-height: 200px; object-fit: cover;">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Footer -->
            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="text-center">
                        <p class="mb-5">Yang Menyerahkan</p>
                        <div class="border-top pt-2">
                            <p class="mb-0">{{ $evidence->collectedBy->name ?? '-' }}</p>
                            <small class="text-muted">{{ $evidence->collectedBy->position ?? 'Petugas' }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-center">
                        <p class="mb-5">Yang Menerima</p>
                        <div class="border-top pt-2">
                            <p class="mb-0">_________________________</p>
                            <small class="text-muted">Petugas Gudang</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Date -->
            <div class="text-end mt-4">
                <small class="text-muted">
                    Dicetak pada: {{ now()->format('d F Y, H:i') }}
                </small>
            </div>
        </div>
    </div>

    <!-- QR Code Section -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-qrcode"></i> QR Code Barang Bukti</h5>
        </div>
        <div class="card-body text-center">
            <div id="qrcode" class="mb-3"></div>
            <p class="text-muted">Scan QR Code untuk melihat detail barang bukti</p>
            <button onclick="downloadQRCode()" class="btn btn-outline-primary">
                <i class="fas fa-download"></i> Download QR Code
            </button>
        </div>
    </div>
@endsection

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .btn, .breadcrumb, .card-header:not(.text-center) {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .card-body {
            padding: 0 !important;
        }
    }
    
    .table-borderless td {
        border: none !important;
        padding: 0.25rem 0;
    }
    
    .border-primary {
        border-color: #0d6efd !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
// Generate QR Code
document.addEventListener('DOMContentLoaded', function() {
    const qrData = {
        id: {{ $evidence->evidence_id }},
        case_number: '{{ $evidence->case->case_number ?? '' }}',
        drug_type: '{{ $evidence->drugType->drug_name ?? '' }}',
        quantity: {{ $evidence->quantity }},
        status: '{{ $evidence->status }}',
        url: '{{ route('dashboard.evidence.show', $evidence->evidence_id) }}'
    };
    
    QRCode.toCanvas(document.getElementById('qrcode'), JSON.stringify(qrData), {
        width: 200,
        height: 200,
        color: {
            dark: '#000000',
            light: '#FFFFFF'
        }
    }, function (error) {
        if (error) console.error(error);
    });
});

// Download QR Code
function downloadQRCode() {
    const canvas = document.querySelector('#qrcode canvas');
    if (canvas) {
        const link = document.createElement('a');
        link.download = 'qr-code-evidence-{{ $evidence->evidence_id }}.png';
        link.href = canvas.toDataURL();
        link.click();
    }
}

// Print function
function printLabel() {
    window.print();
}
</script>
@endpush
