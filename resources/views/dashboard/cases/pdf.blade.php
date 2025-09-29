<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kasus - {{ $case->case_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #1e3a8a;
            font-size: 18px;
            margin: 0;
            font-weight: bold;
        }
        
        .header h2 {
            color: #333;
            font-size: 14px;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        
        .case-info {
            margin-bottom: 25px;
        }
        
        .case-info h3 {
            color: #1e3a8a;
            font-size: 14px;
            margin: 0 0 10px 0;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .info-table td {
            padding: 5px 10px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        
        .info-table .label {
            background-color: #f8f9fa;
            font-weight: bold;
            width: 30%;
        }
        
        .info-table .value {
            width: 70%;
        }
        
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .section h3 {
            color: #1e3a8a;
            font-size: 14px;
            margin: 0 0 10px 0;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .table th,
        .table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }
        
        .table th {
            background-color: #1e3a8a;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        
        .table td {
            font-size: 11px;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 0;
            font-size: 10px;
            font-weight: bold;
            color: white;
        }
        
        .badge.bg-primary { background-color: #1e3a8a; }
        .badge.bg-warning { background-color: #f59e0b; }
        .badge.bg-info { background-color: #3b82f6; }
        .badge.bg-success { background-color: #10b981; }
        .badge.bg-secondary { background-color: #6b7280; }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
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
        <h2>LAPORAN KASUS NARKOBA</h2>
    </div>

    <div class="case-info">
        <h3>INFORMASI KASUS</h3>
        <table class="info-table">
            <tr>
                <td class="label">Nomor Kasus</td>
                <td class="value"><strong>{{ $case->case_number }}</strong></td>
            </tr>
            <tr>
                <td class="label">Tanggal Kejadian</td>
                <td class="value">{{ \Carbon\Carbon::parse($case->incident_date)->format('d F Y, H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Lokasi Kejadian</td>
                <td class="value">{{ $case->district }}, {{ $case->regency }}, {{ $case->province }}</td>
            </tr>
            <tr>
                <td class="label">Status Kasus</td>
                <td class="value">
                    <span class="badge bg-primary">{{ ucfirst($case->status) }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Pelapor</td>
                <td class="value">{{ $case->reporter->full_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Penangani</td>
                <td class="value">{{ $case->handler->full_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Deskripsi</td>
                <td class="value">{{ $case->description }}</td>
            </tr>
        </table>
    </div>

    @if($case->caseSuspects->count() > 0)
    <div class="section">
        <h3>TERSANKA</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>NIK</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Pekerjaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($case->caseSuspects as $index => $caseSuspect)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $caseSuspect->suspect->full_name }}</td>
                    <td>{{ $caseSuspect->suspect->nik }}</td>
                    <td>{{ $caseSuspect->suspect->age }} tahun</td>
                    <td>{{ ucfirst($caseSuspect->suspect->gender) }}</td>
                    <td>{{ $caseSuspect->suspect->occupation }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($case->evidence->count() > 0)
    <div class="section">
        <h3>BARANG BUKTI</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Narkoba</th>
                    <th>Jumlah</th>
                    <th>Lokasi Penyimpanan</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($case->evidence as $index => $evidence)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $evidence->drugType->drug_name ?? '-' }}</td>
                    <td>{{ $evidence->quantity }} {{ $evidence->drugType->unit ?? 'gr' }}</td>
                    <td>{{ $evidence->storage_location }}</td>
                    <td>{{ $evidence->notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($case->caseLocations->count() > 0)
    <div class="section">
        <h3>LOKASI TERKAIT</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Tipe</th>
                    <th>Alamat</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($case->caseLocations as $index => $caseLocation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $caseLocation->location->location_name }}</td>
                    <td>{{ ucfirst($caseLocation->location_role) }}</td>
                    <td>{{ $caseLocation->location->address }}</td>
                    <td>{{ $caseLocation->description ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($case->statusLogs->count() > 0)
    <div class="section">
        <h3>RIWAYAT STATUS</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Status Lama</th>
                    <th>Status Baru</th>
                    <th>Diubah Oleh</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($case->statusLogs as $index => $log)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->changed_at)->format('d M Y, H:i') }}</td>
                    <td>{{ $log->old_status ? ucfirst($log->old_status) : '-' }}</td>
                    <td>{{ ucfirst($log->new_status) }}</td>
                    <td>{{ $log->changedBy->full_name ?? '-' }}</td>
                    <td>{{ $log->reason_for_change }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Informasi Geografis Narkoba Kalimantan Barat</p>
    </div>
</body>
</html>

