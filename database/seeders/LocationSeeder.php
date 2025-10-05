<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = public_path('data/Data 2020-2025.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Reading CSV file...');
        $locations = $this->parseCsvLocations($csvPath);
        
        $this->command->info('Found ' . count($locations) . ' unique locations');
        
        foreach ($locations as $locationData) {
            // Check if location already exists with same name and address
            $existingLocation = Location::where('location_name', $locationData['location_name'])
                ->where('address', $locationData['address'])
                ->first();
            
            if (!$existingLocation) {
                Location::create($locationData);
            } else {
                // Update existing location with new coordinates if they're different
                if ($locationData['latitude'] && $locationData['longitude']) {
                    $existingLocation->update([
                        'latitude' => $locationData['latitude'],
                        'longitude' => $locationData['longitude']
                    ]);
                }
            }
        }
        
        $this->command->info('Location seeding completed successfully!');
    }

    /**
     * Parse CSV file and extract unique locations
     */
    private function parseCsvLocations(string $csvPath): array
    {
        $locations = [];
        $handle = fopen($csvPath, 'r');
        
        if (!$handle) {
            throw new \Exception('Could not open CSV file');
        }

        // Skip header rows
        fgetcsv($handle); // Skip first header
        fgetcsv($handle); // Skip second header
        fgetcsv($handle); // Skip year row

        while (($row = fgetcsv($handle)) !== false) {
            // Skip empty rows or year rows (but allow rows with empty first column if they have TKP data)
            if (empty($row[0]) && empty($row[3])) {
                continue;
            }
            
            // Skip year rows (rows that start with a year like "2020", "2021", etc.)
            if (is_numeric($row[0]) && strlen($row[0]) == 4) {
                continue;
            }

            $tkp = trim($row[3] ?? ''); // TKP column
            $latitude = $row[10] ?? null; // Lat column
            $longitude = $row[11] ?? null; // Lng column

            // Skip if TKP is empty
            if (empty($tkp)) {
                continue;
            }

            // Clean and parse location data
            $locationData = $this->parseLocationString($tkp, $latitude, $longitude);
            
            if ($locationData) {
                // Use address as unique key since it's more specific
                $key = $locationData['address'];
                $locations[$key] = $locationData;
            }
        }

        fclose($handle);
        return array_values($locations);
    }

    /**
     * Parse location string and extract structured data
     */
    private function parseLocationString(string $tkp, ?string $latitude, ?string $longitude): ?array
    {
        // Clean the TKP string
        $tkp = trim($tkp);
        $tkp = preg_replace('/\s+/', ' ', $tkp); // Remove extra spaces
        
        // Extract location components
        $locationName = $this->extractLocationName($tkp);
        $address = $tkp;
        
        // Extract administrative divisions
        $district = $this->extractDistrict($tkp);
        $regency = $this->extractRegency($tkp);
        $province = $this->extractProvince($tkp);

        // Clean coordinates
        $lat = $this->cleanCoordinate($latitude);
        $lng = $this->cleanCoordinate($longitude);

        return [
            'location_name' => $locationName,
            'address' => $address,
            'district' => $district,
            'regency' => $regency,
            'province' => $province,
            'latitude' => $lat,
            'longitude' => $lng,
        ];
    }

    /**
     * Extract location name from TKP string
     */
    private function extractLocationName(string $tkp): string
    {
        // Common patterns for location names - more specific patterns first
        $patterns = [
            '/Hotel\s+([^,]+)/i',
            '/Lapas\s+([^,]+)/i',
            '/Rutan\s+([^,]+)/i',
            '/Masjid\s+([^,]+)/i',
            '/Vihara\s+([^,]+)/i',
            '/Kuil\s+([^,]+)/i',
            '/Kantor\s+([^,]+)/i',
            '/Gudang\s+([^,]+)/i',
            '/Toko\s+([^,]+)/i',
            '/Rumah\s+([^,]+)/i',
            '/Agen\s+([^,]+)/i',
            '/Jl\.\s+([^,]+)/i',
            '/Gg\.\s+([^,]+)/i',
            '/Desa\s+([^,]+)/i',
            '/Kel\.\s+([^,]+)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $tkp, $matches)) {
                $name = trim($matches[1]);
                // Clean up the name - remove extra spaces and limit length
                $name = preg_replace('/\s+/', ' ', $name);
                return substr($name, 0, 100); // Limit to 100 characters
            }
        }

        // If no pattern matches, take the first part before comma
        $parts = explode(',', $tkp);
        $name = trim($parts[0]);
        $name = preg_replace('/\s+/', ' ', $name);
        return substr($name, 0, 100); // Limit to 100 characters
    }

    /**
     * Extract district from TKP string
     */
    private function extractDistrict(string $tkp): string
    {
        if (preg_match('/Kec\.\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }
        
        if (preg_match('/Kecamatan\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }

        return '';
    }

    /**
     * Extract regency from TKP string
     */
    private function extractRegency(string $tkp): string
    {
        if (preg_match('/Kab\.\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }
        
        if (preg_match('/Kota\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }
        
        if (preg_match('/Kabupaten\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }

        return '';
    }

    /**
     * Extract province from TKP string
     */
    private function extractProvince(string $tkp): string
    {
        if (preg_match('/Prov\.\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }
        
        if (preg_match('/Provinsi\s+([^,]+)/i', $tkp, $matches)) {
            return trim($matches[1]);
        }

        // Default to Kalimantan Barat if not specified
        return 'Kalimantan Barat';
    }

    /**
     * Clean coordinate value
     */
    private function cleanCoordinate(?string $coordinate): ?float
    {
        if (empty($coordinate)) {
            return null;
        }

        // Remove extra spaces and clean the coordinate
        $coordinate = trim($coordinate);
        $coordinate = str_replace(',', '', $coordinate);
        
        // Convert to float
        $value = (float) $coordinate;
        
        // Return null if value is 0 or invalid
        return ($value != 0) ? $value : null;
    }
}
