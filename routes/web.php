<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ComparisonsController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\GuidesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\RssController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ToolsController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/subsidii', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/subsidii/kategoriya/{category}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/subsidii/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/gajdy', [GuidesController::class, 'index'])->name('guides.index');
Route::get('/gajdy/{category}', [GuidesController::class, 'category'])->name('guides.category');
Route::get('/gajdy/{category}/{slug}', [GuidesController::class, 'show'])->name('guides.show');

Route::get('/sravneniya', [ComparisonsController::class, 'index'])->name('comparisons.index');
Route::get('/sravneniya/{slug}', [ComparisonsController::class, 'show'])->name('comparisons.show');

Route::get('/slovar', GlossaryController::class)->name('glossary.index');

Route::get('/kalkulyator-zhkh', [ToolsController::class, 'zhkh'])->name('tools.zhkh');
Route::get('/podbor', [ToolsController::class, 'selector'])->name('tools.selector');
Route::get('/kalkulyator-dohoda', [ToolsController::class, 'income'])->name('tools.income');

Route::get('/regiony', [PagesController::class, 'regions'])->name('pages.regions');
Route::get('/metodologiya', [PagesController::class, 'methodology'])->name('pages.methodology');
Route::get('/o-sajte', [PagesController::class, 'about'])->name('pages.about');
Route::get('/kontakty', [PagesController::class, 'contacts'])->name('pages.contacts');
Route::get('/politika', [PagesController::class, 'privacy'])->name('pages.privacy');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/rss.xml', RssController::class)->name('rss');
