<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Report;
use App\Models\ReportFollowup;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{
    public function create()
    {
        // Public reports don't need to select existing cases
        // Admin will handle case association and verification
        return view('public.reports.create');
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

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:5|max:100',
            'report_content' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB
            'incident_datetime' => 'required|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'detailed_address' => 'required|string|min:10',
            'is_confidential' => 'boolean',
            'is_anonymous' => 'boolean',
            'reporter_name' => 'required|string|max:255',
            'reporter_phone' => 'required|string|max:20',
            'reporter_email' => 'required|email|max:255',
            'reporter_address' => 'required|string',
            'reporter_relation' => 'required|in:witness,victim,family,neighbor,community,other',
            'selected_location_id' => 'nullable|exists:locations,location_id',
        ]);

        // Additional validation: Check if coordinates are within Kalimantan Barat
        if (!$this->isWithinKalbarBounds($request->latitude, $request->longitude)) {
            return back()->withErrors([
                'latitude' => 'Koordinat harus berada dalam wilayah Kalimantan Barat'
            ]);
        }

        try {
            DB::beginTransaction();

            // Generate report number
            $reportNumber = $this->generateReportNumber();

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('report_attachments', 'public');
            }

            // Handle location selection
            if ($request->selected_location_id) {
                // Use existing location
                $location = Location::findOrFail($request->selected_location_id);
            } else {
                // Create or find location based on coordinates
                $location = $this->createOrFindLocation(
                    $request->latitude,
                    $request->longitude,
                    $request->detailed_address
                );
            }

            // Create report without case_id - admin will handle case association
            $report = Report::create([
                'case_id' => null, // No case association required
                'reporter_id' => auth()->id(),
                'report_type' => 'laporan_masyarakat', // Default untuk laporan masyarakat
                'title' => $request->title,
                'report_content' => $request->report_content,
                'attachment' => $attachmentPath,
                'submitted_at' => now(),
                'status' => 'pending',
                'report_number' => $reportNumber,
                'incident_datetime' => $request->incident_datetime,
                'location_id' => $location->location_id,
                'is_confidential' => $request->boolean('is_confidential'),
                'is_anonymous' => $request->boolean('is_anonymous'),
            ]);

            // Store reporter information in session or create a separate table if needed
            // For now, we'll store it in the report content as additional info
            $additionalInfo = [
                'reporter_name' => $request->reporter_name,
                'reporter_phone' => $request->reporter_phone,
                'reporter_email' => $request->reporter_email,
                'reporter_address' => $request->reporter_address,
                'reporter_relation' => $request->reporter_relation,
            ];

            $report->update([
                'report_content' => $report->report_content . "\n\n--- INFORMASI PELAPOR ---\n" . 
                    "Nama: " . $request->reporter_name . "\n" .
                    "Telepon: " . $request->reporter_phone . "\n" .
                    "Email: " . $request->reporter_email . "\n" .
                    "Alamat: " . $request->reporter_address . "\n" .
                    "Hubungan: " . $request->reporter_relation
            ]);

            DB::commit();

            return redirect()->route('public.reports.my-reports')
                ->with('success', 'Laporan berhasil disubmit dengan nomor laporan: ' . $reportNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log the error for debugging
            \Log::error('Error creating report: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Only delete attachment if it was created
            if (isset($attachmentPath) && $attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan laporan: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate unique report number with informative format
     * Format: LAP-KALBAR-YYYY-MM-DD-XXXX
     * Example: LAP-KALBAR-2025-01-15-0001
     */
    private function generateReportNumber()
    {
        $year = date('Y');
        $month = date('m');
        $day = date('d');
        
        try {
            // Get the last report number for this date
            $datePrefix = "LAP-KALBAR-{$year}-{$month}-{$day}";
            $lastReport = Report::where('report_number', 'like', "{$datePrefix}%")
                ->orderBy('report_number', 'desc')
                ->first();
            
            if ($lastReport && $lastReport->report_number) {
                // Extract the sequence number and increment
                $lastNumber = (int) substr($lastReport->report_number, -4);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
            
            return "{$datePrefix}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            // Fallback if there's any database error
            \Log::error('Error generating report number: ' . $e->getMessage());
            return "LAP-KALBAR-{$year}-{$month}-{$day}-0001";
        }
    }

    /**
     * Create or find location based on coordinates
     */
    private function createOrFindLocation($latitude, $longitude, $detailedAddress)
    {
        // Extract location name from address (first part before comma or first 50 chars)
        $locationName = $this->extractLocationName($detailedAddress);
        
        // First check if location already exists by unique constraint (location_name + address)
        $existingLocation = Location::where('location_name', $locationName)
            ->where('address', $detailedAddress)
            ->first();
        
        if ($existingLocation) {
            return $existingLocation;
        }
        
        // Check if location already exists within 100 meters (approximately 0.001 degrees)
        $tolerance = 0.001;
        
        $existingLocation = Location::whereBetween('latitude', [$latitude - $tolerance, $latitude + $tolerance])
            ->whereBetween('longitude', [$longitude - $tolerance, $longitude + $tolerance])
            ->first();
        
        if ($existingLocation) {
            return $existingLocation;
        }

        $locationInfo = $this->getLocationFromCoordinates($latitude, $longitude);
        
        return Location::create([
            'location_name' => $locationName,
            'address' => $detailedAddress,
            'district' => $locationInfo['district'],
            'regency' => $locationInfo['regency'],
            'province' => $locationInfo['province'],
            'latitude' => $latitude,
            'longitude' => $longitude,
            'location_type' => 'tempat_kejadian',
        ]);
    }

    /**
     * Extract location name from detailed address
     */
    private function extractLocationName($address)
    {
        // Take first part before comma, or first 50 characters
        $parts = explode(',', $address);
        $name = trim($parts[0]);
        
        if (strlen($name) > 50) {
            $name = substr($name, 0, 47) . '...';
        }
        
        return $name ?: 'Lokasi Kejadian';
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

    public function myReports()
    {
        // Get all reports created by the authenticated user
        $reports = Report::with(['case', 'approver', 'location'])
            ->where('reporter_id', auth()->id())
            ->orderBy('submitted_at', 'desc')
            ->get();

        // Get statistics for the user's reports
        $stats = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', 'pending')->count(),
            'approved' => $reports->where('status', 'approved')->count(),
            'rejected' => $reports->where('status', 'rejected')->count(),
            'need_info' => $reports->where('status', 'need_info')->count(),
        ];

        return view('public.reports.my-reports', compact('reports', 'stats'));
    }

    public function show($id)
    {
        // Get report that belongs to the authenticated user
        $report = Report::with(['case', 'approver', 'followups.submitter', 'location'])
            ->where('report_id', $id)
            ->where('reporter_id', auth()->id())
            ->firstOrFail();

        return view('public.reports.show', compact('report'));
    }

    /**
     * Submit additional information for report that needs more info
     */
    public function submitAdditionalInfo(Request $request, $id)
    {
        $report = Report::where('report_id', $id)
            ->where('reporter_id', auth()->id())
            ->where('status', 'need_info')
            ->firstOrFail();

        $request->validate([
            'additional_info' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('report_followups', 'public');
            }

            // Create a new follow-up record
            ReportFollowup::create([
                'report_id' => $report->report_id,
                'additional_info' => $request->additional_info,
                'attachment' => $attachmentPath,
                'submitted_at' => now(),
                'submitted_by' => auth()->id(),
            ]);

            // Update report status back to pending for admin review
            $report->update([
                'status' => 'pending',
                'requested_info' => null,
                'info_requested_at' => null,
            ]);

            DB::commit();

            return redirect()->route('public.reports.show', $report->report_id)
                ->with('success', 'Informasi tambahan berhasil disubmit dan menunggu review admin');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan informasi: ' . $e->getMessage()]);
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
