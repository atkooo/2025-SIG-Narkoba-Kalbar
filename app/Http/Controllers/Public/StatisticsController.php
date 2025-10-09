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

        $year = $request->get('year', now()->year);
        $month = $request->get('month');
        $status = $request->get('status');
        $location = $request->get('location');
        $drugType = $request->get('drug_type');

        $caseQuery = CaseModel::query();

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

        $stats = [
            'total_cases' => $caseQuery->count(),
            'total_locations' => Location::count(),
            'active_cases' => CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])->count(),
            'closed_cases' => CaseModel::where('status', 'ditutup')->count(),
        ];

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

        $monthlyStats = [];

        if ($year && !$month) {
            for ($i = 1; $i <= 12; $i++) {
                $monthlyQuery = CaseModel::whereMonth('incident_date', $i)
                    ->whereYear('incident_date', $year);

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

            $yearlyQuery = CaseModel::selectRaw('YEAR(incident_date) as year, COUNT(*) as cases')
                ->whereNotNull('incident_date')
                ->groupBy('year')
                ->orderBy('year');

            if ($status && $status !== 'all') {
                $yearlyQuery->where('status', $status);
            }
            if ($location) {
                $yearlyQuery->where('location_id', $location);
            }
            
            $yearlyData = $yearlyQuery->pluck('cases', 'year')->toArray();

            foreach ($yearlyData as $year => $cases) {
                $monthlyStats[] = [
                    'month' => (string)$year,
                    'cases' => $cases,
                ];
            }
        } else {

            $referenceYear = $year ?: now()->year;
            $referenceMonth = $month ?: now()->month;
            
            for ($i = 11; $i >= 0; $i--) {
                $date = \Carbon\Carbon::create($referenceYear, $referenceMonth, 1)->subMonths($i);
                $monthlyQuery = CaseModel::whereMonth('incident_date', $date->month)
                    ->whereYear('incident_date', $date->year);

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

        $statusQuery = CaseModel::selectRaw('status, COUNT(*) as count')
            ->groupBy('status');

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

        $evidenceQuery = Evidence::with('drugType')
            ->selectRaw('drug_type_id, COUNT(*) as count')
            ->groupBy('drug_type_id');

        if ($drugType) {
            $evidenceQuery->where('drug_type_id', $drugType);
        }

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
