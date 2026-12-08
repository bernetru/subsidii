const form = document.querySelector('[data-income]');
const result = document.querySelector('[data-income-result]');

if (form && result) {
    const family = form.querySelector('#family');
    const months = form.querySelector('#months');
    const total = form.querySelector('#total');
    const pm = form.querySelector('#pm');

    const money = (value) => new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(Math.round(value)) + ' ₽';
    const num = (input) => Math.max(0, Number(input.value) || 0);

    const render = () => {
        const persons = Math.max(1, Math.round(num(family) || 1));
        const period = Math.max(1, Math.round(num(months) || 1));
        const income = num(total);
        const pmValue = num(pm) || 18939;

        const perCapita = income / period / persons;
        const ratio = perCapita / pmValue;
        const doublePm = pmValue * 2;

        let state = 'no';
        let title = 'Доход выше двух прожиточных минимумов';
        let text = 'При таком доходе единое пособие и выплата из материнского капитала, как правило, не положены. Но другие меры могут быть доступны.';

        if (ratio <= 1) {
            state = 'yes';
            title = 'Доход не выше прожиточного минимума';
            text = 'Это условие для единого пособия и социального контракта. Дальше проверяют имущественный ценз и причины отсутствия дохода.';
        } else if (ratio <= 2) {
            state = 'maybe';
            title = 'Доход выше ПМ, но не выше двух ПМ';
            text = 'Единое пособие, скорее всего, не положено, но семья может претендовать на ежемесячную выплату из материнского капитала.';
        }

        result.innerHTML = `
            <div class="result-box" data-state="${state}">
                <div class="mono-label">Среднедушевой доход</div>
                <div class="mt-2 flex flex-wrap items-end gap-x-6 gap-y-2">
                    <div>
                        <div class="result-number">${money(perCapita)}</div>
                        <div class="text-xs text-muted">в месяц на человека</div>
                    </div>
                    <div class="text-sm text-muted">
                        ${ratio.toFixed(2)} от прожиточного минимума
                    </div>
                </div>

                <h2 class="mt-4 text-[1.25rem]">${title}</h2>
                <p class="mt-1 text-sm leading-relaxed text-muted">${text}</p>

                <dl class="mt-4 grid gap-2 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-muted">Прожиточный минимум</dt><dd class="font-semibold">${money(pmValue)}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Порог для выплаты из маткапитала (2 ПМ)</dt><dd class="font-semibold">${money(doublePm)}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Запас до ПМ</dt><dd class="font-semibold">${money(Math.max(0, pmValue - perCapita))}</dd></div>
                </dl>

                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="/podbor" class="btn btn-primary">Подобрать меры</a>
                    <a href="/kalkulyator-zhkh" class="btn btn-ghost">Калькулятор ЖКХ</a>
                </div>
            </div>`;
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        render();
        result.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    const reset = document.querySelector('[data-income-reset]');
    if (reset) {
        reset.addEventListener('click', () => {
            family.value = 3;
            months.value = 6;
            total.value = 360000;
            pm.value = 18939;
            result.innerHTML = '';
        });
    }

    render();
}
