@extends('layout.app')
@section('title','Edit Relasi Kasus')
@section('content')
<h1 class="h5">Edit Relasi: Kasus #{{ $case->id_kasus }} ({{ $case->nomor_lkn }})</h1>

<form action="{{ route('cases.update-related', $case->id_kasus) }}" method="post" id="frmRelated" class="mt-3">
  @csrf @method('PUT')

  {{-- ======= TERSANGKA ======= --}}
  <div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span>Tersangka</span>
      <button type="button" class="btn btn-sm btn-primary" onclick="addSuspect()">+ Tambah</button>
    </div>
    <div class="card-body">
      <div id="suspectsWrap" class="vstack gap-2">
        @forelse($case->suspects as $s)
        <div class="border rounded p-2 suspect-row">
          <input type="hidden" name="suspects[{{ $loop->index }}][id]" value="{{ $s->id_tersangka }}">
          <div class="row g-2">
            <div class="col-md-5">
              <label class="form-label">Nama</label>
              <input name="suspects[{{ $loop->index }}][nama]" class="form-control" value="{{ $s->nama }}" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Kewarganegaraan</label>
              <input name="suspects[{{ $loop->index }}][kewarganegaraan]" class="form-control" value="{{ $s->kewarganegaraan }}">
            </div>
            <div class="col-md-2">
              <label class="form-label">Usia</label>
              <input type="number" name="suspects[{{ $loop->index }}][usia]" class="form-control" value="{{ $s->usia }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
            </div>
          </div>
        </div>
        @empty
        {{-- minimal satu baris kosong --}}
        <div class="border rounded p-2 suspect-row">
          <div class="row g-2">
            <div class="col-md-5">
              <label class="form-label">Nama</label>
              <input name="suspects[0][nama]" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Kewarganegaraan</label>
              <input name="suspects[0][kewarganegaraan]" class="form-control">
            </div>
            <div class="col-md-2">
              <label class="form-label">Usia</label>
              <input type="number" name="suspects[0][usia]" class="form-control">
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
            </div>
          </div>
        </div>
        @endforelse
      </div>
    </div>
  </div>

  {{-- ======= BARANG BUKTI ======= --}}
  <div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span>Barang Bukti</span>
      <button type="button" class="btn btn-sm btn-primary" onclick="addEvidence()">+ Tambah</button>
    </div>
    <div class="card-body">
      <div id="evidencesWrap" class="vstack gap-2">
        @forelse($case->evidences as $e)
        <div class="border rounded p-2 evidence-row">
          <input type="hidden" name="evidences[{{ $loop->index }}][id]" value="{{ $e->id_barang_bukti }}">
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input name="evidences[{{ $loop->index }}][nama]" class="form-control" value="{{ $e->nama }}" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Jumlah</label>
              <input type="number" step="0.001" name="evidences[{{ $loop->index }}][jumlah]" class="form-control" value="{{ $e->jumlah }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Satuan</label>
              <input name="evidences[{{ $loop->index }}][satuan]" class="form-control" value="{{ $e->satuan }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
            </div>
          </div>
        </div>
        @empty
        <div class="border rounded p-2 evidence-row">
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input name="evidences[0][nama]" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Jumlah</label>
              <input type="number" step="0.001" name="evidences[0][jumlah]" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Satuan</label>
              <input name="evidences[0][satuan]" class="form-control">
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
            </div>
          </div>
        </div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="d-flex gap-2">
    <a href="{{ route('cases.show',$case->id_kasus) }}" class="btn btn-outline-secondary">Batal</a>
    <button class="btn btn-success">Simpan Semua</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
function removeRow(btn){
  const row = btn.closest('.suspect-row, .evidence-row');
  row.parentNode.removeChild(row);
  renumber();
}

// Tambah baris tersangka
function addSuspect(){
  const wrap = document.getElementById('suspectsWrap');
  const idx  = wrap.querySelectorAll('.suspect-row').length;
  const html = `
  <div class="border rounded p-2 suspect-row">
    <div class="row g-2">
      <div class="col-md-5">
        <label class="form-label">Nama</label>
        <input name="suspects[${idx}][nama]" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Kewarganegaraan</label>
        <input name="suspects[${idx}][kewarganegaraan]" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Usia</label>
        <input type="number" name="suspects[${idx}][usia]" class="form-control">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
      </div>
    </div>
  </div>`;
  wrap.insertAdjacentHTML('beforeend', html);
}

// Tambah baris barang bukti
function addEvidence(){
  const wrap = document.getElementById('evidencesWrap');
  const idx  = wrap.querySelectorAll('.evidence-row').length;
  const html = `
  <div class="border rounded p-2 evidence-row">
    <div class="row g-2">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input name="evidences[${idx}][nama]" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jumlah</label>
        <input type="number" step="0.001" name="evidences[${idx}][jumlah]" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">Satuan</label>
        <input name="evidences[${idx}][satuan]" class="form-control">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
      </div>
    </div>
  </div>`;
  wrap.insertAdjacentHTML('beforeend', html);
}

// (opsional) re-index kalau mau rapih setelah delete — di sini tidak wajib
function renumber(){ /* bisa di-skip */ }
</script>
@endpush
