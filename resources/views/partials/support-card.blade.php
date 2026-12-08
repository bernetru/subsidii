@php($support = $support ?? null)
<a href="{{ route('catalog.show', $support['slug']) }}" class="support-card group">
    <div class="flex flex-wrap items-center gap-1.5">
        <span class="badge badge-accent">{{ $support['category_title'] }}</span>
        <span class="badge">{{ $support['level_title'] }}</span>
        @if ($support['popular'])
            <span class="badge badge-ok">Популярно</span>
        @endif
    </div>
    <h3 class="text-[1.05rem] leading-snug transition-colors group-hover:text-accent">{{ $support['name'] }}</h3>
    <p class="text-sm leading-relaxed text-muted line-clamp-3">{{ $support['short'] }}</p>
    <div class="mt-auto flex items-end justify-between gap-3 border-t border-line pt-3">
        <div class="text-sm font-semibold text-accent">{{ \Illuminate\Support\Str::limit($support['amount'], 78) }}</div>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0 text-muted transition-transform group-hover:translate-x-1 group-hover:text-accent" aria-hidden="true">
            <path d="M4 12h15M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</a>
