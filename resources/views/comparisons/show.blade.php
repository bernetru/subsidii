@extends('layouts.app')

@section('title', $comparison['title'])
@section('description', $comparison['description'])
@section('og_type', 'article')

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => array_filter([
                [
                    '@type' => 'Article',
                    'headline' => $comparison['title'],
                    'description' => $comparison['description'],
                    'datePublished' => $comparison['date'],
                    'dateModified' => $comparison['updated'] ?? $comparison['date'],
                    'author' => ['@type' => 'Organization', 'name' => config('site.name')],
                    'publisher' => ['@type' => 'Organization', 'name' => config('site.name')],
                    'mainEntityOfPage' => url()->current(),
                ],
                count($comparison['faq']) ? [
                    '@type' => 'FAQPage',
                    'mainEntity' => collect($comparison['faq'])->map(fn (array $item): array => [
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
            ['label' => 'Сравнения', 'url' => route('comparisons.index')],
            ['label' => $comparison['title'], 'url' => route('comparisons.show', $comparison['slug'])],
        ]])
    </div>

    <section class="container-xl pt-6 pb-8">
        <div class="max-w-3xl">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="badge badge-accent">Сравнение</span>
                <span class="badge">{{ $comparison['reading_time'] }} мин чтения</span>
                <span class="badge">{{ \Illuminate\Support\Carbon::parse($comparison['date'])->translatedFormat('j F Y') }}</span>
            </div>
            <h1 class="mt-4 text-[1.9rem] leading-tight sm:text-[2.4rem]">{{ $comparison['title'] }}</h1>
            <p class="mt-3 text-[1.02rem] leading-relaxed text-muted">{{ $comparison['description'] }}</p>
        </div>
    </section>

    <section class="container-xl pb-14">
        <div class="grid gap-10 lg:grid-cols-[1fr_280px]">
            <article class="min-w-0">
                <div class="prose-doc max-w-none">{!! $comparison['html'] !!}</div>

                @if (count($comparison['faq']))
                    <div class="mt-10">
                        <h2 class="text-[1.5rem]">Частые вопросы</h2>
                        <div class="mt-4">
                            @foreach ($comparison['faq'] as $item)
                                <details class="faq-item">
                                    <summary>{{ $item['question'] ?? '' }}</summary>
                                    <p>{{ $item['answer'] ?? '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($others->count())
                    <div class="mt-10">
                        <h2 class="text-[1.5rem]">Другие сравнения</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($others as $item)
                                <a href="{{ route('comparisons.show', $item['slug']) }}" class="card card-hover p-5">
                                    <div class="mono-label">Сравнение</div>
                                    <div class="mt-1 font-semibold leading-snug">{{ $item['title'] }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <aside class="grid h-fit gap-4 lg:sticky lg:top-24">
                @if (count($comparison['toc']))
                    <div class="card p-4">
                        <div class="mono-label">Содержание</div>
                        <nav class="toc mt-3">
                            @foreach ($comparison['toc'] as $heading)
                                <a href="#{{ $heading['id'] }}" data-level="{{ $heading['level'] }}">{{ $heading['title'] }}</a>
                            @endforeach
                        </nav>
                    </div>
                @endif

                <div class="card p-4">
                    <div class="mono-label">Пригодится</div>
                    <ul class="mt-3 grid gap-2 text-sm">
                        <li><a href="{{ route('catalog.index') }}" class="text-accent hover:underline">Все меры поддержки</a></li>
                        <li><a href="{{ route('tools.selector') }}" class="text-accent hover:underline">Подбор мер</a></li>
                        <li><a href="{{ route('tools.zhkh') }}" class="text-accent hover:underline">Калькулятор ЖКХ</a></li>
                    </ul>
                </div>
            </aside>
        </div>
    </section>
@endsection
