<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Evidence;
use App\Models\DrugType;
use App\Models\CaseModel;
use App\Models\EvidenceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EvidenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Evidence::with(['case', 'drugType', 'collectedBy', 'location']);
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('description', 'like', "%{$searchTerm}%")
                  ->orWhereHas('case', function($caseQuery) use ($searchTerm) {
                      $caseQuery->where('case_number', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('drugType', function($drugQuery) use ($searchTerm) {
                      $drugQuery->where('drug_name', 'like', "%{$searchTerm}%");
                  });
            });
        }
        
        $evidence = $query->orderBy('evidence_id', 'desc')->get();
        
        $stats = [
            'total' => Evidence::count(),
            'active' => Evidence::where('status', 'tersimpan')->count(),
            'disposed' => Evidence::where('status', 'diproses')->count(),
            'destroyed' => Evidence::where('status', 'dihancurkan')->count(),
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
        $locations = \App\Models\Location::orderBy('location_name')->get(['location_id', 'location_name']);
        
        return view('dashboard.evidence.create', compact('cases', 'drugTypes', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
            'drug_type_id' => 'required|exists:drug_types,drug_type_id',
            'quantity' => 'required|numeric|min:0',
            'description' => 'required|string',
            'location_id' => 'required|exists:locations,location_id',
            'collected_at' => 'required|date',
            'status' => 'required|in:tersimpan,diproses,dihancurkan',
            'photos.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,txt|max:2048',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            
            $photoPaths = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('evidence_photos', 'public');
                    $photoPaths[] = $path;
                }
            }

            
            $evidence = Evidence::create([
                'case_id' => $request->case_id,
                'drug_type_id' => $request->drug_type_id,
                'quantity' => $request->quantity,
                'description' => $request->description,
                'location_id' => $request->location_id,
                'storage_location' => $request->storage_location,
                'collected_at' => $request->collected_at,
                'collected_by' => auth()->id(),
                'status' => $request->status,
                'photos' => json_encode($photoPaths),
                'notes' => $request->notes,
            ]);

            DB::commit();

            
            EvidenceHistory::logAction(
                $evidence->evidence_id,
                'created',
                null,
                null,
                null,
                'Barang bukti baru dibuat',
                ['case_number' => $evidence->case->case_number ?? null]
            );

            return redirect()->route('dashboard.evidence.show', $evidence->evidence_id)
                ->with('success', 'Barang bukti berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            
            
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
        $evidence->load(['case.reporter', 'case.handler', 'drugType', 'collectedBy', 'location']);
        
        return view('dashboard.evidence.show', compact('evidence'));
    }

    public function edit(Evidence $evidence)
    {
        $cases = CaseModel::orderBy('case_number')->get(['case_id', 'case_number']);
        $drugTypes = DrugType::where('active', true)->orderBy('drug_name')->get();
        $locations = \App\Models\Location::orderBy('location_name')->get(['location_id', 'location_name']);
        
        return view('dashboard.evidence.edit', compact('evidence', 'cases', 'drugTypes', 'locations'));
    }

    public function update(Request $request, Evidence $evidence)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
            'drug_type_id' => 'required|exists:drug_types,drug_type_id',
            'quantity' => 'required|numeric|min:0',
            'description' => 'required|string',
            'location_id' => 'required|exists:locations,location_id',
            'collected_at' => 'required|date',
            'status' => 'required|in:tersimpan,diproses,dihancurkan',
            'photos.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,txt|max:2048',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $currentPhotos = json_decode($evidence->photos ?? '[]', true) ?? [];
            $photoPaths = $currentPhotos;

            
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('evidence_photos', 'public');
                    $photoPaths[] = $path;
                }
            }

            
            if ($request->has('delete_photos')) {
                foreach ($request->delete_photos as $photoPath) {
                    if (($key = array_search($photoPath, $photoPaths)) !== false) {
                        unset($photoPaths[$key]);
                        Storage::disk('public')->delete($photoPath);
                    }
                }
                $photoPaths = array_values($photoPaths); 
            }

            
            $oldData = $evidence->toArray();
            $evidence->update([
                'case_id' => $request->case_id,
                'drug_type_id' => $request->drug_type_id,
                'quantity' => $request->quantity,
                'description' => $request->description,
                'location_id' => $request->location_id,
                'storage_location' => $request->storage_location,
                'collected_at' => $request->collected_at,
                'status' => $request->status,
                'photos' => json_encode($photoPaths),
                'notes' => $request->notes,
            ]);

            
            $newData = $evidence->fresh()->toArray();
            foreach ($oldData as $field => $oldValue) {
                if ($field !== 'updated_at' && $oldValue != $newData[$field]) {
                    EvidenceHistory::logAction(
                        $evidence->evidence_id,
                        'updated',
                        $field,
                        $oldValue,
                        $newData[$field],
                        "Field {$field} diubah"
                    );
                }
            }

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
            
            EvidenceHistory::logAction(
                $evidence->evidence_id,
                'deleted',
                null,
                null,
                null,
                'Barang bukti dihapus',
                ['case_number' => $evidence->case->case_number ?? null]
            );

            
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
        $evidence->load(['case', 'drugType', 'location']);
        
        $pdf = Pdf::loadView('dashboard.evidence.label', compact('evidence'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('evidence-label-' . $evidence->evidence_id . '.pdf');
    }

    public function history(Evidence $evidence)
    {
        $histories = $evidence->histories()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('dashboard.evidence.history', compact('evidence', 'histories'));
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'pdf');
        
        $evidence = Evidence::with(['case', 'drugType', 'collectedBy', 'location'])
            ->orderBy('evidence_id', 'desc')
            ->get();
        
        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dashboard.evidence.export-pdf', compact('evidence'));
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download('evidence-report-' . now()->format('Y-m-d') . '.pdf');
        }
        
        
        return response()->json(['message' => 'Excel export not implemented yet']);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,update_status',
            'evidence_ids' => 'required|array|min:1',
            'evidence_ids.*' => 'exists:evidence,evidence_id',
            'status' => 'required_if:action,update_status|in:tersimpan,diproses,dihancurkan'
        ]);

        $evidenceIds = $request->evidence_ids;
        $action = $request->action;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'delete':
                    $evidence = Evidence::whereIn('evidence_id', $evidenceIds)->get();
                    foreach ($evidence as $item) {
                        
                        EvidenceHistory::logAction(
                            $item->evidence_id,
                            'deleted',
                            null,
                            null,
                            null,
                            'Barang bukti dihapus melalui bulk action',
                            ['case_number' => $item->case->case_number ?? null]
                        );
                        
                        
                        $photos = json_decode($item->photos ?? '[]', true) ?? [];
                        foreach ($photos as $photo) {
                            Storage::disk('public')->delete($photo);
                        }
                        $item->delete();
                    }
                    $message = count($evidenceIds) . ' barang bukti berhasil dihapus';
                    break;

                case 'update_status':
                    $evidenceItems = Evidence::whereIn('evidence_id', $evidenceIds)->get();
                    foreach ($evidenceItems as $item) {
                        $oldStatus = $item->status;
                        $item->update(['status' => $request->status]);
                        
                        EvidenceHistory::logAction(
                            $item->evidence_id,
                            'status_changed',
                            'status',
                            $oldStatus,
                            $request->status,
                            'Status diubah melalui bulk action'
                        );
                    }
                    $message = count($evidenceIds) . ' barang bukti berhasil diupdate statusnya';
                    break;
            }

            DB::commit();
            return redirect()->route('dashboard.evidence.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}
