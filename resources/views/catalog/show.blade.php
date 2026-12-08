@extends('layouts.app')

@section('title', $support['name'])
@section('description', $support['short'].' Кому положено, сколько дают, документы и порядок оформления в 2026 году.')

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $support['name'],
            'description' => $support['short'],
            'dateModified' => $support['updated'],
            'inLanguage' => 'ru-RU',
            'mainEntityOfPage' => route('catalog.show', $support['slug']),
            'publisher' => ['@type' => 'Organization', 'name' => config('site.name')],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Меры поддержки', 'item' => route('catalog.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $support['name'], 'item' => route('catalog.show', $support['slug'])],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Меры поддержки', 'url' => route('catalog.index')],
                ['label' => $support['category_title'], 'url' => route('catalog.category', $support['category'])],
                ['label' => $support['name']],
            ]])

            <div class="mt-4 grid gap-6 lg:grid-cols-[1fr_320px] lg:items-start">
                <div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('catalog.category', $support['category']) }}" class="badge badge-accent hover:border-accent">{{ $support['category_title'] }}</a>
                        <span class="badge">{{ $support['level_title'] }}</span>
                        @if ($support['popular'])
                            <span class="badge badge-ok">Популярно</span>
                        @endif
                    </div>
                    <h1 class="mt-3 text-[1.95rem] leading-tight sm:text-[2.35rem]">{{ $support['name'] }}</h1>
                    <p class="mt-3 max-w-2xl text-[1rem] leading-relaxed text-muted">{{ $support['short'] }}</p>
                </div>

                <div class="card border-t-4 border-t-ok p-5">
                    <div class="mono-label">Сколько дают</div>
                    <p class="mt-2 text-[0.95rem] font-semibold leading-relaxed">{{ $support['amount'] }}</p>
                    <div class="mt-4 border-t border-line pt-3 text-xs text-muted">
                        Обновлено {{ \Carbon\Carbon::parse($support['updated'])->translatedFormat('j F Y') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_320px]">
            <article class="min-w-0">
                <section>
                    <h2 class="text-[1.4rem]">Кому положено</h2>
                    <p class="mt-2 text-[0.98rem] leading-relaxed text-muted">{{ $support['who'] }}</p>
                </section>

                <section class="mt-8">
                    <h2 class="text-[1.4rem]">Условия получения</h2>
                    <ul class="checklist mt-3">
                        @foreach ($support['conditions'] as $condition)
                            <li>{{ $condition }}</li>
                        @endforeach
                    </ul>
                </section>

                <section class="mt-8">
                    <h2 class="text-[1.4rem]">Какие документы нужны</h2>
                    <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($support['documents'] as $document)
                            <li class="flex items-start gap-2 border border-line bg-card px-3 py-2 text-sm" style="border-radius:4px">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="mt-0.5 shrink-0 text-accent" aria-hidden="true">
                                    <path d="M6 3.5h8.2L19 8.3V20a.5.5 0 0 1-.5.5h-12A.5.5 0 0 1 6 20V4a.5.5 0 0 1 .5-.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                    <path d="M14 3.8V8.5h4.7" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                                <span>{{ $document }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Список может отличаться в вашем регионе. В соцзащите вправе запросить дополнительные сведения,
                        которые есть в государственных системах.
                    </p>
                </section>

                <section class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="card p-4">
                        <div class="mono-label">Куда обращаться</div>
                        <p class="mt-2 text-sm leading-relaxed">{{ $support['where'] }}</p>
                    </div>
                    <div class="card p-4">
                        <div class="mono-label">Сроки</div>
                        <p class="mt-2 text-sm leading-relaxed">{{ $support['term'] }}</p>
                    </div>
                </section>

                <section class="mt-8">
                    <h2 class="text-[1.4rem]">Как получить: пошагово</h2>
                    <ol class="step-list mt-4">
                        @foreach ($support['steps'] as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                </section>

                @if (! empty($support['notes']))
                    <section class="mt-8">
                        <h2 class="text-[1.4rem]">Важно знать</h2>
                        <div class="mt-3 grid gap-3">
                            @foreach ($support['notes'] as $note)
                                <div class="callout callout-warn">
                                    <span class="callout__title">Учтите</span>
                                    {{ $note }}
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="mt-8 border-t border-line pt-4">
                    <div class="mono-label">Основание</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $support['basis'] }}</p>
                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Материал носит справочный характер и не заменяет консультацию органа соцзащиты.
                        Условия и суммы могут меняться — проверяйте перед подачей заявления.
                    </p>
                </section>
            </article>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-4">
                    <div class="mono-label">Быстрые действия</div>
                    <a href="{{ route('tools.zhkh') }}" class="btn btn-primary mt-3 w-full">Калькулятор ЖКХ</a>
                    <a href="{{ route('tools.selector') }}" class="btn btn-ghost mt-2 w-full">Подобрать меры</a>
                    <a href="{{ route('tools.income') }}" class="btn btn-ghost mt-2 w-full">Посчитать доход</a>
                </div>

                <div class="card p-4">
                    <div class="mono-label">Параметры</div>
                    <dl class="mt-3 grid gap-2 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Категория</dt>
                            <dd class="text-right">{{ $support['category_title'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Уровень</dt>
                            <dd class="text-right">{{ $support['level_title'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Обновлено</dt>
                            <dd class="text-right">{{ \Carbon\Carbon::parse($support['updated'])->translatedFormat('d.m.Y') }}</dd>
                        </div>
                    </dl>
                </div>

                @if ($related->isNotEmpty())
                    <div class="card p-4">
                        <div class="mono-label">Смотрите также</div>
                        <ul class="mt-3 grid gap-2">
                            @foreach ($related as $item)
                                <li>
                                    <a href="{{ route('catalog.show', $item['slug']) }}" class="group block">
                                        <div class="text-sm font-semibold leading-snug group-hover:text-accent">{{ $item['name'] }}</div>
                                        <div class="mt-0.5 text-xs text-muted">{{ $item['category_title'] }}</div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card border-l-4 border-l-stamp p-4">
                    <div class="mono-label">Нашли ошибку?</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Напишите нам — проверим и исправим.</p>
                    <a href="{{ route('pages.contacts') }}" class="link-arrow mt-2 text-sm">Сообщить <span aria-hidden="true">→</span></a>
                </div>
            </aside>
        </div>
    </div>
@endsection
