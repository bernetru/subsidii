@php($site = config('site'))
<header class="sticky top-0 z-40 border-b border-line bg-bg/95 backdrop-blur">
    <div class="h-1 w-full bg-accent"></div>
    <div class="container-xl flex h-16 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="{{ $site['name'] }} — на главную">
            <span class="grid h-10 w-10 place-items-center border border-accent/40 bg-card text-accent" style="border-radius:4px">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 3.5h8.2L19 8.3V20a.5.5 0 0 1-.5.5h-12A.5.5 0 0 1 6 20V4a.5.5 0 0 1 .5-.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M14 3.8V8.5h4.7" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M9 12.2h6M9 15.2h4.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    <circle cx="17.2" cy="17.6" r="2.4" stroke="currentColor" stroke-width="1.2" opacity=".55"/>
                </svg>
            </span>
            <span class="leading-none">
                <span class="font-display text-[1.45rem] font-bold tracking-tight">subsidii.ru</span>
                <span class="mt-1 block text-[9.5px] font-semibold uppercase tracking-[0.16em] text-muted">справочник господдержки</span>
            </span>
        </a>

        <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Основная навигация">
            @foreach ($site['navigation'] as $item)
                @php($href = route($item['route'], $item['params'] ?? []))
                <a href="{{ $href }}"
                   class="px-2.5 py-2 text-[13px] transition-colors hover:text-accent {{ request()->fullUrl() === $href ? 'text-accent' : 'text-ink/80' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach

            <details class="group relative">
                <summary class="flex cursor-pointer list-none items-center gap-1 px-2.5 py-2 text-[13px] text-ink/80 transition-colors hover:text-accent">
                    Инструменты
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" class="transition-transform group-open:rotate-180" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </summary>
                <div class="absolute right-0 top-full mt-2 w-80 border border-line bg-card p-2 shadow-2xl" style="border-radius:5px">
                    @foreach ($site['tools'] as $tool)
                        <a href="{{ route($tool['route']) }}" class="block px-3 py-2 hover:bg-surface" style="border-radius:4px">
                            <div class="text-sm font-semibold">{{ $tool['label'] }}</div>
                            <div class="text-xs text-muted">{{ $tool['description'] }}</div>
                        </a>
                    @endforeach
                </div>
            </details>
        </nav>

        <div class="flex items-center gap-2">
            <button type="button" data-theme-toggle aria-label="Переключить тему" title="Переключить тему"
                    class="grid h-9 w-9 place-items-center border border-line text-muted transition-colors hover:border-accent hover:text-accent" style="border-radius:4px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="hidden dark:block" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="block dark:hidden" aria-hidden="true">
                    <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
            </button>

            <button type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Меню"
                    class="grid h-9 w-9 place-items-center border border-line text-muted transition-colors hover:border-accent hover:text-accent xl:hidden" style="border-radius:4px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav" data-nav-panel hidden class="border-t border-line bg-surface xl:hidden">
        <div class="container-xl grid gap-1 py-3">
            @foreach ($site['navigation'] as $item)
                <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="px-3 py-2.5 text-sm hover:bg-card" style="border-radius:4px">{{ $item['label'] }}</a>
            @endforeach
            <div class="mono-label mt-2 border-t border-line pt-3">Инструменты</div>
            @foreach ($site['tools'] as $tool)
                <a href="{{ route($tool['route']) }}" class="px-3 py-2 text-sm hover:bg-card" style="border-radius:4px">{{ $tool['label'] }}</a>
            @endforeach
        </div>
    </div>
</header>
