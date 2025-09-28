
@extends('layouts.guest')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="welcome-section position-relative">
        <h1 class="welcome-title fade-in">Selamat Datang di SIG Narkoba Kalbar</h1>
        
        <p class="welcome-description fade-in">
            Sistem Informasi Geografis Pemetaan Kasus Narkoba Berdasarkan Kabupaten/Kota
            di wilayah Provinsi Kalimantan Barat untuk membantu memantau dan mencegah
            peredaran narkoba...
        </p>

        <div class="action-buttons slide-up">
            <a href="{{ url('cases') }}" class="action-btn">
                <i class="fas fa-plus"></i> Tambah Kasus Baru
            </a>
            <a href="{{ url('map') }}" class="action-btn secondary">
                <i class="fas fa-map-marked-alt"></i> Lihat Peta Kasus
            </a>
        </div>

        <div class="quick-info slide-up">
            <div class="info-card">
                <i class="fas fa-database"></i>
                <h5>Manajemen Data</h5>
                <p>Kelola data kasus dengan mudah dan terstruktur</p>
            </div>
            <div class="info-card">
                <i class="fas fa-map-marked-alt"></i>
                <h5>Pemetaan Interaktif</h5>
                <p>Visualisasi kasus dalam peta yang mudah dipahami</p>
            </div>
            <div class="info-card">
                <i class="fas fa-chart-line"></i>
                <h5>Analisis Real-time</h5>
                <p>Monitoring dan analisis data secara langsung</p>
            </div>
        </div>
    </div>
</div>
@endsection
