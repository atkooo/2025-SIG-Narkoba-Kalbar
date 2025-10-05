# Report Data Seeder Documentation

## Overview
Seeder ini dibuat untuk mengisi database dengan data laporan yang terhubung dengan cases yang sudah ada. Seeder ini mencakup:

1. **ReportDataSeeder** - Membuat data laporan utama
2. **ReportFollowupSeeder** - Membuat data follow-up untuk laporan yang memerlukan informasi tambahan

## ReportDataSeeder

### Fitur Utama
- ✅ **Laporan Terkait Cases** - Membuat laporan yang dikaitkan dengan cases yang sudah ada
- ✅ **Laporan Standalone** - Membuat laporan publik yang tidak dikaitkan dengan cases
- ✅ **Status Beragam** - Laporan dengan berbagai status (pending, approved, rejected, need_info)
- ✅ **Tipe Laporan** - Laporan internal dan laporan masyarakat
- ✅ **Data Realistis** - Menggunakan template yang realistis untuk konten laporan

### Data yang Dibuat
- **Total Laporan**: 30 laporan
- **Laporan Terkait Cases**: 10 laporan
- **Laporan Standalone**: 20 laporan
- **Distribusi Status**:
  - 50% Approved
  - 30% Pending
  - 10% Rejected
  - 10% Need Info

### Template Laporan

#### Laporan Internal
- Laporan Investigasi Awal
- Laporan Pengembangan Kasus
- Laporan Penutupan Kasus
- Laporan Statistik Bulanan
- Laporan Evaluasi Operasi

#### Laporan Masyarakat
- Laporan Masyarakat tentang Dugaan Peredaran Narkotika
- Pengaduan Masyarakat terkait Aktivitas Mencurigakan
- Laporan Warga tentang Tempat Dugaan Produksi Narkotika
- Pengaduan tentang Penjualan Narkotika di Sekitar Sekolah
- Laporan Masyarakat tentang Konsumsi Narkotika di Tempat Umum

### Format Nomor Laporan
Format: `LAP-KALBAR-YYYY-MM-DD-XXXX`
Contoh: `LAP-KALBAR-2024-12-15-0001`

## ReportFollowupSeeder

### Fitur Utama
- ✅ **Follow-up untuk Laporan Need Info** - Membuat follow-up untuk laporan yang memerlukan informasi tambahan
- ✅ **Informasi Tambahan Realistis** - Menggunakan template yang realistis untuk informasi tambahan
- ✅ **Attachment Simulation** - Simulasi lampiran dokumen
- ✅ **Timeline Realistis** - Follow-up dibuat dengan timeline yang masuk akal

### Data yang Dibuat
- **Total Follow-up**: 2 follow-up
- **Laporan dengan Follow-up**: 2 laporan
- **Template Informasi**: 8 template berbeda untuk informasi tambahan

### Template Informasi Tambahan
- Informasi waktu kejadian dan saksi mata
- Detail lokasi dan koordinat GPS
- Foto bukti pendukung
- Identitas pelaku dan ciri-ciri fisik
- Modus operandi dan pola aktivitas
- Informasi kendaraan dan nomor polisi
- Informasi kontak untuk verifikasi
- Detail dampak dan korban

## Cara Menjalankan Seeder

### Menjalankan Semua Seeder
```bash
php artisan db:seed
```

### Menjalankan Seeder Tertentu
```bash
# Hanya ReportDataSeeder
php artisan db:seed --class=ReportDataSeeder

# Hanya ReportFollowupSeeder
php artisan db:seed --class=ReportFollowupSeeder
```

### Reset dan Seed Ulang
```bash
php artisan migrate:fresh --seed
```

## Relasi Data

### Report → Case
- Laporan dapat dikaitkan dengan case (case_id)
- Laporan dapat berdiri sendiri (case_id = null)

### Report → User (Reporter)
- Setiap laporan memiliki reporter
- Reporter dapat berupa user yang melaporkan case atau user lain

### Report → Location
- Setiap laporan dapat memiliki lokasi
- Lokasi dapat sama dengan lokasi case atau lokasi berbeda

### Report → User (Approver)
- Laporan yang approved memiliki approver
- Approver biasanya admin atau user dengan role admin

### ReportFollowup → Report
- Follow-up dikaitkan dengan laporan yang memerlukan informasi tambahan
- Satu laporan dapat memiliki multiple follow-up

### ReportFollowup → User (Submitter)
- Follow-up dibuat oleh user (biasanya reporter yang sama)

## Validasi Data

### Pre-requisites
Seeder akan memeriksa:
- ✅ Cases sudah ada (CaseDataSeeder)
- ✅ Users sudah ada (UserSeeder)
- ✅ Locations sudah ada (LocationSeeder)

### Error Handling
- Jika data prerequisite tidak ada, seeder akan memberikan warning
- Seeder akan berhenti dengan aman jika ada error

## Contoh Data yang Dibuat

### Laporan Internal
```php
[
    'case_id' => 1,
    'reporter_id' => 2,
    'report_type' => 'laporan_internal',
    'title' => 'Laporan Investigasi Awal',
    'report_content' => 'Laporan investigasi awal menunjukkan adanya indikasi kuat...',
    'status' => 'approved',
    'report_number' => 'LAP-KALBAR-2024-12-15-0001',
    'incident_datetime' => '2024-12-10 14:30:00',
    'location_id' => 1,
    'is_confidential' => false,
    'is_anonymous' => false,
    'approved_by' => 1,
    'approved_at' => '2024-12-12 10:00:00',
    'admin_notes' => 'Laporan telah diverifikasi dan disetujui...'
]
```

### Laporan Masyarakat
```php
[
    'case_id' => null,
    'reporter_id' => 5,
    'report_type' => 'laporan_masyarakat',
    'title' => 'Laporan Masyarakat tentang Dugaan Peredaran Narkotika',
    'report_content' => 'Saya sebagai warga masyarakat ingin melaporkan...',
    'status' => 'pending',
    'report_number' => 'LAP-KALBAR-2024-12-15-0002',
    'incident_datetime' => '2024-12-14 20:00:00',
    'location_id' => 3,
    'is_confidential' => true,
    'is_anonymous' => false
]
```

### Follow-up
```php
[
    'report_id' => 5,
    'additional_info' => 'Berdasarkan permintaan informasi tambahan, berikut adalah detail yang diminta: Waktu kejadian yang lebih spesifik adalah pada tanggal 15 Desember 2024 pukul 20:30. Saksi mata yang dapat dihubungi adalah Budi Santoso dengan nomor telepon 081234567890.',
    'submitted_at' => '2024-12-16 09:00:00',
    'submitted_by' => 5,
    'attachment' => 'foto_bukti_1.jpg'
]
```

## Testing Data

### Query untuk Testing
```php
// Total laporan
App\Models\Report::count()

// Laporan terkait cases
App\Models\Report::whereNotNull('case_id')->count()

// Laporan standalone
App\Models\Report::whereNull('case_id')->count()

// Cases dengan laporan
App\Models\CaseModel::has('reports')->count()

// Laporan dengan follow-up
App\Models\Report::has('followups')->count()

// Distribusi status
App\Models\Report::selectRaw('status, count(*) as count')->groupBy('status')->get()
```

## Maintenance

### Menambah Data Baru
1. Edit template di `ReportDataSeeder.php`
2. Jalankan seeder: `php artisan db:seed --class=ReportDataSeeder`

### Mengubah Distribusi Status
Edit array `$statusWeights` di `ReportDataSeeder.php`:
```php
$statusWeights = [30, 50, 10, 10]; // pending, approved, rejected, need_info
```

### Menambah Template Follow-up
Edit array `$additionalInfoTemplates` di `ReportFollowupSeeder.php`
