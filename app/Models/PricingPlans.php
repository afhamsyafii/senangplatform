<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlans extends Model
{
    protected $fillable = [
        'solution_id',
        'plan_name',
        'monthly_price',
        'yearly_price',
        'is_popular',
        'features',
        'cta_text',
        'cta_url',
        'status',
    ];

    protected $casts = [
        'features' => 'array', // Cast features to an array
    ];

    public function solution()
    {
        return $this->belongsTo(Solutions::class);
    }
}
