<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        // Filter sederhana via query string; front-end akan panggil /map/feed yang sudah ada
        return view('map.index', [
            'province_code' => $request->get('province_code'),
            'regency_code'  => $request->get('regency_code'),
        ]);
    }
}
