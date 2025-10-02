<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan {{ ucfirst($report->report_type) }} - {{ $report->case->case_number }}</title>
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
        
        .header h3 {
            color: #1e3a8a;
            font-size: 16px;
            margin: 10px 0 0 0;
            font-weight: bold;
        }
        
        .report-info {
            margin-bottom: 25px;
        }
        
        .report-info h4 {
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
        
        .section h4 {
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
        .badge.bg-danger { background-color: #ef4444; }
        .badge.bg-secondary { background-color: #6b7280; }
        
        .report-content {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #1e3a8a;
            margin: 15px 0;
            line-height: 1.6;
        }
        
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
        
        .admin-notes {
            background-color: #fff3cd;
            padding: 15px;
            border-left: 4px solid #ffc107;
            margin: 15px 0;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BADAN NARKOTIKA NASIONAL</h1>
        <h2>PROVINSI KALIMANTAN BARAT</h2>
        <h3>LAPORAN {{ strtoupper($report->report_type) }}</h3>
    </div>

    <div class="report-info">
        <h4>INFORMASI LAPORAN</h4>
        <table class="info-table">
            <tr>
                <td class="label">ID Laporan</td>
                <td class="value"><strong>#{{ $report->report_id }}</strong></td>
            </tr>
            <tr>
                <td class="label">Tipe Laporan</td>
                <td class="value">
                    <span class="badge bg-info">{{ ucfirst($report->report_type) }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td class="value">
                    @php
                        $statusColors = [
                            'pending' => 'bg-warning',
                            'approved' => 'bg-success',
                            'rejected' => 'bg-danger'
                        ];
                        $statusLabels = [
                            'pending' => 'Menunggu',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak'
                        ];
                    @endphp
                    <span class="badge {{ $statusColors[$report->status] ?? 'bg-secondary' }}">
                        {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label">Tanggal Submit</td>
                <td class="value">{{ $report->submitted_at ? \Carbon\Carbon::parse($report->submitted_at)->format('d F Y, H:i') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Pelapor</td>
                <td class="value">
                    @if($report->is_anonymous)
                        Anonim
                    @else
                        {{ $report->reporter->full_name ?? '-' }}
                    @endif
                </td>
            </tr>
            @if($report->approved_by)
            <tr>
                <td class="label">Disetujui Oleh</td>
                <td class="value">{{ $report->approver->full_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Persetujuan</td>
                <td class="value">{{ $report->approved_at ? \Carbon\Carbon::parse($report->approved_at)->format('d F Y, H:i') : '-' }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="section">
        <h4>INFORMASI KASUS</h4>
        <table class="info-table">
            <tr>
                <td class="label">No. Kasus</td>
                <td class="value"><strong>{{ $report->case->case_number }}</strong></td>
            </tr>
            <tr>
                <td class="label">Tanggal Kejadian</td>
                <td class="value">{{ \Carbon\Carbon::parse($report->case->incident_date)->format('d F Y, H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Lokasi Kejadian</td>
                <td class="value">{{ $report->case->district }}, {{ $report->case->regency }}, {{ $report->case->province }}</td>
            </tr>
            <tr>
                <td class="label">Status Kasus</td>
                <td class="value">
                    <span class="badge bg-primary">{{ ucfirst($report->case->status) }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Penangani</td>
                <td class="value">{{ $report->case->handler->full_name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h4>ISI LAPORAN</h4>
        <div class="report-content">
            {!! nl2br(e($report->report_content)) !!}
        </div>
    </div>

    @if($report->admin_notes)
    <div class="section">
        <h4>CATATAN ADMIN</h4>
        <div class="admin-notes">
            {!! nl2br(e($report->admin_notes)) !!}
        </div>
    </div>
    @endif

    @if($report->case->caseSuspects->count() > 0)
    <div class="section">
        <h4>TERSANKA TERKAIT</h4>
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
                @foreach($report->case->caseSuspects as $index => $caseSuspect)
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

    @if($report->case->evidence->count() > 0)
    <div class="section">
        <h4>BARANG BUKTI TERKAIT</h4>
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
                @foreach($report->case->evidence as $index => $evidence)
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

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Informasi Geografis Narkoba Kalimantan Barat</p>
        <p>Laporan {{ ucfirst($report->report_type) }} untuk Kasus {{ $report->case->case_number }}</p>
    </div>
</body>
</html>
