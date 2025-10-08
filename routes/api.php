<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicMapController;
use App\Http\Controllers\Api\CasesController;
use App\Http\Controllers\Api\SuspectsController;
use App\Http\Controllers\Api\EvidenceController;
use App\Http\Controllers\Api\ReportsController;
use App\Http\Controllers\Api\LocationsController;
use App\Http\Controllers\Api\StatisticsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('cases/export', [CasesController::class, 'export'])->name('api.cases.export');
    Route::apiResource('cases', CasesController::class)->names([
        'index' => 'api.cases.index',
        'show' => 'api.cases.show',
        'store' => 'api.cases.store',
        'update' => 'api.cases.update',
        'destroy' => 'api.cases.destroy'
    ]);
    Route::apiResource('suspects', SuspectsController::class)->names([
        'index' => 'api.suspects.index',
        'show' => 'api.suspects.show',
        'store' => 'api.suspects.store',
        'update' => 'api.suspects.update',
        'destroy' => 'api.suspects.destroy'
    ]);
    Route::apiResource('evidence', EvidenceController::class)->names([
        'index' => 'api.evidence.index',
        'show' => 'api.evidence.show',
        'store' => 'api.evidence.store',
        'update' => 'api.evidence.update',
        'destroy' => 'api.evidence.destroy'
    ]);
    Route::apiResource('reports', ReportsController::class)->names([
        'index' => 'api.reports.index',
        'show' => 'api.reports.show',
        'store' => 'api.reports.store',
        'update' => 'api.reports.update',
        'destroy' => 'api.reports.destroy'
    ]);
    Route::apiResource('locations', LocationsController::class)->names([
        'index' => 'api.locations.index',
        'show' => 'api.locations.show',
        'store' => 'api.locations.store',
        'update' => 'api.locations.update',
        'destroy' => 'api.locations.destroy'
    ]);
    Route::get('statistics', [StatisticsController::class, 'index'])->name('api.statistics');
});

// Public API routes
Route::prefix('public')->group(function () {
    Route::get('/cases.geojson', [PublicMapController::class, 'getCasesGeoJSON']);
    Route::get('/cases/stats', [PublicMapController::class, 'getCasesStats']);
});

