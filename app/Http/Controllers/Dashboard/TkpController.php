<?php

namespace App\Http\Controllers;

use App\Models\CaseReport;
use App\Models\Tkp;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class TkpController extends Controller
{
    public function index(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        $tkp = Tkp::where('id_kasus', $id_kasus)->latest('id_tkp')->paginate(20);
        return view('tkp.index', compact('case', 'tkp'));
    }

    public function create(string $id_kasus): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        return view('tkp.create', compact('case'));
    }

    public function store(Request $request, string $id_kasus): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        $validated = $request->validate([
            'province_code' => 'required|string|max:10',
            'regency_code'  => 'required|string|max:10',
            'district_code' => 'required|string|max:10',
            'village_code'  => 'required|string|max:10',
            'nama_tkp'      => 'nullable|string|max:150',
            'detail_tkp'    => 'nullable|string',
            'lat'           => 'required|numeric|between:-90,90',
            'lng'           => 'required|numeric|between:-180,180',
        ]);

        DB::transaction(function () use ($validated, $case) {
            $validated['id_kasus'] = $case->id_kasus;
            // Trigger DB akan menyetel geom dari lat/lng dan SRID 4326
            Tkp::create($validated);
        });

        return redirect()->route('cases.tkp.index', $case->id_kasus)->with('success', 'TKP ditambahkan.');
    }

    public function edit(string $id_kasus, string $id_tkp): View
    {
        $case = CaseReport::findOrFail($id_kasus);
        $tkp = Tkp::where('id_kasus', $id_kasus)->findOrFail($id_tkp);
        return view('tkp.edit', compact('case', 'tkp'));
    }

    public function update(Request $request, string $id_kasus, string $id_tkp): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        $validated = $request->validate([
            'province_code' => 'required|string|max:10',
            'regency_code'  => 'required|string|max:10',
            'district_code' => 'required|string|max:10',
            'village_code'  => 'required|string|max:10',
            'nama_tkp'      => 'nullable|string|max:150',
            'detail_tkp'    => 'nullable|string',
            'lat'           => 'required|numeric|between:-90,90',
            'lng'           => 'required|numeric|between:-180,180',
        ]);

        DB::transaction(function () use ($validated, $id_kasus, $id_tkp) {
            $tkp = Tkp::where('id_kasus', $id_kasus)->findOrFail($id_tkp);
            $tkp->update($validated);
        });

        return redirect()->route('cases.tkp.index', $case->id_kasus)->with('success', 'TKP diperbarui.');
    }

    public function destroy(string $id_kasus, string $id_tkp): RedirectResponse
    {
        $case = CaseReport::findOrFail($id_kasus);

        DB::transaction(function () use ($id_kasus, $id_tkp) {
            $tkp = Tkp::where('id_kasus', $id_kasus)->findOrFail($id_tkp);
            $tkp->delete();
        });

        return redirect()->route('cases.tkp.index', $case->id_kasus)->with('success', 'TKP dihapus.');
    }

    /**
     * Endpoint JSON untuk peta MarkerCluster.
     * Mengembalikan semua TKP (opsional filter regency_code) dengan relasi ringkas.
     */
    public function mapFeed(Request $request)
    {
        $reg = $request->get('regency_code');

        $items = Tkp::query()
            ->with([
                'case:id_kasus,nomor_lkn,tanggal_kasus',
                'case.suspects:id_tersangka,id_kasus,nama,kewarganegaraan,usia',
                'case.evidences:id_barang_bukti,id_kasus,nama,jumlah,satuan',
            ])
            ->when($reg, fn($w) => $w->where('regency_code', $reg))
            ->latest('id_tkp')
            ->limit(2000) // batasi agar feed tetap ringan
            ->get([
                'id_tkp','id_kasus','nama_tkp','detail_tkp','lat','lng',
                'province_code','regency_code','district_code','village_code',
                'created_at'
            ]);

        // Format sederhana untuk Leaflet marker-cluster
        return response()->json([
            'count' => $items->count(),
            'data'  => $items->map(function ($p) {
                return [
                    'id_tkp'   => $p->id_tkp,
                    'lat'      => (float)$p->lat,
                    'lng'      => (float)$p->lng,
                    'title'    => $p->nama_tkp,
                    'detail'   => $p->detail_tkp,
                    'wilayah'  => [
                        'province_code' => $p->province_code,
                        'regency_code'  => $p->regency_code,
                        'district_code' => $p->district_code,
                        'village_code'  => $p->village_code,
                    ],
                    'kasus'    => [
                        'id_kasus'      => $p->case->id_kasus ?? null,
                        'nomor_lkn'     => $p->case->nomor_lkn ?? null,
                        'tanggal_kasus' => $p->case->tanggal_kasus ?? null,
                    ],
                    'tersangka' => $p->case?->suspects?->map(fn($s) => [
                        'nama' => $s->nama, 'kewarganegaraan' => $s->kewarganegaraan, 'usia' => $s->usia
                    ])->values() ?? [],
                    'barang_bukti' => $p->case?->evidences?->map(fn($e) => [
                        'nama' => $e->nama, 'jumlah' => $e->jumlah, 'satuan' => $e->satuan
                    ])->values() ?? [],
                ];
            }),
        ]);
    }
}
