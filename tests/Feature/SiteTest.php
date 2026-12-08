<?php

namespace Tests\Feature;

use App\Content\MarkdownRepository;
use App\Content\SupportCatalog;
use Tests\TestCase;

class SiteTest extends TestCase
{
    public function test_home_page_is_available(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('subsidii.ru')
            ->assertSee('Узнайте, что положено вам');
    }

    public function test_catalog_and_every_support_page_open(): void
    {
        $this->get('/subsidii')->assertOk()->assertSee('Меры поддержки');

        $catalog = new SupportCatalog;
        $this->assertGreaterThanOrEqual(30, $catalog->count());

        foreach ($catalog->all() as $support) {
            $this->get(route('catalog.show', $support['slug']))
                ->assertOk()
                ->assertSee($support['name']);
        }
    }

    public function test_catalog_filters_work(): void
    {
        $this->get('/subsidii?category=zhkh')
            ->assertOk()
            ->assertSee('Субсидия на оплату ЖКХ');

        $this->get('/subsidii?level=regional')
            ->assertOk()
            ->assertSee('Найдено');

        $this->get('/subsidii?q=ипотека')
            ->assertOk()
            ->assertSee('Семейная ипотека');
    }

    public function test_guides_and_comparisons_open(): void
    {
        $this->get('/gajdy')->assertOk();

        $guides = (new MarkdownRepository(base_path('content/guides'), 'guides.all'))->all();
        $this->assertGreaterThanOrEqual(15, $guides->count());

        foreach ($guides as $guide) {
            $this->get(route('guides.show', [$guide['category'], $guide['slug']]))
                ->assertOk()
                ->assertSee($guide['title']);
        }

        $comparisons = (new MarkdownRepository(base_path('content/comparisons'), 'comparisons.all'))->all();
        $this->assertGreaterThanOrEqual(6, $comparisons->count());

        foreach ($comparisons as $comparison) {
            $this->get(route('comparisons.show', $comparison['slug']))
                ->assertOk()
                ->assertSee($comparison['title']);
        }
    }

    public function test_static_pages_and_tools_open(): void
    {
        foreach ([
            '/slovar', '/regiony', '/metodologiya', '/podbor',
            '/kalkulyator-zhkh', '/kalkulyator-dohoda',
            '/o-sajte', '/kontakty', '/politika',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_sitemap_contains_all_supports(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        foreach ((new SupportCatalog)->all() as $support) {
            $response->assertSee(route('catalog.show', $support['slug']));
        }

        $response->assertSee(route('guides.index'));
        $response->assertSee(route('tools.zhkh'));
    }

    public function test_rss_is_valid(): void
    {
        $this->get('/rss.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->assertSee('<rss version="2.0">', false);
    }

    public function test_unknown_page_returns_404(): void
    {
        $this->get('/net-takoj-stranicy')->assertNotFound();
    }
}
