@extends('layouts.app')

@section('title', $category['title'].' — гайды')
@section('description', $category['description'])

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Гайды', 'url' => route('guides.index')],
                ['label' => $category['title']],
            ]])
            <div class="mt-4">
                <span class="badge badge-accent">{{ $guides->count() }} {{ \App\Support\Text::plural($guides->count(), ['материал', 'материала', 'материалов']) }}</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">{{ $category['title'] }}</h1>
                <p class="mt-3 max-w-2xl text-[0.98rem] leading-relaxed text-muted">{{ $category['description'] }}</p>
                <div class="mt-5 flex flex-wrap gap-1.5">
                    @foreach ($categories as $slug => $item)
                        <a href="{{ route('guides.category', $slug) }}"
                           class="badge hover:border-accent {{ $slug === $categorySlug ? 'badge-accent' : '' }}">{{ $item['title'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="container-xl py-10">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($guides as $guide)
                @include('partials.guide-card', ['guide' => $guide, 'categoryTitle' => $category['title']])
            @endforeach
        </div>
    </div>
@endsection
