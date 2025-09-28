@extends('layout.app')
@section('title','Wizard - TKP')
@section('content')
<h1 class="h5">Step 4: TKP & Kasus</h1>

{{-- Tambahkan alert kecil agar error dari finish() kelihatan --}}
@if (session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card mb-3">
  <div class="card-body">
    <h6 class="card-title">Info Kasus</h6>

    {{-- UBAH action ke route gabungan --}}
    <form action="{{ route('wizard.tkp.handle') }}" method="post" id="formTKP">
      @csrf
      <div class="row g-2 mb-2">
        <div class="col-md-4">
          <input name="nomor_lkn" class="form-control" placeholder="Nomor LKN" required
                 value="{{ $state['kasus']['nomor_lkn'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <input type="date" name="tanggal_kasus" class="form-control"
                 value="{{ $state['kasus']['tanggal_kasus'] ?? '' }}">
        </div>
      </div>

      <h6 class="card-title mt-3">Tambah TKP</h6>
      <div class="mb-2"><input name="nama_tkp" class="form-control" placeholder="Nama TKP (opsional)"></div>
      <div class="mb-2"><textarea name="detail_tkp" class="form-control" rows="2" placeholder="Detail TKP (opsional)"></textarea></div>

      <div class="row g-2">
        {{-- Tetap required; nanti tombol Finish memakai formnovalidate agar bisa bypass jika kosong --}}
        <div class="col-md-3"><input id="lat" name="lat" class="form-control" placeholder="Lat" required></div>
        <div class="col-md-3"><input id="lng" name="lng" class="form-control" placeholder="Lng" required></div>
      </div>

      <p class="text-muted mt-2">Klik peta untuk mengisi lat/lng. Sistem akan cek kab/kota (ray-casting) dari GeoJSON.</p>
      <div id="map" style="height:420px" class="mb-3"></div>

      {{-- Dua tombol submit dalam SATU form --}}
      <button type="submit" name="action" value="add" class="btn btn-primary">Tambah TKP</button>
      {{-- formnovalidate => izinkan finish walau lat/lng kosong (tidak menambah TKP baru) --}}
      <button type="submit" name="action" value="finish" class="btn btn-success" formnovalidate>
        Finish & Simpan
      </button>
    </form>
  </div>
</div>

<h6>Daftar TKP sementara</h6>
<ul class="list-group mb-3">
  @forelse(($state['tkp'] ?? []) as $i=>$p)
    <li class="list-group-item">{{ $i+1 }}. {{ $p['nama_tkp'] ?? 'TKP' }} — {{ $p['lat'] }}, {{ $p['lng'] }}</li>
  @empty
    <li class="list-group-item">Belum ada.</li>
  @endforelse
</ul>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ====== PETA & RAY-CASTING ======
const map = L.map('map').setView([-0.9, 114], 5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
let clickMarker;
let regenciesGeo;

// Ray-casting: pointInPolygon([lng,lat], polygonCoords<array of [lng,lat]>)
function pointInPolygon(pt, vs){
  const x = pt[0], y = pt[1];
  let inside = false;
  for (let i=0, j=vs.length-1; i<vs.length; j=i++){
    const xi = vs[i][0], yi = vs[i][1];
    const xj = vs[j][0], yj = vs[j][1];
    const intersect = ((yi>y)!==(yj>y)) && (x < (xj - xi)*(y - yi)/(yj - yi) + xi);
    if (intersect) inside = !inside;
  }
  return inside;
}

// Cek kab/kota untuk koordinat (support MultiPolygon & Polygon)
function findRegencyCode(lng, lat){
  if (!regenciesGeo) return null;
  for (const f of regenciesGeo.features){
    const props = f.properties || {};
    const code = props.kode || props.code || props.KODE || props.kode_kab || null;

    if (f.geometry?.type === 'Polygon'){
      const rings = f.geometry.coordinates;
      if (rings.some(r=>pointInPolygon([lng,lat], r))) return code;
    }
    if (f.geometry?.type === 'MultiPolygon'){
      const polys = f.geometry.coordinates;
      for (const poly of polys){
        if (poly.some(r=>pointInPolygon([lng,lat], r))) return code;
      }
    }
  }
  return null;
}

// Muat GeoJSON batas kab/kota
fetch('/geojson/regencies.geojson')
 .then(r=>r.json())
 .then(geo=>{
   regenciesGeo = geo;
   L.geoJSON(geo,{style:{weight:1, fillOpacity:0.05}}).addTo(map);
 });

map.on('click', e=>{
  const {lat,lng} = e.latlng;
  document.getElementById('lat').value = lat.toFixed(6);
  document.getElementById('lng').value = lng.toFixed(6);

  if (clickMarker) map.removeLayer(clickMarker);
  clickMarker = L.marker([lat,lng]).addTo(map);

  const kab = findRegencyCode(lng, lat);
  if (!kab){
    alert('Koordinat belum masuk ke polygon kab/kota mana pun (cek GeoJSON Anda).');
  } else {
    console.log('Regency code terdeteksi:', kab);
  }
});
</script>
@endpush
