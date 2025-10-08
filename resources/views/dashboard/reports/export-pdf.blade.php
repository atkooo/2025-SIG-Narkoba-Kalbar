<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports Export</title>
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
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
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
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-needs_info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Narkoba Kalbar</h1>
        <p>Export Data Laporan - {{ now()->format('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Laporan</th>
                <th>Pelapor</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tanggal Laporan</th>
                <th>Tanggal Disetujui</th>
                <th>Kasus Terkait</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $index => $report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->reporter ? $report->reporter->name : 'N/A' }}</td>
                    <td>{{ $report->location ? $report->location->name : 'N/A' }}</td>
                    <td>
                        <span class="status status-{{ $report->status }}">
                            @switch($report->status)
                                @case('pending')
                                    Menunggu
                                    @break
                                @case('approved')
                                    Disetujui
                                    @break
                                @case('rejected')
                                    Ditolak
                                    @break
                                @case('needs_info')
                                    Perlu Info
                                    @break
                                @default
                                    {{ ucfirst($report->status) }}
                            @endswitch
                        </span>
                    </td>
                    <td>{{ $report->created_at ? $report->created_at->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $report->approved_at ? $report->approved_at->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $report->case ? 'Kasus #' . $report->case->case_number : 'Belum Terkait' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px;">
                        Tidak ada data laporan yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d F Y H:i') }}</p>
        <p>Sistem Informasi Geografis Narkoba Kalbar</p>
    </div>
</body>
</html>
