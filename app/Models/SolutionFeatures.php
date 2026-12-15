<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionFeatures extends Model
{
    protected $fillable = [
        'solution_id',
        'feature_name',
        'feature_description',
        'icon_text',
        'icon_path',
        'status',
        'sort_order',
    ];

    public function solution()
    {
        return $this->belongsTo(Solutions::class);
    }
}
