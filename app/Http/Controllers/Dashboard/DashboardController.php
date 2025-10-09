<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Location;
use App\Models\DrugType;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        $stats = [
            'total_cases' => CaseModel::count(),
            'cases_reported' => CaseModel::where('status', 'dilaporkan')->count(),
            'cases_investigation' => CaseModel::where('status', 'investigasi')->count(),
            'cases_development' => CaseModel::where('status', 'pengembangan')->count(),
            'cases_court' => CaseModel::where('status', 'kasasi')->count(),
            'cases_closed' => CaseModel::where('status', 'ditutup')->count(),
            'total_suspects' => Suspect::count(),
            'total_evidence' => Evidence::count(),
            'total_reports' => Report::count(),
            'total_locations' => Location::count(),
            'this_month_cases' => CaseModel::whereMonth('incident_date', now()->month)
                ->whereYear('incident_date', now()->year)->count(),
        ];

        $recentCases = CaseModel::with(['reporter'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentLocations = Location::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $pendingReports = Report::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $caseStatusDistribution = [
            'dilaporkan' => CaseModel::where('status', 'dilaporkan')->count(),
            'investigasi' => CaseModel::where('status', 'investigasi')->count(),
            'pengembangan' => CaseModel::where('status', 'pengembangan')->count(),
            'kasasi' => CaseModel::where('status', 'kasasi')->count(),
            'ditutup' => CaseModel::where('status', 'ditutup')->count(),
        ];

        $evidenceStatusDistribution = [
            'tersimpan' => Evidence::where('status', 'tersimpan')->count(),
            'diproses' => Evidence::where('status', 'diproses')->count(),
            'dihancurkan' => Evidence::where('status', 'dihancurkan')->count(),
        ];

        $reportStatusDistribution = [
            'pending' => Report::where('status', 'pending')->count(),
            'approved' => Report::where('status', 'approved')->count(),
            'rejected' => Report::where('status', 'rejected')->count(),
        ];

        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('M Y'),
                'count' => CaseModel::whereMonth('incident_date', $date->month)
                    ->whereYear('incident_date', $date->year)
                    ->count()
            ];
        }

        $evidenceByDrugType = Evidence::with('drugType')
            ->selectRaw('drug_type_id, COUNT(*) as count, SUM(quantity) as total_quantity')
            ->groupBy('drug_type_id')
            ->get()
            ->map(function ($item) {
                return [
                    'drug_type' => $item->drugType->drug_name ?? 'Unknown',
                    'count' => $item->count,
                    'total_quantity' => $item->total_quantity
                ];
            });

        $drugTypesStats = DrugType::where('active', true)
            ->orderBy('drug_name')
            ->get();

        $alerts = [];

        $oldPendingReports = Report::where('status', 'pending')
            ->where('created_at', '<', now()->subDays(2))
            ->count();
        
        if ($oldPendingReports > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "Ada {$oldPendingReports} laporan pending yang sudah lebih dari 2 hari",
                'count' => $oldPendingReports
            ];
        }

        $casesWithoutEvidence = CaseModel::whereDoesntHave('evidence')->count();
        if ($casesWithoutEvidence > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "Ada {$casesWithoutEvidence} kasus tanpa barang bukti",
                'count' => $casesWithoutEvidence
            ];
        }

        $quickActions = [
            'add_case' => [
                'title' => 'Tambah Kasus',
                'route' => route('dashboard.cases.create'),
                'icon' => 'fas fa-plus'
            ],
            'add_suspect' => [
                'title' => 'Tambah Tersangka',
                'route' => route('dashboard.suspects.create'),
                'icon' => 'fas fa-user-plus'
            ],
            'add_evidence' => [
                'title' => 'Tambah Barang Bukti',
                'route' => route('dashboard.evidence.create'),
                'icon' => 'fas fa-boxes'
            ],
            'create_report' => [
                'title' => 'Buat Laporan',
                'route' => route('dashboard.reports.create'),
                'icon' => 'fas fa-file-alt'
            ]
        ];

        return view('dashboard.index', compact(
            'stats', 
            'recentCases', 
            'recentLocations', 
            'drugTypesStats',
            'pendingReports',
            'caseStatusDistribution',
            'evidenceStatusDistribution',
            'reportStatusDistribution',
            'monthlyStats',
            'evidenceByDrugType',
            'alerts',
            'quickActions'
        ));
    }
}
