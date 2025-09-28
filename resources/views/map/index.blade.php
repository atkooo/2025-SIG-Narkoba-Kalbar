@extends('layout.app')
@section('title','Peta Global TKP')
@section('content')
<h1 class="h4 mb-3">Peta Global TKP</h1>

<div class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Provinsi</label>
        <select id="province" class="form-select">
          <option value="">-- Semua --</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Kab/Kota</label>
        <select id="regency" class="form-select">
          <option value="">-- Semua --</option>
        </select>
      </div>
      <div class="col-md-3">
        <button id="btnApply" class="btn btn-primary w-100">Terapkan Filter</button>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <a href="{{ route('map.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        <a id="btnExportCsv" class="btn btn-outline-success w-100" href="#">Export CSV</a>
        <a id="btnExportGeo" class="btn btn-outline-success w-100" href="#">Export GeoJSON</a>
      </div>
    </div>
  </div>
</div>

<div id="map" style="height: 520px"></div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" crossorigin="anonymous">
@endpush

@push('scripts')
<script>
// Fallback loader untuk Leaflet (kalau CDN pertama gagal)
function loadScript(src){ return new Promise((res,rej)=>{ const s=document.createElement('script'); s.src=src; s.onload=res; s.onerror=rej; document.head.appendChild(s); }); }
</script>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" crossorigin="anonymous" onerror="loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js')"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin="anonymous" onerror="loadScript('https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js')"></script>

<script>
(async function(){
  try {
    if (typeof L === 'undefined') {
      console.error('Leaflet tidak termuat.');
      alert('Leaflet gagal dimuat. Coba refresh atau ganti koneksi.');
      return;
    }

    // ===== Utils =====
    async function safeJson(url){
      try {
        const r = await fetch(url, { cache: 'no-store' });
        if(!r.ok) throw new Error(`HTTP ${r.status} for ${url}`);
        return await r.json();
      } catch (e) {
        console.error('safeJson error:', e);
        return null;
      }
    }
    function fillOptions(select, list, placeholder='-- Semua --'){
      select.innerHTML = `<option value="">${placeholder}</option>`;
      if (Array.isArray(list)) {
        list.forEach(it=>{
          const opt = document.createElement('option');
          opt.value = it.id ?? it.code ?? '';
          opt.textContent = it.name ?? it.nama ?? it.text ?? '(tanpa nama)';
          select.appendChild(opt);
        });
      }
    }

    // ===== Map init =====
    const map = L.map('map').setView([-0.9, 114], 2);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ maxZoom:19 }).addTo(map);
    const cluster = L.markerClusterGroup();
    map.addLayer(cluster);

    // ===== GeoJSON batas kab/kota (optional) =====
    (async ()=>{
      const geo = await safeJson(`{{ asset('geojson/regencies.geojson') }}`);
      if (geo && geo.type === 'FeatureCollection') {
        L.geoJSON(geo, {style:{weight:1, fillOpacity:0.05}}).addTo(map);
      } else {
        console.warn('GeoJSON tidak tersedia atau invalid. Lewati layer batas.');
      }
    })();

    // ===== Dropdown wilayah =====
    const selProv = document.getElementById('province');
    const selKab  = document.getElementById('regency');
    const btnApply = document.getElementById('btnApply');
    const btnExportCsv = document.getElementById('btnExportCsv');
    const btnExportGeo = document.getElementById('btnExportGeo');

    // 1) Coba proxy lokal dulu
    let prov = await safeJson(`{{ route('api.wilayah.provinces') }}`);
    // 2) Jika gagal/null, fallback langsung ke API Emsifa (CORS ok)
    if (!Array.isArray(prov)) {
      prov = await safeJson('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json');
    }
    fillOptions(selProv, prov);

    selProv.addEventListener('change', async ()=>{
      selKab.innerHTML = '<option value="">-- Semua --</option>';
      const provId = selProv.value;
      if (!provId) return;
      // coba proxy
      let kab = await safeJson(`{{ url('/api/wilayah/regencies') }}/${provId}`);
      if (!Array.isArray(kab)) {
        kab = await safeJson(`https://emsifa.github.io/api-wilayah-indonesia/api/regencies/${provId}.json`);
      }
      fillOptions(selKab, kab);
    });

    // ===== Feed Marker =====
    async function loadFeed(){
      cluster.clearLayers();
      const params = new URLSearchParams();
      if (selKab.value) params.set('regency_code', selKab.value);
      const url = `{{ route('map.feed') }}?${params.toString()}`;
      const payload = await safeJson(url);
      const data = payload && Array.isArray(payload.data) ? payload.data : [];

      data.forEach(d=>{
        if (d && typeof d.lat === 'number' && typeof d.lng === 'number') {
          const m = L.marker([d.lat, d.lng]).bindPopup(`
            <strong>${d.title ?? 'TKP'}</strong><br/>
            LKN: ${d.kasus?.nomor_lkn ?? '-'}<br/>
            Tersangka: ${(d.tersangka||[]).map(s=>s.nama).join(', ') || '-'}<br/>
            BB: ${(d.barang_bukti||[]).map(b=>b.nama).join(', ') || '-'}
          `);
          cluster.addLayer(m);
        }
      });
      if (cluster.getLayers().length) {
        map.fitBounds(cluster.getBounds().pad(0.2), { animate: false });
      }
    }

    btnApply.addEventListener('click', (e)=>{ e.preventDefault(); loadFeed(); });

    // Export buttons
    btnExportCsv.addEventListener('click', ()=>{
      const params = new URLSearchParams();
      if (selKab.value) params.set('regency_code', selKab.value);
      window.location = `{{ route('export.tkp.csv') }}?${params.toString()}`;
    });
    btnExportGeo.addEventListener('click', ()=>{
      const params = new URLSearchParams();
      if (selKab.value) params.set('regency_code', selKab.value);
      window.location = `{{ route('export.tkp.geojson') }}?${params.toString()}`;
    });

    // Initial load
    await loadFeed();

  } catch (err) {
    console.error(err);
    alert('Terjadi error saat memuat peta. Cek Console untuk detail.');
  }
})();
</script>
@endpush
