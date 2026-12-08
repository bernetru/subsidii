const root = document.querySelector('[data-zhkh]');
const result = document.querySelector('[data-zhkh-result]');

if (root && result) {
    const region = root.querySelector('#region');
    const people = root.querySelector('#people');
    const income = root.querySelector('#income');
    const payment = root.querySelector('#payment');
    const area = root.querySelector('#area');
    const note = root.querySelector('[data-region-note]');
    const PM = 18939;

    const money = (value) => new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(Math.round(value)) + ' ₽';
    const num = (input) => Math.max(0, Number(input.value) || 0);

    const updateNote = () => {
        if (!note) {
            return;
        }
        const mdd = Number(region.value);
        note.textContent = mdd < 22
            ? `В этом регионе порог понижен: ${mdd}% вместо федеральных 22%.`
            : 'В этом регионе действует федеральный порог 22%.';
    };

    const render = () => {
        const persons = Math.max(1, Math.round(num(people) || 1));
        const totalIncome = num(income);
        const totalPayment = num(payment);
        const areaValue = num(area);
        const mdd = Number(region.value) || 22;

        if (totalIncome <= 0) {
            result.innerHTML = `
                <div class="result-box" data-state="maybe">
                    <div class="mono-label">Недостаточно данных</div>
                    <p class="mt-2 text-sm text-muted">Укажите доход семьи в месяц, чтобы посчитать долю расходов на ЖКУ.</p>
                </div>`;
            return;
        }

        const perCapita = totalIncome / persons;
        const share = (totalPayment / totalIncome) * 100;
        const allowed = (totalIncome * mdd) / 100;
        const k = perCapita < PM ? perCapita / PM : 1;
        const subsidy = totalPayment - allowed * k;
        const normArea = persons === 1 ? 33 : (persons === 2 ? 42 : 18 * persons);

        let areaNote = '';
        if (areaValue > normArea) {
            areaNote = `<div class="callout callout-warn mt-3"><span class="callout__title">Площадь</span>
                Площадь ${areaValue} м² больше норматива для вашей семьи (${normArea} м²). Субсидию обычно считают в пределах нормы,
                поэтому фактическая сумма может быть ниже расчётной.</div>`;
        }

        if (subsidy <= 0.5) {
            result.innerHTML = `
                <div class="result-box" data-state="no">
                    <div class="mono-label">Предварительный результат</div>
                    <h2 class="mt-1 text-[1.4rem]">Субсидия по расчёту не положена</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Расходы на ЖКУ составляют <strong>${share.toFixed(1)}%</strong> дохода семьи — это не выше
                        порога ${mdd}%. Допустимый платёж при таком доходе — ${money(allowed)} в месяц.
                    </p>
                    <div class="mt-3 border-t border-line pt-3 text-xs text-muted">
                        Если доход изменился или в семье появились основания для льготы, проверьте другие меры —
                        субсидия на ЖКХ не единственная.
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="/podbor" class="btn btn-primary">Другие меры поддержки</a>
                        <a href="/regiony" class="btn btn-ghost">Пороги по регионам</a>
                    </div>
                </div>`;
            return;
        }

        result.innerHTML = `
            <div class="result-box" data-state="yes">
                <div class="mono-label">Предварительный результат</div>
                <h2 class="mt-1 text-[1.4rem]">Субсидия может быть положена</h2>
                <div class="mt-4 flex flex-wrap items-end gap-x-6 gap-y-2">
                    <div>
                        <div class="text-xs uppercase tracking-wider text-muted">Примерная сумма</div>
                        <div class="result-number text-ok">${money(subsidy)}</div>
                        <div class="text-xs text-muted">в месяц</div>
                    </div>
                    <div class="text-sm text-muted">
                        за 6 месяцев — около <strong class="text-ink">${money(subsidy * 6)}</strong>
                    </div>
                </div>

                <dl class="mt-5 grid gap-2 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-muted">Доля ЖКУ в доходе</dt><dd class="font-semibold">${share.toFixed(1)}%</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Порог региона</dt><dd class="font-semibold">${mdd}%</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Доход на человека</dt><dd class="font-semibold">${money(perCapita)}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Допустимый платёж</dt><dd class="font-semibold">${money(allowed)}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Поправочный коэффициент</dt><dd class="font-semibold">${k.toFixed(2)}</dd></div>
                </dl>

                ${areaNote}

                <div class="callout callout-warn mt-3">
                    <span class="callout__title">Проверьте перед подачей</span>
                    Нет подтверждённого судом долга за 3 года, есть постоянная регистрация и полный пакет справок о доходах за 6 месяцев.
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="/subsidii/subsidiya-na-oplatu-zhkh" class="btn btn-primary">Условия и документы</a>
                    <a href="/gajdy/zhkh/kak-poluchit-subsidiyu-zhkh" class="btn btn-ghost">Инструкция</a>
                </div>
            </div>`;
    };

    root.addEventListener('submit', (event) => {
        event.preventDefault();
        render();
        result.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    const reset = document.querySelector('[data-zhkh-reset]');
    if (reset) {
        reset.addEventListener('click', () => {
            people.value = 3;
            income.value = 60000;
            payment.value = 9000;
            area.value = 60;
            region.selectedIndex = 0;
            updateNote();
            result.innerHTML = '';
        });
    }

    [people, income, payment, area].forEach((input) => {
        input.addEventListener('input', () => {
            if (result.innerHTML) {
                render();
            }
        });
    });

    region.addEventListener('change', () => {
        updateNote();
        if (result.innerHTML) {
            render();
        }
    });

    updateNote();
    render();
}
