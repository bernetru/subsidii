@extends('layouts.app')

@section('title', 'Гайды по субсидиям и льготам')
@section('description', 'Пошаговые инструкции по субсидиям, выплатам и льготам: как посчитать доход, собрать документы, оформить ЖКХ-субсидию и обжаловать отказ.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Гайды'],
            ]])
            <div class="mt-4">
                <span class="badge badge-accent">{{ $total }} материалов</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Гайды: от расчёта до получения</h1>
                <p class="mt-3 max-w-2xl text-[0.98rem] leading-relaxed text-muted">
                    Как посчитать среднедушевой доход, какие справки собрать, почему приходит отказ и что делать дальше.
                    Без юридического канцелярита — с формулами, примерами и ссылками на нормы.
                </p>
                <div class="mt-5 flex flex-wrap gap-1.5">
                    @foreach ($categories as $slug => $category)
                        <a href="{{ route('guides.category', $slug) }}" class="badge hover:border-accent hover:text-accent">{{ $category['title'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="container-xl py-10">
        @foreach ($categories as $slug => $category)
            @php($items = $grouped[$slug] ?? collect())
            @if ($items->count())
                <section class="mb-12">
                    <div class="flex flex-wrap items-end justify-between gap-3 border-b border-line pb-3">
                        <div>
                            <h2 class="text-[1.5rem]">{{ $category['title'] }}</h2>
                            <p class="mt-1 max-w-2xl text-sm text-muted">{{ $category['description'] }}</p>
                        </div>
                        <a href="{{ route('guides.category', $slug) }}" class="link-arrow text-sm">Все материалы <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $guide)
                            @include('partials.guide-card', ['guide' => $guide, 'categoryTitle' => $category['title']])
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    </div>
@endsection
