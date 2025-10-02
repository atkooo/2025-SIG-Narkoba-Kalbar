<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Display the public map page
     */
    public function index(Request $request)
    {
        // Get basic statistics for the page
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
        ];

        // Get filter options
        $statusOptions = [
            'all' => 'Semua Status',
            'dilaporkan' => 'Dilaporkan',
            'investigasi' => 'Investigasi',
            'pengembangan' => 'Pengembangan',
            'kasasi' => 'Kasasi',
            'ditutup' => 'Ditutup',
        ];

        return view('public.map', compact('stats', 'statusOptions'));
    }
}
