<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tersangka - {{ date('d F Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #7f8c8d;
            font-weight: normal;
        }
        
        .info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info p {
            margin: 5px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #34495e;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-male {
            background-color: #3498db;
            color: white;
        }
        
        .badge-female {
            background-color: #e91e63;
            color: white;
        }
        
        .badge-pelaku {
            background-color: #e74c3c;
            color: white;
        }
        
        .badge-terlapor {
            background-color: #f39c12;
            color: white;
        }
        
        .badge-saksi {
            background-color: #27ae60;
            color: white;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .summary {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .summary h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            text-align: center;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
        }
        
        .summary-item .number {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .summary-item .label {
            font-size: 10px;
            color: #7f8c8d;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DAFTAR TERSANGA</h1>
        <h2>Badan Narkotika Nasional Provinsi Kalimantan Barat</h2>
        <p>Tanggal Cetak: {{ date('d F Y H:i') }}</p>
    </div>

    <div class="summary">
        <h3>Ringkasan Data</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="number">{{ $suspects->count() }}</div>
                <div class="label">Total Tersangka</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $suspects->where('gender', 'laki-laki')->count() }}</div>
                <div class="label">Laki-laki</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $suspects->where('gender', 'perempuan')->count() }}</div>
                <div class="label">Perempuan</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $suspects->where('age', '<', 25)->count() }}</div>
                <div class="label">Usia < 25 Tahun</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama Lengkap</th>
                <th style="width: 10%;">NIK</th>
                <th style="width: 8%;">Jenis Kelamin</th>
                <th style="width: 8%;">Usia</th>
                <th style="width: 15%;">Tempat/Tgl Lahir</th>
                <th style="width: 15%;">Alamat</th>
                <th style="width: 10%;">Pekerjaan</th>
                <th style="width: 9%;">Kasus Terkait</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suspects as $index => $suspect)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $suspect->full_name }}</strong>
                    @if($suspect->alias)
                        <br><small style="color: #7f8c8d;">Alias: {{ $suspect->alias }}</small>
                    @endif
                </td>
                <td>{{ $suspect->nik }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $suspect->gender == 'laki-laki' ? 'male' : 'female' }}">
                        {{ ucfirst($suspect->gender) }}
                    </span>
                </td>
                <td class="text-center">{{ $suspect->age }} tahun</td>
                <td>
                    {{ $suspect->birth_place }}<br>
                    <small style="color: #7f8c8d;">
                        {{ $suspect->date_of_birth ? $suspect->date_of_birth->format('d/m/Y') : '-' }}
                    </small>
                </td>
                <td>{{ Str::limit($suspect->address, 50) }}</td>
                <td>{{ $suspect->occupation }}</td>
                <td>
                    @if($suspect->caseSuspects->count() > 0)
                        @foreach($suspect->caseSuspects as $caseSuspect)
                            <div style="margin-bottom: 3px;">
                                <span class="badge badge-{{ $caseSuspect->role_in_case }}">
                                    {{ ucfirst($caseSuspect->role_in_case) }}
                                </span>
                                <br>
                                <small style="color: #7f8c8d;">{{ $caseSuspect->case->case_number }}</small>
                            </div>
                        @endforeach
                    @else
                        <span style="color: #7f8c8d;">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px; color: #7f8c8d;">
                    Tidak ada data tersangka
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem NarcWatch BNN Kalbar</p>
        <p>Halaman 1 dari 1 | Dicetak pada {{ date('d F Y H:i') }}</p>
    </div>
</body>
</html>
