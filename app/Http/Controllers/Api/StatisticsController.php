<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\Location;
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
        ];

        return response()->json([
            'success' => true,
            'data' => $statistics
        ]);
    }
}
