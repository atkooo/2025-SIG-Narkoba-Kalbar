<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CaseReportController;
use App\Http\Controllers\SuspectController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\TkpController;
use App\Http\Controllers\WizardController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\WilayahApiController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// root
Route::get('/', [HomeController::class, 'index']);

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes - moved outside dashboard prefix
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // API Wilayah - Protected
    Route::prefix('api/wilayah')->group(function () {
        Route::get('/provinces', [WilayahApiController::class, 'provinces'])->name('api.wilayah.provinces');
        Route::get('/regencies/{province}', [WilayahApiController::class, 'regencies'])->name('api.wilayah.regencies');
        Route::get('/districts/{regency}',  [WilayahApiController::class, 'districts'])->name('api.wilayah.districts');
        Route::get('/villages/{district}',  [WilayahApiController::class, 'villages'])->name('api.wilayah.villages');
    });

    // CRUD Kasus - Protected
    Route::resource('cases', CaseReportController::class)->parameters([
        'cases' => 'id_kasus'
    ]);

    // Nested: Tersangka per Kasus - Protected
    Route::prefix('cases/{id_kasus}')->group(function () {
        Route::get('suspects',        [SuspectController::class, 'index'])->name('cases.suspects.index');
        Route::get('suspects/create', [SuspectController::class, 'create'])->name('cases.suspects.create');
        Route::post('suspects',       [SuspectController::class, 'store'])->name('cases.suspects.store');
        Route::get('suspects/{id_tersangka}/edit', [SuspectController::class, 'edit'])->name('cases.suspects.edit');
        Route::put('suspects/{id_tersangka}',      [SuspectController::class, 'update'])->name('cases.suspects.update');
        Route::delete('suspects/{id_tersangka}',   [SuspectController::class, 'destroy'])->name('cases.suspects.destroy');

        // Barang Bukti
        Route::get('evidences',        [EvidenceController::class, 'index'])->name('cases.evidences.index');
        Route::get('evidences/create', [EvidenceController::class, 'create'])->name('cases.evidences.create');
        Route::post('evidences',       [EvidenceController::class, 'store'])->name('cases.evidences.store');
        Route::get('evidences/{id_barang_bukti}/edit', [EvidenceController::class, 'edit'])->name('cases.evidences.edit');
        Route::put('evidences/{id_barang_bukti}',      [EvidenceController::class, 'update'])->name('cases.evidences.update');
        Route::delete('evidences/{id_barang_bukti}',   [EvidenceController::class, 'destroy'])->name('cases.evidences.destroy');

        // TKP
        Route::get('tkp',        [TkpController::class, 'index'])->name('cases.tkp.index');
        Route::get('tkp/create', [TkpController::class, 'create'])->name('cases.tkp.create');
        Route::post('tkp',       [TkpController::class, 'store'])->name('cases.tkp.store');
        Route::get('tkp/{id_tkp}/edit', [TkpController::class, 'edit'])->name('cases.tkp.edit');
        Route::put('tkp/{id_tkp}',      [TkpController::class, 'update'])->name('cases.tkp.update');
        Route::delete('tkp/{id_tkp}',   [TkpController::class, 'destroy'])->name('cases.tkp.destroy');
        
        // Edit Related Cases
        Route::get('/edit-related',  [CaseReportController::class, 'editRelated'])->name('cases.edit-related');
        Route::put('/edit-related',  [CaseReportController::class, 'updateRelated'])->name('cases.update-related');
    });

    // Feed JSON untuk peta (MarkerCluster) - Protected
    Route::get('/map/feed', [TkpController::class, 'mapFeed'])->name('map.feed');

    // Wizard Multi-step - Protected
    Route::get('/wizard/start',          [WizardController::class, 'start'])->name('wizard.start');
    Route::get('/wizard/wilayah',        [WizardController::class, 'showWilayah'])->name('wizard.wilayah.show');
    Route::post('/wizard/wilayah',       [WizardController::class, 'storeWilayah'])->name('wizard.wilayah.store');

    Route::get('/wizard/tersangka',      [WizardController::class, 'showTersangka'])->name('wizard.tersangka.show');
    Route::post('/wizard/tersangka/add', [WizardController::class, 'addTersangka'])->name('wizard.tersangka.add');
    Route::post('/wizard/tersangka/next', [WizardController::class, 'nextFromTersangka'])->name('wizard.tersangka.next');

    Route::get('/wizard/barangbukti',      [WizardController::class, 'showBarangBukti'])->name('wizard.barangbukti.show');
    Route::post('/wizard/barangbukti/add', [WizardController::class, 'addBarangBukti'])->name('wizard.barangbukti.add');
    Route::post('/wizard/barangbukti/next', [WizardController::class, 'nextFromBarangBukti'])->name('wizard.barangbukti.next');

    Route::get('/wizard/tkp',          [WizardController::class, 'showTkp'])->name('wizard.tkp.show');
    Route::post('/wizard/tkp/add',     [WizardController::class, 'addTkp'])->name('wizard.tkp.add');
    Route::post('/wizard/tkp/handle',  [WizardController::class, 'handleTkp'])->name('wizard.tkp.handle');

    Route::post('/wizard/finish',      [WizardController::class, 'finish'])->name('wizard.finish');

    // Map and Export - Protected
    Route::get('/map', [MapController::class, 'index'])->name('map.index');

    Route::get('/export/tkp.csv',     [ExportController::class, 'tkpCsv'])->name('export.tkp.csv');
    Route::get('/export/tkp.geojson', [ExportController::class, 'tkpGeojson'])->name('export.tkp.geojson');
});
