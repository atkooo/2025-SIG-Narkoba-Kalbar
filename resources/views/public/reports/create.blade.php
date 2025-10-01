@extends('layouts.guest')

@section('title', 'Laporkan Kasus - SIG Narkoba Kalbar')

@section('content')
<div class="container py-4">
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

                    <!-- Step Progress -->
                    <div class="step-progress mb-4">
                        <div class="step-item active" id="step1">
                            1
                            <span class="step-label">Aduan</span>
                        </div>
                        <div class="step-item" id="step2">
                            2
                            <span class="step-label">Data Diri</span>
                        </div>
                        <div class="step-item" id="step3">
                            3
                            <span class="step-label">Review</span>
                        </div>
                    </div>

                    <form action="{{ route('public.reports.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
                        @csrf
                        
                        <!-- Step 1: Aduan -->
                        <div class="form-step active" id="step1-content">
                            <h5 class="mb-4 text-primary">
                                <i class="fas fa-clipboard-list me-2"></i>Informasi Aduan
                            </h5>
                        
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
                                    <option value="community_report" {{ old('report_type') == 'community_report' ? 'selected' : '' }}>
                                        Laporan Masyarakat
                                </option>
                                    <option value="informant_report" {{ old('report_type') == 'informant_report' ? 'selected' : '' }}>
                                        Laporan Informan
                                </option>
                                    <option value="anonymous_report" {{ old('report_type') == 'anonymous_report' ? 'selected' : '' }}>
                                        Laporan Anonim
                                </option>
                                    <option value="field_coordination" {{ old('report_type') == 'field_coordination' ? 'selected' : '' }}>
                                        Koordinasi Lapangan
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

                            <div class="step-buttons">
                                <div></div>
                                <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Data Diri -->
                        <div class="form-step" id="step2-content">
                            <h5 class="mb-4 text-primary">
                                <i class="fas fa-user me-2"></i>Data Pelapor
                            </h5>
                            
                            <div class="mb-4">
                                <label for="reporter_name" class="form-label fw-semibold">
                                    <i class="fas fa-user me-1 text-primary"></i>Nama Lengkap
                                </label>
                                <input type="text" class="form-control @error('reporter_name') is-invalid @enderror" 
                                    id="reporter_name" name="reporter_name" 
                                    value="{{ old('reporter_name', auth()->user()->full_name ?? '') }}" required>
                                @error('reporter_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_phone" class="form-label fw-semibold">
                                    <i class="fas fa-phone me-1 text-primary"></i>Nomor Telepon
                                </label>
                                <input type="text" class="form-control @error('reporter_phone') is-invalid @enderror" 
                                    id="reporter_phone" name="reporter_phone" 
                                    value="{{ old('reporter_phone', auth()->user()->phone_number ?? '') }}" required>
                                @error('reporter_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-1 text-primary"></i>Email
                                </label>
                                <input type="email" class="form-control @error('reporter_email') is-invalid @enderror" 
                                    id="reporter_email" name="reporter_email" 
                                    value="{{ old('reporter_email', auth()->user()->email ?? '') }}" required>
                                @error('reporter_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_address" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>Alamat
                                </label>
                                <textarea class="form-control @error('reporter_address') is-invalid @enderror" 
                                    id="reporter_address" name="reporter_address" rows="3" 
                                    placeholder="Alamat lengkap pelapor..." required>{{ old('reporter_address') }}</textarea>
                                @error('reporter_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="reporter_relation" class="form-label fw-semibold">
                                    <i class="fas fa-link me-1 text-primary"></i>Hubungan dengan Kasus
                                </label>
                                <select class="form-select @error('reporter_relation') is-invalid @enderror" 
                                    id="reporter_relation" name="reporter_relation" required>
                                    <option value="">-- Pilih Hubungan --</option>
                                    <option value="witness" {{ old('reporter_relation') == 'witness' ? 'selected' : '' }}>
                                        Saksi Mata
                                    </option>
                                    <option value="victim" {{ old('reporter_relation') == 'victim' ? 'selected' : '' }}>
                                        Korban
                                    </option>
                                    <option value="family" {{ old('reporter_relation') == 'family' ? 'selected' : '' }}>
                                        Keluarga
                                    </option>
                                    <option value="neighbor" {{ old('reporter_relation') == 'neighbor' ? 'selected' : '' }}>
                                        Tetangga
                                    </option>
                                    <option value="community" {{ old('reporter_relation') == 'community' ? 'selected' : '' }}>
                                        Masyarakat Umum
                                    </option>
                                    <option value="other" {{ old('reporter_relation') == 'other' ? 'selected' : '' }}>
                                        Lainnya
                                    </option>
                                </select>
                                @error('reporter_relation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="step-buttons">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Review -->
                        <div class="form-step" id="step3-content">
                            <h5 class="mb-4 text-primary">
                                <i class="fas fa-check-circle me-2"></i>Review & Konfirmasi
                            </h5>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Perhatian:</strong> Silakan periksa kembali semua informasi yang telah Anda masukkan. 
                                Setelah dikirim, laporan tidak dapat diubah.
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Informasi Aduan</h6>
                                    <div class="mb-3">
                                        <strong>Kasus:</strong>
                                        <span id="review-case">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Tipe Laporan:</strong>
                                        <span id="review-type">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Isi Laporan:</strong>
                                        <div id="review-content" class="border p-2 rounded bg-light" style="max-height: 150px; overflow-y: auto;">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Lampiran:</strong>
                                        <span id="review-attachment">-</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Data Pelapor</h6>
                                    <div class="mb-3">
                                        <strong>Nama:</strong>
                                        <span id="review-name">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Telepon:</strong>
                                        <span id="review-phone">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Email:</strong>
                                        <span id="review-email">-</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Alamat:</strong>
                                        <div id="review-address" class="border p-2 rounded bg-light" style="max-height: 100px; overflow-y: auto;">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Hubungan:</strong>
                                        <span id="review-relation">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="step-buttons">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Laporan
                            </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.step-progress {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0 1rem;
    position: relative;
}

.step-item::after {
    content: '';
    position: absolute;
    top: 20px;
    left: 50px;
    width: 100px;
    height: 2px;
    background-color: #dee2e6;
    z-index: -1;
}

.step-item:last-child::after {
    display: none;
}

.step-item.active::after {
    background-color: #0d6efd;
}

.step-item.completed::after {
    background-color: #198754;
}

.step-item > div {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #dee2e6;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.step-item.active > div {
    background-color: #0d6efd;
    color: white;
}

.step-item.completed > div {
    background-color: #198754;
    color: white;
}

.step-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #6c757d;
}

.step-item.active .step-label {
    color: #0d6efd;
}

.step-item.completed .step-label {
    color: #198754;
}

.form-step {
    display: none;
}

.form-step.active {
    display: block;
}

.step-buttons {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #dee2e6;
}

.step-buttons > div:first-child {
    flex: 1;
}

.step-buttons button {
    min-width: 120px;
}
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Step navigation functions
function nextStep(currentStep) {
    if (currentStep === 1) {
        if (!validateStep1()) return;
    } else if (currentStep === 2) {
        if (!validateStep2()) return;
    }

    // Hide current step
    document.getElementById(`step${currentStep}-content`).classList.remove('active');
    // Show next step
    document.getElementById(`step${currentStep + 1}-content`).classList.add('active');
    
    // Update progress indicators
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.getElementById(`step${currentStep}`).classList.add('completed');
    document.getElementById(`step${currentStep + 1}`).classList.add('active');

    // Update review data if going to step 3
    if (currentStep === 2) {
        updateReviewData();
    }
}

function prevStep(currentStep) {
    // Hide current step
    document.getElementById(`step${currentStep}-content`).classList.remove('active');
    // Show previous step
    document.getElementById(`step${currentStep - 1}-content`).classList.add('active');
    
    // Update progress indicators
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.getElementById(`step${currentStep - 1}`).classList.remove('completed');
    document.getElementById(`step${currentStep - 1}`).classList.add('active');
}

// Validation functions
function validateStep1() {
    const caseId = document.getElementById('case_id').value;
    const reportType = document.getElementById('report_type').value;
    const reportContent = document.getElementById('report_content').value;
    
    if (!caseId || !reportType || !reportContent) {
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi semua field yang diperlukan',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (reportContent.length < 10) {
        Swal.fire({
            icon: 'warning',
            title: 'Isi Laporan Terlalu Pendek',
            text: 'Isi laporan minimal 10 karakter',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    return true;
}

function validateStep2() {
    const reporterName = document.getElementById('reporter_name').value;
    const reporterPhone = document.getElementById('reporter_phone').value;
    const reporterEmail = document.getElementById('reporter_email').value;
    const reporterAddress = document.getElementById('reporter_address').value;
    const reporterRelation = document.getElementById('reporter_relation').value;
    
    if (!reporterName || !reporterPhone || !reporterEmail || !reporterAddress || !reporterRelation) {
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi semua field yang diperlukan',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!isValidEmail(reporterEmail)) {
        Swal.fire({
            icon: 'error',
            title: 'Email Tidak Valid',
            text: 'Silakan masukkan alamat email yang valid',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!isValidPhoneNumber(reporterPhone)) {
        Swal.fire({
            icon: 'error',
            title: 'Nomor Telepon Tidak Valid',
            text: 'Silakan masukkan nomor telepon yang valid (10-13 digit)',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    return true;
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhoneNumber(phone) {
    return /^[0-9]{10,13}$/.test(phone.replace(/[-\s]/g, ''));
}

// Update review data
function updateReviewData() {
    // Get case name
    const caseSelect = document.getElementById('case_id');
    const selectedCase = caseSelect.options[caseSelect.selectedIndex];
    document.getElementById('review-case').textContent = selectedCase.text || '-';
    
    // Get report type
    const reportTypeSelect = document.getElementById('report_type');
    const selectedType = reportTypeSelect.options[reportTypeSelect.selectedIndex];
    document.getElementById('review-type').textContent = selectedType.text || '-';
    
    // Get report content
    const reportContent = document.getElementById('report_content').value;
    document.getElementById('review-content').textContent = reportContent || '-';
    
    // Get attachment
    const attachment = document.getElementById('attachment').files[0];
    document.getElementById('review-attachment').textContent = attachment ? attachment.name : 'Tidak ada lampiran';
    
    // Get reporter data
    document.getElementById('review-name').textContent = document.getElementById('reporter_name').value || '-';
    document.getElementById('review-phone').textContent = document.getElementById('reporter_phone').value || '-';
    document.getElementById('review-email').textContent = document.getElementById('reporter_email').value || '-';
    document.getElementById('review-address').textContent = document.getElementById('reporter_address').value || '-';
    
    // Get reporter relation
    const relationSelect = document.getElementById('reporter_relation');
    const selectedRelation = relationSelect.options[relationSelect.selectedIndex];
    document.getElementById('review-relation').textContent = selectedRelation.text || '-';
}

// Handle form submission with SweetAlert
document.getElementById('reportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading
    Swal.fire({
        title: 'Mengirim Laporan...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Submit form
    this.submit();
});

// Prevent form submission on enter key
document.getElementById('reportForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
    }
});

// Handle server-side validation errors
@if ($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        const errors = @json($errors->all());
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: errors.join('<br>'),
            confirmButtonText: 'OK'
        });
    });
@endif

// Handle success message from session
@if (session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
@endif

// Handle error message from session
@if (session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK'
        });
    });
@endif
</script>
@endsection