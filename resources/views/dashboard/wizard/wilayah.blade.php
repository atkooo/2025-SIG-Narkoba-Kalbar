@extends('layout.app')
@section('title','Wizard - Wilayah')
@section('content')
<h1>Wilayah</h1>
<form action="{{ route('wizard.wilayah.store') }}" method="post" class="mt-3">
  @csrf
    <div class="mb-3" style="margin-top: 25px">
      <label class="form-label">Provinsi</label>
      <select id="province" name="province_code" class="form-select" required>
        <option value="">-- Pilih Provinsi --</option>
      </select>
    </div>
    <div class="mb-3" style="margin-top:10px">
      <label class="form-label">Kab/Kota</label>
      <select id="regency" name="regency_code" class="form-select" required>
        <option value="">-- Pilih Kab/Kota --</option>
      </select>
    </div>
    <div class="mb-3" style="margin-top:10px">
      <label class="form-label">Kecamatan</label>
      <select id="district" name="district_code" class="form-select" required>
        <option value="">-- Pilih Kecamatan --</option>
      </select>
    </div>
    <div class="mb-3" style="margin-top:10px">
      <label class="form-label">Kelurahan</label>
      <select id="village" name="village_code" class="form-select" required>
        <option value="">-- Pilih Kelurahan --</option>
      </select>
    </div>
  </div>
  <button class="btn btn-secondary">Next</button>
</form>
@endsection

@push('scripts')
<script>
async function fetchJson(url){ const r = await fetch(url); return r.json(); }

const selProv = document.getElementById('province');
const selKab  = document.getElementById('regency');
const selKec  = document.getElementById('district');
const selKel  = document.getElementById('village');

function fillOptions(select, list, keepPlaceholder=false){
  const val = select.value;
  select.innerHTML = keepPlaceholder ? select.innerHTML : '<option value="">-- Pilih --</option>';
  list.forEach(it=>{
    const opt = document.createElement('option');
    opt.value = it.id;            // emsifa uses 'id' as code
    opt.textContent = it.name;    // and 'name' as label
    select.appendChild(opt);
  });
  // Try restore previous value (for back/forward navigation)
  if ([...select.options].some(o=>o.value===val)) select.value = val;
}

(async ()=>{
  // Provinces
  const prov = await fetchJson('{{ route('api.wilayah.provinces') }}');
  fillOptions(selProv, prov);

  selProv.addEventListener('change', async ()=>{
    selKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
    selKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
    selKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    if(!selProv.value) return;
    const kab = await fetchJson(`{{ url('/api/wilayah/regencies') }}/${selProv.value}`);
    fillOptions(selKab, kab);
  });

  selKab.addEventListener('change', async ()=>{
    selKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
    selKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    if(!selKab.value) return;
    const kec = await fetchJson(`{{ url('/api/wilayah/districts') }}/${selKab.value}`);
    fillOptions(selKec, kec);
  });

  selKec.addEventListener('change', async ()=>{
    selKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    if(!selKec.value) return;
    const kel = await fetchJson(`{{ url('/api/wilayah/villages') }}/${selKec.value}`);
    fillOptions(selKel, kel);
  });
})();
</script>
@endpush
