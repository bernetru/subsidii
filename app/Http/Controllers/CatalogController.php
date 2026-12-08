<?php

namespace App\Http\Controllers;

use App\Content\SupportCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request, SupportCatalog $catalog): View
    {
        $filters = [
            'category' => $request->string('category')->toString() ?: null,
            'level' => $request->string('level')->toString() ?: null,
            'q' => $request->string('q')->toString() ?: null,
        ];

        $items = $catalog->filter($filters);

        return view('catalog.index', [
            'supports' => $items,
            'total' => $items->count(),
            'filters' => $filters,
            'categories' => config('subsidies.categories'),
            'levels' => config('subsidies.levels'),
            'counts' => $catalog->countsByCategory(),
            'allCount' => $catalog->count(),
        ]);
    }

    public function category(string $category, SupportCatalog $catalog): View
    {
        $categories = config('subsidies.categories');

        abort_unless(isset($categories[$category]), 404);

        $supports = $catalog->whereCategory($category);

        return view('catalog.category', [
            'categorySlug' => $category,
            'category' => $categories[$category],
            'supports' => $supports,
            'categories' => $categories,
            'counts' => $catalog->countsByCategory(),
            'total' => $supports->count(),
        ]);
    }

    public function show(string $slug, SupportCatalog $catalog): View
    {
        $support = $catalog->find($slug);

        abort_if($support === null, 404);

        return view('catalog.show', [
            'support' => $support,
            'related' => $catalog->related($support),
            'category' => config('subsidies.categories.'.$support['category']),
        ]);
    }
}
