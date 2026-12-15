<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionVideo extends Model
{
    protected $fillable = [
        'solution_id',
        'category_id',
        'title',
        'description',
        'video_type',
        'video_url',
        'thumbnail_path',
        'duration',
        'is_featured',
        'status',
        'sort_order'
    ];

    public function solution()
    {
        return $this->belongsTo(Solutions::class);
    }

    public function category()
    {
        return $this->belongsTo(VideoCategory::class);
    }
}
