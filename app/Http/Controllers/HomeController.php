<?php

namespace App\Http\Controllers;

use App\Models\Solutions;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __invoke(): View
    {
        return Solutions::query()->where('status', 'active')->exists()
            ? view('frontend.home')
            : view('frontend.foundation');
    }
}
