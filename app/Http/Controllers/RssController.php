<?php

namespace App\Http\Controllers;

use App\Content\MarkdownRepository;
use Illuminate\Http\Response;

class RssController extends Controller
{
    public function __invoke(): Response
    {
        $guides = (new MarkdownRepository(base_path('content/guides'), 'guides.all'))->all();
        $comparisons = (new MarkdownRepository(base_path('content/comparisons'), 'comparisons.all'))->all();

        $items = $guides->merge($comparisons)
            ->sortByDesc(fn (array $doc): string => $doc['date'])
            ->take(20);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<rss version="2.0"><channel>'."\n"
            .'<title>'.e(config('site.name')).'</title>'."\n"
            .'<link>'.e(route('home')).'</link>'."\n"
            .'<description>'.e(config('site.description')).'</description>'."\n"
            .'<language>ru</language>'."\n";

        foreach ($items as $item) {
            $url = $item['category'] && config('site.guide_categories.'.$item['category'])
                ? route('guides.show', [$item['category'], $item['slug']])
                : route('comparisons.show', $item['slug']);

            $xml .= '<item>'."\n"
                .'<title>'.e($item['title']).'</title>'."\n"
                .'<link>'.e($url).'</link>'."\n"
                .'<guid>'.e($url).'</guid>'."\n"
                .'<description>'.e($item['description']).'</description>'."\n"
                .'<pubDate>'.date(DATE_RSS, (int) strtotime($item['date'])).'</pubDate>'."\n"
                .'</item>'."\n";
        }

        $xml .= '</channel></rss>';

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }
}
