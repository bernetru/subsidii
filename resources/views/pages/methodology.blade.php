@extends('layouts.app')

@section('title', 'Методология')
@section('description', 'Как мы собираем и проверяем данные о субсидиях, льготах и выплатах: источники, расчёты, обновления и ограничения справочника.')

@section('content')
    <section class="border-b border-line bg-surface/50">
        <div class="container-xl py-8">
            @include('partials.breadcrumbs', ['items' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Методология'],
            ]])
            <div class="mt-4 max-w-3xl">
                <h1 class="mt-3 text-[2rem] sm:text-[2.5rem]">Как мы проверяем данные</h1>
                <p class="mt-3 text-[0.98rem] leading-relaxed text-muted">
                    Справочник собран по официальным нормативным актам и материалам ведомств. Мы не выдумываем суммы
                    и не обещаем результат — показываем правила и границы их применения.
                </p>
            </div>
        </div>
    </section>

    <div class="container-xl py-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
            <div class="prose-doc">
                <h2>Источники</h2>
                <ul>
                    @foreach ($sources as $source)
                        <li>{{ $source }}</li>
                    @endforeach
                </ul>

                <h2>Как обновляем</h2>
                <p>Каждая карточка меры содержит дату обновления. Базовые показатели (прожиточный минимум, МРОТ, материнский капитал, лимиты соцконтракта) сверяем с федеральными значениями на 2026 год и обновляем при изменении.</p>
                <p>Региональные условия меняются чаще федеральных. Если в карточке указано «региональная мера», это значит, что точные суммы и перечень получателей устанавливает субъект РФ.</p>

                <h2>Как считаем</h2>
                <p>В калькуляторах используем формулы из нормативных актов, но в упрощённом виде. Например, субсидию на ЖКХ считаем от фактического платежа, тогда как соцзащита может считать от регионального стандарта стоимости ЖКУ. Поэтому результат — ориентир, а не окончательная сумма.</p>

                <h2>Ограничения</h2>
                <ul>
                    <li>Справочник не является государственным органом и не оказывает юридических услуг.</li>
                    <li>Мы не подаём заявления и не представляем интересы в соцзащите или суде.</li>
                    <li>Суммы и условия могут измениться после публикации — проверяйте перед подачей.</li>
                    <li>Персональные данные не собираем и не обрабатываем.</li>
                </ul>

                <h2>Как сообщить об ошибке</h2>
                <p>Если вы нашли неточность или устаревшую сумму, напишите на <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>. Укажите регион и ссылку на норму, если она есть — так мы исправим быстрее.</p>

                <h2>Показатели 2026 года</h2>
                <table>
                    <thead>
                        <tr><th>Показатель</th><th>Значение</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Прожиточный минимум на душу населения</td><td>{{ number_format($figures['pm'], 0, ',', ' ') }} ₽</td></tr>
                        <tr><td>ПМ трудоспособного населения</td><td>{{ number_format($figures['pm_able'], 0, ',', ' ') }} ₽</td></tr>
                        <tr><td>ПМ пенсионера</td><td>{{ number_format($figures['pm_pensioner'], 0, ',', ' ') }} ₽</td></tr>
                        <tr><td>ПМ ребёнка</td><td>{{ number_format($figures['pm_child'], 0, ',', ' ') }} ₽</td></tr>
                        <tr><td>МРОТ</td><td>{{ number_format($figures['mrot'], 0, ',', ' ') }} ₽</td></tr>
                    </tbody>
                </table>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-4">
                    <div class="mono-label">Обновлено</div>
                    <p class="mt-1 font-display text-lg font-bold">8 декабря 2026</p>
                </div>
                <div class="card p-4">
                    <div class="mono-label">Нашли ошибку?</div>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Напишите — проверим и исправим.</p>
                    <a href="{{ route('pages.contacts') }}" class="link-arrow mt-2 text-sm">Контакты <span aria-hidden="true">→</span></a>
                </div>
            </aside>
        </div>
    </div>
@endsection
