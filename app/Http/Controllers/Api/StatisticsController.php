<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\Location;
use App\Models\DrugType;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // Get filter parameters
        $year = $request->get('year', now()->year);
        $month = $request->get('month');
        $status = $request->get('status');
        $location = $request->get('location');
        $drugType = $request->get('drug_type');

        // Build base query
        $caseQuery = CaseModel::query();
        
        // Apply filters
        if ($year) {
            $caseQuery->whereYear('incident_date', $year);
        }
        
        if ($month) {
            $caseQuery->whereMonth('incident_date', $month);
        }
        
        if ($status && $status !== 'all') {
            $caseQuery->where('status', $status);
        }
        
        if ($location) {
            $caseQuery->where('location_id', $location);
        }

        $statistics = [
            'total_cases' => $caseQuery->count(),
            'total_suspects' => Suspect::count(),
            'total_evidence' => Evidence::count(),
            'total_reports' => Report::count(),
            'total_locations' => Location::count(),
            'active_cases' => CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])->count(),
            'closed_cases' => CaseModel::where('status', 'ditutup')->count(),
            'monthly_stats' => $this->getMonthlyStats($year, $month, $status, $location),
            'case_status_distribution' => $this->getCaseStatusDistribution($year, $month, $location),
            'evidence_status_distribution' => Evidence::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'report_status_distribution' => Report::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'evidence_by_drug_type' => $this->getEvidenceByDrugType($drugType, $year, $month, $location),
            'filters_applied' => [
                'year' => $year,
                'month' => $month,
                'status' => $status,
                'location' => $location,
                'drug_type' => $drugType,
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $statistics
        ]);
    }

    private function getMonthlyStats($year = null, $month = null, $status = null, $location = null): array
    {
        $monthlyStats = [];
        
        // If specific year is selected, show all 12 months of that year
        if ($year && !$month) {
            for ($i = 1; $i <= 12; $i++) {
                $monthlyQuery = CaseModel::whereMonth('incident_date', $i)
                    ->whereYear('incident_date', $year);
                    
                // Apply additional filters to monthly stats
                if ($status && $status !== 'all') {
                    $monthlyQuery->where('status', $status);
                }
                if ($location) {
                    $monthlyQuery->where('location_id', $location);
                }
                
                $monthlyStats[] = [
                    'month' => \Carbon\Carbon::create($year, $i, 1)->format('M Y'),
                    'cases' => $monthlyQuery->count(),
                ];
            }
        } elseif (!$year && !$month) {
            // If no year selected (All Years), show yearly aggregation
            $yearlyQuery = CaseModel::selectRaw('YEAR(incident_date) as year, COUNT(*) as cases')
                ->whereNotNull('incident_date')
                ->groupBy('year')
                ->orderBy('year');
                
            // Apply additional filters to yearly stats
            if ($status && $status !== 'all') {
                $yearlyQuery->where('status', $status);
            }
            if ($location) {
                $yearlyQuery->where('location_id', $location);
            }
            
            $yearlyData = $yearlyQuery->pluck('cases', 'year')->toArray();
            
            // Convert to monthly format for chart compatibility
            foreach ($yearlyData as $year => $cases) {
                $monthlyStats[] = [
                    'month' => (string)$year,
                    'cases' => $cases,
                ];
            }
        } else {
            // Default behavior: last 12 months from current date or selected month/year
            $referenceYear = $year ?: now()->year;
            $referenceMonth = $month ?: now()->month;
            
            for ($i = 11; $i >= 0; $i--) {
                $date = \Carbon\Carbon::create($referenceYear, $referenceMonth, 1)->subMonths($i);
                $monthlyQuery = CaseModel::whereMonth('incident_date', $date->month)
                    ->whereYear('incident_date', $date->year);
                    
                // Apply additional filters to monthly stats
                if ($status && $status !== 'all') {
                    $monthlyQuery->where('status', $status);
                }
                if ($location) {
                    $monthlyQuery->where('location_id', $location);
                }
                
                $monthlyStats[] = [
                    'month' => $date->format('M Y'),
                    'cases' => $monthlyQuery->count(),
                ];
            }
        }
        
        return $monthlyStats;
    }

    private function getCaseStatusDistribution($year = null, $month = null, $location = null): array
    {
        $statusQuery = CaseModel::selectRaw('status, COUNT(*) as count')
            ->groupBy('status');
            
        // Apply filters to status distribution
        if ($year) {
            $statusQuery->whereYear('incident_date', $year);
        }
        if ($month) {
            $statusQuery->whereMonth('incident_date', $month);
        }
        if ($location) {
            $statusQuery->where('location_id', $location);
        }
        
        return $statusQuery->pluck('count', 'status')->toArray();
    }

    private function getEvidenceByDrugType($drugType = null, $year = null, $month = null, $location = null): array
    {
        $evidenceQuery = Evidence::with('drugType')
            ->selectRaw('drug_type_id, COUNT(*) as count')
            ->groupBy('drug_type_id');
            
        // Apply drug type filter to evidence
        if ($drugType) {
            $evidenceQuery->where('drug_type_id', $drugType);
        }
        
        // Apply case filters to evidence through case relationship
        if ($year || $month || $location) {
            $evidenceQuery->whereHas('case', function($query) use ($year, $month, $location) {
                if ($year) {
                    $query->whereYear('incident_date', $year);
                }
                if ($month) {
                    $query->whereMonth('incident_date', $month);
                }
                if ($location) {
                    $query->where('location_id', $location);
                }
            });
        }
        
        return $evidenceQuery->get()
            ->mapWithKeys(function ($item) {
                return [$item->drugType->drug_name ?? 'Unknown' => $item->count];
            })
            ->toArray();
    }
}
