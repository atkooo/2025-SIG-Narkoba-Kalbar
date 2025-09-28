<?php

namespace App\Http\Controllers;

use App\Models\CaseReport;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class EvidenceController extends Controller
{
    public function index(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        $evidences = Evidence::where('id_kasus', $id_kasus)->latest('id_barang_bukti')->paginate(20);
        return view('evidences.index', compact('case', 'evidences'));
    }

    public function create(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        return view('evidences.create', compact('case'));
    }

    public function store(Request $request, string $id_kasus): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        $validated = $request->validate([
            'nama'   => 'required|string|max:150',
            'jumlah' => 'nullable|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($validated, $case) {
            $validated['id_kasus'] = $case->id_kasus;
            Evidence::create($validated);
        });

        return redirect()->route('cases.evidences.index', $id_kasus)->with('success', 'Barang bukti ditambahkan.');
    }

    public function edit(string $id_kasus, string $id_barang_bukti): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        $evidence = Evidence::where('id_kasus', $id_kasus)->findOrFail($id_barang_bukti);
        return view('evidences.edit', compact('case', 'evidence'));
    }

    public function update(Request $request, string $id_kasus, string $id_barang_bukti): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        $validated = $request->validate([
            'nama'   => 'required|string|max:150',
            'jumlah' => 'nullable|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($validated, $id_kasus, $id_barang_bukti) {
            $evidence = Evidence::where('id_kasus', $id_kasus)->findOrFail($id_barang_bukti);
            $evidence->update($validated);
        });

        return redirect()->route('cases.evidences.index', $case->id_kasus)->with('success', 'Barang bukti diperbarui.');
    }

    public function destroy(string $id_kasus, string $id_barang_bukti): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        DB::transaction(function () use ($id_kasus, $id_barang_bukti) {
            $evidence = Evidence::where('id_kasus', $id_kasus)->findOrFail($id_barang_bukti);
            $evidence->delete();
        });

        return redirect()->route('cases.evidences.index', $case->id_kasus)->with('success', 'Barang bukti dihapus.');
    }
}
