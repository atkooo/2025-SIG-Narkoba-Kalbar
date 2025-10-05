<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicMapController;
use App\Http\Controllers\Api\LocationController;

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

// Public API routes for map data
Route::prefix('public')->group(function () {
    Route::get('/cases.geojson', [PublicMapController::class, 'getCasesGeoJSON']);
    Route::get('/cases/stats', [PublicMapController::class, 'getCasesStats']);
});

// Location Master Data API routes 
Route::prefix('locations')->group(function () {
    // Get all provinces
    Route::get('/provinces', [LocationController::class, 'getProvinces']);
    
    // Get regencies by province ID
    Route::get('/regencies/{provinceId}', [LocationController::class, 'getRegenciesByProvince']);
    
    // Get districts by regency ID
    Route::get('/districts/{regencyId}', [LocationController::class, 'getDistrictsByRegency']);
    
    // Get locations by district ID
    Route::get('/villages/{districtId}', [LocationController::class, 'getLocationsByDistrict']);
    
    // Get single province by ID
    Route::get('/province/{provinceId}', [LocationController::class, 'getProvinceById']);
    
    // Get single regency by ID
    Route::get('/regency/{regencyId}', [LocationController::class, 'getRegencyById']);
    
    // Get single district by ID
    Route::get('/district/{districtId}', [LocationController::class, 'getDistrictById']);
    
    // Get single location by ID
    Route::get('/location/{locationId}', [LocationController::class, 'getLocationById']);
    
    // Search locations
    Route::get('/search', [LocationController::class, 'searchLocations']);
});
