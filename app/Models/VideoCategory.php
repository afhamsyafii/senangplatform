<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function videos()
    {
        return $this->hasMany(SolutionVideo::class, 'category_id');
    }
}
