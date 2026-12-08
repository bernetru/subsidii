<?php

namespace App\Http\Controllers;

use App\Content\MarkdownRepository;
use Illuminate\Contracts\View\View;

class ComparisonsController extends Controller
{
    private function comparisons(): MarkdownRepository
    {
        return new MarkdownRepository(base_path('content/comparisons'), 'comparisons.all');
    }

    public function index(): View
    {
        return view('comparisons.index', [
            'comparisons' => $this->comparisons()->all(),
        ]);
    }

    public function show(string $slug): View
    {
        $comparison = $this->comparisons()->find($slug);

        abort_if($comparison === null, 404);

        $others = $this->comparisons()->all()->where('slug', '!=', $slug)->take(3)->values();

        return view('comparisons.show', [
            'comparison' => $comparison,
            'others' => $others,
        ]);
    }
}
