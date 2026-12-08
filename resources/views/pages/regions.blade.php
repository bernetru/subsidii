@extends('layouts.app')

@section('title', 'Порог расходов на ЖКХ по регионам 2026')
@section('description', 'Максимально допустимая доля расходов на ЖКУ по регионам: Москва 10%, Санкт-Петербург 14%, Кемеровская 17%, Омская 18%, Татарстан 21%, большинство — 22%.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Регионы'],
            ]])
            <div class="mt-4 max-w-3xl">
                <span class="badge badge-accent">Справочник</span>
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Пороги и суммы по регионам</h1>
                <p class="mt-3 text-[0.98rem] leading-relaxed text-muted">
                    Федеральный стандарт максимально допустимой доли расходов на ЖКУ — 22% совокупного дохода семьи.
                    Регионы вправе устанавливать более низкий порог за счёт своего бюджета.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
            <div>
                <div class="callout">
                    <span class="callout__title">Как пользоваться</span>
                    Найдите свой регион в таблице. Если он не указан отдельно — действует федеральный порог 22%.
                    Точное значение всегда подтверждайте в региональном акте или соцзащите: субъекты меняют пороги
                    и вводят ступенчатые шкалы в зависимости от дохода.
                </div>

                <h2 class="mt-8 text-[1.5rem]">Пониженный порог</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($notes as $region => $note)
                        <div class="card border-l-4 border-l-accent p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="font-semibold">{{ $region }}</div>
                                <span class="badge badge-accent">{{ $regions[$region] }}%</span>
                            </div>
                            <p class="mt-1 text-sm text-muted">{{ $note }}</p>
                        </div>
                    @endforeach
                </div>

                <h2 class="mt-8 text-[1.5rem]">Все регионы</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="table-doc">
                        <thead>
                            <tr>
                                <th>Регион</th>
                                <th class="w-32">Порог МДД</th>
                                <th>Примечание</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (collect($regions)->sortKeys() as $region => $mdd)
                                <tr>
                                    <td>{{ $region }}</td>
                                    <td class="font-semibold">{{ $mdd }}%</td>
                                    <td class="text-muted">{{ $notes[$region] ?? ($mdd === 22 ? 'Федеральный стандарт' : 'Региональное значение') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-3 text-xs leading-relaxed text-muted">
                    Данные на декабрь 2026 года. В таблице — базовые значения; в ряде регионов порог зависит от дохода
                    и категории семьи. Суммы ЖКУ и нормативы площади устанавливаются отдельно.
                </p>

                <h2 class="mt-8 text-[1.5rem]">Что ещё отличается по регионам</h2>
                <div class="prose-doc mt-3">
                    <ul>
                        <li><strong>Региональный стандарт стоимости ЖКУ</strong> — от него считается максимальная сумма субсидии.</li>
                        <li><strong>Нормативы площади</strong> — обычно 33 м² на одинокого, 42 м² на двоих, 18 м² на каждого следующего.</li>
                        <li><strong>Дополнительные льготы</strong> — многодетным, пенсионерам, сельским специалистам.</li>
                        <li><strong>Размеры регионального капитала и выплат</strong> — от 50 000 до 300 000 ₽ и выше.</li>
                    </ul>
                    <p>Поэтому одна и та же мера в двух регионах может давать разный результат. Смотрите не только федеральные цифры, но и местные акты.</p>
                </div>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-4">
                    <div class="mono-label">Посчитать</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Проверьте право на субсидию ЖКХ с учётом вашего региона.</p>
                    <a href="{{ route('tools.zhkh') }}" class="btn btn-primary mt-3 w-full">Калькулятор ЖКХ</a>
                </div>

                <div class="card p-4">
                    <div class="mono-label">Показатели 2026</div>
                    <dl class="mt-3 grid gap-2 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">ПМ на человека</dt>
                            <dd class="font-semibold">{{ number_format($figures['pm'], 0, ',', ' ') }} ₽</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">ПМ пенсионера</dt>
                            <dd class="font-semibold">{{ number_format($figures['pm_pensioner'], 0, ',', ' ') }} ₽</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">МРОТ</dt>
                            <dd class="font-semibold">{{ number_format($figures['mrot'], 0, ',', ' ') }} ₽</dd>
                        </div>
                    </dl>
                </div>

                <div class="card border-l-4 border-l-accent p-4">
                    <div class="mono-label">Гайд</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Как региональные особенности влияют на расчёт и оформление.</p>
                    <a href="{{ route('guides.show', ['regiony', 'regionalnye-osobennosti-subsidij']) }}" class="link-arrow mt-2 text-sm">Читать <span aria-hidden="true">→</span></a>
                </div>
            </aside>
        </div>
    </div>
@endsection
