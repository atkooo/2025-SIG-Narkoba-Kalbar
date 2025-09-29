<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Location;
use App\Models\DrugType;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_cases' => CaseModel::count(),
            'cases_reported' => CaseModel::where('status', 'dilaporkan')->count(),
            'cases_investigation' => CaseModel::where('status', 'investigasi')->count(),
            'cases_development' => CaseModel::where('status', 'pengembangan')->count(),
            'cases_court' => CaseModel::where('status', 'kasasi')->count(),
            'cases_closed' => CaseModel::where('status', 'ditutup')->count(),
            'total_suspects' => Suspect::count(),
            'this_month_cases' => CaseModel::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        // Get recent cases
        $recentCases = CaseModel::with(['reporter'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get recent locations
        $recentLocations = Location::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get drug types statistics
        $drugTypesStats = DrugType::where('active', true)
            ->orderBy('drug_name')
            ->get();

        return view('dashboard.dashboard.index', compact('stats', 'recentCases', 'recentLocations', 'drugTypesStats'));
    }
}