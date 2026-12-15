<?php

namespace App\Http\Controllers;

use App\Models\Solutions;
use App\Support\EditorialHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SolutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.solutions.index', [
            'solutions' => Solutions::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.solutions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:solutions',
            'category' => 'required',
            'overview' => 'nullable',
            'solution_content' => 'nullable|string|max:100000',
            'theme_color' => 'nullable',
            'solution_url' => 'nullable',
            'logo_path' => 'nullable|image',
            'status' => 'required',
            'badges' => 'nullable|array',
        ]);

        if ($request->hasFile('logo_path')) {
            $data['logo_path'] = $request->file('logo_path')->store('solutions', 'public');
        }

        $data['badges'] = array_filter($request->badges ?? []);
        if (isset($data['solution_content'])) {
            $data['solution_content'] = (string) EditorialHtml::render($data['solution_content']);
        }

        Solutions::create($data);

        return redirect()->route('solutions.index')->with('success', 'Solution created');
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
        return view('admin.solutions.edit', [
            'solution' => Solutions::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $solution = Solutions::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:solutions,slug,'.$id,
            'category' => 'required',
            'overview' => 'nullable',
            'solution_content' => 'nullable|string|max:100000',
            'theme_color' => 'nullable',
            'solution_url' => 'nullable',
            'logo_path' => 'nullable|image',
            'status' => 'required',
            'badges' => 'nullable|array',
        ]);

        if ($request->hasFile('logo_path')) {
            $data['logo_path'] = $request->file('logo_path')
                ->store('solutions', 'public');
        }

        $data['badges'] = array_filter($request->badges ?? []);
        if (isset($data['solution_content'])) {
            $data['solution_content'] = (string) EditorialHtml::render($data['solution_content']);
        }

        $solution->update($data);

        return redirect()
            ->route('solutions.index')
            ->with('success', 'Solution updated successfully');
    }

    public function videos($slug)
    {
        $solution = Solutions::where('slug', $slug)->where('status', 'active')
            ->firstOrFail();

        $videos = $solution->videos()
            ->where('status', 'active')
            ->with('category')
            ->get();

        // Group by category
        $groupedVideos = $videos->groupBy(function ($video) {
            return $video->category->name ?? 'Uncategorized';
        });

        // Build category list with slug
        $categories = $groupedVideos->map(function ($videos, $name) {
            return [
                'name' => $name,
                'slug' => Str::slug($name),
                'count' => $videos->count(),
            ];
        });

        return view('frontend.videos', [
            'solution' => $solution,
            'groupedVideos' => $groupedVideos,
            'categories' => $categories,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $solution = Solutions::findOrFail($id);

        if ($solution->logo_path && Storage::disk('public')->exists($solution->logo_path)) {
            Storage::disk('public')->delete($solution->logo_path);
        }

        $solution->delete();

        return back()->with('success', 'Solution deleted successfully.');
    }
}
