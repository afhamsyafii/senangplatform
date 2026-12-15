<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use Carbon\Carbon;

class VisitController extends Controller
{
    public function index()
    {
        $totalVisits = Visit::count();
        $todayVisits = Visit::whereDate('created_at', today())->count();
        $uniqueVisitors = Visit::distinct('ip_address')->count('ip_address');
        $topPages = Visit::select('url')
                    ->groupBy('url')
                    ->orderByRaw('COUNT(*) DESC')
                    ->take(5)
                    ->get();

        return view('admin.visitors.index', compact('totalVisits', 'todayVisits', 'uniqueVisitors', 'topPages'));
    }
}
