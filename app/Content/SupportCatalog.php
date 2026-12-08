<?php

namespace App\Content;

use Illuminate\Support\Collection;

/**
 * Каталог мер государственной поддержки из PHP-массивов content/supports/.
 */
class SupportCatalog
{
    /** @var Collection<int, array<string, mixed>>|null */
    private ?Collection $items = null;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        if ($this->items === null) {
            $file = base_path('content/supports.php');
            $items = is_file($file) ? require $file : [];
            $this->items = collect($items)->map(function (array $item): array {
                $item['updated'] = $item['updated'] ?? '2026-12-08';
                $item['level'] = $item['level'] ?? 'federal';
                $item['popular'] = $item['popular'] ?? false;
                $item['documents'] = $item['documents'] ?? [];
                $item['conditions'] = $item['conditions'] ?? [];
                $item['steps'] = $item['steps'] ?? [];
                $item['notes'] = $item['notes'] ?? [];
                $item['related'] = $item['related'] ?? [];

                $item['category_title'] = config('subsidies.categories.'.$item['category'].'.title', $item['category']);
                $item['level_title'] = config('subsidies.levels.'.$item['level'], $item['level']);

                return $item;
            })->values();
        }

        return $this->items;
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
     * @param  array{category?: ?string, level?: ?string, q?: ?string}  $filters
     * @return Collection<int, array<string, mixed>>
     */
    public function filter(array $filters): Collection
    {
        return $this->all()
            ->when($filters['category'] ?? null, fn (Collection $c, string $v) => $c->where('category', $v))
            ->when($filters['level'] ?? null, fn (Collection $c, string $v) => $c->where('level', $v))
            ->when($filters['q'] ?? null, function (Collection $c, string $q): Collection {
                $needle = mb_strtolower(trim($q));

                return $c->filter(fn (array $item): bool => str_contains(
                    mb_strtolower($item['name'].' '.$item['short'].' '.$item['who']),
                    $needle
                ));
            })
            ->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function popular(int $limit = 6): Collection
    {
        return $this->all()->where('popular', true)->take($limit)->values();
    }

    /**
     * @return Collection<string, int>
     */
    public function countsByCategory(): Collection
    {
        return $this->all()->groupBy('category')->map->count();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function related(array $support, int $limit = 4): Collection
    {
        $explicit = collect($support['related'])
            ->map(fn (string $slug) => $this->find($slug))
            ->filter();

        if ($explicit->count() >= $limit) {
            return $explicit->take($limit)->values();
        }

        $extra = $this->all()
            ->where('category', $support['category'])
            ->where('slug', '!=', $support['slug'])
            ->reject(fn (array $item): bool => $explicit->contains('slug', $item['slug']))
            ->take($limit - $explicit->count());

        return $explicit->concat($extra)->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function forSituation(string $key): Collection
    {
        $supports = config('subsidies.situations.'.$key.'.supports', []);

        return collect($supports)
            ->map(fn (string $slug) => $this->find($slug))
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return $this->all()->count();
    }
}
