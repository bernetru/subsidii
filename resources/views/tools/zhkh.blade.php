@extends('layouts.app')

@section('title', 'Калькулятор субсидии на ЖКХ 2026')
@section('description', 'Рассчитайте, положена ли субсидия на оплату ЖКХ: порог 22% дохода, региональные значения 10–22%, поправочный коэффициент. Предварительный расчёт по ст. 159 ЖК РФ.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Калькулятор субсидии ЖКХ'],
            ]])
            <div class="mt-4 max-w-3xl">
                <span class="badge badge-accent">Инструмент</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Калькулятор субсидии на ЖКХ</h1>
                <p class="mt-3 text-[0.98rem] leading-relaxed text-muted">
                    Введите доход семьи, платёж за коммуналку и регион. Калькулятор покажет, превышают ли расходы
                    допустимую долю дохода и какая субсидия получится по базовой формуле.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
            <div>
                <form data-zhkh class="card p-5 sm:p-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="field sm:col-span-2">
                            <label for="region">Регион</label>
                            <select id="region" name="region" class="input">
                                @foreach ($regions as $name => $mdd)
                                    <option value="{{ $mdd }}" data-name="{{ $name }}" @selected($name === 'Москва')>{{ $name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-muted" data-region-note></p>
                        </div>

                        <div class="field">
                            <label for="people">Человек в семье</label>
                            <input id="people" name="people" type="number" min="1" max="12" step="1" value="3" class="input" inputmode="numeric">
                        </div>

                        <div class="field">
                            <label for="income">Доход семьи в месяц, ₽</label>
                            <input id="income" name="income" type="number" min="0" step="1000" value="60000" class="input" inputmode="numeric">
                        </div>

                        <div class="field">
                            <label for="payment">Платёж за ЖКУ в месяц, ₽</label>
                            <input id="payment" name="payment" type="number" min="0" step="100" value="9000" class="input" inputmode="numeric">
                        </div>

                        <div class="field">
                            <label for="area">Площадь квартиры, м² <span class="font-normal">(необязательно)</span></label>
                            <input id="area" name="area" type="number" min="0" step="1" value="60" class="input" inputmode="numeric">
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn btn-primary">Рассчитать</button>
                        <button type="button" data-zhkh-reset class="btn btn-ghost">Сбросить</button>
                        <span class="text-xs text-muted">Расчёт предварительный и не заменяет решение соцзащиты.</span>
                    </div>
                </form>

                <div class="mt-6" data-zhkh-result aria-live="polite"></div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="callout">
                        <span class="callout__title">Формула</span>
                        Субсидия = платёж − (доход × допустимая доля). Если среднедушевой доход ниже прожиточного минимума, разница умножается на поправочный коэффициент.
                    </div>
                    <div class="callout callout-warn">
                        <span class="callout__title">Что проверить</span>
                        Отсутствие подтверждённого судом долга, постоянную регистрацию и состав семьи. Из-за них чаще всего и отказывают.
                    </div>
                </div>

                <section class="mt-10">
                    <h2 class="text-[1.5rem]">Как считается субсидия</h2>
                    <div class="prose-doc mt-3">
                        <p>Размер субсидии определяют по правилам Постановления Правительства РФ № 761. В упрощённом виде формула выглядит так:</p>
                        <p><strong>Субсидия = платёж за ЖКУ − (совокупный доход × МДД × K)</strong></p>
                        <ul>
                            <li><strong>МДД</strong> — максимально допустимая доля расходов на ЖКУ. Федеральный стандарт — 22%, в Москве — 10%, в Санкт-Петербурге — 14%, в отдельных регионах — 16–21%.</li>
                            <li><strong>K</strong> — поправочный коэффициент. Применяется, если среднедушевой доход ниже прожиточного минимума: K = доход / ПМ.</li>
                            <li>Доход берётся за 6 календарных месяцев, предшествующих месяцу обращения.</li>
                        </ul>
                        <p>На практике соцзащита считает не от фактического платежа, а от регионального стандарта стоимости ЖКУ. Поэтому наш результат может отличаться — он показывает порядок суммы и помогает понять, есть ли смысл подавать заявление.</p>
                    </div>
                </section>

                <section class="mt-8">
                    <h2 class="text-[1.5rem]">Частые вопросы</h2>
                    <div class="mt-3">
                        <details class="faq-item" open>
                            <summary>С какого дохода положена субсидия?</summary>
                            <p>Не с конкретной суммы, а с доли: если коммуналка забирает больше 22% совокупного дохода семьи (в Москве — больше 10%, в Санкт-Петербурге — больше 14%). Порог одинаков для работающих, пенсионеров и студентов.</p>
                        </details>
                        <details class="faq-item">
                            <summary>Учитываются ли проценты по вкладам?</summary>
                            <p>Да. С 1 марта 2026 года доходы от банковских вкладов включаются в расчёт. Если вместе с зарплатой или пенсией они выводят семью за порог, в субсидии могут отказать.</p>
                        </details>
                        <details class="faq-item">
                            <summary>Что будет, если есть долг по ЖКХ?</summary>
                            <p>Сам по себе долг не лишает права, но задолженность, подтверждённая судом за последние три года, — основание для отказа. Можно заключить соглашение о погашении с управляющей компанией и подать заявление снова.</p>
                        </details>
                        <details class="faq-item">
                            <summary>На сколько назначают субсидию?</summary>
                            <p>На 6 месяцев. Затем право нужно подтверждать снова. При подаче с 1 по 15 число субсидию назначают с текущего месяца, после 15-го — со следующего.</p>
                        </details>
                    </div>
                </section>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-4">
                    <div class="mono-label">По теме</div>
                    <ul class="mt-3 grid gap-2 text-sm">
                        @foreach ($related as $item)
                            <li><a href="{{ route('catalog.show', $item['slug']) }}" class="hover:text-accent">{{ $item['name'] }}</a></li>
                        @endforeach
                        <li><a href="{{ route('guides.show', ['zhkh', 'kak-poluchit-subsidiyu-zhkh']) }}" class="hover:text-accent">Как получить субсидию: инструкция</a></li>
                    </ul>
                </div>

                <div class="card p-4">
                    <div class="mono-label">Порог по регионам</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">В большинстве регионов — 22%. Пониженный порог действует в Москве, Санкт-Петербурге, Кемеровской, Омской, Новосибирской областях и Татарстане.</p>
                    <a href="{{ route('pages.regions') }}" class="link-arrow mt-2 text-sm">Таблица регионов <span aria-hidden="true">→</span></a>
                </div>

                <div class="card border-l-4 border-l-accent p-4">
                    <div class="mono-label">Не только ЖКХ</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Проверьте, какие ещё меры поддержки вам положены.</p>
                    <a href="{{ route('tools.selector') }}" class="btn btn-primary mt-3 w-full">Подобрать меры</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
