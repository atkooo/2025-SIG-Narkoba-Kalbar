@extends('layout.app')
@section('title', 'Detail Kasus')
@section('content')
    <h1 class="h4">Detail Kasus #{{ $case->id_kasus }}</h1>
    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Nomor LKN:</strong> {{ $case->nomor_lkn }}</li>
        <li class="list-group-item"><strong>Tanggal:</strong> {{ $case->tanggal_kasus }}</li>
    </ul>

    <div class="row g-3">
        <div class="col-md-6">
            <a class="btn btn-sm btn-outline-primary"
                                href="{{ route('cases.edit-related', $case->id_kasus) }}">
                                Edit Semua Tersangka & Barang Bukti
                            </a>
            <div class="card">
                <div class="card-header">Tersangka</div>
                <div class="card-body">
                    <a class="btn btn-sm btn-primary mb-2"
                        href="{{ route('cases.suspects.create', $case->id_kasus) }}">Tambah</a>
                    <ul class="list-group">
                        @forelse($case->suspects as $s)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>{{ $s->nama }} <small class="text-muted">({{ $s->kewarganegaraan ?? 'n/a' }},
                                        {{ $s->usia ?? 'n/a' }} th)</small></div>
                                <div>
                                    <a href="{{ route('cases.suspects.edit', [$case->id_kasus, $s->id_tersangka]) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('cases.suspects.destroy', [$case->id_kasus, $s->id_tersangka]) }}"
                                        method="post" class="d-inline" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item">Belum ada.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Barang Bukti</div>
                <div class="card-body">
                    <a class="btn btn-sm btn-primary mb-2"
                        href="{{ route('cases.evidences.create', $case->id_kasus) }}">Tambah</a>
                    <ul class="list-group">
                        @forelse($case->evidences as $e)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>{{ $e->nama }} <small class="text-muted">({{ $e->jumlah ?? '-' }}
                                        {{ $e->satuan ?? '' }})</small></div>
                                <div>
                                    <a href="{{ route('cases.evidences.edit', [$case->id_kasus, $e->id_barang_bukti]) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form
                                        action="{{ route('cases.evidences.destroy', [$case->id_kasus, $e->id_barang_bukti]) }}"
                                        method="post" class="d-inline" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item">Belum ada.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">TKP & Peta</div>
        <div class="card-body">
            <a class="btn btn-sm btn-primary mb-2" href="{{ route('cases.tkp.create', $case->id_kasus) }}">Tambah TKP</a>
            <ul class="list-group mb-3">
                @forelse($case->tkp as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>{{ $p->nama_tkp ?? 'TKP' }} — {{ $p->lat }}, {{ $p->lng }} <small
                                class="text-muted">({{ $p->regency_code }})</small></div>
                        <div>
                            <a href="{{ route('cases.tkp.edit', [$case->id_kasus, $p->id_tkp]) }}"
                                class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('cases.tkp.destroy', [$case->id_kasus, $p->id_tkp]) }}" method="post"
                                class="d-inline" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item">Belum ada TKP.</li>
                @endforelse
            </ul>

            <div id="map" style="height:480px;"></div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script>
        // --- Inisialisasi Peta
        const map = L.map('map').setView([-0.7893, 113.9213], 5); // Indonesia
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        // --- Cluster layer
        const cluster = L.markerClusterGroup();

        // --- Load semua TKP (opsional filter per kasus pakai ?regency_code=)
        fetch('{{ route('map.feed') }}')
            .then(r => r.json())
            .then(({
                data
            }) => {
                data.forEach(d => {
                    const m = L.marker([d.lat, d.lng]).bindPopup(`
            <strong>${d.title ?? 'TKP'}</strong><br/>
            LKN: ${d.kasus?.nomor_lkn ?? '-'}<br/>
            Tersangka: ${(d.tersangka||[]).map(s=>s.nama).join(', ') || '-'}<br/>
            BB: ${(d.barang_bukti||[]).map(b=>b.nama).join(', ') || '-'}
        `);
                    cluster.addLayer(m);
                });
                map.addLayer(cluster);
            });

        // --- Muat GeoJSON batas kab/kota
        let regenciesLayer;
        fetch('/geojson/regencies.geojson')
            .then(r => r.json())
            .then(geo => {
                regenciesLayer = L.geoJSON(geo, {
                    style: {
                        weight: 1,
                        fillOpacity: 0.05
                    }
                }).addTo(map);
            });
    </script>
@endpush
