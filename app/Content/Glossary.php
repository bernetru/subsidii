<?php

namespace App\Content;

class Glossary
{
    /**
     * @return array<string, array<int, array{term: string, definition: string}>>
     */
    public function grouped(): array
    {
        $path = base_path('content/glossary.php');
        $items = is_file($path) ? require $path : [];

        usort($items, fn (array $a, array $b): int => strcoll(mb_strtolower($a['term']), mb_strtolower($b['term'])));

        $groups = [];

        foreach ($items as $item) {
            $letter = mb_strtoupper(mb_substr($item['term'], 0, 1));
            $groups[$letter][] = $item;
        }

        return $groups;
    }

    public function count(): int
    {
        return array_sum(array_map('count', $this->grouped()));
    }
}
