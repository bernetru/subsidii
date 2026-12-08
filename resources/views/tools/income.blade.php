@extends('layouts.app')

@section('title', 'Калькулятор среднедушевого дохода')
@section('description', 'Посчитайте среднедушевой доход семьи и сравните его с прожиточным минимумом: нужно для единого пособия, соцконтракта и выплаты из материнского капитала.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Калькулятор дохода'],
            ]])
            <div class="mt-4 max-w-3xl">
                <span class="badge badge-accent">Инструмент</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Калькулятор среднедушевого дохода</h1>
                <p class="mt-3 text-[0.98rem] leading-relaxed text-muted">
                    Среднедушевой доход сравнивают с прожиточным минимумом при назначении единого пособия,
                    соцконтракта и выплаты из материнского капитала. Посчитайте его за пару секунд.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
            <div>
                <form data-income class="card p-5 sm:p-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="field">
                            <label for="family">Человек в семье</label>
                            <input id="family" name="family" type="number" min="1" max="15" value="3" class="input" inputmode="numeric">
                        </div>
                        <div class="field">
                            <label for="months">Период расчёта, месяцев</label>
                            <input id="months" name="months" type="number" min="1" max="12" value="6" class="input" inputmode="numeric">
                        </div>
                        <div class="field sm:col-span-2">
                            <label for="total">Суммарный доход семьи за период, ₽</label>
                            <input id="total" name="total" type="number" min="0" step="1000" value="360000" class="input" inputmode="numeric">
                        </div>
                        <div class="field sm:col-span-2">
                            <label for="pm">Прожиточный минимум в регионе на душу населения, ₽</label>
                            <input id="pm" name="pm" type="number" min="0" step="100" value="{{ $figures['pm'] }}" class="input" inputmode="numeric">
                            <p class="text-xs text-muted">Федеральный ПМ на 2026 год — {{ number_format($figures['pm'], 0, ',', ' ') }} ₽. В вашем регионе значение может быть выше.</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn btn-primary">Посчитать</button>
                        <button type="button" data-income-reset class="btn btn-ghost">Сбросить</button>
                    </div>
                </form>

                <div class="mt-6" data-income-result aria-live="polite"></div>

                <section class="mt-8">
                    <h2 class="text-[1.5rem]">Что входит в доход</h2>
                    <div class="prose-doc mt-3">
                        <p>Для расчёта берут доходы всех членов семьи за расчётный период — обычно 6 или 12 месяцев. Учитываются:</p>
                        <ul>
                            <li>зарплата, премии, отпускные и больничные;</li>
                            <li>пенсии, стипендии и пособия;</li>
                            <li>алименты;</li>
                            <li>доходы от предпринимательской деятельности и самозанятости;</li>
                            <li>проценты по вкладам и доходы от аренды имущества.</li>
                        </ul>
                        <p>Не учитываются единовременные выплаты, компенсации ущерба, материнский капитал и некоторые целевые субсидии. Точный перечень зависит от меры поддержки.</p>
                    </div>
                </section>

                <section class="mt-8">
                    <h2 class="text-[1.5rem]">Зачем это считать</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div class="card p-4">
                            <div class="mono-label">Единое пособие</div>
                            <p class="mt-2 text-sm leading-relaxed text-muted">Положено, если среднедушевой доход не выше регионального ПМ. Размер — 50, 75 или 100% от ПМ ребёнка.</p>
                        </div>
                        <div class="card p-4">
                            <div class="mono-label">Социальный контракт</div>
                            <p class="mt-2 text-sm leading-relaxed text-muted">Доступен, если доход ниже регионального ПМ. На бизнес — до 350 000 ₽, на ЛПХ — до 200 000 ₽.</p>
                        </div>
                        <div class="card p-4">
                            <div class="mono-label">Выплата из маткапитала</div>
                            <p class="mt-2 text-sm leading-relaxed text-muted">Нужен доход не выше 2 ПМ на человека. Выплата равна региональному ПМ ребёнка.</p>
                        </div>
                        <div class="card p-4">
                            <div class="mono-label">Субсидия на ЖКХ</div>
                            <p class="mt-2 text-sm leading-relaxed text-muted">Считается не по ПМ, а по доле расходов на коммуналку. Проверьте в <a href="{{ route('tools.zhkh') }}" class="text-accent underline">калькуляторе ЖКХ</a>.</p>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-4">
                    <div class="mono-label">Показатели 2026 года</div>
                    <dl class="mt-3 grid gap-2 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">ПМ на душу населения</dt>
                            <dd class="font-semibold">{{ number_format($figures['pm'], 0, ',', ' ') }} ₽</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">ПМ трудоспособного</dt>
                            <dd class="font-semibold">{{ number_format($figures['pm_able'], 0, ',', ' ') }} ₽</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">ПМ пенсионера</dt>
                            <dd class="font-semibold">{{ number_format($figures['pm_pensioner'], 0, ',', ' ') }} ₽</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">ПМ ребёнка</dt>
                            <dd class="font-semibold">{{ number_format($figures['pm_child'], 0, ',', ' ') }} ₽</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">МРОТ</dt>
                            <dd class="font-semibold">{{ number_format($figures['mrot'], 0, ',', ' ') }} ₽</dd>
                        </div>
                    </dl>
                </div>

                <div class="card border-l-4 border-l-accent p-4">
                    <div class="mono-label">Дальше</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Доход ниже ПМ? Посмотрите, какие меры доступны.</p>
                    <a href="{{ route('tools.selector') }}" class="btn btn-primary mt-3 w-full">Подобрать меры</a>
                </div>

                <div class="card p-4">
                    <div class="mono-label">Гайд</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Подробно о том, как считается доход и какие справки нужны.</p>
                    <a href="{{ route('guides.show', ['dokumenty', 'kak-schitat-srednedushevoj-dohod']) }}" class="link-arrow mt-2 text-sm">Читать <span aria-hidden="true">→</span></a>
                </div>
            </aside>
        </div>
    </div>
@endsection
