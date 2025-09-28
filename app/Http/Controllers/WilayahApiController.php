<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WilayahApiController extends Controller
{
    // Base API (Emsifa). Ganti kalau kamu pakai sumber lain.
    protected string $base = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function provinces()
    {
        $res = Http::timeout(10)->get("{$this->base}/provinces.json");
        return response()->json($res->json());
    }

    public function regencies($province_code)
    {
        $res = Http::timeout(10)->get("{$this->base}/regencies/{$province_code}.json");
        return response()->json($res->json());
    }

    public function districts($regency_code)
    {
        $res = Http::timeout(10)->get("{$this->base}/districts/{$regency_code}.json");
        return response()->json($res->json());
    }

    public function villages($district_code)
    {
        $res = Http::timeout(10)->get("{$this->base}/villages/{$district_code}.json");
        return response()->json($res->json());
    }
}
