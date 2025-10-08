<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Suspect;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        
        $stats = [
            'total_cases' => CaseModel::count(),
            'total_suspects' => Suspect::count(),
            'this_month_cases' => CaseModel::whereMonth('incident_date', now()->month)
                ->whereYear('incident_date', now()->year)->count(),
        ];

        return view('public.home', compact('stats'));
    }
}
