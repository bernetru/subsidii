<?php

namespace App\Content;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\Autolink\AutolinkExtension;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;
use Symfony\Component\Yaml\Yaml;

/**
 * Reads Markdown documents with YAML front matter from a directory.
 */
class MarkdownRepository
{
    private ?MarkdownConverter $converter = null;

    public function __construct(
        private readonly string $directory,
        private readonly string $cacheKey,
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        $items = Cache::rememberForever($this->cacheKey, function (): array {
            if (! is_dir($this->directory)) {
                return [];
            }

            return collect(glob($this->directory.'/*.md') ?: [])
                ->map(fn (string $path): array => $this->parseFile($path))
                ->sortByDesc(fn (array $doc): string => $doc['date'].$doc['slug'])
                ->values()
                ->all();
        });

        return collect($items);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function whereCategory(string $category): Collection
    {
        return $this->all()->where('category', $category)->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function parseFile(string $path): array
    {
        $raw = file_get_contents($path) ?: '';
        $front = [];
        $body = $raw;

        if (preg_match('/^---\s*\n(.*?)\n---\s*\n(.*)$/s', $raw, $m)) {
            $front = Yaml::parse($m[1]) ?: [];
            $body = $m[2];
        }

        $slug = $front['slug'] ?? basename($path, '.md');
        $normalizeDate = static function (mixed $value, string $default): string {
            if (is_int($value)) {
                return date('Y-m-d', $value);
            }
            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return $value;
            }

            return $default;
        };
        $date = $normalizeDate($front['date'] ?? null, '2026-01-01');
        $updated = isset($front['updated']) ? $normalizeDate($front['updated'], $date) : null;
        $html = $this->markdown()->convert($body)->getContent();
        [$html, $toc] = $this->withHeadingAnchors($html);

        preg_match_all('/[\p{L}\p{N}]+/u', strip_tags($html), $wordMatches);
        $words = count($wordMatches[0]);

        return [
            'slug' => $slug,
            'title' => $front['title'] ?? Str::headline($slug),
            'description' => $front['description'] ?? '',
            'category' => $front['category'] ?? null,
            'category_title' => $front['category_title'] ?? null,
            'date' => $date,
            'updated' => $updated,
            'level' => $front['level'] ?? null,
            'reading_time' => max(3, (int) ceil($words / 180)),
            'html' => $html,
            'toc' => $toc,
            'faq' => $front['faq'] ?? [],
            'related' => $front['related'] ?? [],
            'types' => $front['types'] ?? [],
            'source' => $front['source'] ?? null,
        ];
    }

    /**
     * Adds stable ids to h2/h3 and returns a table of contents.
     *
     * @return array{0: string, 1: array<int, array{id: string, title: string, level: int}>}
     */
    private function withHeadingAnchors(string $html): array
    {
        $toc = [];
        $used = [];

        $html = preg_replace_callback('/<h([23])>(.*?)<\/h\1>/su', function (array $m) use (&$toc, &$used): string {
            $text = trim(strip_tags($m[2]));
            $id = Str::slug($text, '-');

            if ($id === '') {
                $id = 'section';
            }

            if (isset($used[$id])) {
                $used[$id]++;
                $id .= '-'.$used[$id];
            } else {
                $used[$id] = 1;
            }

            $toc[] = ['id' => $id, 'title' => $text, 'level' => (int) $m[1]];

            return sprintf('<h%s id="%s">%s</h%s>', $m[1], $id, $m[2], $m[1]);
        }, $html) ?? $html;

        return [$html, $toc];
    }

    private function markdown(): MarkdownConverter
    {
        if ($this->converter === null) {
            $environment = new Environment([
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
                'max_nesting_level' => 20,
            ]);
            $environment->addExtension(new CommonMarkCoreExtension);
            $environment->addExtension(new TableExtension);
            $environment->addExtension(new AutolinkExtension);
            $this->converter = new MarkdownConverter($environment);
        }

        return $this->converter;
    }
}
