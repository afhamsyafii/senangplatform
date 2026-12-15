<?php

namespace App\Http\Controllers;

use App\Services\PublicCatalogue;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('frontend.home', [
            'products' => PublicCatalogue::products()->orderBy('id')->limit(8)->get(),
            'categories' => PublicCatalogue::categories(),
            'videos' => PublicCatalogue::tutorials()->limit(3)->get(),
        ]);
    }
}
