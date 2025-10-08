<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\CaseSuspect;
use App\Models\Evidence;
use App\Models\CaseStatusLog;
use App\Models\Location;
use App\Models\CaseLocation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\CaseNumberGenerator;

class CasesController extends Controller
{
    public function index(Request $request)
    {
        $query = CaseModel::with(['reporter', 'handler', 'caseSuspects.suspect', 'evidence.drugType', 'reports.location', 'location'])
            ->withCount(['reports', 'caseSuspects', 'evidence'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('location', function($locationQuery) use ($search) {
                      $locationQuery->where('location_name', 'like', "%{$search}%")
                                   ->orWhere('address', 'like', "%{$search}%")
                                   ->orWhere('district', 'like', "%{$search}%")
                                   ->orWhere('regency', 'like', "%{$search}%");
                  })
                  ->orWhereHas('reports', function($reportQuery) use ($search) {
                      $reportQuery->where('title', 'like', "%{$search}%")
                                 ->orWhere('report_content', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('report_status')) {
            $query->whereHas('reports', function($q) use ($request) {
                $q->where('status', $request->report_status);
            });
        }

        if ($request->filled('date_from')) {
            $query->where('incident_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('incident_date', '<=', $request->date_to);
        }

        if ($request->filled('has_reports')) {
            if ($request->has_reports === 'yes') {
                $query->has('reports');
            } elseif ($request->has_reports === 'no') {
                $query->doesntHave('reports');
            }
        }

        $cases = $query->paginate(50);
        $stats = $this->getCaseStats();

        return view('dashboard.cases.index', compact('cases', 'stats'));
    }

    public function create()
    {
        $users = User::where('is_active', true)->get(['user_id', 'full_name', 'role']);
        $locations = Location::orderBy('location_name')->get(['location_id', 'location_name']);
        return view('dashboard.cases.create', compact('users', 'locations'));
    }

    public function store(Request $request)
    {
        $validationRules = [
            'incident_date' => 'required|date',
            'incident_time' => 'required',
            'description' => 'required|string',
            'reported_by' => 'nullable|exists:users,user_id',
            'source' => 'required|in:laporan,internal',
            'status' => 'required|in:dilaporkan,investigasi,pengembangan,kasasi,ditutup',
            'location_type' => 'required|in:existing,new',
            'locations' => 'nullable|array',
            'locations.*.location_id' => 'required_with:locations|exists:locations,location_id',
            'locations.*.location_role' => 'required_with:locations|in:tempat_kejadian,tempat_penyimpanan,tempat_penangkapan,tempat_lainnya',
            'locations.*.description' => 'nullable|string',
        ];

        if ($request->location_type === 'existing') {
            $validationRules['location_id'] = 'required|exists:locations,location_id';
        } else {
            $validationRules['new_location_name'] = 'required|string|max:255';
            $validationRules['new_address'] = 'required|string';
            $validationRules['new_district'] = 'required|string|max:100';
            $validationRules['new_regency'] = 'required|string|max:100';
            $validationRules['new_province'] = 'required|string|max:100';
            $validationRules['new_latitude'] = 'required|numeric|between:-90,90';
            $validationRules['new_longitude'] = 'required|numeric|between:-180,180';
        }

        $request->validate($validationRules);

        try {
            DB::beginTransaction();

            $locationId = null;

            if ($request->location_type === 'existing') {
                $locationId = $request->location_id;
            } else {
                $newLocation = Location::create([
                    'location_name' => $request->new_location_name,
                    'address' => $request->new_address,
                    'district' => $request->new_district,
                    'regency' => $request->new_regency,
                    'province' => $request->new_province,
                    'latitude' => $request->new_latitude,
                    'longitude' => $request->new_longitude,
                ]);
                $locationId = $newLocation->location_id;
            }

            $case = CaseModel::create([
                'incident_date' => $request->incident_date . ' ' . $request->incident_time,
                'location_id' => $locationId,
                'description' => $request->description,
                'reported_by' => $request->reported_by,
                'source' => $request->source,
                'status' => $request->status,
                'handled_by' => auth()->id(),
                'unit' => $request->unit ?? 'Bid Berantas',
            ]);

            CaseStatusLog::create([
                'case_id' => $case->case_id,
                'old_status' => null,
                'new_status' => $request->status,
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'reason_for_change' => 'Kasus baru dibuat',
            ]);

            if ($request->has('locations') && is_array($request->locations)) {
                foreach ($request->locations as $locationData) {
                    if (!empty($locationData['location_id'])) {
                        CaseLocation::create([
                            'case_id' => $case->case_id,
                            'location_id' => $locationData['location_id'],
                            'location_role' => $locationData['location_role'],
                            'description' => $locationData['description'] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            $successMessage = 'Kasus berhasil dibuat dengan nomor: ' . $case->case_number;
            if ($request->location_type === 'new') {
                $successMessage .= ' dan lokasi baru berhasil ditambahkan ke master data.';
            }

            return redirect()->route('dashboard.cases.show', $case->case_id)
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan kasus: ' . $e->getMessage()]);
        }
    }

    public function show(CaseModel $case)
    {
        $case->load([
            'reporter', 'handler', 'caseSuspects.suspect', 
            'evidence.drugType', 'caseLocations.location', 'reports.reporter',
            'reports.location', 'reports.approver', 'statusLogs.changedBy', 'location'
        ]);

        $reportSummary = $case->getReportSummary();
        $caseTimeline = $case->getCaseTimeline();
        $caseStatusFromReports = $case->getCaseStatusFromReports();

        return view('dashboard.cases.show', compact('case', 'reportSummary', 'caseTimeline', 'caseStatusFromReports'));
    }

    public function getCaseMapData(CaseModel $case)
    {
        $case->load(['reports.location', 'location', 'caseLocations.location']);
        
        $locations = collect();
        
        // Add case primary location
        if ($case->location && $case->location->latitude && $case->location->longitude) {
            $locations->push([
                'type' => 'case_primary',
                'location_id' => $case->location->location_id,
                'name' => $case->location->location_name,
                'address' => $case->location->address,
                'district' => $case->location->district,
                'regency' => $case->location->regency,
                'province' => $case->location->province,
                'latitude' => (float) $case->location->latitude,
                'longitude' => (float) $case->location->longitude,
                'reports' => []
            ]);
        }
        
        // Add case locations (from case_locations table)
        foreach ($case->caseLocations as $caseLocation) {
            if ($caseLocation->location && $caseLocation->location->latitude && $caseLocation->location->longitude) {
                $locations->push([
                    'type' => 'case_location',
                    'location_id' => $caseLocation->location->location_id,
                    'name' => $caseLocation->location->location_name,
                    'address' => $caseLocation->location->address,
                    'district' => $caseLocation->location->district,
                    'regency' => $caseLocation->location->regency,
                    'province' => $caseLocation->location->province,
                    'latitude' => (float) $caseLocation->location->latitude,
                    'longitude' => (float) $caseLocation->location->longitude,
                    'location_role' => $caseLocation->location_role,
                    'description' => $caseLocation->description,
                    'reports' => []
                ]);
            }
        }
        
        $reportLocations = $case->reports()
            ->with('location')
            ->whereNotNull('location_id')
            ->get()
            ->groupBy('location_id');
            
        foreach ($reportLocations as $locationId => $reports) {
            $location = $reports->first()->location;
            if ($location && $location->latitude && $location->longitude) {
                $locations->push([
                    'type' => 'report_location',
                    'location_id' => $location->location_id,
                    'name' => $location->location_name,
                    'address' => $location->address,
                    'district' => $location->district,
                    'regency' => $location->regency,
                    'province' => $location->province,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'reports' => $reports->map(function($report) {
                        return [
                            'report_id' => $report->report_id,
                            'title' => $report->title,
                            'status' => $report->status,
                            'submitted_at' => $report->submitted_at,
                            'incident_datetime' => $report->incident_datetime,
                        ];
                    })->toArray()
                ]);
            }
        }
        
        $coordinates = $locations->map(function($location) {
            return [$location['longitude'], $location['latitude']];
        })->toArray();
        
        $geojson = [
            'type' => 'FeatureCollection',
            'features' => [
                [
                    'type' => 'Feature',
                    'properties' => [
                        'name' => 'Connection Line',
                        'color' => '#dc3545',
                        'weight' => 3,
                        'opacity' => 0.8
                    ],
                    'geometry' => [
                        'type' => 'LineString',
                        'coordinates' => $coordinates
                    ]
                ]
            ]
        ];
        
        foreach ($locations as $location) {
            $geojson['features'][] = [
                'type' => 'Feature',
                'properties' => [
                    'type' => $location['type'],
                    'name' => $location['name'],
                    'address' => $location['address'],
                    'district' => $location['district'],
                    'regency' => $location['regency'],
                    'province' => $location['province'],
                    'reports' => $location['reports'],
                    'report_count' => count($location['reports'])
                ],
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [$location['longitude'], $location['latitude']]
                ]
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'geojson' => $geojson,
                'locations' => $locations,
                'case' => [
                    'case_id' => $case->case_id,
                    'case_number' => $case->case_number,
                    'status' => $case->status,
                    'description' => $case->description
                ]
            ]
        ]);
    }

    public function edit(CaseModel $case)
    {
        $users = User::where('is_active', true)->get(['user_id', 'full_name', 'role']);
        $locations = Location::orderBy('location_name')->get(['location_id', 'location_name']);
        $case->load(['caseLocations.location', 'location']);
        return view('dashboard.cases.edit', compact('case', 'users', 'locations'));
    }

    public function update(Request $request, CaseModel $case)
    {
        $request->validate([
            'incident_date' => 'required|date',
            'incident_time' => 'required',
            'location_id' => 'required|exists:locations,location_id',
            'description' => 'required|string',
            'reported_by' => 'nullable|exists:users,user_id',
            'source' => 'required|in:laporan,internal',
            'status' => 'required|in:dilaporkan,investigasi,pengembangan,kasasi,ditutup',
            'locations' => 'nullable|array',
            'locations.*.location_id' => 'required_with:locations|exists:locations,location_id',
            'locations.*.location_role' => 'required_with:locations|in:tempat_kejadian,tempat_penyimpanan,tempat_penangkapan,tempat_lainnya',
            'locations.*.description' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $oldStatus = $case->status;
            $newStatus = $request->status;

            if ($oldStatus != $newStatus) {
                CaseStatusLog::create([
                    'case_id' => $case->case_id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'changed_by' => auth()->id(),
                    'changed_at' => now(),
                    'reason_for_change' => $request->status_change_reason ?? 'Status diperbarui',
                ]);
            }

            $case->update([
                'incident_date' => $request->incident_date . ' ' . $request->incident_time,
                'location_id' => $request->location_id,
                'description' => $request->description,
                'reported_by' => $request->reported_by,
                'source' => $request->source,
                'status' => $newStatus,
            ]);

            if ($request->has('locations')) {
                CaseLocation::where('case_id', $case->case_id)->delete();
                
                if (is_array($request->locations)) {
                    foreach ($request->locations as $locationData) {
                        if (!empty($locationData['location_id'])) {
                            CaseLocation::create([
                                'case_id' => $case->case_id,
                                'location_id' => $locationData['location_id'],
                                'location_role' => $locationData['location_role'],
                                'description' => $locationData['description'] ?? null,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('dashboard.cases.show', $case->case_id)
                ->with('success', 'Kasus berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui kasus: ' . $e->getMessage()]);
        }
    }

    public function destroy(CaseModel $case)
    {
        try {
            $caseName = $case->case_number;
            $case->delete();

            return redirect()->route('dashboard.cases.index')
                ->with('success', 'Kasus ' . $caseName . ' berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus kasus: ' . $e->getMessage()]);
        }
    }

    public function generatePdf(CaseModel $case)
    {
        $case->load([
            'reporter', 'handler', 'caseSuspects.suspect', 
            'evidence.drugType', 'caseLocations.location', 'reports.reporter',
            'statusLogs.changedBy', 'location'
        ]);

        $pdf = Pdf::loadView('dashboard.cases.pdf', compact('case'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('kasus-' . $case->case_number . '.pdf');
    }

    public function export(Request $request)
    {
        $query = CaseModel::with(['reporter', 'handler', 'location', 'caseSuspects.suspect', 'evidence.drugType'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('incident_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('incident_date', '<=', $request->date_to);
        }

        if ($request->filled('unit')) {
            $query->where('unit', $request->unit);
        }

        $cases = $query->get();
        $format = $request->get('format', 'pdf');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dashboard.cases.export-pdf', compact('cases'));
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download('cases-export-' . now()->format('Y-m-d') . '.pdf');
        }

        return response()->json(['message' => 'Only PDF export is supported']);
    }

    private function getCaseStats()
    {
        return [
            'total' => CaseModel::count(),
            'active' => CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])->count(),
            'completed' => CaseModel::where('status', 'ditutup')->count(),
            'court' => CaseModel::where('status', 'kasasi')->count(),
            'in_reported' => CaseModel::where('status', 'dilaporkan')->count(),
            'in_investigation' => CaseModel::where('status', 'investigasi')->count(),
            'in_development' => CaseModel::where('status', 'pengembangan')->count(),
            'in_court' => CaseModel::where('status', 'kasasi')->count(),
            'closed' => CaseModel::where('status', 'ditutup')->count(),
            'with_reports' => CaseModel::has('reports')->count(),
            'without_reports' => CaseModel::doesntHave('reports')->count(),
            'this_month' => CaseModel::whereMonth('incident_date', now()->month)
                ->whereYear('incident_date', now()->year)->count(),
        ];
    }
}
