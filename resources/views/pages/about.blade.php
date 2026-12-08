@extends('layouts.app')

@section('title', 'О проекте')
@section('description', 'subsidii.ru — независимый справочник субсидий, льгот и выплат. Наша задача — объяснить, что положено, простым языком и со ссылками на нормы.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'О проекте'],
            ]])
            <div class="mt-4 max-w-3xl">
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">О проекте</h1>
                <p class="mt-3 text-[1rem] leading-relaxed text-muted">
                    subsidii.ru — справочник государственной поддержки для граждан и малого бизнеса.
                    Мы собираем меры в одном месте и объясняем, как они работают на практике.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
            <div class="prose-doc">
                <h2>Зачем это нужно</h2>
                <p>Информация о субсидиях разбросана по десяткам сайтов: федеральные законы, региональные постановления, порталы ведомств, новости и форумы. Человек тратит часы, чтобы понять простую вещь — положена ли ему выплата и что делать дальше.</p>
                <p>Мы сводим это в понятные карточки: кому положено, сколько дают, какие документы нужны, куда идти и где чаще всего возникает отказ.</p>

                <h2>Что мы делаем</h2>
                <ul>
                    <li>Описываем федеральные и региональные меры поддержки.</li>
                    <li>Показываем формулы и примеры расчётов.</li>
                    <li>Собираем чек-листы документов.</li>
                    <li>Объясняем, как обжаловать отказ.</li>
                    <li>Поддерживаем калькуляторы ЖКХ-субсидии и среднедушевого дохода.</li>
                </ul>

                <h2>Чего мы не делаем</h2>
                <ul>
                    <li>Не оказываем юридических услуг и не представляем интересы в органах власти.</li>
                    <li>Не подаём заявления за вас.</li>
                    <li>Не обещаем одобрение и конкретную сумму.</li>
                    <li>Не собираем персональные данные посетителей.</li>
                </ul>

                <h2>Редакционные принципы</h2>
                <p>Ссылка на норму важнее пересказа. Если норма региональная — мы прямо говорим об этом и не выдаём местные правила за федеральные. Если данные могли устареть — ставим дату обновления и рекомендуем проверить в соцзащите.</p>

                <h2>Обратная связь</h2>
                <p>Нашли ошибку, устаревшую сумму или хотите предложить тему? Напишите на <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.</p>

                <div class="callout mt-6">
                    <span class="callout__title">Важно</span>
                    Сайт носит информационный характер. Окончательное решение о назначении выплаты принимает уполномоченный орган: соцзащита, СФР, банк или региональная администрация.
                </div>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-4">
                    <div class="mono-label">В цифрах</div>
                    <dl class="mt-3 grid gap-2 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-muted">Мер поддержки</dt><dd class="font-semibold">{{ (new \App\Content\SupportCatalog)->count() }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted">Категорий</dt><dd class="font-semibold">{{ count(config('subsidies.categories')) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted">Регионов</dt><dd class="font-semibold">{{ count(config('subsidies.regions')) }}</dd></div>
                    </dl>
                </div>
                <div class="card border-l-4 border-l-accent p-4">
                    <div class="mono-label">Начать</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Подберите меры по вашей ситуации.</p>
                    <a href="{{ route('tools.selector') }}" class="btn btn-primary mt-3 w-full">Подобрать</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
