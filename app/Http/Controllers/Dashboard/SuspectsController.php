<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Suspect;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SuspectsController extends Controller
{
    public function index(Request $request)
    {
        $suspects = Suspect::with('caseSuspects.case')->orderBy('full_name', 'asc')->get();
        
        $stats = [
            'total' => Suspect::count(),
            'male' => Suspect::where('gender', 'male')->count(),
            'female' => Suspect::where('gender', 'female')->count(),
            'young' => Suspect::where('age', '<', 25)->count(),
        ];

        return view('dashboard.suspects.index', compact('suspects', 'stats'));
    }

    public function create()
    {
        $cases = CaseModel::whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan'])
            ->orderBy('case_number')->get();
        
        return view('dashboard.suspects.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|regex:/^[0-9]+$/|unique:suspects,nik',
            'alias' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:laki-laki,perempuan',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'occupation' => 'required|string|max:100',
            'phone_number' => 'nullable|string|max:15',
            'case_id' => 'required|exists:cases,case_id',
            'role_in_case' => 'required|in:pelaku_utama,pelaku_pendukung,saksi,korban',
        ]);

        try {
            DB::beginTransaction();

            
            $suspect = Suspect::create([
                'full_name' => $request->full_name,
                'nik' => $request->nik,
                'alias' => $request->alias,
                'father_name' => $request->father_name,
                'nationality' => $request->nationality,
                'date_of_birth' => $request->birth_date,
                'birth_place' => $request->birth_place,
                'age' => $request->age,
                'address' => $request->address,
                'occupation' => $request->occupation,
                'phone_number' => $request->phone_number,
                'gender' => $request->gender,
            ]);

            
            $suspect->caseSuspects()->create([
                'case_id' => $request->case_id,
                'role_in_case' => $request->role_in_case,
            ]);

            DB::commit();

            return redirect()->route('dashboard.suspects.show', $suspect->suspect_id)
                ->with('success', 'Tersangka berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan tersangka: ' . $e->getMessage()]);
        }
    }

    public function show(Suspect $suspect)
    {
        $suspect->load(['caseSuspects.case.reporter', 'caseSuspects.case.handler']);
        
        return view('dashboard.suspects.show', compact('suspect'));
    }

    public function edit(Suspect $suspect)
    {
        $cases = CaseModel::orderBy('case_number')->get(['case_id', 'case_number']);
        
        return view('dashboard.suspects.edit', compact('suspect', 'cases'));
    }

    public function update(Request $request, Suspect $suspect)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:suspects,nik,' . $suspect->suspect_id . ',suspect_id',
            'alias' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:laki-laki,perempuan',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'occupation' => 'required|string|max:100',
            'phone_number' => 'nullable|string|max:15',
        ]);

        try {
            $suspect->update([
                'full_name' => $request->full_name,
                'nik' => $request->nik,
                'alias' => $request->alias,
                'father_name' => $request->father_name,
                'nationality' => $request->nationality,
                'date_of_birth' => $request->birth_date,
                'birth_place' => $request->birth_place,
                'age' => $request->age,
                'address' => $request->address,
                'occupation' => $request->occupation,
                'phone_number' => $request->phone_number,
                'gender' => $request->gender,
            ]);

            return redirect()->route('dashboard.suspects.show', $suspect->suspect_id)
                ->with('success', 'Data tersangka berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data tersangka: ' . $e->getMessage()]);
        }
    }

    public function destroy(Suspect $suspect)
    {
        try {
            $suspectName = $suspect->full_name;
            $suspect->delete();

            return redirect()->route('dashboard.suspects.index')
                ->with('success', 'Tersangka ' . $suspectName . ' berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus tersangka: ' . $e->getMessage()]);
        }
    }

    public function export(Request $request)
    {
        try {
            $query = Suspect::with('caseSuspects.case');
            
            
            if ($request->has('gender') && $request->gender) {
                $query->where('gender', $request->gender);
            }
            
            if ($request->has('age_range') && $request->age_range) {
                switch ($request->age_range) {
                    case 'young':
                        $query->where('age', '<', 25);
                        break;
                    case 'adult':
                        $query->whereBetween('age', [25, 60]);
                        break;
                    case 'senior':
                        $query->where('age', '>', 60);
                        break;
                }
            }
            
            if ($request->has('nationality') && $request->nationality) {
                $query->where('nationality', $request->nationality);
            }
            
            $suspects = $query->orderBy('full_name')->get();
            
            $pdf = Pdf::loadView('dashboard.suspects.export-pdf', compact('suspects'))
                ->setPaper('a4', 'landscape')
                ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            
            return $pdf->download('daftar-tersangka-' . date('Y-m-d') . '.pdf');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengekspor data: ' . $e->getMessage()]);
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,export',
            'suspect_ids' => 'required|array|min:1',
            'suspect_ids.*' => 'exists:suspects,suspect_id'
        ]);

        try {
            $suspectIds = $request->suspect_ids;
            $suspects = Suspect::whereIn('suspect_id', $suspectIds)->get();

            switch ($request->action) {
                case 'delete':
                    Suspect::whereIn('suspect_id', $suspectIds)->delete();
                    return redirect()->route('dashboard.suspects.index')
                        ->with('success', count($suspectIds) . ' tersangka berhasil dihapus');
                        
                case 'export':
                    $pdf = Pdf::loadView('dashboard.suspects.export-pdf', compact('suspects'))
                        ->setPaper('a4', 'landscape')
                        ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
                    
                    return $pdf->download('daftar-tersangka-terpilih-' . date('Y-m-d') . '.pdf');
            }
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat melakukan aksi: ' . $e->getMessage()]);
        }
    }
}
