@extends('layouts.app')

@section('title', '')
@section('description', 'Справочник субсидий, льгот и выплат 2026: кому положены, сколько дают, какие документы нужны. Калькулятор субсидии ЖКХ, подбор мер поддержки и проверка права.')

@section('content')
    @php
        $situationIcons = [
            'zhkh' => 'home',
            'children' => 'family',
            'mortgage' => 'building',
            'low_income' => 'wallet',
            'disability' => 'accessibility',
            'pension' => 'elder',
            'business' => 'briefcase',
            'veteran' => 'shield',
            'student' => 'student',
            'village' => 'leaf',
        ];
    @endphp

    <section class="relative overflow-hidden border-b border-line">
        <div class="paper-grid absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-line" aria-hidden="true"></div>

        <div class="container-xl relative grid gap-10 py-12 lg:grid-cols-[1.08fr_0.92fr] lg:py-16">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge badge-stamp">Данные 2026 года</span>
                    <span class="text-xs text-muted">Обновлено 8 декабря 2026</span>
                </div>

                <h1 class="mt-5 text-[2.35rem] leading-[1.06] sm:text-[2.7rem]">
                    Государство должно.
                    <span class="text-accent">Узнайте, что положено вам.</span>
                </h1>

                <p class="mt-5 max-w-xl text-[1.02rem] leading-relaxed text-muted">
                    Разбираем субсидии, льготы и выплаты без канцелярита: кому положено, сколько платят,
                    какие документы нужны и где чаще всего отказывают. С расчётами и ссылками на нормы.
                </p>

                <div class="mt-7 flex flex-wrap gap-2.5">
                    <a href="{{ route('tools.selector') }}" class="btn btn-primary">
                        Подобрать меры поддержки
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a href="{{ route('tools.zhkh') }}" class="btn btn-ghost">Калькулятор субсидии ЖКХ</a>
                </div>

                <dl class="mt-9 grid max-w-lg grid-cols-3 gap-4 border-t border-line pt-5">
                    <div>
                        <dt class="mono-label min-h-[2.1em]">Мер поддержки</dt>
                        <dd class="mt-1 font-display text-3xl font-bold">{{ $supportCount }}</dd>
                    </div>
                    <div>
                        <dt class="mono-label min-h-[2.1em]">Гайдов</dt>
                        <dd class="mt-1 font-display text-3xl font-bold">{{ $guidesCount }}</dd>
                    </div>
                    <div>
                        <dt class="mono-label min-h-[2.1em]">Регионов</dt>
                        <dd class="mt-1 font-display text-3xl font-bold">{{ count(config('subsidies.regions')) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Макет «справки» --}}
            <div class="relative mx-auto w-full max-w-md lg:mx-0">
                <div class="absolute -right-2 -top-3 z-10">
                    <span class="stamp">2026 · проверено</span>
                </div>
                <div class="card relative overflow-hidden p-6 shadow-[0_30px_60px_-40px_var(--c-shadow)]">
                    <div class="flex items-start justify-between gap-4 border-b border-line pb-4">
                        <div>
                            <div class="mono-label">Справка о поддержке</div>
                            <div class="mt-1 font-display text-xl font-bold">Что доступно семье</div>
                        </div>
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" class="text-accent" aria-hidden="true">
                            <path d="M6 3.5h8.2L19 8.3V20a.5.5 0 0 1-.5.5h-12A.5.5 0 0 1 6 20V4a.5.5 0 0 1 .5-.5Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                            <path d="M14 3.8V8.5h4.7M9 12h6M9 15h4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <ul class="mt-4 grid gap-3">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-ok-soft text-ok">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <div class="text-sm font-semibold">Субсидия на ЖКХ</div>
                                <div class="text-xs text-muted">если коммуналка больше 22% дохода</div>
                            </div>
                            <span class="ml-auto text-sm font-semibold text-accent">1 500–3 500 ₽</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-ok-soft text-ok">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <div class="text-sm font-semibold">Материнский капитал</div>
                                <div class="text-xs text-muted">на первого и второго ребёнка</div>
                            </div>
                            <span class="ml-auto text-sm font-semibold text-accent">728 922 ₽</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-ok-soft text-ok">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <div class="text-sm font-semibold">Соцконтракт на дело</div>
                                <div class="text-xs text-muted">при доходе ниже прожиточного минимума</div>
                            </div>
                            <span class="ml-auto text-sm font-semibold text-accent">до 350 000 ₽</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-ok-soft text-ok">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <div class="text-sm font-semibold">Компенсация капремонта</div>
                                <div class="text-xs text-muted">для пенсионеров 70+ и льготников</div>
                            </div>
                            <span class="ml-auto text-sm font-semibold text-accent">50–100%</span>
                        </li>
                    </ul>

                    <div class="mt-5 border-t border-dashed border-line pt-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-xs text-muted">Это пример. Ваш список зависит от состава семьи, дохода и региона.</div>
                            <a href="{{ route('tools.selector') }}" class="link-arrow shrink-0 text-xs">Проверить<i aria-hidden="true">→</i></a>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-center text-[11px] text-muted">Суммы приведены по данным на декабрь 2026 года</div>
            </div>
        </div>
    </section>

    {{-- По жизненной ситуации --}}
    <section class="container-xl py-12">
        <div class="section-head">
            <div>
                <div class="mono-label">Быстрый вход</div>
                <h2 class="mt-1">Что происходит в вашей жизни?</h2>
                <p>Выберите ситуацию — покажем меры, которые чаще всего подходят.</p>
            </div>
            <a href="{{ route('tools.selector') }}" class="link-arrow hidden text-sm sm:inline-flex">Подбор по шагам <span aria-hidden="true">→</span></a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($situations as $key => $situation)
                <a href="{{ route('tools.selector') }}#situation-{{ $key }}" class="category-tile">
                    <span class="icon-tile">
                        @include('partials.icon', ['name' => $situationIcons[$key] ?? 'wallet', 'size' => 20])
                    </span>
                    <span class="font-semibold leading-snug">{{ $situation['title'] }}</span>
                    <span class="text-sm leading-relaxed text-muted">{{ $situation['description'] }}</span>
                    <span class="mt-auto text-xs font-semibold text-accent">Смотреть меры →</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Популярные меры --}}
    <section class="border-y border-line bg-surface/60 py-12">
        <div class="container-xl">
            <div class="section-head">
                <div>
                    <div class="mono-label">Чаще всего спрашивают</div>
                    <h2 class="mt-1">Популярные меры поддержки</h2>
                    <p>Субсидии и выплаты, которые оформляют чаще всего — с условиями и порядком получения.</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="link-arrow hidden text-sm sm:inline-flex">Все {{ $supportCount }} мер <span aria-hidden="true">→</span></a>
            </div>

            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($popular as $support)
                    @include('partials.support-card', ['support' => $support])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Категории --}}
    <section class="container-xl py-12">
        <div class="section-head">
            <div>
                <div class="mono-label">Каталог</div>
                <h2 class="mt-1">Меры по категориям</h2>
                <p>От оплаты коммуналки до грантов на бизнес — {{ $supportCount }} мер в десяти категориях.</p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($categories as $slug => $category)
                <a href="{{ route('catalog.category', $slug) }}" class="category-tile">
                    <div class="flex items-center justify-between">
                        <span class="icon-tile">
                            @include('partials.icon', ['name' => $category['icon'], 'size' => 19])
                        </span>
                        <span class="font-display text-lg font-bold text-muted">{{ $counts[$slug] ?? 0 }}</span>
                    </div>
                    <span class="font-semibold leading-snug">{{ $category['title'] }}</span>
                    <span class="text-xs leading-relaxed text-muted">{{ $category['short'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Инструменты --}}
    <section class="border-y border-line bg-accent text-white dark:bg-accent-soft/40 dark:text-ink">
        <div class="container-xl py-12">
            <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div>
                    <div class="text-[0.68rem] font-semibold uppercase tracking-[0.16em] text-white/70 dark:text-muted">Инструменты</div>
                    <h2 class="mt-2 text-[1.9rem] leading-tight sm:text-[2.3rem]">Посчитайте, прежде чем идти в соцзащиту</h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-white/80 dark:text-muted">
                        Предварительный расчёт не заменяет решение органа, но помогает понять, стоит ли подавать заявление
                        и на какую сумму рассчитывать.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    @php($toolIcons = ['tools.zhkh' => 'calc', 'tools.selector' => 'search', 'tools.income' => 'wallet'])
                    @foreach (config('site.tools') as $tool)
                        <a href="{{ route($tool['route']) }}" class="group border border-white/25 bg-white/10 p-4 transition-colors hover:bg-white/15 dark:border-line dark:bg-card">
                            <span class="grid h-9 w-9 place-items-center border border-white/30 text-white dark:border-line dark:text-accent" style="border-radius:4px">
                                @include('partials.icon', ['name' => $toolIcons[$tool['route']] ?? 'calc', 'size' => 18])
                            </span>
                            <div class="mt-3 text-sm font-semibold leading-snug">{{ $tool['label'] }}</div>
                            <div class="mt-1 text-xs leading-relaxed text-white/70 dark:text-muted">{{ $tool['description'] }}</div>
                            <div class="mt-3 text-xs font-semibold text-white/90 dark:text-accent">Открыть →</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Гайды --}}
    <section class="container-xl py-12">
        <div class="section-head">
            <div>
                <div class="mono-label">Разбираемся по шагам</div>
                <h2 class="mt-1">Гайды и инструкции</h2>
                <p>Подробные материалы: как посчитать доход, собрать документы и не получить отказ.</p>
            </div>
            <a href="{{ route('guides.index') }}" class="link-arrow hidden text-sm sm:inline-flex">Все гайды <span aria-hidden="true">→</span></a>
        </div>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($guides as $guide)
                @include('partials.guide-card', ['guide' => $guide])
            @endforeach
        </div>
    </section>

    {{-- Как мы работаем --}}
    <section class="border-t border-line bg-surface/60 py-12">
        <div class="container-xl">
            <div class="section-head">
                <div>
                    <div class="mono-label">Принципы</div>
                    <h2 class="mt-1">Почему нам можно верить</h2>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="card p-5">
                    <span class="icon-tile">@include('partials.icon', ['name' => 'doc', 'size' => 19])</span>
                    <h3 class="mt-4">Ссылки на нормы</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Каждая мера привязана к закону или постановлению. Если норма региональная — прямо об этом пишем.</p>
                </div>
                <div class="card p-5">
                    <span class="icon-tile">@include('partials.icon', ['name' => 'calc', 'size' => 19])</span>
                    <h3 class="mt-4">Расчёты, а не обещания</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Показываем формулы и подставляемые значения. Вы видите, откуда взялась сумма, а не только итог.</p>
                </div>
                <div class="card p-5">
                    <span class="icon-tile">@include('partials.icon', ['name' => 'info', 'size' => 19])</span>
                    <h3 class="mt-4">Честные ограничения</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Пишем, где нужна региональная проверка и почему онлайн-калькулятор — только предварительный расчёт.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="container-xl py-12">
        <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
            <div>
                <div class="mono-label">Вопросы</div>
                <h2 class="mt-1 text-[1.8rem]">Коротко о главном</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">Если ответа нет — посмотрите гайды или напишите нам.</p>
                <a href="{{ route('pages.contacts') }}" class="link-arrow mt-4 text-sm">Задать вопрос <span aria-hidden="true">→</span></a>
            </div>

            <div>
                <details class="faq-item" open>
                    <summary>Чем субсидия отличается от льготы и пособия?</summary>
                    <p>Субсидия компенсирует уже понесённые расходы и зависит от дохода — например, оплата ЖКХ. Льгота положена по статусу (инвалид, ветеран) и не зависит от дохода. Пособие — регулярная выплата на содержание, например, на ребёнка.</p>
                </details>
                <details class="faq-item">
                    <summary>Можно ли получить несколько мер одновременно?</summary>
                    <p>Да, если они не дублируют друг друга. Например, материнский капитал, единое пособие и субсидия на ЖКХ совместимы. Нельзя дважды компенсировать одни и те же расходы.</p>
                </details>
                <details class="faq-item">
                    <summary>Почему суммы в разных регионах отличаются?</summary>
                    <p>Федеральные законы задают рамку, а регионы устанавливают пороги, нормативы и доплаты. Поэтому одна и та же мера в Москве и, например, в Кемеровской области может давать разный результат.</p>
                </details>
                <details class="faq-item">
                    <summary>Что делать, если пришёл отказ?</summary>
                    <p>Сначала прочитайте причину: чаще всего это доход выше порога, неполные документы или долг по ЖКХ. Устраните причину и подайте повторно либо обжалуйте решение — порядок описан в <a href="{{ route('guides.category', 'otkaz') }}" class="text-accent underline">разделе об отказах</a>.</p>
                </details>
            </div>
        </div>
    </section>
@endsection
