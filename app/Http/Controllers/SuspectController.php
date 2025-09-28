<?php

namespace App\Http\Controllers;

use App\Models\CaseReport;
use App\Models\Suspect;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class SuspectController extends Controller
{
    public function index(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        $suspects = Suspect::where('id_kasus', $id_kasus)->latest('id_tersangka')->paginate(20);
        return view('suspects.index', compact('case', 'suspects'));
    }

    public function create(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        return view('suspects.create', compact('case'));
    }

    public function store(Request $request, string $id_kasus): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        $validated = $request->validate([
            'nama'             => 'required|string|max:150',
            'kewarganegaraan'  => 'nullable|string|max:100',
            'usia'             => 'nullable|integer|min:0|max:150',
        ]);

        DB::transaction(function () use ($validated, $case) {
            $validated['id_kasus'] = $case->id_kasus;
            Suspect::create($validated);
        });

        return redirect()->route('cases.suspects.index', $id_kasus)->with('success', 'Tersangka ditambahkan.');
    }

    public function edit(string $id_kasus, string $id_tersangka): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        $suspect = Suspect::where('id_kasus', $id_kasus)->findOrFail($id_tersangka);
        return view('suspects.edit', compact('case', 'suspect'));
    }

    public function update(Request $request, string $id_kasus, string $id_tersangka): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        $validated = $request->validate([
            'nama'             => 'required|string|max:150',
            'kewarganegaraan'  => 'nullable|string|max:100',
            'usia'             => 'nullable|integer|min:0|max:150',
        ]);

        DB::transaction(function () use ($validated, $id_kasus, $id_tersangka) {
            $suspect = Suspect::where('id_kasus', $id_kasus)->findOrFail($id_tersangka);
            $suspect->update($validated);
        });

        return redirect()->route('cases.suspects.index', $case->id_kasus)->with('success', 'Tersangka diperbarui.');
    }

    public function destroy(string $id_kasus, string $id_tersangka): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        DB::transaction(function () use ($id_kasus, $id_tersangka) {
            $suspect = Suspect::where('id_kasus', $id_kasus)->findOrFail($id_tersangka);
            $suspect->delete();
        });

        return redirect()->route('cases.suspects.index', $case->id_kasus)->with('success', 'Tersangka dihapus.');
    }
}
