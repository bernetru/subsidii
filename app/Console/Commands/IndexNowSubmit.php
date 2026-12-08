<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IndexNowSubmit extends Command
{
    protected $signature = 'seo:indexnow {--dry-run : Показать URL без отправки}';

    protected $description = 'Отправляет все URL из sitemap.xml в IndexNow (Яндекс и api.indexnow.org)';

    public function handle(): int
    {
        $sitemapUrl = rtrim((string) config('app.url'), '/').'/sitemap.xml';
        $response = Http::timeout(20)->get($sitemapUrl);

        if (! $response->successful()) {
            $this->error("Не удалось получить sitemap: {$sitemapUrl} ({$response->status()})");

            return self::FAILURE;
        }

        preg_match_all('/<loc>([^<]+)<\/loc>/', $response->body(), $matches);
        $urls = array_values(array_unique($matches[1] ?? []));

        if ($urls === []) {
            $this->error('В sitemap не найдено ни одного URL.');

            return self::FAILURE;
        }

        $this->info('Найдено URL: '.count($urls));

        if ($this->option('dry-run')) {
            foreach (array_slice($urls, 0, 10) as $url) {
                $this->line('  '.$url);
            }

            return self::SUCCESS;
        }

        $key = (string) config('site.indexnow_key', '');
        if ($key === '') {
            $this->error('Не задан INDEXNOW_KEY в .env.');

            return self::FAILURE;
        }

        $host = (string) parse_url($sitemapUrl, PHP_URL_HOST);
        $payload = [
            'host' => $host,
            'key' => $key,
            'keyLocation' => "https://{$host}/{$key}.txt",
            'urlList' => array_slice($urls, 0, 10000),
        ];

        foreach (['https://api.indexnow.org/indexnow', 'https://yandex.com/indexnow'] as $endpoint) {
            $result = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json; charset=utf-8'])
                ->post($endpoint, $payload);

            $this->line(sprintf('%s — HTTP %s %s', $endpoint, $result->status(), Str::limit($result->body(), 120)));
        }

        return self::SUCCESS;
    }
}
