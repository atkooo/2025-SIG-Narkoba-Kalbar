<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Location;
use App\Models\Evidence;
use App\Models\DrugType;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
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

        // Get basic statistics
        $stats = [
            'total_cases' => $caseQuery->count(),
            'total_locations' => Location::count(),
            'active_cases' => CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])->count(),
            'closed_cases' => CaseModel::where('status', 'ditutup')->count(),
        ];

        // Apply same filters to active and closed cases
        $activeQuery = CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan']);
        $closedQuery = CaseModel::where('status', 'ditutup');
        
        if ($year) {
            $activeQuery->whereYear('incident_date', $year);
            $closedQuery->whereYear('incident_date', $year);
        }
        if ($month) {
            $activeQuery->whereMonth('incident_date', $month);
            $closedQuery->whereMonth('incident_date', $month);
        }
        if ($location) {
            $activeQuery->where('location_id', $location);
            $closedQuery->where('location_id', $location);
        }

        $stats['active_cases'] = $activeQuery->count();
        $stats['closed_cases'] = $closedQuery->count();

        // Monthly statistics for the last 12 months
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

        // Case status distribution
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
        
        $caseStatusDistribution = $statusQuery->pluck('count', 'status')->toArray();

        // Evidence by drug type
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
        
        $evidenceByDrugType = $evidenceQuery->get()
            ->mapWithKeys(function ($item) {
                return [$item->drugType->drug_name ?? 'Unknown' => $item->count];
            })
            ->toArray();

        // Get filter options
        $years = CaseModel::selectRaw('YEAR(incident_date) as year')
            ->whereNotNull('incident_date')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
            
        $yearsAsc = CaseModel::selectRaw('YEAR(incident_date) as year')
            ->whereNotNull('incident_date')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year')
            ->toArray();
            
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $statusOptions = [
            'all' => 'Semua Status',
            'dilaporkan' => 'Dilaporkan',
            'investigasi' => 'Investigasi',
            'pengembangan' => 'Pengembangan',
            'kasasi' => 'Kasasi',
            'ditutup' => 'Ditutup',
        ];
        
        $locations = Location::orderBy('location_name')->get(['location_id', 'location_name']);
        $drugTypes = DrugType::where('active', true)->orderBy('drug_name')->get(['drug_type_id', 'drug_name']);

        return view('public.statistics', compact(
            'stats',
            'monthlyStats',
            'caseStatusDistribution',
            'evidenceByDrugType',
            'years',
            'yearsAsc',
            'months',
            'statusOptions',
            'locations',
            'drugTypes',
            'year',
            'month',
            'status',
            'location',
            'drugType'
        ));
    }
}
