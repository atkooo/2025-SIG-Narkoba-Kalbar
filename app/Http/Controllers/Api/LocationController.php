<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    /**
     * Get all provinces
     * GET /api/locations/provinces
     */
    public function getProvinces(): JsonResponse
    {
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get()
            ->map(function ($item, $index) {
                return [
                    'id' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'name' => $item->province
                ];
            });

        return response()->json($provinces);
    }

    /**
     * Get all regencies/cities by province
     * GET /api/locations/regencies/{provinceId}
     */
    public function getRegenciesByProvince(Request $request, string $provinceId): JsonResponse
    {
        // Get province name by ID
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $provinceName = $provinces[$provinceIndex]->province;

        $regencies = Location::select('regency')
            ->where('province', $provinceName)
            ->distinct()
            ->orderBy('regency')
            ->get()
            ->map(function ($item, $index) use ($provinceId) {
                return [
                    'id' => $provinceId . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'province_id' => $provinceId,
                    'name' => $item->regency
                ];
            });

        return response()->json($regencies);
    }

    /**
     * Get all districts by regency
     * GET /api/locations/districts/{regencyId}
     */
    public function getDistrictsByRegency(Request $request, string $regencyId): JsonResponse
    {
        // Extract province ID and regency index from regency ID
        $provinceId = substr($regencyId, 0, 2);
        $regencyIndex = (int) substr($regencyId, 2) - 1;

        // Get province name
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $provinceName = $provinces[$provinceIndex]->province;

        // Get regencies for this province
        $regencies = Location::select('regency')
            ->where('province', $provinceName)
            ->distinct()
            ->orderBy('regency')
            ->get();

        if (!isset($regencies[$regencyIndex])) {
            return response()->json(['error' => 'Regency not found'], 404);
        }

        $regencyName = $regencies[$regencyIndex]->regency;

        $districts = Location::select('district')
            ->where('province', $provinceName)
            ->where('regency', $regencyName)
            ->distinct()
            ->orderBy('district')
            ->get()
            ->map(function ($item, $index) use ($regencyId) {
                return [
                    'id' => $regencyId . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                    'regency_id' => $regencyId,
                    'name' => $item->district
                ];
            });

        return response()->json($districts);
    }

    /**
     * Get all locations by district
     * GET /api/locations/villages/{districtId}
     */
    public function getLocationsByDistrict(Request $request, string $districtId): JsonResponse
    {
        // Extract province ID, regency index, and district index from district ID
        $provinceId = substr($districtId, 0, 2);
        $regencyIndex = (int) substr($districtId, 2, 2) - 1;
        $districtIndex = (int) substr($districtId, 4) - 1;

        // Get province name
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $provinceName = $provinces[$provinceIndex]->province;

        // Get regencies for this province
        $regencies = Location::select('regency')
            ->where('province', $provinceName)
            ->distinct()
            ->orderBy('regency')
            ->get();

        if (!isset($regencies[$regencyIndex])) {
            return response()->json(['error' => 'Regency not found'], 404);
        }

        $regencyName = $regencies[$regencyIndex]->regency;

        // Get districts for this regency
        $districts = Location::select('district')
            ->where('province', $provinceName)
            ->where('regency', $regencyName)
            ->distinct()
            ->orderBy('district')
            ->get();

        if (!isset($districts[$districtIndex])) {
            return response()->json(['error' => 'District not found'], 404);
        }

        $districtName = $districts[$districtIndex]->district;

        $locations = Location::select('location_id', 'location_name', 'address', 'latitude', 'longitude')
            ->where('province', $provinceName)
            ->where('regency', $regencyName)
            ->where('district', $districtName)
            ->orderBy('location_name')
            ->get()
            ->map(function ($item, $index) use ($districtId) {
                return [
                    'id' => $districtId . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                    'district_id' => $districtId,
                    'name' => $item->location_name,
                    'address' => $item->address,
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude
                ];
            });

        return response()->json($locations);
    }

    /**
     * Get province by ID
     * GET /api/locations/province/{provinceId}
     */
    public function getProvinceById(string $provinceId): JsonResponse
    {
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $province = [
            'id' => $provinceId,
            'name' => $provinces[$provinceIndex]->province
        ];

        return response()->json($province);
    }

    /**
     * Get regency by ID
     * GET /api/locations/regency/{regencyId}
     */
    public function getRegencyById(string $regencyId): JsonResponse
    {
        // Extract province ID and regency index from regency ID
        $provinceId = substr($regencyId, 0, 2);
        $regencyIndex = (int) substr($regencyId, 2) - 1;

        // Get province name
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $provinceName = $provinces[$provinceIndex]->province;

        // Get regencies for this province
        $regencies = Location::select('regency')
            ->where('province', $provinceName)
            ->distinct()
            ->orderBy('regency')
            ->get();

        if (!isset($regencies[$regencyIndex])) {
            return response()->json(['error' => 'Regency not found'], 404);
        }

        $regency = [
            'id' => $regencyId,
            'province_id' => $provinceId,
            'name' => $regencies[$regencyIndex]->regency
        ];

        return response()->json($regency);
    }

    /**
     * Get district by ID
     * GET /api/locations/district/{districtId}
     */
    public function getDistrictById(string $districtId): JsonResponse
    {
        // Extract province ID, regency index, and district index from district ID
        $provinceId = substr($districtId, 0, 2);
        $regencyIndex = (int) substr($districtId, 2, 2) - 1;
        $districtIndex = (int) substr($districtId, 4) - 1;

        // Get province name
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $provinceName = $provinces[$provinceIndex]->province;

        // Get regencies for this province
        $regencies = Location::select('regency')
            ->where('province', $provinceName)
            ->distinct()
            ->orderBy('regency')
            ->get();

        if (!isset($regencies[$regencyIndex])) {
            return response()->json(['error' => 'Regency not found'], 404);
        }

        $regencyName = $regencies[$regencyIndex]->regency;

        // Get districts for this regency
        $districts = Location::select('district')
            ->where('province', $provinceName)
            ->where('regency', $regencyName)
            ->distinct()
            ->orderBy('district')
            ->get();

        if (!isset($districts[$districtIndex])) {
            return response()->json(['error' => 'District not found'], 404);
        }

        $district = [
            'id' => $districtId,
            'regency_id' => substr($districtId, 0, 4),
            'name' => $districts[$districtIndex]->district
        ];

        return response()->json($district);
    }

    /**
     * Get location by ID
     * GET /api/locations/location/{locationId}
     */
    public function getLocationById(string $locationId): JsonResponse
    {
        // Extract province ID, regency index, district index, and location index from location ID
        $provinceId = substr($locationId, 0, 2);
        $regencyIndex = (int) substr($locationId, 2, 2) - 1;
        $districtIndex = (int) substr($locationId, 4, 3) - 1;
        $locationIndex = (int) substr($locationId, 7) - 1;

        // Get province name
        $provinces = Location::select('province')
            ->distinct()
            ->orderBy('province')
            ->get();
        
        $provinceIndex = (int) $provinceId - 1;
        if (!isset($provinces[$provinceIndex])) {
            return response()->json(['error' => 'Province not found'], 404);
        }

        $provinceName = $provinces[$provinceIndex]->province;

        // Get regencies for this province
        $regencies = Location::select('regency')
            ->where('province', $provinceName)
            ->distinct()
            ->orderBy('regency')
            ->get();

        if (!isset($regencies[$regencyIndex])) {
            return response()->json(['error' => 'Regency not found'], 404);
        }

        $regencyName = $regencies[$regencyIndex]->regency;

        // Get districts for this regency
        $districts = Location::select('district')
            ->where('province', $provinceName)
            ->where('regency', $regencyName)
            ->distinct()
            ->orderBy('district')
            ->get();

        if (!isset($districts[$districtIndex])) {
            return response()->json(['error' => 'District not found'], 404);
        }

        $districtName = $districts[$districtIndex]->district;

        // Get locations for this district
        $locations = Location::select('location_id', 'location_name', 'address', 'latitude', 'longitude')
            ->where('province', $provinceName)
            ->where('regency', $regencyName)
            ->where('district', $districtName)
            ->orderBy('location_name')
            ->get();

        if (!isset($locations[$locationIndex])) {
            return response()->json(['error' => 'Location not found'], 404);
        }

        $location = $locations[$locationIndex];

        $locationData = [
            'id' => $locationId,
            'district_id' => substr($locationId, 0, 7),
            'name' => $location->location_name,
            'address' => $location->address,
            'latitude' => $location->latitude,
            'longitude' => $location->longitude
        ];

        return response()->json($locationData);
    }

    /**
     * Search locations by name
     * GET /api/locations/search?q={query}
     */
    public function searchLocations(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json(['error' => 'Query parameter is required'], 400);
        }

        $locations = Location::where('location_name', 'LIKE', "%{$query}%")
            ->orWhere('address', 'LIKE', "%{$query}%")
            ->orWhere('district', 'LIKE', "%{$query}%")
            ->orWhere('regency', 'LIKE', "%{$query}%")
            ->orWhere('province', 'LIKE', "%{$query}%")
            ->select('location_id', 'location_name', 'address', 'district', 'regency', 'province', 'latitude', 'longitude')
            ->orderBy('location_name')
            ->limit(50)
            ->get();

        return response()->json($locations);
    }
}
