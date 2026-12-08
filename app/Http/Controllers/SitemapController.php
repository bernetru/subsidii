<?php

namespace App\Http\Controllers;

use App\Content\MarkdownRepository;
use App\Content\SupportCatalog;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SupportCatalog $catalog): Response
    {
        $guides = new MarkdownRepository(base_path('content/guides'), 'guides.all');
        $comparisons = new MarkdownRepository(base_path('content/comparisons'), 'comparisons.all');

        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('catalog.index'), 'priority' => '0.9'],
            ['loc' => route('tools.zhkh'), 'priority' => '0.9'],
            ['loc' => route('tools.selector'), 'priority' => '0.8'],
            ['loc' => route('tools.income'), 'priority' => '0.8'],
            ['loc' => route('guides.index'), 'priority' => '0.9'],
            ['loc' => route('comparisons.index'), 'priority' => '0.8'],
            ['loc' => route('glossary.index'), 'priority' => '0.7'],
            ['loc' => route('pages.regions'), 'priority' => '0.8'],
            ['loc' => route('pages.methodology'), 'priority' => '0.5'],
            ['loc' => route('pages.about'), 'priority' => '0.3'],
            ['loc' => route('pages.contacts'), 'priority' => '0.3'],
            ['loc' => route('pages.privacy'), 'priority' => '0.2'],
        ];

        foreach (config('site.guide_categories') as $slug => $category) {
            $urls[] = ['loc' => route('guides.category', $slug), 'priority' => '0.7'];
        }

        foreach (config('subsidies.categories') as $slug => $category) {
            $urls[] = ['loc' => route('catalog.category', $slug), 'priority' => '0.8'];
        }

        foreach ($catalog->all() as $support) {
            $urls[] = [
                'loc' => route('catalog.show', $support['slug']),
                'priority' => '0.8',
                'lastmod' => $support['updated'],
            ];
        }

        foreach ($guides->all() as $guide) {
            $urls[] = [
                'loc' => route('guides.show', [$guide['category'], $guide['slug']]),
                'priority' => '0.8',
                'lastmod' => $guide['updated'] ?? $guide['date'],
            ];
        }

        foreach ($comparisons->all() as $comparison) {
            $urls[] = [
                'loc' => route('comparisons.show', $comparison['slug']),
                'priority' => '0.7',
                'lastmod' => $comparison['updated'] ?? $comparison['date'],
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>';
            if (isset($url['lastmod'])) {
                $xml .= '<lastmod>'.e($url['lastmod']).'</lastmod>';
            }
            $xml .= '<priority>'.$url['priority'].'</priority></url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
