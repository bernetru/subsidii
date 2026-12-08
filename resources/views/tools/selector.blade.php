@extends('layouts.app')

@section('title', 'Подбор мер поддержки по ситуации')
@section('description', 'Ответьте на пару вопросов — покажем субсидии, льготы и выплаты, которые подходят под вашу ситуацию. Подбор мер господдержки 2026 года.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Подбор мер поддержки'],
            ]])
            <div class="mt-4 max-w-3xl">
                <span class="badge badge-accent">Инструмент</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Что положено в вашей ситуации</h1>
                <p class="mt-3 text-[0.98rem] leading-relaxed text-muted">
                    Выберите ситуацию — покажем меры, которые чаще всего подходят, и что уточнить перед подачей.
                    Это не персональный расчёт: окончательное решение принимает соцзащита или СФР.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8" data-situations>
        <div class="grid gap-6 lg:grid-cols-[300px_1fr]">
            <aside>
                <div class="mono-label mb-2">Ваша ситуация</div>
                <div class="grid gap-1.5">
                    @foreach ($situations as $key => $situation)
                        <button type="button"
                                class="border border-line bg-card px-3 py-2.5 text-left text-sm transition-colors hover:border-accent {{ $loop->first ? 'border-accent bg-accent-soft text-accent font-semibold' : '' }}"
                                style="border-radius:4px"
                                data-situation-btn="{{ $key }}">
                            {{ $situation['title'] }}
                        </button>
                    @endforeach
                </div>

                <div class="card mt-4 p-4">
                    <div class="mono-label">Совет</div>
                    <p class="mt-2 text-xs leading-relaxed text-muted">
                        Выберите ситуацию, которая ближе всего. Внутри будет список мер — откройте каждую,
                        чтобы увидеть условия и документы.
                    </p>
                </div>
            </aside>

            <div>
                @foreach ($situations as $key => $situation)
                    <div data-situation-panel="{{ $key }}" class="{{ $loop->first ? '' : 'hidden' }}" id="situation-{{ $key }}">
                        <div class="card border-t-4 border-t-accent p-5">
                            <div class="mono-label">Ситуация</div>
                            <h2 class="mt-1 text-[1.4rem]">{{ $situation['title'] }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $situation['description'] }}</p>
                        </div>

                        <div class="mt-4 grid gap-3">
                            @foreach ($situation['items'] as $item)
                                <a href="{{ route('catalog.show', $item['slug']) }}" class="card card-hover group block p-4">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="badge badge-accent">{{ $item['category_title'] }}</span>
                                        <span class="badge">{{ $item['level_title'] }}</span>
                                    </div>
                                    <div class="mt-2 font-semibold leading-snug group-hover:text-accent">{{ $item['name'] }}</div>
                                    <div class="mt-1 text-sm text-muted">{{ $item['short'] }}</div>
                                    <div class="mt-3 border-t border-line pt-2 text-sm font-semibold text-accent">{{ \Illuminate\Support\Str::limit($item['amount'], 90) }}</div>
                                </a>
                            @endforeach
                        </div>

                        <div class="callout mt-4">
                            <span class="callout__title">Что уточнить</span>
                            Состав семьи и доходы за 6 месяцев, региональные пороги и полный список документов.
                            Если не уверены — начните с <a href="{{ route('tools.income') }}" class="text-accent underline">калькулятора дохода</a>.
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
