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
        // Get statistics for public display
        $stats = [
            'total_cases' => CaseModel::count(),
            'total_suspects' => Suspect::count(),
            'this_month_cases' => CaseModel::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        return view('public.index', compact('stats'));
    }
}
