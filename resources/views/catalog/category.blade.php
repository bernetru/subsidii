@extends('layouts.app')

@section('title', $category['title'].' — меры поддержки')
@section('description', $category['description'])

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Меры поддержки', 'url' => route('catalog.index')],
                ['label' => $category['title']],
            ]])

            <div class="mt-4 flex flex-wrap items-start justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3">
                        <span class="icon-tile">
                            @include('partials.icon', ['name' => $category['icon'], 'size' => 22])
                        </span>
                        <div class="mono-label">Категория</div>
                    </div>
                    <h1 class="mt-3 text-[2rem] sm:text-[2.4rem]">{{ $category['title'] }}</h1>
                    <p class="mt-3 text-[0.98rem] leading-relaxed text-muted">{{ $category['description'] }}</p>
                </div>
                <div class="card px-5 py-4">
                    <div class="mono-label">Мер в категории</div>
                    <div class="mt-1 font-display text-3xl font-bold">{{ $total }}</div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_260px]">
            <div>
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($supports as $support)
                        @include('partials.support-card', ['support' => $support])
                    @endforeach
                </div>
            </div>

            <aside class="space-y-4">
                <div class="card p-4">
                    <div class="mono-label">Другие категории</div>
                    <ul class="mt-3 grid gap-1.5 text-sm">
                        @foreach ($categories as $slug => $item)
                            <li>
                                <a href="{{ route('catalog.category', $slug) }}"
                                   class="flex items-center justify-between gap-2 px-2 py-1.5 hover:bg-surface {{ $slug === $categorySlug ? 'text-accent font-semibold' : '' }}"
                                   style="border-radius:4px">
                                    <span>{{ $item['title'] }}</span>
                                    <span class="text-xs text-muted">{{ $counts[$slug] ?? 0 }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card border-l-4 border-l-accent p-4">
                    <div class="mono-label">Не уверены, что подходит?</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Пройдите короткий подбор — покажем меры по вашей ситуации.</p>
                    <a href="{{ route('tools.selector') }}" class="btn btn-primary mt-3 w-full">Подобрать</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
