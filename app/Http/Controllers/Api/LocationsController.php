<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LocationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Location::with(['caseLocations.case'])
            ->orderBy('location_name', 'asc');

        // Filter by regency
        if ($request->filled('regency')) {
            $query->where('regency', $request->regency);
        }

        // Filter by district
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('location_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('regency', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $locations = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $locations->items(),
            'pagination' => [
                'current_page' => $locations->currentPage(),
                'last_page' => $locations->lastPage(),
                'per_page' => $locations->perPage(),
                'total' => $locations->total(),
            ]
        ]);
    }

    public function show($id): JsonResponse
    {
        $location = Location::find($id);
        
        if (!$location) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        $location->load(['caseLocations.case.reporter', 'caseLocations.case.handler']);

        return response()->json([
            'success' => true,
            'data' => $location
        ]);
    }
}
