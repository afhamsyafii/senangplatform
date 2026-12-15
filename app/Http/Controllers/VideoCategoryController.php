<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\VideoCategory;

class VideoCategoryController extends Controller
{
    public function index()
    {
        return view('admin.solutions.videos.category', [
            'categories' => VideoCategory::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',

        ]);

        VideoCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function update(Request $request, VideoCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return back()->with('success', 'Category updated.');
    }

    public function destroy($id)
    {
        $category = VideoCategory::withCount('videos')
                        ->findOrFail($id);

        if ($category->videos_count > 0){
            return back()->with(
                'error',
                'Cannot delete category. It is assigned to video'
            );
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
