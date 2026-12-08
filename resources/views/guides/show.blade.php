@extends('layouts.app')

@section('title', $guide['title'])
@section('description', $guide['description'])
@section('og_type', 'article')

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => array_filter([
                [
                    '@type' => 'Article',
                    'headline' => $guide['title'],
                    'description' => $guide['description'],
                    'datePublished' => $guide['date'],
                    'dateModified' => $guide['updated'] ?? $guide['date'],
                    'author' => ['@type' => 'Organization', 'name' => config('site.name')],
                    'publisher' => ['@type' => 'Organization', 'name' => config('site.name')],
                    'mainEntityOfPage' => url()->current(),
                ],
                count($guide['faq']) ? [
                    '@type' => 'FAQPage',
                    'mainEntity' => collect($guide['faq'])->map(fn (array $item): array => [
                        '@type' => 'Question',
                        'name' => $item['question'] ?? '',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($item['answer'] ?? '')],
                    ])->all(),
                ] : null,
            ]),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <div class="container-xl pt-8">
        @include('partials.breadcrumbs', ['items' => [
            ['label' => 'Главная', 'url' => route('home')],
            ['label' => 'Гайды', 'url' => route('guides.index')],
            ['label' => $category['title'], 'url' => route('guides.category', $categorySlug)],
            ['label' => $guide['title'], 'url' => route('guides.show', [$categorySlug, $guide['slug']])],
        ]])
    </div>

    <section class="container-xl pt-6 pb-8">
        <div class="max-w-3xl">
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('guides.category', $categorySlug) }}" class="badge badge-accent hover:border-accent">{{ $category['title'] }}</a>
                <span class="badge">{{ $guide['reading_time'] }} мин чтения</span>
                <span class="badge">{{ \Illuminate\Support\Carbon::parse($guide['date'])->translatedFormat('j F Y') }}</span>
            </div>
            <h1 class="mt-4 text-[1.9rem] leading-tight sm:text-[2.4rem]">{{ $guide['title'] }}</h1>
            <p class="mt-3 text-[1.02rem] leading-relaxed text-muted">{{ $guide['description'] }}</p>
        </div>
    </section>

    <section class="container-xl pb-14">
        <div class="grid gap-10 lg:grid-cols-[1fr_280px]">
            <article class="min-w-0">
                <div class="prose-doc max-w-none">{!! $guide['html'] !!}</div>

                @if (count($guide['faq']))
                    <div class="mt-10">
                        <h2 class="text-[1.5rem]">Частые вопросы</h2>
                        <div class="mt-4">
                            @foreach ($guide['faq'] as $item)
                                <details class="faq-item">
                                    <summary>{{ $item['question'] ?? '' }}</summary>
                                    <p>{{ $item['answer'] ?? '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="callout callout-ok mt-10">
                    <span class="callout__title">Проверьте себя</span>
                    <p class="text-sm">Не уверены, подходите ли под условия? Пройдите подбор — покажем меры по вашей ситуации и напомним, что уточнить в соцзащите.</p>
                    <a href="{{ route('tools.selector') }}" class="btn btn-primary mt-3">Подобрать меры поддержки</a>
                </div>

                @if ($related->count())
                    <div class="mt-10">
                        <h2 class="text-[1.5rem]">Читать дальше</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($related as $item)
                                @include('partials.guide-card', ['guide' => $item, 'categoryTitle' => config('site.guide_categories.'.$item['category'].'.title')])
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <aside class="grid h-fit gap-4 lg:sticky lg:top-24">
                @if (count($guide['toc']))
                    <div class="card p-4">
                        <div class="mono-label">Содержание</div>
                        <nav class="toc mt-3">
                            @foreach ($guide['toc'] as $heading)
                                <a href="#{{ $heading['id'] }}" data-level="{{ $heading['level'] }}">{{ $heading['title'] }}</a>
                            @endforeach
                        </nav>
                    </div>
                @endif

                <div class="card p-4">
                    <div class="mono-label">Инструменты</div>
                    <ul class="mt-3 grid gap-2 text-sm">
                        @foreach (config('site.tools') as $tool)
                            <li><a href="{{ route($tool['route']) }}" class="text-accent hover:underline">{{ $tool['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="card p-4">
                    <div class="mono-label">Каталог</div>
                    <p class="mt-2 text-xs leading-relaxed text-muted">Все меры поддержки с условиями, суммами и документами.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-ghost mt-3 w-full">Открыть каталог</a>
                </div>
            </aside>
        </div>
    </section>
@endsection
