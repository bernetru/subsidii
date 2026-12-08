@extends('layouts.app')

@section('title', 'Контакты')
@section('description', 'Связаться с редакцией subsidii.ru: вопросы, исправления, предложения тем.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Контакты'],
            ]])
            <div class="mt-4 max-w-3xl">
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Контакты</h1>
                <p class="mt-3 text-[1rem] leading-relaxed text-muted">Пишите по любым вопросам о справочнике: ошибки, устаревшие данные, предложения тем.</p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-6 lg:grid-cols-[1fr_1fr]">
            <div class="card p-6">
                <div class="mono-label">Почта</div>
                <a href="mailto:{{ config('site.email') }}" class="mt-2 block font-display text-2xl font-bold text-accent hover:underline">{{ config('site.email') }}</a>
                <p class="mt-3 text-sm leading-relaxed text-muted">Отвечаем в течение 1–3 рабочих дней. Для исправлений укажите регион и ссылку на норму — так быстрее.</p>
            </div>

            <div class="card p-6">
                <div class="mono-label">Что мы можем</div>
                <ul class="checklist mt-3">
                    <li>Объяснить, как устроена мера поддержки</li>
                    <li>Исправить неточность или устаревшую сумму</li>
                    <li>Подсказать, где смотреть региональные условия</li>
                    <li>Рассмотреть предложение темы для гайда</li>
                </ul>
            </div>

            <div class="card p-6">
                <div class="mono-label">Чего мы не можем</div>
                <ul class="mt-3 grid gap-2 text-sm text-muted">
                    <li>— подать заявление за вас;</li>
                    <li>— гарантировать назначение выплаты;</li>
                    <li>— заменить юриста или соцзащиту;</li>
                    <li>— решить спор с органом власти.</li>
                </ul>
            </div>

            <div class="card p-6">
                <div class="mono-label">Куда обращаться по существу</div>
                <ul class="mt-3 grid gap-2 text-sm">
                    <li>Соцзащита по месту жительства — большинство субсидий и льгот.</li>
                    <li>СФР — пенсии, ЕДВ, материнский капитал, единое пособие.</li>
                    <li>Госуслуги — подача заявлений онлайн.</li>
                    <li>ГИС ЖКХ — субсидии на ЖКУ и вопросы управляющих компаний.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
