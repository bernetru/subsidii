<?php

namespace App\Http\Controllers;

use App\Content\MarkdownRepository;
use App\Content\SupportCatalog;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(SupportCatalog $catalog): View
    {
        $guides = new MarkdownRepository(base_path('content/guides'), 'guides.all');
        $comparisons = new MarkdownRepository(base_path('content/comparisons'), 'comparisons.all');

        $counts = $catalog->countsByCategory();

        return view('home', [
            'popular' => $catalog->popular(6),
            'categories' => config('subsidies.categories'),
            'counts' => $counts,
            'guides' => $guides->all()->take(6),
            'comparisons' => $comparisons->all()->take(3),
            'supportCount' => $catalog->count(),
            'guidesCount' => $guides->all()->count(),
            'comparisonsCount' => $comparisons->all()->count(),
            'situations' => config('subsidies.situations'),
            'figures' => config('subsidies.figures'),
        ]);
    }
}
