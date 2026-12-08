@extends('layouts.app')

@section('title', 'Сравнения субсидий, льгот и выплат')
@section('description', 'Чем субсидия отличается от льготы и пособия, что выбрать — семейную ипотеку или выплату 450 000 ₽, соцконтракт или кредит. Разбираем на примерах.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Сравнения'],
            ]])
            <div class="mt-4">
                <span class="badge badge-accent">{{ $comparisons->count() }} сравнений</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Что выбрать в вашей ситуации</h1>
                <p class="mt-3 max-w-2xl text-[0.98rem] leading-relaxed text-muted">
                    Похожие меры часто путают: субсидию с льготой, семейную ипотеку с выплатой на погашение,
                    соцконтракт с кредитом. Сравниваем по условиям, деньгам и рискам.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-10">
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($comparisons as $item)
                <a href="{{ route('comparisons.show', $item['slug']) }}" class="card card-hover group flex flex-col p-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge badge-accent">Сравнение</span>
                        <span class="text-[11px] uppercase tracking-wider text-muted">{{ $item['reading_time'] }} мин</span>
                    </div>
                    <h2 class="mt-3 text-[1.3rem] leading-snug transition-colors group-hover:text-accent">{{ $item['title'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item['description'] }}</p>
                    <span class="mt-auto pt-4 text-xs font-semibold text-accent">Читать →</span>
                </a>
            @endforeach
        </div>
    </div>
@endsection
