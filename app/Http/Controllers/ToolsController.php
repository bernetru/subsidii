<?php

namespace App\Http\Controllers;

use App\Content\SupportCatalog;
use Illuminate\Contracts\View\View;

class ToolsController extends Controller
{
    public function zhkh(SupportCatalog $catalog): View
    {
        return view('tools.zhkh', [
            'regions' => config('subsidies.regions'),
            'regionNotes' => config('subsidies.region_notes'),
            'figures' => config('subsidies.figures'),
            'areaNorms' => config('subsidies.area_norms'),
            'related' => collect(['subsidiya-na-oplatu-zhkh', 'kompensaciya-kapremonta', 'lgoty-zhku-invalidam'])
                ->map(fn (string $slug) => $catalog->find($slug))
                ->filter(),
        ]);
    }

    public function selector(SupportCatalog $catalog): View
    {
        $situations = collect(config('subsidies.situations'))
            ->map(function (array $situation, string $key) use ($catalog): array {
                $situation['key'] = $key;
                $situation['items'] = collect($situation['supports'])
                    ->map(fn (string $slug) => $catalog->find($slug))
                    ->filter()
                    ->values()
                    ->all();

                return $situation;
            });

        return view('tools.selector', [
            'situations' => $situations,
            'categories' => config('subsidies.categories'),
        ]);
    }

    public function income(): View
    {
        return view('tools.income', [
            'figures' => config('subsidies.figures'),
            'regions' => config('subsidies.regions'),
        ]);
    }
}
