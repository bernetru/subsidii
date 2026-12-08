@php($categoryTitle = $categoryTitle ?? null)
<a href="{{ route('guides.show', [$guide['category'], $guide['slug']]) }}" class="card card-hover group flex flex-col p-5">
    <div class="flex flex-wrap items-center gap-2">
        <span class="badge badge-accent">{{ $categoryTitle ?? ($guide['category_title'] ?? 'Материал') }}</span>
        <span class="text-[11px] uppercase tracking-wider text-muted">{{ $guide['reading_time'] }} мин</span>
    </div>
    <h3 class="mt-3 text-[1.02rem] leading-snug transition-colors group-hover:text-accent">{{ $guide['title'] }}</h3>
    <p class="mt-2 text-sm leading-relaxed text-muted line-clamp-3">{{ $guide['description'] }}</p>
    <span class="mt-auto pt-4 text-xs font-semibold text-accent">Читать →</span>
</a>
