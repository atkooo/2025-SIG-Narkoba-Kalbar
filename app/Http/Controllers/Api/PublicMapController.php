<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PublicMapController extends Controller
{
    /**
     * Get cases data in GeoJSON format for public map
     */
    public function getCasesGeoJSON(Request $request): JsonResponse
    {
        try {
            
            $status = $request->get('status');
            $dateFrom = $request->get('date_from');
            $dateTo = $request->get('date_to');
            $limit = $request->get('limit', 1000);

            
            $query = CaseModel::with(['caseLocations.location', 'reports.location'])
                ->where(function($q) {
                    $q->whereHas('caseLocations.location', function($subQ) {
                        $subQ->whereNotNull('latitude')
                             ->whereNotNull('longitude');
                    })
                    ->orWhereHas('reports.location', function($subQ) {
                        $subQ->whereNotNull('latitude')
                             ->whereNotNull('longitude');
                    });
                });

            
            if ($status && $status !== 'all') {
                $query->where('status', $status);
            }

            
            if ($dateFrom) {
                $query->whereDate('incident_date', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->whereDate('incident_date', '<=', $dateTo);
            }

            
            $query->limit($limit);

            $cases = $query->get();

            
            $features = [];

            foreach ($cases as $case) {
                // Add case locations from case_locations table
                foreach ($case->caseLocations as $caseLocation) {
                    if ($caseLocation->location && $caseLocation->location->latitude && $caseLocation->location->longitude) {
                        $features[] = $this->createCaseFeature($case, $caseLocation->location, 'case_location');
                    }
                }
            }

            $geojson = [
                'type' => 'FeatureCollection',
                'features' => $features,
                'metadata' => [
                    'total_cases' => $cases->count(),
                    'total_features' => count($features),
                    'filters' => [
                        'status' => $status,
                        'date_from' => $dateFrom,
                        'date_to' => $dateTo,
                    ],
                    'generated_at' => now()->toISOString(),
                ]
            ];

            return response()->json($geojson);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to generate GeoJSON data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get map data for public map (simplified version for tests)
     */
    public function getMapData(): JsonResponse
    {
        try {
            $locations = Location::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get()
                ->map(function ($location) {
                    return [
                        'id' => $location->id,
                        'name' => $location->location_name,
                        'address' => $location->address,
                        'lat' => $location->latitude,
                        'lng' => $location->longitude,
                        'district' => $location->district,
                        'regency' => $location->regency,
                        'province' => $location->province,
                        'radius' => 1000 // Default radius
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'locations' => $locations
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to get map data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cases statistics for public display
     */
    public function getCasesStats(): JsonResponse
    {
        try {
            $stats = [
                'total_cases' => CaseModel::count(),
                'total_reports' => Report::count(),
                'total_locations' => Location::whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->count(),
                'status_breakdown' => [
                    'dilaporkan' => CaseModel::where('status', 'dilaporkan')->count(),
                    'investigasi' => CaseModel::where('status', 'investigasi')->count(),
                    'pengembangan' => CaseModel::where('status', 'pengembangan')->count(),
                    'kasasi' => CaseModel::where('status', 'kasasi')->count(),
                    'ditutup' => CaseModel::where('status', 'ditutup')->count(),
                ],
                'this_month' => CaseModel::whereMonth('incident_date', now()->month)
                    ->whereYear('incident_date', now()->year)
                    ->count(),
                'last_updated' => now()->toISOString(),
            ];

            return response()->json($stats);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to get statistics',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create GeoJSON feature for case primary location
     */
    private function createCaseFeature(CaseModel $case, Location $location, string $type = 'primary'): array
    {
        
        $anonymizedCoords = $this->anonymizeCoordinates(
            (float) $location->latitude, 
            (float) $location->longitude
        );
        
        $reportCount = $case->reports->count();
        
        return [
            'type' => 'Feature',
            'properties' => [
                'feature_type' => 'case',
                'case_id' => $this->anonymizeCaseId($case->case_id),
                'case_number' => $this->anonymizeCaseNumber($case->case_number),
                'status' => $case->status,
                'status_label' => $this->getStatusLabel($case->status),
                'status_color' => $this->getStatusColor($case->status),
                'description' => $this->anonymizeDescription($case->description),
                'incident_date' => $case->incident_date?->format('Y-m-d'),
                'incident_date_formatted' => $case->incident_date?->format('d F Y'),
                'source' => 'Sumber Resmi',
                'location_name' => $this->generalizeLocationName($location->location_name),
                'address' => $this->generalizeAddress($location->address),
                'district' => $location->district,
                'regency' => $location->regency,
                'province' => $location->province,
                'report_count' => $reportCount,
                'marker_size' => $this->getMarkerSize($reportCount),
                'popup_content' => $this->generateCasePopupContent($case, $location),
            ],
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [
                    $anonymizedCoords['longitude'],
                    $anonymizedCoords['latitude']
                ]
            ]
        ];
    }

    /**
     * Create GeoJSON feature for report location
     */
    private function createReportFeature(CaseModel $case, Report $report, Location $location): array
    {
        
        $anonymizedCoords = $this->anonymizeCoordinates(
            (float) $location->latitude, 
            (float) $location->longitude
        );
        
        return [
            'type' => 'Feature',
            'properties' => [
                'feature_type' => 'report',
                'case_id' => $this->anonymizeCaseId($case->case_id),
                'case_number' => $this->anonymizeCaseNumber($case->case_number),
                'report_id' => $this->anonymizeReportId($report->report_id),
                'report_number' => $this->anonymizeReportNumber($report->report_number),
                'report_title' => $this->anonymizeReportTitle($report->title),
                'report_status' => $report->status,
                'report_status_label' => $report->getStatusLabel(),
                'report_status_color' => $report->getStatusColor(),
                'case_status' => $case->status,
                'case_status_label' => $this->getStatusLabel($case->status),
                'case_status_color' => $this->getStatusColor($case->status),
                'incident_datetime' => $report->incident_datetime?->format('Y-m-d H:i:s'),
                'incident_datetime_formatted' => $report->getFormattedIncidentDateTime(),
                'submitted_at' => $report->submitted_at?->format('Y-m-d H:i:s'),
                'submitted_at_formatted' => $report->submitted_at?->format('d F Y, H:i'),
                'location_name' => $this->generalizeLocationName($location->location_name),
                'address' => $this->generalizeAddress($location->address),
                'district' => $location->district,
                'regency' => $location->regency,
                'province' => $location->province,
                'is_confidential' => $report->is_confidential,
                'is_anonymous' => $report->is_anonymous,
                'popup_content' => $this->generateReportPopupContent($case, $report, $location),
            ],
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [
                    $anonymizedCoords['longitude'],
                    $anonymizedCoords['latitude']
                ]
            ]
        ];
    }

    /**
     * Get marker size based on report count
     */
    private function getMarkerSize(int $reportCount): string
    {
        if ($reportCount <= 1) {
            return 'small';
        } elseif ($reportCount <= 3) {
            return 'medium';
        } elseif ($reportCount <= 5) {
            return 'large';
        } else {
            return 'xlarge';
        }
    }

    /**
     * Generate popup content for case
     */
    private function generateCasePopupContent(CaseModel $case, Location $location): string
    {
        $statusBadge = $this->getStatusBadge($case->status);
        $reportCount = $case->reports->count();
        $anonymizedCaseNumber = $this->anonymizeCaseNumber($case->case_number);
        $generalizedLocationName = $this->generalizeLocationName($location->location_name);
        $generalizedAddress = $this->generalizeAddress($location->address);
        $anonymizedDescription = $this->anonymizeDescription($case->description);
        
        
        $reportSummary = '';
        if ($reportCount > 0) {
            $approvedReports = $case->reports->where('status', 'approved')->count();
            $pendingReports = $case->reports->where('status', 'pending')->count();
            $reportSummary = "<p class='mb-2'><strong>Status Laporan:</strong> {$approvedReports} Disetujui, {$pendingReports} Menunggu</p>";
        }
        
        return "
            <div class='popup-content'>
                <div class='popup-header'>
                    <h6 class='mb-1'>Kasus #{$anonymizedCaseNumber}</h6>
                    {$statusBadge}
                </div>
                <div class='popup-body'>
                    <p class='mb-2'><strong>Wilayah:</strong> {$location->district}, {$location->regency}</p>
                    <p class='mb-2'><strong>Tanggal Kejadian:</strong> " . ($case->incident_date ? $case->incident_date->format('d F Y') : 'Tidak tersedia') . "</p>
                    <p class='mb-2'><strong>Jumlah Laporan:</strong> {$reportCount}</p>
                    {$reportSummary}
                    <p class='mb-0'><strong>Keterangan:</strong> {$anonymizedDescription}</p>
                </div>
            </div>
        ";
    }

    /**
     * Generate popup content for report
     */
    private function generateReportPopupContent(CaseModel $case, Report $report, Location $location): string
    {
        $caseStatusBadge = $this->getStatusBadge($case->status);
        $reportStatusBadge = $this->getReportStatusBadge($report->status);
        $confidentialityBadge = $this->getConfidentialityBadge($report);
        $anonymizedCaseNumber = $this->anonymizeCaseNumber($case->case_number);
        $anonymizedReportNumber = $this->anonymizeReportNumber($report->report_number);
        $anonymizedReportTitle = $this->anonymizeReportTitle($report->title);
        
        return "
            <div class='popup-content'>
                <div class='popup-header'>
                    <h6 class='mb-1'>Laporan #{$anonymizedReportNumber}</h6>
                    {$reportStatusBadge}
                </div>
                <div class='popup-body'>
                    <p class='mb-2'><strong>Kasus:</strong> #{$anonymizedCaseNumber} {$caseStatusBadge}</p>
                    <p class='mb-2'><strong>Wilayah:</strong> {$location->district}, {$location->regency}</p>
                    <p class='mb-2'><strong>Waktu Kejadian:</strong> {$report->getFormattedIncidentDateTime()}</p>
                    <p class='mb-2'><strong>Dilaporkan:</strong> " . ($report->submitted_at ? $report->submitted_at->format('d F Y, H:i') : 'Tidak tersedia') . "</p>
                    {$confidentialityBadge}
                </div>
            </div>
        ";
    }

    /**
     * Get status label in Indonesian
     */
    private function getStatusLabel(string $status): string
    {
        return match($status) {
            'dilaporkan' => 'Dilaporkan',
            'investigasi' => 'Investigasi',
            'pengembangan' => 'Pengembangan',
            'kasasi' => 'Kasasi',
            'ditutup' => 'Ditutup',
            default => 'Tidak Diketahui'
        };
    }

    /**
     * Get status color for badge
     */
    private function getStatusColor(string $status): string
    {
        return match($status) {
            'dilaporkan' => 'warning',
            'investigasi' => 'info',
            'pengembangan' => 'primary',
            'kasasi' => 'secondary',
            'ditutup' => 'success',
            default => 'light'
        };
    }

    /**
     * Get status badge HTML
     */
    private function getStatusBadge(string $status): string
    {
        $label = $this->getStatusLabel($status);
        $color = $this->getStatusColor($status);
        return "<span class='badge bg-{$color}'>{$label}</span>";
    }

    /**
     * Get report status badge HTML
     */
    private function getReportStatusBadge(string $status): string
    {
        $label = match($status) {
            'pending' => 'Menunggu Review',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'need_info' => 'Perlu Info Tambahan',
            default => 'Tidak Diketahui'
        };
        
        $color = match($status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'need_info' => 'info',
            default => 'secondary'
        };
        
        return "<span class='badge bg-{$color}'>{$label}</span>";
    }

    /**
     * Get confidentiality badge HTML
     */
    private function getConfidentialityBadge(Report $report): string
    {
        if ($report->is_anonymous) {
            return "<p class='mb-0'><span class='badge bg-secondary'>Laporan Anonim</span></p>";
        } elseif ($report->is_confidential) {
            return "<p class='mb-0'><span class='badge bg-warning'>Laporan Rahasia</span></p>";
        } else {
            return "<p class='mb-0'><span class='badge bg-success'>Laporan Publik</span></p>";
        }
    }

    /**
     * Anonymize coordinates by adding random offset
     */
    private function anonymizeCoordinates(float $latitude, float $longitude): array
    {
        
        $offsetLat = (mt_rand(-450, 450) / 100000); 
        $offsetLng = (mt_rand(-450, 450) / 100000); 
        
        return [
            'latitude' => $latitude + $offsetLat,
            'longitude' => $longitude + $offsetLng
        ];
    }

    /**
     * Anonymize case ID
     */
    private function anonymizeCaseId(string $caseId): string
    {
        
        return 'CASE-' . substr(md5($caseId), 0, 6);
    }

    /**
     * Anonymize case number
     */
    private function anonymizeCaseNumber(?string $caseNumber): string
    {
        if (!$caseNumber) {
            return 'N/A';
        }
        
        
        if (preg_match('/(\d{4})/', $caseNumber, $matches)) {
            return 'KASUS-' . $matches[1] . '-' . substr(md5($caseNumber), 0, 4);
        }
        
        return 'KASUS-' . substr(md5($caseNumber), 0, 6);
    }

    /**
     * Anonymize report ID
     */
    private function anonymizeReportId(string $reportId): string
    {
        return 'RPT-' . substr(md5($reportId), 0, 6);
    }

    /**
     * Anonymize report number
     */
    private function anonymizeReportNumber(?string $reportNumber): string
    {
        if (!$reportNumber) {
            return 'N/A';
        }
        
        
        if (preg_match('/(\d{4})/', $reportNumber, $matches)) {
            return 'LAP-' . $matches[1] . '-' . substr(md5($reportNumber), 0, 4);
        }
        
        return 'LAP-' . substr(md5($reportNumber), 0, 6);
    }

    /**
     * Anonymize report title
     */
    private function anonymizeReportTitle(?string $title): string
    {
        if (!$title) {
            return 'Laporan Kasus Narkoba';
        }
        
        
        return 'Laporan Kasus Narkoba';
    }

    /**
     * Anonymize description
     */
    private function anonymizeDescription(?string $description): string
    {
        if (!$description) {
            return 'Informasi kasus narkoba di wilayah ini';
        }
        
        
        $generalized = 'Kasus narkoba yang dilaporkan di wilayah ini. Informasi detail tidak tersedia untuk keamanan.';
        
        return strlen($generalized) > 100 ? substr($generalized, 0, 100) . '...' : $generalized;
    }

    /**
     * Generalize location name
     */
    private function generalizeLocationName(?string $locationName): string
    {
        if (!$locationName) {
            return 'Lokasi Umum';
        }
        
        
        $generalized = 'Lokasi Umum';
        
        return $generalized;
    }

    /**
     * Generalize address
     */
    private function generalizeAddress(?string $address): string
    {
        if (!$address) {
            return 'Alamat tidak tersedia';
        }
        
        
        return 'Alamat tidak ditampilkan untuk keamanan';
    }
}
