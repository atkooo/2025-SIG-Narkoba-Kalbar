@extends('layouts.guest')

@section('title', 'Laporkan Kasus - SIG Narkoba Kalbar')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="card-title mb-0 d-flex align-items-center justify-content-center">
                        <i class="fas fa-exclamation-triangle me-3"></i>
                        Laporkan Kasus Narkoba
                    </h3>
                    <p class="mb-0 mt-2 opacity-75">Bantu kami memberantas peredaran narkoba di Kalimantan Barat</p>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('public.reports.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="case_id" class="form-label fw-semibold">
                                <i class="fas fa-clipboard-list me-1 text-primary"></i>Pilih Kasus
                            </label>
                            <select class="form-select @error('case_id') is-invalid @enderror" 
                                id="case_id" name="case_id" required>
                                <option value="">-- Pilih Kasus --</option>
                                @foreach($cases as $case)
                                    <option value="{{ $case->case_id }}" 
                                        {{ old('case_id') == $case->case_id ? 'selected' : '' }}>
                                        {{ $case->case_number }} - {{ $case->district }}, {{ $case->regency }}
                                    </option>
                                @endforeach
                            </select>
                            @error('case_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="report_type" class="form-label fw-semibold">
                                <i class="fas fa-tags me-1 text-primary"></i>Tipe Laporan
                            </label>
                            <select class="form-select @error('report_type') is-invalid @enderror" 
                                id="report_type" name="report_type" required>
                                <option value="">-- Pilih Tipe Laporan --</option>
                                <option value="investigasi" {{ old('report_type') == 'investigasi' ? 'selected' : '' }}>
                                    Laporan Investigasi
                                </option>
                                <option value="pengawasan" {{ old('report_type') == 'pengawasan' ? 'selected' : '' }}>
                                    Laporan Pengawasan
                                </option>
                                <option value="penutup" {{ old('report_type') == 'penutup' ? 'selected' : '' }}>
                                    Laporan Penutup
                                </option>
                                <option value="statistik" {{ old('report_type') == 'statistik' ? 'selected' : '' }}>
                                    Laporan Statistik
                                </option>
                            </select>
                            @error('report_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="report_content" class="form-label fw-semibold">
                                <i class="fas fa-file-alt me-1 text-primary"></i>Isi Laporan
                            </label>
                            <textarea class="form-control @error('report_content') is-invalid @enderror" 
                                id="report_content" name="report_content" rows="8" 
                                placeholder="Jelaskan detail laporan Anda..." required>{{ old('report_content') }}</textarea>
                            @error('report_content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="attachment" class="form-label fw-semibold">
                                <i class="fas fa-paperclip me-1 text-primary"></i>Lampiran (Opsional)
                            </label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                id="attachment" name="attachment" 
                                accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <div class="form-text">
                                Format yang didukung: PDF, DOC, DOCX, XLS, XLSX (Maksimal 10MB)
                            </div>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Informasi:</strong> Laporan yang Anda kirim akan ditinjau oleh tim BNN Kalbar 
                            sebelum diproses lebih lanjut. Kami akan menghubungi Anda jika diperlukan informasi tambahan.
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('public.index') }}" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
