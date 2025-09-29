<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationsController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with('caseLocations.case');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('location_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('regency', 'like', "%{$search}%")
                  ->orWhere('province', 'like', "%{$search}%");
            });
        }

        // Filter by location type
        if ($request->filled('location_type')) {
            $query->where('location_type', $request->location_type);
        }

        // Filter by province
        if ($request->filled('province')) {
            $query->where('province', $request->province);
        }

        $locations = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total' => Location::count(),
            'crime_scene' => Location::where('location_type', 'crime_scene')->count(),
            'warehouse' => Location::where('location_type', 'warehouse')->count(),
            'court' => Location::where('location_type', 'court')->count(),
            'prison' => Location::where('location_type', 'prison')->count(),
        ];

        $provinces = Location::distinct()->pluck('province')->filter()->sort()->values();
        $locationTypes = ['crime_scene', 'warehouse', 'court', 'prison'];

        return view('dashboard.locations.index', compact('locations', 'stats', 'provinces', 'locationTypes'));
    }

    public function create()
    {
        return view('dashboard.locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location_name' => 'required|string|max:100',
            'address' => 'required|string',
            'district' => 'required|string|max:100',
            'regency' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_type' => 'required|in:crime_scene,warehouse,court,prison',
        ]);

        try {
            Location::create($request->all());

            return redirect()->route('dashboard.locations.index')
                ->with('success', 'Lokasi berhasil ditambahkan');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan lokasi: ' . $e->getMessage()]);
        }
    }

    public function show(Location $location)
    {
        $location->load(['caseLocations.case.reporter', 'caseLocations.case.handler']);
        
        return view('dashboard.locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        return view('dashboard.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $request->validate([
            'location_name' => 'required|string|max:100',
            'address' => 'required|string',
            'district' => 'required|string|max:100',
            'regency' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_type' => 'required|in:crime_scene,warehouse,court,prison',
        ]);

        try {
            $location->update($request->all());

            return redirect()->route('dashboard.locations.show', $location->location_id)
                ->with('success', 'Lokasi berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui lokasi: ' . $e->getMessage()]);
        }
    }

    public function destroy(Location $location)
    {
        try {
            $locationName = $location->location_name;
            $location->delete();

            return redirect()->route('dashboard.locations.index')
                ->with('success', 'Lokasi ' . $locationName . ' berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus lokasi: ' . $e->getMessage()]);
        }
    }

    public function getByType(Request $request)
    {
        $type = $request->get('type');
        $locations = Location::where('location_type', $type)->get(['location_id', 'location_name', 'address']);
        
        return response()->json($locations);
    }
}
