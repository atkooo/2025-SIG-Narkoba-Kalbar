<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Suspect;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SuspectsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Suspect::with(['caseSuspects.case'])
            ->orderBy('full_name', 'asc');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('alias', 'like', "%{$search}%");
            });
        }

        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $suspects = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $suspects->items(),
            'pagination' => [
                'current_page' => $suspects->currentPage(),
                'last_page' => $suspects->lastPage(),
                'per_page' => $suspects->perPage(),
                'total' => $suspects->total(),
            ]
        ]);
    }

    public function show($id): JsonResponse
    {
        $suspect = Suspect::find($id);
        
        if (!$suspect) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        $suspect->load(['caseSuspects.case.reporter', 'caseSuspects.case.handler']);

        return response()->json([
            'success' => true,
            'data' => $suspect
        ]);
    }
}
