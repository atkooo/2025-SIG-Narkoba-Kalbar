<?php

namespace App\Http\Controllers;

use App\Models\CaseReport;
use App\Models\Suspect;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class CaseReportController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->get('q');

        $cases = CaseReport::query()
            ->when($q, fn($w) =>
            $w->where('nomor_lkn', 'like', "%{$q}%")
                ->orWhere('tanggal_kasus', 'like', "%{$q}%"))
            ->latest('id_kasus')
            ->paginate(15)->appends($request->query());


        return view('cases.index', compact('cases', 'q'));
    }

    public function create(): View
    {
        return view('cases.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_lkn'     => 'required|string|max:100|unique:cases,nomor_lkn',
            'tanggal_kasus' => 'nullable|date',
        ]);

        DB::transaction(function () use ($validated) {
            CaseReport::create($validated);
        });

        return redirect()->route('cases.index')->with('success', 'Kasus dibuat.');
    }

    public function show(string $id_kasus): View
    {
        $case = CaseReport::with(['suspects', 'evidences', 'tkp'])->findOrFail($id_kasus);
        return view('cases.show', compact('case'));
    }

    public function edit(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        return view('cases.edit', compact('case'));
    }

    public function update(Request $request, string $id_kasus): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_lkn'     => "required|string|max:100|unique:cases,nomor_lkn,{$id_kasus},id_kasus",
            'tanggal_kasus' => 'nullable|date',
        ]);

        DB::transaction(function () use ($validated, $id_kasus) {
            $case = CaseReport::findOrFail($id_kasus);
            $case->update($validated);
        });

        return redirect()->route('cases.show', $id_kasus)->with('success', 'Kasus diperbarui.');
    }

    public function destroy(string $id_kasus): RedirectResponse
    {
        DB::transaction(function () use ($id_kasus) {
            $case = CaseReport::findOrFail($id_kasus);
            $case->delete(); // anak2 ikut terhapus (cascade on delete)
        });

        return redirect()->route('cases.index')->with('success', 'Kasus dihapus.');
    }

    public function editRelated(string $id_kasus): View
    {
        $case = CaseReport::with(['suspects', 'evidences'])->findOrFail($id_kasus);
        return view('cases.edit_related', compact('case'));
    }

    public function updateRelated(Request $request, string $id_kasus): RedirectResponse
    {
        $case = CaseReport::with(['suspects', 'evidences'])->findOrFail($id_kasus);

        // VALIDASI array
        $validated = $request->validate([
            'suspects'                 => 'array',
            'suspects.*.id'            => 'nullable|integer',
            'suspects.*.nama'          => 'required_with:suspects|string|max:150',
            'suspects.*.kewarganegaraan' => 'nullable|string|max:100',
            'suspects.*.usia'          => 'nullable|integer|min:0|max:150',

            'evidences'                => 'array',
            'evidences.*.id'           => 'nullable|integer',
            'evidences.*.nama'         => 'required_with:evidences|string|max:150',
            'evidences.*.jumlah'       => 'nullable|numeric|min:0',
            'evidences.*.satuan'       => 'nullable|string|max:50',
        ]);

        // --------- Sinkron Suspects
        $keepSuspectIds = [];
        foreach (($validated['suspects'] ?? []) as $row) {
            // lewati baris kosong yang tidak punya nama
            if (!isset($row['nama']) || $row['nama'] === '') continue;

            if (!empty($row['id'])) {
                // UPDATE
                $s = Suspect::where('id_kasus', $case->id_kasus)->findOrFail($row['id']);
                $s->update([
                    'nama'            => $row['nama'],
                    'kewarganegaraan' => $row['kewarganegaraan'] ?? null,
                    'usia'            => $row['usia'] ?? null,
                ]);
                $keepSuspectIds[] = $s->id_tersangka;
            } else {
                // CREATE
                $s = Suspect::create([
                    'id_kasus'        => $case->id_kasus,
                    'nama'            => $row['nama'],
                    'kewarganegaraan' => $row['kewarganegaraan'] ?? null,
                    'usia'            => $row['usia'] ?? null,
                ]);
                $keepSuspectIds[] = $s->id_tersangka;
            }
        }
        // DELETE yang tidak ada lagi di form
        $case->suspects()->whereNotIn('id_tersangka', $keepSuspectIds ?: [0])->delete();

        // --------- Sinkron Evidences
        $keepEvidenceIds = [];
        foreach (($validated['evidences'] ?? []) as $row) {
            if (!isset($row['nama']) || $row['nama'] === '') continue;

            if (!empty($row['id'])) {
                $e = Evidence::where('id_kasus', $case->id_kasus)->findOrFail($row['id']);
                $e->update([
                    'nama'   => $row['nama'],
                    'jumlah' => $row['jumlah'] ?? null,
                    'satuan' => $row['satuan'] ?? null,
                ]);
                $keepEvidenceIds[] = $e->id_barang_bukti;
            } else {
                $e = Evidence::create([
                    'id_kasus' => $case->id_kasus,
                    'nama'     => $row['nama'],
                    'jumlah'   => $row['jumlah'] ?? null,
                    'satuan'   => $row['satuan'] ?? null,
                ]);
                $keepEvidenceIds[] = $e->id_barang_bukti;
            }
        }
        $case->evidences()->whereNotIn('id_barang_bukti', $keepEvidenceIds ?: [0])->delete();

        return redirect()->route('cases.show', $case->id_kasus)->with('success', 'Relasi kasus diperbarui.');
    }
}
