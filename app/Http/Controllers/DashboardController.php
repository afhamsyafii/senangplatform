<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Solutions;
use Illuminate\Http\Request;
use App\Models\Visit;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Visitor statistics
        $totalVisits = Visit::count();
        $yearVisits = Visit::whereYear('created_at', Carbon::now()->year)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->count();
        $monthlyVisits = Visit::whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->count();
        $todayVisits = Visit::whereDate('created_at', today())->count();
        $visitors = Visit::latest('visit_date')->take(10)->get();
        $uniqueVisitors = Visit::distinct('ip_address')->count('ip_address');

        // Get last 7 days visitors for chart
        $last7Days = collect(range(6, 0))->map(fn($i) => Carbon::now()->subDays($i)->format('Y-m-d'));
        $last7Counts = $last7Days->map(fn($date) => 
            Visit::whereDate('visit_date', $date)->count()
        );

        $totalSolutions = Solutions::count();
        $totalMessages = Contact::count();
        $mailReceived = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalVisits', 
            'todayVisits',
            'uniqueVisitors', 
            'monthlyVisits', 
            'totalSolutions', 
            'totalMessages',
            'yearVisits',
            'visitors',
            'last7Counts',
            'last7Days',
            'mailReceived'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
