<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ekspor Kasus Narkoba</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.3;
            color: #333;
            margin: 0;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #1e3a8a;
            font-size: 16px;
            margin: 0;
            font-weight: bold;
        }
        
        .header h2 {
            color: #333;
            font-size: 12px;
            margin: 3px 0 0 0;
            font-weight: normal;
        }
        
        .summary {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        
        .summary h3 {
            color: #1e3a8a;
            font-size: 12px;
            margin: 0 0 8px 0;
            font-weight: bold;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary-table td {
            padding: 3px 8px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        
        .summary-table .label {
            background-color: #e9ecef;
            font-weight: bold;
            width: 30%;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        
        .table th,
        .table td {
            padding: 4px 6px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
            font-size: 9px;
        }
        
        .table th {
            background-color: #1e3a8a;
            color: white;
            font-weight: bold;
            font-size: 9px;
        }
        
        .badge {
            padding: 1px 4px;
            border-radius: 0;
            font-size: 8px;
            font-weight: bold;
            color: white;
        }
        
        .badge.bg-primary { background-color: #1e3a8a; }
        .badge.bg-warning { background-color: #f59e0b; }
        .badge.bg-info { background-color: #3b82f6; }
        .badge.bg-success { background-color: #10b981; }
        .badge.bg-secondary { background-color: #6b7280; }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .case-row {
            page-break-inside: avoid;
        }
        
        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BADAN NARKOTIKA NASIONAL</h1>
        <h2>PROVINSI KALIMANTAN BARAT</h2>
        <h2>LAPORAN EKSPOR KASUS NARKOBA</h2>
    </div>

    <div class="summary">
        <h3>RINGKASAN DATA</h3>
        <table class="summary-table">
            <tr>
                <td class="label">Total Kasus</td>
                <td>{{ $cases->count() }}</td>
                <td class="label">Tanggal Ekspor</td>
                <td>{{ now()->format('d F Y, H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Kasus Dilaporkan</td>
                <td>{{ $cases->where('status', 'dilaporkan')->count() }}</td>
                <td class="label">Kasus Investigasi</td>
                <td>{{ $cases->where('status', 'investigasi')->count() }}</td>
            </tr>
            <tr>
                <td class="label">Kasus Pengembangan</td>
                <td>{{ $cases->where('status', 'pengembangan')->count() }}</td>
                <td class="label">Kasus Kasasi</td>
                <td>{{ $cases->where('status', 'kasasi')->count() }}</td>
            </tr>
            <tr>
                <td class="label">Kasus Ditutup</td>
                <td>{{ $cases->where('status', 'ditutup')->count() }}</td>
                <td class="label">Total Tersangka</td>
                <td>{{ $cases->sum(function($case) { return $case->caseSuspects->count(); }) }}</td>
            </tr>
        </table>
    </div>

    @if($cases->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Kasus</th>
                <th>Tanggal Kejadian</th>
                <th>Status</th>
                <th>Unit</th>
                <th>Pelapor</th>
                <th>Penangani</th>
                <th>Lokasi</th>
                <th>Tersangka</th>
                <th>Barang Bukti</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cases as $index => $case)
            <tr class="case-row">
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $case->case_number }}</strong></td>
                <td>{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('d/m/Y') : '-' }}</td>
                <td>
                    <span class="badge bg-primary">{{ ucfirst($case->status) }}</span>
                </td>
                <td>{{ $case->unit ?? '-' }}</td>
                <td>{{ $case->reporter ? $case->reporter->full_name : '-' }}</td>
                <td>{{ $case->handler ? $case->handler->full_name : '-' }}</td>
                <td>{{ $case->caseLocations->count() > 0 ? $case->caseLocations->first()->location->location_name : '-' }}</td>
                <td>{{ $case->caseSuspects->count() }}</td>
                <td>{{ $case->evidence->count() }}</td>
                <td>{{ Str::limit($case->description, 50) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-data">
        <p>Tidak ada data kasus yang ditemukan.</p>
    </div>
    @endif

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Informasi Geografis Narkoba Kalimantan Barat</p>
    </div>
</body>
</html>
