@php($site = config('site'))
<footer class="mt-20 border-t border-line bg-surface">
    <div class="container-xl grid gap-10 py-12 md:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center border border-accent/40 bg-card text-accent" style="border-radius:4px">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 3.5h8.2L19 8.3V20a.5.5 0 0 1-.5.5h-12A.5.5 0 0 1 6 20V4a.5.5 0 0 1 .5-.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M14 3.8V8.5h4.7M9 12.2h6M9 15.2h4.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div class="leading-none">
                    <div class="font-display text-lg font-bold">subsidii.ru</div>
                    <div class="mt-1 text-[9px] font-semibold uppercase tracking-[0.15em] text-muted">справочник господдержки</div>
                </div>
            </div>
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-muted">
                Независимый справочник субсидий, льгот и выплат. Разбираем условия, суммы и порядок оформления простым языком.
            </p>
            <p class="mt-4 text-xs leading-relaxed text-muted">
                Сайт не является государственным органом и не оказывает юридических услуг. Актуальные условия проверяйте в соцзащите, СФР и на Госуслугах.
            </p>
        </div>

        <div>
            <div class="mono-label">Разделы</div>
            <ul class="mt-3 grid gap-2 text-sm">
                <li><a href="{{ route('catalog.index') }}" class="hover:text-accent">Все меры поддержки</a></li>
                <li><a href="{{ route('catalog.category', 'zhkh') }}" class="hover:text-accent">ЖКХ</a></li>
                <li><a href="{{ route('catalog.category', 'semi') }}" class="hover:text-accent">Семьям с детьми</a></li>
                <li><a href="{{ route('catalog.category', 'biznes') }}" class="hover:text-accent">Бизнесу</a></li>
                <li><a href="{{ route('pages.regions') }}" class="hover:text-accent">Регионы</a></li>
            </ul>
        </div>

        <div>
            <div class="mono-label">Материалы</div>
            <ul class="mt-3 grid gap-2 text-sm">
                <li><a href="{{ route('guides.index') }}" class="hover:text-accent">Гайды</a></li>
                <li><a href="{{ route('comparisons.index') }}" class="hover:text-accent">Сравнения</a></li>
                <li><a href="{{ route('glossary.index') }}" class="hover:text-accent">Словарь</a></li>
                <li><a href="{{ route('tools.zhkh') }}" class="hover:text-accent">Калькулятор ЖКХ</a></li>
                <li><a href="{{ route('tools.selector') }}" class="hover:text-accent">Подбор мер</a></li>
            </ul>
        </div>

        <div>
            <div class="mono-label">Сайт</div>
            <ul class="mt-3 grid gap-2 text-sm">
                <li><a href="{{ route('pages.about') }}" class="hover:text-accent">О проекте</a></li>
                <li><a href="{{ route('pages.methodology') }}" class="hover:text-accent">Методология</a></li>
                <li><a href="{{ route('pages.contacts') }}" class="hover:text-accent">Контакты</a></li>
                <li><a href="{{ route('pages.privacy') }}" class="hover:text-accent">Политика конфиденциальности</a></li>
                <li><a href="mailto:{{ $site['email'] }}" class="hover:text-accent">{{ $site['email'] }}</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-line">
        <div class="container-xl flex flex-col gap-2 py-5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <div>© {{ date('Y') }} subsidii.ru — справочник государственной поддержки</div>
            <div>Данные актуальны на {{ \Carbon\Carbon::parse($site['updated'])->translatedFormat('j F Y') }}</div>
        </div>
    </div>
</footer>
