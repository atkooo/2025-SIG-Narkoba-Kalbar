<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan - {{ $month }}</title>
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
        
        .period-info {
            margin-bottom: 25px;
        }
        
        .period-info h4 {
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
        }
        
        .stat-card h5 {
            color: #1e3a8a;
            font-size: 16px;
            margin: 0 0 5px 0;
            font-weight: bold;
        }
        
        .stat-card .number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-card .label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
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
        
        .summary {
            background-color: #e3f2fd;
            padding: 15px;
            border-left: 4px solid #1e3a8a;
            margin: 15px 0;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BADAN NARKOTIKA NASIONAL</h1>
        <h2>PROVINSI KALIMANTAN BARAT</h2>
        <h3>LAPORAN BULANAN</h3>
    </div>

    <div class="period-info">
        <h4>INFORMASI PERIODE</h4>
        <table class="info-table">
            <tr>
                <td class="label">Periode</td>
                <td class="value"><strong>{{ $month }}</strong></td>
            </tr>
            <tr>
                <td class="label">Tanggal Range</td>
                <td class="value">{{ $dateRange }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Laporan</td>
                <td class="value">{{ now()->format('d F Y, H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h4>RINGKASAN STATISTIK</h4>
        <div class="stats-grid">
            <div class="stat-card">
                <h5>Total Kasus</h5>
                <div class="number">{{ $stats['total_cases'] }}</div>
                <div class="label">Kasus Baru</div>
            </div>
            <div class="stat-card">
                <h5>Kasus Ditutup</h5>
                <div class="number">{{ $stats['closed_cases'] }}</div>
                <div class="label">Kasus Selesai</div>
            </div>
            <div class="stat-card">
                <h5>Total Barang Bukti</h5>
                <div class="number">{{ $stats['total_evidence'] }}</div>
                <div class="label">Item Bukti</div>
            </div>
            <div class="stat-card">
                <h5>Total Tersangka</h5>
                <div class="number">{{ $stats['total_suspects'] }}</div>
                <div class="label">Orang</div>
            </div>
        </div>
    </div>

    <div class="section">
        <h4>ANALISIS PERFORMA</h4>
        <div class="summary">
            <p><strong>Ringkasan Bulan {{ $month }}:</strong></p>
            <ul>
                <li>Total <strong>{{ $stats['total_cases'] }}</strong> kasus baru dilaporkan selama periode ini</li>
                <li>Sebanyak <strong>{{ $stats['closed_cases'] }}</strong> kasus berhasil ditutup</li>
                <li>Ditemukan <strong>{{ $stats['total_evidence'] }}</strong> barang bukti terkait kasus narkoba</li>
                <li>Total <strong>{{ $stats['total_suspects'] }}</strong> tersangka terlibat dalam berbagai kasus</li>
            </ul>
            
            @if($stats['total_cases'] > 0)
                @php
                    $completionRate = round(($stats['closed_cases'] / $stats['total_cases']) * 100, 1);
                @endphp
                <p><strong>Tingkat Penyelesaian:</strong> {{ $completionRate }}% dari total kasus bulan ini</p>
            @endif
        </div>
    </div>

    <div class="section">
        <h4>REKOMENDASI</h4>
        <div class="summary">
            <p><strong>Rekomendasi untuk periode berikutnya:</strong></p>
            <ul>
                @if($stats['total_cases'] > 0)
                    <li>Terus tingkatkan koordinasi antar unit untuk percepatan penyelesaian kasus</li>
                    <li>Lakukan evaluasi mendalam pada kasus yang masih dalam proses investigasi</li>
                @else
                    <li>Pertahankan tingkat pengawasan yang tinggi untuk mencegah kasus baru</li>
                    <li>Lakukan patroli rutin di area rawan narkoba</li>
                @endif
                
                @if($stats['total_evidence'] > 0)
                    <li>Pastikan penyimpanan barang bukti sesuai dengan protokol keamanan</li>
                    <li>Lakukan audit rutin terhadap barang bukti yang tersimpan</li>
                @endif
                
                @if($stats['total_suspects'] > 0)
                    <li>Lakukan pendampingan dan rehabilitasi terhadap tersangka</li>
                    <li>Koordinasi dengan lembaga terkait untuk penanganan tersangka</li>
                @endif
            </ul>
        </div>
    </div>

    <div class="section">
        <h4>CATATAN PENTING</h4>
        <div class="summary">
            <p><strong>Catatan untuk Tim:</strong></p>
            <ul>
                <li>Laporan ini dibuat berdasarkan data yang tersedia dalam sistem</li>
                <li>Pastikan semua data kasus telah diinput dengan lengkap dan akurat</li>
                <li>Koordinasi dengan unit lain untuk data yang mungkin belum terintegrasi</li>
                <li>Lakukan verifikasi manual untuk data yang memerlukan konfirmasi</li>
            </ul>
        </div>
    </div>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Informasi Geografis Narkoba Kalimantan Barat</p>
        <p>Laporan Bulanan Periode {{ $month }}</p>
        <p><strong>Catatan:</strong> Data dalam laporan ini bersifat internal dan rahasia</p>
    </div>
</body>
</html>

