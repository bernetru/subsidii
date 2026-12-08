<?php

namespace App\Http\Controllers;

use App\Content\SupportCatalog;
use Illuminate\Contracts\View\View;

class PagesController extends Controller
{
    public function methodology(): View
    {
        return view('pages.methodology', [
            'figures' => config('subsidies.figures'),
            'sources' => [
                'Жилищный кодекс РФ, ст. 159 и 169 — субсидии и капремонт.',
                'Постановление Правительства РФ № 761 от 14.12.2005 — правила предоставления субсидий на ЖКУ.',
                'Федеральные законы № 256-ФЗ, № 81-ФЗ, № 181-ФЗ, № 178-ФЗ и другие акты о мерах поддержки.',
                'Постановления Правительства РФ о льготных ипотечных и жилищных программах.',
                'Порталы Госуслуг, СФР, ГИС ЖКХ, ДОМ.РФ и региональные сайты соцзащиты.',
                'Региональные законы и постановления о размерах выплат и порогах.',
            ],
        ]);
    }

    public function regions(): View
    {
        return view('pages.regions', [
            'regions' => config('subsidies.regions'),
            'notes' => config('subsidies.region_notes'),
            'figures' => config('subsidies.figures'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contacts(): View
    {
        return view('pages.contacts');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }
}
