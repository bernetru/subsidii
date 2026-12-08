@extends('layouts.app')

@section('title', 'Страница не найдена')
@section('description', 'Такой страницы нет. Вернитесь на главную или найдите нужную меру поддержки в каталоге.')

@section('content')
    <section class="container-xl py-16">
        <div class="mx-auto max-w-xl text-center">
            <div class="mono-label">Ошибка 404</div>
            <h1 class="mt-3 text-[2.4rem]">Страница не найдена</h1>
            <p class="mt-3 text-muted">Возможно, ссылка устарела или в адресе опечатка. Попробуйте начать с каталога.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-primary">На главную</a>
                <a href="{{ route('catalog.index') }}" class="btn btn-ghost">Каталог мер</a>
            </div>
        </div>
    </section>
@endsection
