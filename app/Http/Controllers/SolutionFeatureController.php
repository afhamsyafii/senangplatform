<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Solutions;
use App\Models\SolutionFeatures;
use App\Models\PricingPlans;
use Illuminate\Support\Facades\DB;

class SolutionFeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Solutions $solution)
    {
        return view('admin.solutions.feature', [
            'solution' => $solution,
            'features' => $solution->features()->latest()->get(),
        ]);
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
    public function store(Request $request, Solutions $solution)
    {
        $request->validate([
            'feature_name' => 'required|string|max:255',
            'feature_description' => 'nullable|string',
            'icon_text' => 'nullable|string',
            'icon_path' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:5000',
            'status' => 'required|in:active,inactive',
        ]);

        $imagePath = null;

        if ($request->hasFile('icon_path')) {
            $imagePath = $request->file('icon_path')->store('solution_features', 'public');
        }

        $nextSort = $solution->features()->max('sort_order') + 1;

        $solution->features()->create([
            'feature_name' => $request->feature_name,
            'feature_description' => $request->feature_description,
            'icon_text' => $request->icon_text,
            'icon_path' => $imagePath,
            'status' => $request->status,
            'sort_order' => $nextSort,
        ]);

        return back()->with('success','Solution feature added successfully.');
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
    public function update(Request $request, Solutions $solution, SolutionFeatures $solutionFeature)
    {
        $request->validate([
            'feature_name' => 'required|string|max:255',
            'feature_description' => 'nullable|string',
            'icon_text' => 'nullable|string',
            'icon_path' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:5000',
            'status' => 'required|in:active,inactive',
        ]);

        $iconPath = $solutionFeature->icon_path;

        if ($request->hasFile('icon_path')) {

            if ($solutionFeature->icon_path && Storage::disk('public')->exists($solutionFeature->icon_path)) {
                Storage::disk('public')->delete($solutionFeature->icon_path);
            }

            $iconPath = $request->file('icon_path')->store('solution_features', 'public');
        }

        $solutionFeature->update([
            'feature_name' => $request->feature_name,
            'feature_description' => $request->feature_description,
            'icon_text' => $request->icon_text,
            'icon_path' => $iconPath,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Solution feature updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Solutions $solution, SolutionFeatures $solutionFeature)
    {

        if ($solutionFeature->icon_path && Storage::disk('public')->exists($solutionFeature->icon_path)) {
            Storage::disk('public')->delete($solutionFeature->icon_path);
        }

        $solutionFeature->delete();

        return back()->with('success', 'Solution feature deleted successfully.');
    }
}
