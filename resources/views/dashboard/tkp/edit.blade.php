@extends('layout.app')
@section('title','Tambah TKP')
@section('content')
<h1 class="h5">Tambah TKP untuk Kasus #{{ $case->id_kasus }}</h1>

<form action="{{ route('cases.tkp.store',$case->id_kasus) }}" method="post" class="mt-3">
  @csrf
  <div class="row g-2">
    <div class="col-md-3"><label class="form-label">Provinsi</label><input name="province_code" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Kab/Kota</label><input name="regency_code" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Kecamatan</label><input name="district_code" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Kelurahan</label><input name="village_code" class="form-control" required></div>
  </div>

  <div class="mb-3 mt-2"><label class="form-label">Nama TKP</label><input name="nama_tkp" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Detail TKP</label><textarea name="detail_tkp" class="form-control" rows="2"></textarea></div>

  <div class="row g-2">
    <div class="col-md-3"><label class="form-label">Lat</label><input id="lat" name="lat" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Lng</label><input id="lng" name="lng" class="form-control" required></div>
  </div>

  <p class="text-muted mt-2">Klik peta untuk mengisi lat/lng otomatis.</p>
  <div id="map" style="height:420px" class="mb-3"></div>

  <button class="btn btn-primary">Simpan</button>
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map').setView([-0.9, 114], 5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
let marker;
map.on('click', e=>{
  const {lat,lng} = e.latlng;
  document.getElementById('lat').value = lat.toFixed(6);
  document.getElementById('lng').value = lng.toFixed(6);
  if (marker) map.removeLayer(marker);
  marker = L.marker([lat,lng]).addTo(map);
});
</script>
@endpush
