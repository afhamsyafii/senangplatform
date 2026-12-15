<?php

namespace App\Http\Controllers;

use App\Models\Solutions;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __invoke(): View
    {
        $active = static fn ($relation) => $relation->where('status', 'active');
        $solutions = Solutions::query()->where('status', 'active')
            ->with(['features' => $active, 'pricingPlans' => $active, 'videos' => $active])
            ->get();

        return $solutions->isEmpty()
            ? view('frontend.foundation')
            : view('frontend.home', compact('solutions'));
    }
}
