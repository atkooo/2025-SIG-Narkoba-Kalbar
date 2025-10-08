<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response as ResponseFacade;

class CasesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = CaseModel::with(['reporter', 'handler', 'caseLocations.location'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('case_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $cases = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $cases->items(),
            'pagination' => [
                'current_page' => $cases->currentPage(),
                'last_page' => $cases->lastPage(),
                'per_page' => $cases->perPage(),
                'total' => $cases->total(),
            ]
        ]);
    }

    public function show($id): JsonResponse
    {
        $case = CaseModel::find($id);
        
        if (!$case) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        $case->load(['reporter', 'handler', 'caseLocations.location', 'caseSuspects.suspect', 'evidence.drugType']);

        return response()->json([
            'success' => true,
            'data' => $case
        ]);
    }

    public function export(Request $request)
    {
        $query = CaseModel::with(['reporter', 'handler', 'caseLocations.location', 'caseSuspects.suspect', 'evidence.drugType'])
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
        $format = $request->get('format', 'csv');

        if ($format === 'csv') {
            return $this->exportToCsv($cases);
        } else {
            return $this->exportToJson($cases);
        }
    }

    private function exportToCsv($cases): StreamedResponse
    {
        $filename = 'cases_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($cases) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Case Number',
                'Incident Date',
                'Status',
                'Source',
                'Unit',
                'Description',
                'Reporter',
                'Handler',
                'Location',
                'Suspects Count',
                'Evidence Count',
                'Reports Count',
                'Created At',
                'Updated At'
            ]);

            // CSV Data
            foreach ($cases as $case) {
                fputcsv($file, [
                    $case->case_number,
                    $case->incident_date ? $case->incident_date->format('Y-m-d') : '',
                    $case->status,
                    $case->source,
                    $case->unit,
                    $case->description,
                    $case->reporter ? $case->reporter->name : '',
                    $case->handler ? $case->handler->name : '',
                    $case->caseLocations->count() > 0 ? $case->caseLocations->first()->location->location_name : '',
                    $case->caseSuspects->count(),
                    $case->evidence->count(),
                    $case->reports->count(),
                    $case->created_at ? $case->created_at->format('Y-m-d H:i:s') : '',
                    $case->updated_at ? $case->updated_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        };

        return ResponseFacade::stream($callback, 200, $headers);
    }

    private function exportToJson($cases): Response
    {
        $filename = 'cases_export_' . date('Y-m-d_H-i-s') . '.json';
        
        $exportData = $cases->map(function ($case) {
            return [
                'case_id' => $case->case_id,
                'case_number' => $case->case_number,
                'incident_date' => $case->incident_date ? $case->incident_date->format('Y-m-d') : null,
                'status' => $case->status,
                'source' => $case->source,
                'unit' => $case->unit,
                'description' => $case->description,
                'reporter' => $case->reporter ? [
                    'name' => $case->reporter->name,
                    'email' => $case->reporter->email
                ] : null,
                'handler' => $case->handler ? [
                    'name' => $case->handler->name,
                    'email' => $case->handler->email
                ] : null,
                'location' => $case->caseLocations->first()?->location ? [
                    'name' => $case->caseLocations->first()->location->location_name,
                    'address' => $case->caseLocations->first()->location->address,
                    'district' => $case->caseLocations->first()->location->district,
                    'regency' => $case->caseLocations->first()->location->regency
                ] : null,
                'suspects' => $case->caseSuspects->map(function ($caseSuspect) {
                    return [
                        'name' => $caseSuspect->suspect->name,
                        'role_in_case' => $caseSuspect->role_in_case,
                        'arrest_date' => $caseSuspect->arrest_date
                    ];
                }),
                'evidence' => $case->evidence->map(function ($evidence) {
                    return [
                        'description' => $evidence->description,
                        'quantity' => $evidence->quantity,
                        'unit' => $evidence->unit,
                        'drug_type' => $evidence->drugType ? $evidence->drugType->drug_name : null
                    ];
                }),
                'reports_count' => $case->reports->count(),
                'created_at' => $case->created_at ? $case->created_at->format('Y-m-d H:i:s') : null,
                'updated_at' => $case->updated_at ? $case->updated_at->format('Y-m-d H:i:s') : null
            ];
        });

        $headers = [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return ResponseFacade::json($exportData, 200, $headers);
    }
}
