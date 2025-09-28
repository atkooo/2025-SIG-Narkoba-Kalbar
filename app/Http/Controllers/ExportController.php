<?php

namespace App\Http\Controllers;

use App\Models\Tkp;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function tkpCsv(Request $request): StreamedResponse
    {
        $reg = $request->get('regency_code');

        $query = Tkp::query()
            ->with(['case:id_kasus,nomor_lkn,tanggal_kasus'])
            ->when($reg, fn($w)=>$w->where('regency_code', $reg))
            ->orderByDesc('id_tkp');

        $filename = 'tkp_export.csv';

        return response()->streamDownload(function() use ($query) {
            $out = fopen('php://output','w');
            // header
            fputcsv($out, [
                'id_tkp','id_kasus','nomor_lkn','tanggal_kasus',
                'nama_tkp','detail_tkp','lat','lng',
                'province_code','regency_code','district_code','village_code',
                'created_at'
            ]);
            $query->chunk(500, function($rows) use ($out){
                foreach ($rows as $r){
                    fputcsv($out, [
                        $r->id_tkp,
                        $r->id_kasus,
                        $r->case->nomor_lkn ?? null,
                        $r->case->tanggal_kasus ?? null,
                        $r->nama_tkp,
                        preg_replace("/\r|\n/", ' ', (string)$r->detail_tkp),
                        $r->lat, $r->lng,
                        $r->province_code, $r->regency_code, $r->district_code, $r->village_code,
                        $r->created_at
                    ]);
                }
            });
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function tkpGeojson(Request $request)
    {
        $reg = $request->get('regency_code');

        $items = Tkp::query()
            ->with(['case:id_kasus,nomor_lkn,tanggal_kasus'])
            ->when($reg, fn($w)=>$w->where('regency_code', $reg))
            ->orderByDesc('id_tkp')
            ->limit(100000) // guard
            ->get();

        $fc = [
            'type' => 'FeatureCollection',
            'features' => $items->map(function($r){
                return [
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => 'Point',
                        'coordinates' => [(float)$r->lng, (float)$r->lat],
                    ],
                    'properties' => [
                        'id_tkp'        => $r->id_tkp,
                        'id_kasus'      => $r->id_kasus,
                        'nomor_lkn'     => $r->case->nomor_lkn ?? null,
                        'tanggal_kasus' => $r->case->tanggal_kasus ?? null,
                        'nama_tkp'      => $r->nama_tkp,
                        'detail_tkp'    => $r->detail_tkp,
                        'province_code' => $r->province_code,
                        'regency_code'  => $r->regency_code,
                        'district_code' => $r->district_code,
                        'village_code'  => $r->village_code,
                        'created_at'    => $r->created_at,
                    ],
                ];
            })->values(),
        ];

        return response()->json($fc, 200, [
            'Content-Disposition' => 'attachment; filename="tkp_export.geojson"',
        ]);
    }
}
