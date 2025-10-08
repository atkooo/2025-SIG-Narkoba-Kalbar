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
    public function index()
    {
        // Get basic statistics
        $stats = [
            'total_cases' => CaseModel::count(),
            'total_locations' => Location::count(),
            'active_cases' => CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])->count(),
            'closed_cases' => CaseModel::where('status', 'ditutup')->count(),
        ];

        // Monthly statistics for the last 12 months
        $monthlyStats = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('M Y'),
                'cases' => CaseModel::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
            ];
        }

        // Case status distribution
        $caseStatusDistribution = CaseModel::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Evidence by drug type
        $evidenceByDrugType = Evidence::with('drugType')
            ->selectRaw('drug_type_id, COUNT(*) as count')
            ->groupBy('drug_type_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->drugType->name ?? 'Unknown' => $item->count];
            })
            ->toArray();

        return view('public.statistics', compact(
            'stats',
            'monthlyStats',
            'caseStatusDistribution',
            'evidenceByDrugType'
        ));
    }
}
