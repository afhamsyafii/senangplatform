<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\SolutionFeature;
use App\Models\PricingPlan;

class Solutions extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'overview',
        'solution_content',
        'theme_color',
        'solution_url',
        'logo_path',
        'status',
        'badges',
    ];

    protected $casts = [
        'badges' => 'array',
    ];

    public function features()
    {
        return $this->hasMany(SolutionFeatures::class, 'solution_id');
    }

    public function pricingPlans()
    {
        return $this->hasMany(PricingPlans::class, 'solution_id');
    }

    public function videos()
    {
        return $this->hasMany(SolutionVideo::class, 'solution_id');
    }
}
