<?php

namespace App\Http\Controllers;

use App\Content\MarkdownRepository;
use Illuminate\Contracts\View\View;

class GuidesController extends Controller
{
    private function guides(): MarkdownRepository
    {
        return new MarkdownRepository(base_path('content/guides'), 'guides.all');
    }

    public function index(): View
    {
        $categories = config('site.guide_categories');
        $all = $this->guides()->all();

        return view('guides.index', [
            'categories' => $categories,
            'grouped' => collect($categories)->map(
                fn (array $category, string $slug) => $all->where('category', $slug)->values()
            ),
            'total' => $all->count(),
        ]);
    }

    public function category(string $category): View
    {
        $categories = config('site.guide_categories');

        abort_unless(isset($categories[$category]), 404);

        return view('guides.category', [
            'categorySlug' => $category,
            'category' => $categories[$category],
            'guides' => $this->guides()->whereCategory($category),
            'categories' => $categories,
        ]);
    }

    public function show(string $category, string $slug): View
    {
        $categories = config('site.guide_categories');

        abort_unless(isset($categories[$category]), 404);

        $guide = $this->guides()->find($slug);

        abort_if($guide === null || $guide['category'] !== $category, 404);

        $related = collect($guide['related'])
            ->map(fn (string $relatedSlug) => $this->guides()->find($relatedSlug))
            ->filter()
            ->values();

        return view('guides.show', [
            'guide' => $guide,
            'category' => $categories[$category],
            'categorySlug' => $category,
            'related' => $related,
        ]);
    }
}
