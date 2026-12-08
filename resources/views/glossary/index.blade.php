@extends('layouts.app')

@section('title', 'Словарь терминов о субсидиях и льготах')
@section('description', 'МДД, ССГКУ, среднедушевой доход, ЕГИССО, ГИС ЖКХ, соцконтракт, ЕДВ — краткие определения терминов из мира господдержки.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Словарь'],
            ]])
            <div class="mt-4">
                <span class="badge badge-accent">{{ $total }} терминов</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Словарь господдержки</h1>
                <p class="mt-3 max-w-2xl text-[0.98rem] leading-relaxed text-muted">
                    Что такое МДД и ССГКУ, чем ЕДВ отличается от НСУ и почему «совокупный доход» — не то же самое,
                    что зарплата. Короткие определения без канцелярита.
                </p>
                <div class="mt-5 flex flex-wrap gap-1.5">
                    @foreach (array_keys($groups) as $letter)
                        <a href="#letter-{{ $letter }}" class="badge hover:border-accent hover:text-accent">{{ $letter }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="container-xl py-10">
        <div class="grid gap-8">
            @foreach ($groups as $letter => $items)
                <div id="letter-{{ $letter }}" class="scroll-mt-24">
                    <div class="mb-3 flex items-center gap-3">
                        <span class="font-display text-3xl font-bold text-accent">{{ $letter }}</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </div>
                    <dl class="grid gap-2 md:grid-cols-2">
                        @foreach ($items as $item)
                            <div class="card p-4">
                                <dt class="font-semibold">{{ $item['term'] }}</dt>
                                <dd class="mt-1 text-sm leading-relaxed text-muted">{{ $item['definition'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endforeach
        </div>
    </div>
@endsection
