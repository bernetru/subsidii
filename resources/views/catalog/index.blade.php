@extends('layouts.app')

@section('title', 'Все меры поддержки')
@section('description', 'Каталог субсидий, льгот и выплат 2026 года: условия, суммы, документы и порядок оформления. Фильтр по категории и уровню — федеральные и региональные меры.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8 lg:py-10">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Меры поддержки'],
            ]])

            <div class="mt-4 grid gap-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-end">
                <div>
                    <div class="mono-label">Каталог</div>
                    <h1 class="mt-2 text-[2rem] sm:text-[2.5rem]">Меры поддержки</h1>
                    <p class="mt-3 max-w-2xl text-[0.98rem] leading-relaxed text-muted">
                        {{ $allCount }} федеральных и региональных мер: субсидии, компенсации, льготы и выплаты.
                        У каждой — кому положено, сколько дают, какие документы нужны и куда обращаться.
                    </p>
                </div>

                <form action="{{ route('catalog.index') }}" method="get" class="card p-4">
                    <label for="q" class="mono-label">Поиск по каталогу</label>
                    <div class="mt-2 flex gap-2">
                        <input id="q" name="q" type="search" value="{{ $filters['q'] }}" class="input" placeholder="например, ЖКХ, ипотека, грант">
                        <button type="submit" class="btn btn-primary shrink-0" aria-label="Найти">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    @if ($filters['category'])
                        <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    @endif
                    @if ($filters['level'])
                        <input type="hidden" name="level" value="{{ $filters['level'] }}">
                    @endif
                </form>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <form action="{{ route('catalog.index') }}" method="get" data-filter-form class="mb-8 grid gap-4 lg:grid-cols-[1fr_auto_auto] lg:items-end">
            @if ($filters['q'])
                <input type="hidden" name="q" value="{{ $filters['q'] }}">
            @endif

            <div>
                <div class="mono-label mb-2">Категория</div>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('catalog.index', array_filter(['q' => $filters['q'], 'level' => $filters['level']])) }}"
                       class="badge {{ $filters['category'] === null ? 'badge-accent' : '' }} hover:border-accent">Все</a>
                    @foreach ($categories as $slug => $category)
                        <a href="{{ route('catalog.index', array_filter(['category' => $slug, 'q' => $filters['q'], 'level' => $filters['level']])) }}"
                           class="badge {{ $filters['category'] === $slug ? 'badge-accent' : '' }} hover:border-accent">
                            {{ $category['title'] }} <span class="opacity-60">{{ $counts[$slug] ?? 0 }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="field lg:w-48">
                <label for="level">Уровень</label>
                <select id="level" name="level" class="input" onchange="this.form.submit()">
                    <option value="">Все уровни</option>
                    @foreach ($levels as $key => $label)
                        <option value="{{ $key }}" @selected($filters['level'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
            <div class="text-sm text-muted">Найдено: <span class="font-semibold text-ink">{{ $total }}</span></div>
            @if ($filters['category'] || $filters['level'] || $filters['q'])
                <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-accent hover:underline">Сбросить фильтры</a>
            @endif
        </div>

        @if ($supports->isEmpty())
            <div class="card p-8 text-center">
                <h2 class="text-xl">Ничего не нашлось</h2>
                <p class="mt-2 text-sm text-muted">Попробуйте другое слово или сбросьте фильтры. Все меры — в <a href="{{ route('catalog.index') }}" class="text-accent underline">каталоге</a>.</p>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($supports as $support)
                    @include('partials.support-card', ['support' => $support])
                @endforeach
            </div>
        @endif

        <div class="mt-10 grid gap-4 md:grid-cols-3">
            @foreach (array_slice(config('site.tools'), 0, 3) as $tool)
                <a href="{{ route($tool['route']) }}" class="card card-hover p-5">
                    <div class="mono-label">Инструмент</div>
                    <h3 class="mt-1">{{ $tool['label'] }}</h3>
                    <p class="mt-1 text-sm text-muted">{{ $tool['description'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
@endsection
