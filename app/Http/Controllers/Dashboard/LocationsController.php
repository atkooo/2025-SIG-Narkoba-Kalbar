<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationsController extends Controller
{
    public function index(Request $request)
    {
        // Load all locations with their relationships for DataTables
        $locations = Location::with('caseLocations.case')->orderBy('location_name', 'asc')->get();
        
        $stats = [
            'total' => Location::count(),
            'rumah' => Location::where('location_type', 'rumah')->count(),
            'kantor' => Location::where('location_type', 'kantor')->count(),
            'tempat_umum' => Location::where('location_type', 'tempat_umum')->count(),
            'lainnya' => Location::where('location_type', 'lainnya')->count(),
        ];

        $provinces = Location::distinct()->pluck('province')->filter()->sort()->values();

        return view('dashboard.locations.index', compact('locations', 'stats', 'provinces'));
    }

    public function create()
    {
        return view('dashboard.locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location_name' => 'required|string|max:100',
            'address' => 'required|string',
            'district' => 'required|string|max:100',
            'regency' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_type' => 'required|in:rumah,kantor,tempat_umum,lainnya',
            'selected_location_id' => 'nullable|exists:locations,location_id',
        ]);

        // Additional validation: Check if coordinates are within Kalimantan Barat
        if ($request->latitude && $request->longitude) {
            if (!$this->isWithinKalbarBounds($request->latitude, $request->longitude)) {
                return back()->withErrors([
                    'latitude' => 'Koordinat harus berada dalam wilayah Kalimantan Barat'
                ]);
            }
        }

        try {
            // Check if existing location was selected
            if ($request->selected_location_id) {
                $existingLocation = Location::findOrFail($request->selected_location_id);
                return redirect()->route('dashboard.locations.show', $existingLocation->location_id)
                    ->with('info', 'Menggunakan lokasi yang sudah ada: ' . $existingLocation->location_name);
            }

            // Check for duplicates by coordinates (within 100 meters)
            if ($request->latitude && $request->longitude) {
                $tolerance = 0.001; // approximately 100 meters
                
                $existingLocation = Location::whereBetween('latitude', [$request->latitude - $tolerance, $request->latitude + $tolerance])
                    ->whereBetween('longitude', [$request->longitude - $tolerance, $request->longitude + $tolerance])
                    ->where('location_name', $request->location_name)
                    ->first();
                
                if ($existingLocation) {
                    return redirect()->route('dashboard.locations.show', $existingLocation->location_id)
                        ->with('info', 'Lokasi dengan koordinat serupa sudah ada: ' . $existingLocation->location_name);
                }
            }

            // Create new location
            $location = Location::create([
                'location_name' => $request->location_name,
                'address' => $request->address,
                'district' => $request->district,
                'regency' => $request->regency,
                'province' => $request->province,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'location_type' => $request->location_type,
            ]);

            return redirect()->route('dashboard.locations.show', $location->location_id)
                ->with('success', ' Lokasi baru berhasil ditambahkan: ' . $location->location_name);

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
        $request->validate([
            'location_name' => 'required|string|max:100',
            'address' => 'required|string',
            'district' => 'required|string|max:100',
            'regency' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_type' => 'required|in:rumah,kantor,tempat_umum,lainnya',
        ]);

        try {
            $location->update($request->all());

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

    public function getByType(Request $request)
    {
        $type = $request->get('type');
        $validTypes = ['rumah', 'kantor', 'tempat_umum', 'lainnya'];
        
        if (!in_array($type, $validTypes)) {
            return response()->json(['error' => 'Invalid location type'], 400);
        }
        
        $locations = Location::where('location_type', $type)->get(['location_id', 'location_name', 'address']);
        
        return response()->json($locations);
    }

    /**
     * Get location information from coordinates for preview
     */
    public function getLocationInfo(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        try {
            $locationInfo = $this->getLocationFromCoordinates(
                $request->latitude, 
                $request->longitude
            );

            return response()->json([
                'success' => true,
                'data' => $locationInfo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendapatkan informasi lokasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get existing locations for map visualization
     */
    public function getExistingLocations(Request $request)
    {
        try {
            $locations = Location::select([
                'location_id',
                'location_name',
                'address',
                'latitude',
                'longitude',
                'location_type',
                'district',
                'regency',
                'province'
            ])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($location) {
                return [
                    'id' => $location->location_id,
                    'name' => $location->location_name,
                    'address' => $location->address,
                    'lat' => (float) $location->latitude,
                    'lng' => (float) $location->longitude,
                    'type' => $location->location_type,
                    'district' => $location->district,
                    'regency' => $location->regency,
                    'province' => $location->province,
                    'radius' => 100, // 100 meters radius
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
     * Get location information from coordinates using reverse geocoding
     */
    private function getLocationFromCoordinates($latitude, $longitude)
    {
        try {
            // Use Nominatim (OpenStreetMap) for reverse geocoding
            $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$latitude}&lon={$longitude}&zoom=18&addressdetails=1";
            
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => [
                        'User-Agent: NarcWatch-Kalbar/1.0'
                    ],
                    'timeout' => 10
                ]
            ]);
            
            $response = file_get_contents($url, false, $context);
            
            if ($response === false) {
                throw new \Exception('Failed to get location data from coordinates');
            }
            
            $data = json_decode($response, true);
            
            if (!$data || !isset($data['address'])) {
                throw new \Exception('Invalid response from geocoding service');
            }
            
            $address = $data['address'];
            
            // Extract location information
            $district = $this->extractLocationComponent($address, ['suburb', 'village', 'town', 'city_district']);
            $regency = $this->extractLocationComponent($address, ['city', 'municipality', 'county']);
            $province = $this->extractLocationComponent($address, ['state', 'province']);
            
            // Default to Kalimantan Barat if province not found or not in West Kalimantan
            if (!$province || !$this->isInWestKalimantan($province)) {
                $province = 'Kalimantan Barat';
            }
            
            // If regency not found, try to determine from coordinates
            if (!$regency || $regency === 'Tidak Diketahui') {
                $regency = $this->determineRegencyFromCoordinates($latitude, $longitude);
            }
            
            // If district not found, try to determine from coordinates
            if (!$district || $district === 'Tidak Diketahui') {
                $district = $this->determineDistrictFromCoordinates($latitude, $longitude);
            }
            
            return [
                'district' => $district ?: 'Tidak Diketahui',
                'regency' => $regency ?: 'Tidak Diketahui',
                'province' => $province
            ];
            
        } catch (\Exception $e) {
            \Log::warning('Reverse geocoding failed: ' . $e->getMessage());
            
            // Fallback: determine location from coordinates using predefined boundaries
            return [
                'district' => $this->determineDistrictFromCoordinates($latitude, $longitude),
                'regency' => $this->determineRegencyFromCoordinates($latitude, $longitude),
                'province' => 'Kalimantan Barat'
            ];
        }
    }
    
    /**
     * Extract location component from address array
     */
    private function extractLocationComponent($address, $keys)
    {
        foreach ($keys as $key) {
            if (isset($address[$key]) && !empty($address[$key])) {
                return $address[$key];
            }
        }
        return null;
    }
    
    /**
     * Check if the location is in West Kalimantan
     */
    private function isInWestKalimantan($province)
    {
        $westKalimantanNames = [
            'Kalimantan Barat',
            'West Kalimantan',
            'Kalbar'
        ];
        
        foreach ($westKalimantanNames as $name) {
            if (stripos($province, $name) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Determine regency from coordinates using predefined boundaries
     */
    private function determineRegencyFromCoordinates($latitude, $longitude)
    {
        // Approximate boundaries for regencies in West Kalimantan
        $regencyBoundaries = [
            'Kota Pontianak' => [
                'min_lat' => -0.2, 'max_lat' => 0.1,
                'min_lon' => 109.2, 'max_lon' => 109.5
            ],
            'Kota Singkawang' => [
                'min_lat' => 0.7, 'max_lat' => 1.0,
                'min_lon' => 108.8, 'max_lon' => 109.2
            ],
            'Kabupaten Kubu Raya' => [
                'min_lat' => -0.5, 'max_lat' => 0.2,
                'min_lon' => 109.0, 'max_lon' => 109.8
            ],
            'Kabupaten Mempawah' => [
                'min_lat' => 0.0, 'max_lat' => 0.5,
                'min_lon' => 108.8, 'max_lon' => 109.2
            ],
            'Kabupaten Sambas' => [
                'min_lat' => 0.5, 'max_lat' => 1.5,
                'min_lon' => 108.5, 'max_lon' => 109.5
            ],
            'Kabupaten Bengkayang' => [
                'min_lat' => 0.5, 'max_lat' => 1.2,
                'min_lon' => 108.8, 'max_lon' => 109.5
            ],
            'Kabupaten Landak' => [
                'min_lat' => 0.0, 'max_lat' => 0.8,
                'min_lon' => 109.2, 'max_lon' => 110.0
            ],
            'Kabupaten Sanggau' => [
                'min_lat' => 0.0, 'max_lat' => 1.0,
                'min_lon' => 109.5, 'max_lon' => 110.5
            ],
            'Kabupaten Sekadau' => [
                'min_lat' => -0.5, 'max_lat' => 0.5,
                'min_lon' => 110.0, 'max_lon' => 111.0
            ],
            'Kabupaten Sintang' => [
                'min_lat' => -0.5, 'max_lat' => 1.0,
                'min_lon' => 110.5, 'max_lon' => 112.0
            ],
            'Kabupaten Kapuas Hulu' => [
                'min_lat' => -1.0, 'max_lat' => 0.5,
                'min_lon' => 111.5, 'max_lon' => 113.5
            ],
            'Kabupaten Melawi' => [
                'min_lat' => -1.0, 'max_lat' => 0.0,
                'min_lon' => 110.5, 'max_lon' => 112.0
            ],
            'Kabupaten Ketapang' => [
                'min_lat' => -2.0, 'max_lat' => -0.5,
                'min_lon' => 109.5, 'max_lon' => 111.5
            ],
            'Kabupaten Kayong Utara' => [
                'min_lat' => -2.0, 'max_lat' => -1.0,
                'min_lon' => 109.5, 'max_lon' => 110.5
            ]
        ];
        
        foreach ($regencyBoundaries as $regency => $bounds) {
            if ($latitude >= $bounds['min_lat'] && $latitude <= $bounds['max_lat'] &&
                $longitude >= $bounds['min_lon'] && $longitude <= $bounds['max_lon']) {
                return $regency;
            }
        }
        
        return 'Tidak Diketahui';
    }
    
    /**
     * Determine district from coordinates (simplified version)
     */
    private function determineDistrictFromCoordinates($latitude, $longitude)
    {
        // For now, return the regency name as district
        // In a more sophisticated implementation, you could have district boundaries
        $regency = $this->determineRegencyFromCoordinates($latitude, $longitude);
        
        if ($regency === 'Kota Pontianak') {
            return 'Pontianak';
        } elseif ($regency === 'Kota Singkawang') {
            return 'Singkawang';
        } else {
            // For kabupaten, extract the name without "Kabupaten"
            return str_replace('Kabupaten ', '', $regency);
        }
    }

    /**
     * Check if coordinates are within Kalimantan Barat bounds
     */
    private function isWithinKalbarBounds($latitude, $longitude)
    {
        // Approximate bounds for Kalimantan Barat
        $kalbarBounds = [
            'north' => 1.5,     // Northernmost point
            'south' => -2.5,    // Southernmost point
            'east' => 115.0,    // Easternmost point
            'west' => 108.0     // Westernmost point
        ];
        
        return $latitude >= $kalbarBounds['south'] && 
               $latitude <= $kalbarBounds['north'] && 
               $longitude >= $kalbarBounds['west'] && 
               $longitude <= $kalbarBounds['east'];
    }
}
