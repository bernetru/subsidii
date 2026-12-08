@php($items = $items ?? [])
@if (count($items))
    <nav aria-label="Хлебные крошки" class="crumbs">
        <ol class="flex flex-wrap items-center gap-1.5">
            @foreach ($items as $item)
                <li class="flex items-center gap-1.5">
                    @if (! $loop->first)
                        <span aria-hidden="true" class="opacity-50">/</span>
                    @endif
                    @if (! empty($item['url']) && ! $loop->last)
                        <a href="{{ $item['url'] }}" class="hover:text-accent">{{ $item['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'text-ink/70' : '' }}">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
