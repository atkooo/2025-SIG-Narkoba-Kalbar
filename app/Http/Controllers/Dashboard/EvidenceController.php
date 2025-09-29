<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Evidence;
use App\Models\DrugType;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EvidenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Evidence::with(['case', 'drugType', 'collectedBy']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('storage_location', 'like', "%{$search}%")
                  ->orWhereHas('drugType', function($subQ) use ($search) {
                      $subQ->where('drug_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('case', function($subQ) use ($search) {
                      $subQ->where('case_number', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by drug type
        if ($request->filled('drug_type_id')) {
            $query->where('drug_type_id', $request->drug_type_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $evidence = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total' => Evidence::count(),
            'active' => Evidence::where('status', 'active')->count(),
            'disposed' => Evidence::where('status', 'disposed')->count(),
            'destroyed' => Evidence::where('status', 'destroyed')->count(),
            'total_value' => Evidence::sum('quantity'),
        ];

        $drugTypes = DrugType::where('active', true)->orderBy('drug_name')->get();

        return view('dashboard.evidence.index', compact('evidence', 'stats', 'drugTypes'));
    }

    public function create() 
    {
        $cases = CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])
            ->orderBy('case_number')->get();
        
        $drugTypes = DrugType::where('active', true)->orderBy('drug_name')->get();
        
        return view('dashboard.evidence.create', compact('cases', 'drugTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
            'drug_type_id' => 'required|exists:drug_types,drug_type_id',
            'quantity' => 'required|numeric|min:0',
            'description' => 'required|string',
            'storage_location' => 'required|string',
            'collected_at' => 'required|date',
            'status' => 'required|in:active,disposed,destroyed',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Upload photos if any
            $photoPaths = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('evidence_photos', 'public');
                    $photoPaths[] = $path;
                }
            }

            // Create evidence
            $evidence = Evidence::create([
                'case_id' => $request->case_id,
                'drug_type_id' => $request->drug_type_id,
                'quantity' => $request->quantity,
                'description' => $request->description,
                'storage_location' => $request->storage_location,
                'collected_at' => $request->collected_at,
                'collected_by' => auth()->id(),
                'status' => $request->status,
                'photos' => json_encode($photoPaths),
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('dashboard.evidence.show', $evidence->evidence_id)
                ->with('success', 'Barang bukti berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded photos if database fails
            if (!empty($photoPaths)) {
                foreach ($photoPaths as $path) {
                    Storage::disk('public')->delete($path);
                }
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan barang bukti: ' . $e->getMessage()]);
        }
    }

    public function show(Evidence $evidence)
    {
        $evidence->load(['case.reporter', 'case.handler', 'drugType', 'collectedBy']);
        
        return view('dashboard.evidence.show', compact('evidence'));
    }

    public function edit(Evidence $evidence)
    {
        $cases = CaseModel::orderBy('case_number')->get(['case_id', 'case_number']);
        $drugTypes = DrugType::where('active', true)->orderBy('drug_name')->get();
        
        return view('dashboard.evidence.edit', compact('evidence', 'cases', 'drugTypes'));
    }

    public function update(Request $request, Evidence $evidence)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
            'drug_type_id' => 'required|exists:drug_types,drug_type_id',
            'quantity' => 'required|numeric|min:0',
            'description' => 'required|string',
            'storage_location' => 'required|string',
            'collected_at' => 'required|date',
            'status' => 'required|in:active,disposed,destroyed',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $currentPhotos = json_decode($evidence->photos ?? '[]', true) ?? [];
            $photoPaths = $currentPhotos;

            // Handle new photo uploads
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('evidence_photos', 'public');
                    $photoPaths[] = $path;
                }
            }

            // Handle photo deletions
            if ($request->has('delete_photos')) {
                foreach ($request->delete_photos as $photoPath) {
                    if (($key = array_search($photoPath, $photoPaths)) !== false) {
                        unset($photoPaths[$key]);
                        Storage::disk('public')->delete($photoPath);
                    }
                }
                $photoPaths = array_values($photoPaths); // Reindex array
            }

            // Update evidence
            $evidence->update([
                'case_id' => $request->case_id,
                'drug_type_id' => $request->drug_type_id,
                'quantity' => $request->quantity,
                'description' => $request->description,
                'storage_location' => $request->storage_location,
                'collected_at' => $request->collected_at,
                'status' => $request->status,
                'photos' => json_encode($photoPaths),
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('dashboard.evidence.show', $evidence->evidence_id)
                ->with('success', 'Barang bukti berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui barang bukti: ' . $e->getMessage()]);
        }
    }

    public function destroy(Evidence $evidence)
    {
        try {
            // Delete associated photos
            $photos = json_decode($evidence->photos ?? '[]', true) ?? [];
            foreach ($photos as $photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            $evidence->delete();

            return redirect()->route('dashboard.evidence.index')
                ->with('success', 'Barang bukti berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus barang bukti: ' . $e->getMessage()]);
        }
    }

    public function printLabel(Evidence $evidence)
    {
        $evidence->load(['case', 'drugType']);
        
        return view('dashboard.evidence.label', compact('evidence'));
    }
}
