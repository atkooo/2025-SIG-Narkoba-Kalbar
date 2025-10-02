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
            // Get filter parameters
            $status = $request->get('status');
            $dateFrom = $request->get('date_from');
            $dateTo = $request->get('date_to');
            $limit = $request->get('limit', 1000);

            // Build query for cases with locations
            $query = CaseModel::with(['location', 'reports.location'])
                ->whereHas('location', function($q) {
                    $q->whereNotNull('latitude')
                      ->whereNotNull('longitude');
                })
                ->orWhereHas('reports.location', function($q) {
                    $q->whereNotNull('latitude')
                      ->whereNotNull('longitude');
                });

            // Apply status filter
            if ($status && $status !== 'all') {
                $query->where('status', $status);
            }

            // Apply date filters
            if ($dateFrom) {
                $query->where('incident_date', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->where('incident_date', '<=', $dateTo);
            }

            // Limit results
            $query->limit($limit);

            $cases = $query->get();

            // Create GeoJSON features
            $features = [];

            foreach ($cases as $case) {
                // Add case primary location
                if ($case->location && $case->location->latitude && $case->location->longitude) {
                    $features[] = $this->createCaseFeature($case, $case->location, 'primary');
                }

                // Add report locations
                foreach ($case->reports as $report) {
                    if ($report->location && $report->location->latitude && $report->location->longitude) {
                        $features[] = $this->createReportFeature($case, $report, $report->location);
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
                'this_month' => CaseModel::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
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
        return [
            'type' => 'Feature',
            'properties' => [
                'feature_type' => 'case',
                'case_id' => $case->case_id,
                'case_number' => $case->case_number,
                'status' => $case->status,
                'status_label' => $this->getStatusLabel($case->status),
                'status_color' => $this->getStatusColor($case->status),
                'description' => $case->description,
                'incident_date' => $case->incident_date?->format('Y-m-d'),
                'incident_date_formatted' => $case->incident_date?->format('d F Y'),
                'source' => $case->source,
                'location_type' => $type,
                'location_name' => $location->location_name,
                'address' => $location->address,
                'district' => $location->district,
                'regency' => $location->regency,
                'province' => $location->province,
                'report_count' => $case->reports->count(),
                'popup_content' => $this->generateCasePopupContent($case, $location),
            ],
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [
                    (float) $location->longitude,
                    (float) $location->latitude
                ]
            ]
        ];
    }

    /**
     * Create GeoJSON feature for report location
     */
    private function createReportFeature(CaseModel $case, Report $report, Location $location): array
    {
        return [
            'type' => 'Feature',
            'properties' => [
                'feature_type' => 'report',
                'case_id' => $case->case_id,
                'case_number' => $case->case_number,
                'report_id' => $report->report_id,
                'report_number' => $report->report_number,
                'report_title' => $report->title,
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
                'location_name' => $location->location_name,
                'address' => $location->address,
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
                    (float) $location->longitude,
                    (float) $location->latitude
                ]
            ]
        ];
    }

    /**
     * Generate popup content for case
     */
    private function generateCasePopupContent(CaseModel $case, Location $location): string
    {
        $statusBadge = $this->getStatusBadge($case->status);
        $reportCount = $case->reports->count();
        
        return "
            <div class='popup-content'>
                <div class='popup-header'>
                    <h6 class='mb-1'>{$case->case_number}</h6>
                    {$statusBadge}
                </div>
                <div class='popup-body'>
                    <p class='mb-2'><strong>Lokasi:</strong> {$location->location_name}</p>
                    <p class='mb-2'><strong>Alamat:</strong> {$location->address}</p>
                    <p class='mb-2'><strong>Kecamatan:</strong> {$location->district}</p>
                    <p class='mb-2'><strong>Kabupaten:</strong> {$location->regency}</p>
                    <p class='mb-2'><strong>Tanggal Kejadian:</strong> " . ($case->incident_date ? $case->incident_date->format('d F Y') : 'Tidak tersedia') . "</p>
                    <p class='mb-2'><strong>Jumlah Laporan:</strong> {$reportCount}</p>
                    <p class='mb-0'><strong>Deskripsi:</strong> " . (strlen($case->description) > 100 ? substr($case->description, 0, 100) . '...' : $case->description) . "</p>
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
        
        return "
            <div class='popup-content'>
                <div class='popup-header'>
                    <h6 class='mb-1'>{$report->title}</h6>
                    {$reportStatusBadge}
                </div>
                <div class='popup-body'>
                    <p class='mb-2'><strong>Nomor Laporan:</strong> " . ($report->report_number ?: 'Tidak tersedia') . "</p>
                    <p class='mb-2'><strong>Kasus:</strong> {$case->case_number} {$caseStatusBadge}</p>
                    <p class='mb-2'><strong>Lokasi:</strong> {$location->location_name}</p>
                    <p class='mb-2'><strong>Alamat:</strong> {$location->address}</p>
                    <p class='mb-2'><strong>Kecamatan:</strong> {$location->district}</p>
                    <p class='mb-2'><strong>Kabupaten:</strong> {$location->regency}</p>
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
}
