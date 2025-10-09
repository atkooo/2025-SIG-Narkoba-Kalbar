<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\MapController;
use App\Http\Controllers\Public\ReportsController as PublicReportsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\CasesController;
use App\Http\Controllers\Dashboard\SuspectsController;
use App\Http\Controllers\Dashboard\EvidenceController;
use App\Http\Controllers\Dashboard\ReportsController;
use App\Http\Controllers\Dashboard\LocationsController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('public.about');
Route::get('/map', [MapController::class, 'index'])->name('public.map');
Route::get('/statistics', [App\Http\Controllers\Public\StatisticsController::class, 'index'])->name('public.statistics');
Route::get('/contact', [App\Http\Controllers\Public\ContactController::class, 'index'])->name('public.contact');

Route::get('/geojson/kalbar.geojson', function() {
    return response()->file(public_path('geojson/kalbar.geojson'));
})->name('geojson.kalbar');

Route::get('/api/public/map-data', [App\Http\Controllers\Api\PublicMapController::class, 'getMapData'])->name('public.map-data');
Route::get('/api/public/statistics-data', [App\Http\Controllers\Api\StatisticsController::class, 'index'])->name('public.statistics-data');

Route::middleware('auth')->prefix('reports')->group(function () {
    Route::get('/create', [PublicReportsController::class, 'create'])->name('public.reports.create');
    Route::post('/create', [PublicReportsController::class, 'store'])->name('public.reports.store');
    Route::post('/get-location-info', [PublicReportsController::class, 'getLocationInfo'])->name('public.reports.get-location-info');
    Route::get('/existing-locations', [PublicReportsController::class, 'getExistingLocations'])->name('public.reports.existing-locations');
    Route::get('/my-reports', [PublicReportsController::class, 'myReports'])->name('public.reports.my-reports');
    Route::get('/{id}', [PublicReportsController::class, 'show'])->name('public.reports.show');
    Route::post('/{id}/submit-additional-info', [PublicReportsController::class, 'submitAdditionalInfo'])->name('public.reports.submit-additional-info');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('public')->group(function () {
        Route::get('/profile', [App\Http\Controllers\Public\ProfileController::class, 'index'])->name('public.profile');
        Route::put('/profile/update', [App\Http\Controllers\Public\ProfileController::class, 'update'])->name('public.profile.update');
        Route::put('/profile/password', [App\Http\Controllers\Public\ProfileController::class, 'updatePassword'])->name('public.profile.password');
        Route::delete('/profile/image', [App\Http\Controllers\Public\ProfileController::class, 'deleteProfileImage'])->name('public.profile.image.delete');
    });
});

Route::middleware(['auth', 'role:admin,investigator,reporter,officer,super_admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::delete('/profile/image', [ProfileController::class, 'deleteProfileImage'])->name('profile.delete-image');

    Route::prefix('dashboard/cases')->middleware('permission:cases.view')->group(function () {
        Route::get('/', [CasesController::class, 'index'])->name('dashboard.cases.index');
        Route::get('/create', [CasesController::class, 'create'])->middleware('permission:cases.create')->name('dashboard.cases.create');
        Route::post('/', [CasesController::class, 'store'])->middleware('permission:cases.create')->name('dashboard.cases.store');
        Route::get('/export/pdf', [CasesController::class, 'export'])->name('dashboard.cases.export');
        Route::get('/{case}', [CasesController::class, 'show'])->name('dashboard.cases.show');
        Route::get('/{case}/edit', [CasesController::class, 'edit'])->middleware('permission:cases.edit')->name('dashboard.cases.edit');
        Route::put('/{case}', [CasesController::class, 'update'])->middleware('permission:cases.edit')->name('dashboard.cases.update');
        Route::delete('/{case}', [CasesController::class, 'destroy'])->middleware('permission:cases.delete')->name('dashboard.cases.destroy');
        Route::get('/{case}/pdf', [CasesController::class, 'generatePdf'])->name('dashboard.cases.pdf');
        Route::get('/{case}/map-data', [CasesController::class, 'getCaseMapData'])->name('dashboard.cases.map-data');
        Route::get('/{case}/update-evidence-suspects', [CasesController::class, 'updateEvidenceAndSuspects'])->middleware('permission:cases.edit')->name('dashboard.cases.update-evidence-suspects');
        Route::post('/{case}/update-evidence-suspects', [CasesController::class, 'storeEvidenceAndSuspects'])->middleware('permission:cases.edit')->name('dashboard.cases.store-evidence-suspects');
    });

    Route::prefix('dashboard/suspects')->middleware('permission:suspects.view')->group(function () {
        Route::get('/', [SuspectsController::class, 'index'])->name('dashboard.suspects.index');
        Route::get('/create', [SuspectsController::class, 'create'])->middleware('permission:suspects.create')->name('dashboard.suspects.create');
        Route::post('/', [SuspectsController::class, 'store'])->middleware('permission:suspects.create')->name('dashboard.suspects.store');
        Route::get('/{suspect}', [SuspectsController::class, 'show'])->name('dashboard.suspects.show');
        Route::get('/{suspect}/edit', [SuspectsController::class, 'edit'])->middleware('permission:suspects.edit')->name('dashboard.suspects.edit');
        Route::put('/{suspect}', [SuspectsController::class, 'update'])->middleware('permission:suspects.edit')->name('dashboard.suspects.update');
        Route::delete('/{suspect}', [SuspectsController::class, 'destroy'])->middleware('permission:suspects.delete')->name('dashboard.suspects.destroy');
        Route::get('/export/pdf', [SuspectsController::class, 'export'])->name('dashboard.suspects.export');
        Route::post('/bulk-action', [SuspectsController::class, 'bulkAction'])->middleware('permission:suspects.edit')->name('dashboard.suspects.bulk-action');
    });

    Route::prefix('dashboard/evidence')->middleware('permission:evidence.view')->group(function () {
        Route::get('/', [EvidenceController::class, 'index'])->name('dashboard.evidence.index');
        Route::get('/create', [EvidenceController::class, 'create'])->middleware('permission:evidence.create')->name('dashboard.evidence.create');
        Route::post('/', [EvidenceController::class, 'store'])->middleware('permission:evidence.create')->name('dashboard.evidence.store');
        Route::get('/{evidence}', [EvidenceController::class, 'show'])->name('dashboard.evidence.show');
        Route::get('/{evidence}/edit', [EvidenceController::class, 'edit'])->middleware('permission:evidence.edit')->name('dashboard.evidence.edit');
        Route::put('/{evidence}', [EvidenceController::class, 'update'])->middleware('permission:evidence.edit')->name('dashboard.evidence.update');
        Route::delete('/{evidence}', [EvidenceController::class, 'destroy'])->middleware('permission:evidence.delete')->name('dashboard.evidence.destroy');
        Route::get('/{evidence}/label', [EvidenceController::class, 'printLabel'])->name('dashboard.evidence.label');
        Route::get('/{evidence}/history', [EvidenceController::class, 'history'])->name('dashboard.evidence.history');
        Route::get('/export/pdf', [EvidenceController::class, 'export'])->name('dashboard.evidence.export');
        Route::post('/bulk-action', [EvidenceController::class, 'bulkAction'])->middleware('permission:evidence.edit')->name('dashboard.evidence.bulk-action');
    });

    Route::prefix('dashboard/reports')->middleware('permission:reports.view')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('dashboard.reports.index');
        Route::get('/create', [ReportsController::class, 'create'])->middleware('permission:reports.create')->name('dashboard.reports.create');
        Route::post('/', [ReportsController::class, 'store'])->middleware('permission:reports.create')->name('dashboard.reports.store');
        Route::get('/export/pdf', [ReportsController::class, 'export'])->name('dashboard.reports.export');
        Route::get('/tools/monthly', [ReportsController::class, 'generateMonthlyReport'])->name('dashboard.reports.monthly');
        Route::get('/{report}', [ReportsController::class, 'show'])->name('dashboard.reports.show');
        Route::get('/{report}/edit', [ReportsController::class, 'edit'])->middleware('permission:reports.edit')->name('dashboard.reports.edit');
        Route::put('/{report}', [ReportsController::class, 'update'])->middleware('permission:reports.edit')->name('dashboard.reports.update');
        Route::delete('/{report}', [ReportsController::class, 'destroy'])->middleware('permission:reports.delete')->name('dashboard.reports.destroy');
        Route::post('/{report}/approve', [ReportsController::class, 'approve'])->middleware('permission:reports.approve')->name('dashboard.reports.approve');
        Route::post('/{report}/reject', [ReportsController::class, 'reject'])->middleware('permission:reports.approve')->name('dashboard.reports.reject');
        Route::post('/{report}/request-info', [ReportsController::class, 'requestInfo'])->middleware('permission:reports.approve')->name('dashboard.reports.request-info');
        Route::post('/{report}/associate-case', [ReportsController::class, 'associateWithCase'])->middleware('permission:reports.edit')->name('dashboard.reports.associate-case');
        Route::post('/{report}/create-case', [ReportsController::class, 'createCaseFromReport'])->middleware('permission:reports.edit')->name('dashboard.reports.create-case');
        Route::get('/{report}/pdf', [ReportsController::class, 'generatePdf'])->name('dashboard.reports.pdf');
    });

    Route::prefix('dashboard/locations')->middleware('permission:locations.view')->group(function () {
        Route::get('/', [LocationsController::class, 'index'])->name('dashboard.locations.index');
        Route::get('/create', [LocationsController::class, 'create'])->middleware('permission:locations.create')->name('dashboard.locations.create');
        Route::post('/', [LocationsController::class, 'store'])->middleware('permission:locations.create')->name('dashboard.locations.store');
        Route::get('/{location}', [LocationsController::class, 'show'])->name('dashboard.locations.show');
        Route::get('/{location}/edit', [LocationsController::class, 'edit'])->middleware('permission:locations.edit')->name('dashboard.locations.edit');
        Route::put('/{location}', [LocationsController::class, 'update'])->middleware('permission:locations.edit')->name('dashboard.locations.update');
        Route::delete('/{location}', [LocationsController::class, 'destroy'])->middleware('permission:locations.delete')->name('dashboard.locations.destroy');

        Route::get('/api/existing-locations', [LocationsController::class, 'getExistingLocations'])->name('dashboard.locations.api.existing-locations');
        Route::post('/api/district-coordinates', [LocationsController::class, 'getDistrictCoordinates'])->name('dashboard.locations.api.district-coordinates');
    });

    Route::prefix('dashboard/roles')->middleware('permission:roles.view')->group(function () {
        Route::get('/', [App\Http\Controllers\Dashboard\RoleController::class, 'index'])->name('dashboard.roles.index');
        Route::get('/create', [App\Http\Controllers\Dashboard\RoleController::class, 'create'])->middleware('permission:roles.create')->name('dashboard.roles.create');
        Route::post('/', [App\Http\Controllers\Dashboard\RoleController::class, 'store'])->middleware('permission:roles.create')->name('dashboard.roles.store');
        Route::get('/{role}', [App\Http\Controllers\Dashboard\RoleController::class, 'show'])->name('dashboard.roles.show');
        Route::get('/{role}/edit', [App\Http\Controllers\Dashboard\RoleController::class, 'edit'])->middleware('permission:roles.edit')->name('dashboard.roles.edit');
        Route::put('/{role}', [App\Http\Controllers\Dashboard\RoleController::class, 'update'])->middleware('permission:roles.edit')->name('dashboard.roles.update');
        Route::delete('/{role}', [App\Http\Controllers\Dashboard\RoleController::class, 'destroy'])->middleware('permission:roles.delete')->name('dashboard.roles.destroy');
        Route::post('/{role}/toggle-status', [App\Http\Controllers\Dashboard\RoleController::class, 'toggleStatus'])->middleware('permission:roles.edit')->name('dashboard.roles.toggle-status');
    });

    Route::prefix('dashboard/permissions')->middleware('permission:permissions.view')->group(function () {
        Route::get('/', [App\Http\Controllers\Dashboard\PermissionController::class, 'index'])->name('dashboard.permissions.index');
        Route::get('/create', [App\Http\Controllers\Dashboard\PermissionController::class, 'create'])->middleware('permission:permissions.create')->name('dashboard.permissions.create');
        Route::post('/', [App\Http\Controllers\Dashboard\PermissionController::class, 'store'])->middleware('permission:permissions.create')->name('dashboard.permissions.store');
        Route::get('/{permission}', [App\Http\Controllers\Dashboard\PermissionController::class, 'show'])->name('dashboard.permissions.show');
        Route::get('/{permission}/edit', [App\Http\Controllers\Dashboard\PermissionController::class, 'edit'])->middleware('permission:permissions.edit')->name('dashboard.permissions.edit');
        Route::put('/{permission}', [App\Http\Controllers\Dashboard\PermissionController::class, 'update'])->middleware('permission:permissions.edit')->name('dashboard.permissions.update');
        Route::delete('/{permission}', [App\Http\Controllers\Dashboard\PermissionController::class, 'destroy'])->middleware('permission:permissions.delete')->name('dashboard.permissions.destroy');
        Route::post('/{permission}/toggle-status', [App\Http\Controllers\Dashboard\PermissionController::class, 'toggleStatus'])->middleware('permission:permissions.edit')->name('dashboard.permissions.toggle-status');
    });
});
