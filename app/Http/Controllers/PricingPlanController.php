<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solutions;
use App\Models\SolutionFeatures;
use App\Models\PricingPlans;

class PricingPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Solutions $solution)
    {
        return view('admin.solutions.pricing', [
            'solution' => $solution,
            'pricing' => $solution->pricingPlans()->latest()->get(),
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

        $validated = $request->validate([
            'plan_name' => 'required|string|max:255',
            'monthly_price' => 'nullable|numeric|min:0',
            'yearly_price' => 'nullable|numeric|min:0',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string|max:255',
            'cta_url' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        PricingPlans::create([
            'solution_id' => $solution->id,
            'plan_name' => $validated['plan_name'],
            'monthly_price' => $validated['monthly_price'] ?? null,
            'yearly_price' => $validated['yearly_price'] ?? null,
            'is_popular' => $request->has('is_popular'),
            'features' => array_filter($validated['features'] ?? []),
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success', 'Pricing plan created successfully.');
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
    public function update(Request $request, Solutions $solution, PricingPlans $plan)
    {

        $validated = $request->validate([
            'plan_name' => 'required|string|max:255',
            'monthly_price' => 'nullable|numeric|min:0',
            'yearly_price' => 'nullable|numeric|min:0',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string|max:255',
            'cta_url' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $plan->update([
            'plan_name' => $validated['plan_name'],
            'monthly_price' => $validated['monthly_price'] ?? null,
            'yearly_price' => $validated['yearly_price'] ?? null,
            'is_popular' => $request->has('is_popular'),
            'features' => array_filter($validated['features'] ?? []),
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success', 'Pricing plan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Solutions $solution, PricingPlans $plan)
    {
        $plan->delete();

        return redirect()->back()->with('success', 'Pricing plan deleted successfully.');
    }
}
