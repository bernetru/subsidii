<?php

namespace App\Http\Controllers;

use App\Content\Glossary;
use Illuminate\Contracts\View\View;

class GlossaryController extends Controller
{
    public function __invoke(Glossary $glossary): View
    {
        return view('glossary.index', [
            'groups' => $glossary->grouped(),
            'total' => $glossary->count(),
        ]);
    }
}
