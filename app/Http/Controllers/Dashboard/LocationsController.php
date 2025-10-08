<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationsController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with('caseLocations.case')->orderBy('location_name', 'asc');
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('location_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('regency', 'like', "%{$search}%");
            });
        }
        
        // Filter by regency
        if ($request->filled('regency')) {
            $query->where('regency', $request->regency);
        }
        
        $locations = $query->get();
        
        $stats = [
            'total' => Location::count(),
            'with_coordinates' => Location::whereNotNull('latitude')->whereNotNull('longitude')->count(),
        ];

        
        $regencies = $this->getRegenciesFromAPI();

        return view('dashboard.locations.index', compact('locations', 'stats', 'regencies'));
    }

    public function create()
    {
        return view('dashboard.locations.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->getValidationRules());

        try {
            $location = Location::create($request->only([
                'location_name', 'address', 'district', 'regency', 'province', 'latitude', 'longitude'
            ]));

            return redirect()->route('dashboard.locations.show', $location->location_id)
                ->with('success', 'Lokasi baru berhasil ditambahkan: ' . $location->location_name);

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan lokasi: ' . $e->getMessage()]);
        }
    }

    public function show(Location $location)
    {
        $location->load(['caseLocations.case.reporter', 'caseLocations.case.handler']);
        
        return view('dashboard.locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        return view('dashboard.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $request->validate($this->getValidationRules());

        try {
            $location->update($request->only([
                'location_name', 'address', 'district', 'regency', 'province', 'latitude', 'longitude'
            ]));

            return redirect()->route('dashboard.locations.show', $location->location_id)
                ->with('success', 'Lokasi berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui lokasi: ' . $e->getMessage()]);
        }
    }

    public function destroy(Location $location)
    {
        try {
            $locationName = $location->location_name;
            $location->delete();

            return redirect()->route('dashboard.locations.index')
                ->with('success', 'Lokasi ' . $locationName . ' berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus lokasi: ' . $e->getMessage()]);
        }
    }

    /**
     * Get existing locations for map visualization
     * GET /dashboard/locations/api/existing-locations?exclude={location_id}
     */
    public function getExistingLocations(Request $request)
    {
        try {
            $query = Location::select([
                'location_id',
                'location_name',
                'address',
                'latitude',
                'longitude',
                'district',
                'regency',
                'province'
            ])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');
            
            
            if ($request->has('exclude') && $request->exclude) {
                $query->where('location_id', '!=', $request->exclude);
            }
            
            $locations = $query->get()
                ->map(function ($location) {
                    return [
                        'id' => $location->location_id,
                        'name' => $location->location_name,
                        'address' => $location->address,
                        'lat' => (float) $location->latitude,
                        'lng' => (float) $location->longitude,
                        'district' => $location->district,
                        'regency' => $location->regency,
                        'province' => $location->province,
                        'radius' => 100, 
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $locations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data lokasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get district coordinates by ID
     */
    public function getDistrictCoordinates(Request $request)
    {
        $request->validate([
            'district_id' => 'required|string'
        ]);

        try {
            $districtId = $request->district_id;
            
            
            $geojsonPath = public_path('geojson/kalbar.geojson');
            $geojsonData = json_decode(file_get_contents($geojsonPath), true);
            
            
            
            $regencyId = substr($districtId, 0, 4); 
            
            
            $districtFeature = null;
            foreach ($geojsonData['features'] as $feature) {
                if (isset($feature['properties']['CC_2']) && $feature['properties']['CC_2'] === $regencyId) {
                    $districtFeature = $feature;
                    break;
                }
            }
            
            if ($districtFeature) {
                
                $geometry = $districtFeature['geometry'];
                $coordinates = $this->calculateCentroid($geometry);
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'district_id' => $districtId,
                        'district_name' => $districtFeature['properties']['NAME_2'] . ' (Regency)',
                        'latitude' => $coordinates['lat'],
                        'longitude' => $coordinates['lng']
                    ]
                ]);
            }
            
            
            return response()->json([
                'success' => true,
                'data' => [
                    'district_id' => $districtId,
                    'district_name' => 'Unknown',
                    'latitude' => -0.0263,
                    'longitude' => 109.3425
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendapatkan koordinat kecamatan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function calculateCentroid($geometry)
    {
        if ($geometry['type'] === 'MultiPolygon') {
            $allCoords = [];
            foreach ($geometry['coordinates'] as $polygon) {
                foreach ($polygon as $ring) {
                    foreach ($ring as $coord) {
                        $allCoords[] = $coord;
                    }
                }
            }
        } else {
            $allCoords = [];
            foreach ($geometry['coordinates'] as $ring) {
                foreach ($ring as $coord) {
                    $allCoords[] = $coord;
                }
            }
        }
        
        
        $sumLat = 0;
        $sumLng = 0;
        $count = count($allCoords);
        
        foreach ($allCoords as $coord) {
            $sumLng += $coord[0]; 
            $sumLat += $coord[1]; 
        }
        
        return [
            'lat' => $sumLat / $count,
            'lng' => $sumLng / $count
        ];
    }
    
    /**
     * Get validation rules for location
     */
    private function getValidationRules(): array
    {
        return [
            'location_name' => 'required|string|max:100',
            'address' => 'required|string',
            'district' => 'required|string|max:100',
            'regency' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ];
    }
    
    /**
     * Get regencies from API Wilayah Indonesia for Kalimantan Barat
     * Source: https://atkooo.github.io/api-wilayah-indonesia/
     */
    private function getRegenciesFromAPI(): array
    {
        try {
            // API untuk mendapatkan kabupaten/kota di Kalimantan Barat (ID provinsi: 61)
            $apiUrl = 'https://atkooo.github.io/api-wilayah-indonesia/api/regencies/61.json';
            $response = file_get_contents($apiUrl);
            
            if ($response === false) {
                // Fallback ke data lokal jika API tidak tersedia
                return Location::distinct()->pluck('regency')->filter()->sort()->values()->toArray();
            }
            
            $regencies = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                // Fallback ke data lokal jika response tidak valid
                return Location::distinct()->pluck('regency')->filter()->sort()->values()->toArray();
            }
            
            // API Wilayah Indonesia mengembalikan struktur {"value": [{"id": "xxx", "name": "yyy"}]}
            if (is_array($regencies) && isset($regencies['value']) && is_array($regencies['value'])) {
                return array_map(function($regency) {
                    return $regency['name'];
                }, $regencies['value']);
            }
            
            // Fallback jika format tidak sesuai
            return Location::distinct()->pluck('regency')->filter()->sort()->values()->toArray();
            
        } catch (\Exception $e) {
            // Fallback ke data lokal jika terjadi error
            return Location::distinct()->pluck('regency')->filter()->sort()->values()->toArray();
        }
    }
}
