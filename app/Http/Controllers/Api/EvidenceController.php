<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EvidenceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Evidence::with(['case', 'drugType', 'collectedBy', 'location'])
            ->orderBy('evidence_id', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('drugType', function($drugQuery) use ($search) {
                      $drugQuery->where('drug_name', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $evidence = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $evidence->items(),
            'pagination' => [
                'current_page' => $evidence->currentPage(),
                'last_page' => $evidence->lastPage(),
                'per_page' => $evidence->perPage(),
                'total' => $evidence->total(),
            ]
        ]);
    }

    public function show($id): JsonResponse
    {
        $evidence = Evidence::find($id);
        
        if (!$evidence) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        $evidence->load(['case.reporter', 'case.handler', 'drugType', 'collectedBy', 'location']);

        return response()->json([
            'success' => true,
            'data' => $evidence
        ]);
    }
}
