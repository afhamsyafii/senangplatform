<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\SolutionVideo;
use App\Models\Solutions;
use App\Models\VideoCategory;

class SolutionVideoController extends Controller
{
    public function index($solutionId)
    {
        return view('admin.solutions.videos.video', [
            'solution' => Solutions::findOrFail($solutionId),
            'videos' => SolutionVideo::where('solution_id', $solutionId)->latest()->get(),
            'categories' => VideoCategory::get()
        ]);
    }


    public function store(Request $request, $id)
    {
        $request->validate([
            'solution_id' => 'required|exists:solutions,id',
            'category_id' => 'nullable|exists:video_categories,id',
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:youtube,vimeo,upload',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi|max:20000',
            'thumbnail' => 'nullable|image|max:5000',
            'status' => 'required|in:active,inactive'
        ]);

        // HANDLE VIDEO
        if ($request->video_type == 'upload' && $request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('solution_videos', 'public');
        } else {
            $videoPath = $request->video_url;
        }

        // HANDLE THUMBNAIL
        $thumbnailPath = $request->file('thumbnail')
            ? $request->file('thumbnail')->store('solution_videos/thumbs', 'public')
            : null;

        SolutionVideo::create([
            'solution_id' => $request->solution_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'video_type' => $request->video_type,
            'video_url' => $videoPath,
            'thumbnail_path' => $thumbnailPath,
            'duration' => $request->duration,
            'is_featured' => $request->is_featured ?? false,
            'status' => $request->status,
            'sort_order' => $request->sort_order ?? 0
        ]);

        return back()->with('success', 'Video added successfully.');
    }


    public function update(Request $request, SolutionVideo $video)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:youtube,vimeo,upload',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi|max:20000',
            'thumbnail' => 'nullable|image|max:5000',
            'status' => 'required|in:active,inactive'
        ]);

        // UPDATE VIDEO
        if ($request->video_type == 'upload' && $request->hasFile('video_file')) {

            if ($video->video_type == 'upload' && Storage::disk('public')->exists($video->video_url)) {
                Storage::disk('public')->delete($video->video_url);
            }

            $videoPath = $request->file('video_file')->store('solution_videos', 'public');

        } else {
            $videoPath = $request->video_url ?? $video->video_url;
        }

        // UPDATE THUMBNAIL
        if ($request->hasFile('thumbnail')) {

            if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }

            $thumbnailPath = $request->file('thumbnail')->store('solution_videos/thumbs', 'public');

        } else {
            $thumbnailPath = $video->thumbnail_path;
        }

        $video->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'video_type' => $request->video_type,
            'video_url' => $videoPath,
            'thumbnail_path' => $thumbnailPath,
            'duration' => $request->duration,
            'is_featured' => $request->is_featured ?? false,
            'status' => $request->status,
            'sort_order' => $request->sort_order ?? 0
        ]);

        return back()->with('success', 'Video updated successfully.');
    }


    public function destroy($id)
    {
        $video = SolutionVideo::findOrFail($id);

        if ($video->video_type == 'upload' && Storage::disk('public')->exists($video->video_url)) {
            Storage::disk('public')->delete($video->video_url);
        }

        if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        $video->delete();

        return back()->with('success', 'Video deleted successfully.');
    }
}