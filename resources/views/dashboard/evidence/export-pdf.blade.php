<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Bukti - {{ now()->format('d F Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 12px;
            color: #888;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10px;
        }
        .status-tersimpan {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
        }
        .status-diproses {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
        }
        .status-dihancurkan {
            background-color: #f8d7da;
            color: #721c24;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .summary-label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BADAN NARKOTIKA NASIONAL</h1>
        <h2>PROVINSI KALIMANTAN BARAT</h2>
        <h3>LAPORAN BARANG BUKTI</h3>
        <p>Tanggal Cetak: {{ now()->format('d F Y, H:i') }}</p>
    </div>

    <div class="summary">
        <h4>Ringkasan Data</h4>
        <div class="summary-row">
            <span class="summary-label">Total Barang Bukti:</span>
            <span>{{ $evidence->count() }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Tersimpan:</span>
            <span>{{ $evidence->where('status', 'tersimpan')->count() }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Diproses:</span>
            <span>{{ $evidence->where('status', 'diproses')->count() }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Dihancurkan:</span>
            <span>{{ $evidence->where('status', 'dihancurkan')->count() }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Nilai (gram):</span>
            <span>{{ number_format($evidence->sum('quantity'), 2) }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 8%;">ID Bukti</th>
                <th style="width: 12%;">No. Kasus</th>
                <th style="width: 15%;">Jenis Narkoba</th>
                <th style="width: 8%;">Jumlah</th>
                <th style="width: 20%;">Deskripsi</th>
                <th style="width: 15%;">Lokasi Penyimpanan</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 9%;">Tanggal Ditemukan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($evidence as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>#{{ $item->evidence_id }}</strong></td>
                <td>{{ $item->case->case_number ?? '-' }}</td>
                <td>{{ $item->drugType->drug_name ?? '-' }}</td>
                <td>{{ number_format($item->quantity, 2) }} {{ $item->drugType->unit ?? 'gr' }}</td>
                <td>{{ Str::limit($item->description, 50) }}</td>
                <td>{{ $item->storage_location ?? '-' }}</td>
                <td>
                    @php
                        $statusClass = 'status-' . $item->status;
                        $statusLabels = [
                            'tersimpan' => 'Tersimpan',
                            'diproses' => 'Diproses',
                            'dihancurkan' => 'Dihancurkan'
                        ];
                    @endphp
                    <span class="{{ $statusClass }}">
                        {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                    </span>
                </td>
                <td>{{ $item->collected_at ? $item->collected_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 20px;">
                    Tidak ada data barang bukti
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem BNN Kalbar</p>
        <p>Untuk informasi lebih lanjut, hubungi administrator sistem</p>
    </div>
</body>
</html>
