<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\Location;
use App\Models\DrugType;
use Illuminate\Http\JsonResponse;

class StatisticsController extends Controller
{
    public function index(): JsonResponse
    {
        $statistics = [
            'total_cases' => CaseModel::count(),
            'total_suspects' => Suspect::count(),
            'total_evidence' => Evidence::count(),
            'total_reports' => Report::count(),
            'total_locations' => Location::count(),
            'active_cases' => CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])->count(),
            'closed_cases' => CaseModel::where('status', 'ditutup')->count(),
            'monthly_stats' => $this->getMonthlyStats(),
            'case_status_distribution' => CaseModel::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'evidence_status_distribution' => Evidence::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'report_status_distribution' => Report::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'evidence_by_drug_type' => $this->getEvidenceByDrugType(),
        ];

        return response()->json([
            'success' => true,
            'data' => $statistics
        ]);
    }

    private function getMonthlyStats(): array
    {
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
        return $monthlyStats;
    }

    private function getEvidenceByDrugType(): array
    {
        return Evidence::with('drugType')
            ->selectRaw('drug_type_id, COUNT(*) as count')
            ->groupBy('drug_type_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->drugType->name ?? 'Unknown' => $item->count];
            })
            ->toArray();
    }
}
