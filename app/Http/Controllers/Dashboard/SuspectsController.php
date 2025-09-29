<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Suspect;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuspectsController extends Controller
{
    public function index(Request $request)
    {
        $query = Suspect::with('caseSuspects.case');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('occupation', 'like', "%{$search}%");
            });
        }

        // Filter by age range
        if ($request->filled('age_from')) {
            $query->where('age', '>=', $request->age_from);
        }
        if ($request->filled('age_to')) {
            $query->where('age', '<=', $request->age_to);
        }

        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $suspects = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total' => Suspect::count(),
            'male' => Suspect::where('gender', 'laki-laki')->count(),
            'female' => Suspect::where('gender', 'perempuan')->count(),
            'this_month' => Suspect::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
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
            'nik' => 'required|string|size:16|unique:suspects,nik',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:laki-laki,perempuan',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'occupation' => 'required|string|max:100',
            'phone_number' => 'nullable|string|max:15',
            'case_id' => 'required|exists:cases,case_id',
            'role_in_case' => 'required|in:pelaku,terlapor,saksi',
        ]);

        try {
            DB::beginTransaction();

            // Create suspect
            $suspect = Suspect::create([
                'full_name' => $request->full_name,
                'nik' => $request->nik,
                'age' => $request->age,
                'gender' => $request->gender,
                'birth_place' => $request->birth_place,
                'birth_date' => $request->birth_date,
                'address' => $request->address,
                'occupation' => $request->occupation,
                'phone_number' => $request->phone_number,
            ]);

            // Link suspect to case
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
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:laki-laki,perempuan',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'occupation' => 'required|string|max:100',
            'phone_number' => 'nullable|string|max:15',
        ]);

        try {
            $suspect->update($request->only([
                'full_name', 'nik', 'age', 'gender', 'birth_place', 
                'birth_date', 'address', 'occupation', 'phone_number'
            ]));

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
}
