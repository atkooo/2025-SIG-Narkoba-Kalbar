@extends('layout.app')
@section('title', 'Tambah TKP')
@section('content')
    <h1 class="h5">Tambah TKP untuk Kasus #{{ $case->id_kasus }}</h1>

    <form action="{{ route('cases.tkp.store', $case->id_kasus) }}" method="post" class="mt-3">
        @csrf
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Provinsi</label>
                <select id="province" name="province_code" class="form-select" required>
                    <option value="">-- Pilih Provinsi --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kab/Kota</label>
                <select id="regency" name="regency_code" class="form-select" required>
                    <option value="">-- Pilih Kab/Kota --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kecamatan</label>
                <select id="district" name="district_code" class="form-select" required>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kelurahan</label>
                <select id="village" name="village_code" class="form-select" required>
                    <option value="">-- Pilih Kelurahan --</option>
                </select>
            </div>
        </div>

        <div class="mb-3 mt-2">
            <label class="form-label">Nama TKP</label>
            <input name="nama_tkp" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Detail TKP</label>
            <textarea name="detail_tkp" class="form-control" rows="2"></textarea>
        </div>

        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Lat</label>
                <input id="lat" name="lat" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Lng</label>
                <input id="lng" name="lng" class="form-control" required>
            </div>
        </div>

        <p class="text-muted mt-2">Klik peta untuk mengisi lat/lng otomatis.</p>
        <div id="map" style="height:420px" class="mb-3"></div>

        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        async function fetchJson(url) {
            const r = await fetch(url);
            return r.json();
        }

        const selProv = document.getElementById('province');
        const selKab  = document.getElementById('regency');
        const selKec  = document.getElementById('district');
        const selKel  = document.getElementById('village');

        function fillOptions(select, list, keepPlaceholder = true) {
            const current = select.value;
            if (!keepPlaceholder) {
                select.innerHTML = '<option value="">-- Pilih --</option>';
            }
            list.forEach(it => {
                const opt = document.createElement('option');
                opt.value = it.id;     // emsifa: id = kode
                opt.textContent = it.name; // label
                select.appendChild(opt);
            });
            // restore pilihan sebelumnya kalau ada
            if ([...select.options].some(o => o.value === current)) {
                select.value = current;
            }
        }

        (async () => {
            // Isi provinsi
            const prov = await fetchJson('{{ route('api.wilayah.provinces') }}');
            fillOptions(selProv, prov, false);

            selProv.addEventListener('change', async () => {
                selKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
                selKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                selKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                if (!selProv.value) return;
                const kab = await fetchJson(`{{ url('/api/wilayah/regencies') }}/${selProv.value}`);
                fillOptions(selKab, kab, true);
            });

            selKab.addEventListener('change', async () => {
                selKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                selKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                if (!selKab.value) return;
                const kec = await fetchJson(`{{ url('/api/wilayah/districts') }}/${selKab.value}`);
                fillOptions(selKec, kec, true);
            });

            selKec.addEventListener('change', async () => {
                selKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                if (!selKec.value) return;
                const kel = await fetchJson(`{{ url('/api/wilayah/villages') }}/${selKec.value}`);
                fillOptions(selKel, kel, true);
            });
        })();

        // === PETA ===
        const map = L.map('map').setView([-0.18167554632711802, 111.39058187888214], 7); // tambah zoom biar enak
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

        let marker;
        map.on('click', e => {
            const { lat, lng } = e.latlng;
            document.getElementById('lat').value = lat.toFixed(6);
            document.getElementById('lng').value = lng.toFixed(6);
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
        });
    </script>
@endpush
