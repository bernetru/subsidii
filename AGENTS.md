# subsidii.ru — справочник господдержки

Девятый сайт сети `site_network`: независимый справочник субсидий, льгот и выплат.
Общие правила сети и чек-лист запуска — в `../AGENTS.md`.

**Запущен 08.12.2026.** DA-аккаунт `subsidii` (silver), домен `subsidii.ru`, `www` → 301.
Доступы — `~/.config/site_network/credentials.json` (600), раздел `subsidii.ru`.

## Концепция

«Государство должно — узнайте, что положено вам». Не новостной сайт и не юридическая фирма:
справочник мер поддержки с условиями, суммами, документами и расчётами.

- 36 мер поддержки в 10 категориях (ЖКХ, семьи, жильё, военные/СВО, инвалиды, пенсионеры,
  студенты, бизнес, сельхоз, транспорт);
- 17 гайдов в 7 категориях, 6 сравнений, 67 терминов;
- 3 инструмента: калькулятор субсидии ЖКХ, подбор мер по ситуации, калькулятор
  среднедушевого дохода;
- 89 URL в sitemap.

Позиционирование: честные ограничения («расчёт предварительный»), ссылки на нормы,
региональные различия не выдаём за федеральные.

## Дизайн

«Справочное бюро / бланк и печать»: бумажная палитра (`#f3f4ee`), чернильно-синий
акцент (`#1e4f63`), штамп-красный (`#ad4632`), зелёный «одобрено» (`#2f6b4f`).
Заголовки — PT Serif, текст — Rubik (вариативный). Светлая и тёмная темы (ключ
`subsidii-theme`). Прямые углы 3–6px, рамки, двойная линия, сетка «бумаги» в hero.

## Стек и структура

- Laravel 13, PHP 8.4 на сервере, Tailwind 4, Vite, без БД в рантайме (cache/session — файлы).
- `config/site.php` — бренд, навигация, категории гайдов, инструменты, Metrika/IndexNow.
- `config/subsidies.php` — 10 категорий, уровни, 83 региона с порогом МДД, показатели 2026,
  10 жизненных ситуаций для подбора.
- `content/supports/*.php` (zhkh, semi, zhilyo, social, biznes) → `content/supports.php`.
- `content/guides/*.md` — 17 гайдов (front matter: title, description, category, date, faq[3], related[]).
- `content/comparisons/*.md` — 6 сравнений. `content/glossary.php` — 67 терминов.
- `app/Content/SupportCatalog.php` — каталог, фильтры, related, ситуации.
- `app/Content/MarkdownRepository.php` — Markdown + YAML front matter, TOC, FAQ.
- `resources/views/` — Blade: home, catalog/{index,category,show}, guides/*, comparisons/*,
  glossary/index, tools/{zhkh,selector,income}, pages/{regions,methodology,about,contacts,privacy},
  errors/404.
- `resources/js/` — vanilla: theme, nav, zhkh, selector, income.

## Поля меры поддержки

`slug, name, short, category, level (federal|regional|both), popular, who, amount, conditions[],
documents[], where, term, basis, steps[], notes[], related[], updated`.

## Маршруты

`/` · `/subsidii` · `/subsidii/kategoriya/{category}` · `/subsidii/{slug}` ·
`/gajdy` · `/gajdy/{category}` · `/gajdy/{category}/{slug}` · `/sravneniya` ·
`/sravneniya/{slug}` · `/slovar` · `/kalkulyator-zhkh` · `/podbor` · `/kalkulyator-dohoda` ·
`/regiony` · `/metodologiya` · `/o-sajte` · `/kontakty` · `/politika` ·
`/sitemap.xml` · `/rss.xml`.

Маршруты — **без завершающего слэша**. Категории гайдов: `zhkh, semi, zhilyo, biznes,
dokumenty, otkaz, regiony`.

## Фактура 2026 (проверена 08.12.2026)

- ПМ на душу населения — 18 939 ₽; трудоспособные — 20 644 ₽; пенсионеры — 16 288 ₽; дети — 18 371 ₽.
- МРОТ — 27 093 ₽.
- Маткапитал с 01.02.2026: 728 921,90 / 963 243,17 ₽; доплата 234 321,27 ₽.
- Соцконтракт: до 350 000 ₽ на бизнес, до 200 000 ₽ на ЛПХ, до 30 000 ₽ на обучение.
- МДД: федеральные 22%; Москва 10%, СПб 14%, Кемеровская 17%, Омская 18%,
  Новосибирская 16% (до 2 ПМ), Татарстан 21%.
- С 01.03.2026 в доход ЖКХ-субсидии входят проценты по вкладам; с 01.07.2026 расчёт
  по тарифам и нормативам, а не по фактическому потреблению.

## Локально

```bash
php artisan serve --host=127.0.0.1 --port=8122   # http://127.0.0.1:8122
npm run build
php artisan test                                 # 10 тестов
vendor/bin/pint
php artisan seo:indexnow --dry-run
```

`.env`: SQLite не используется, `CACHE_STORE=file`, `SESSION_DRIVER=file`,
`APP_URL=http://127.0.0.1:8122`, `YANDEX_METRIKA_ID=114962404`,
`INDEXNOW_KEY=ee86e1e313aeb9651f59e9df985e7060`.

## Прод

- Сервер `77.91.114.253`, DA-аккаунт **`subsidii`**.
- Код: `/home/subsidii/domains/subsidii.ru/app`, `public_html` → `app/public`
  (симлинк `subsidii:access`).
- PHP 8.4, пул `php-fpm84`, `force_ssl=yes`.
- SSL: Let's Encrypt **wildcard** `*.subsidii.ru` (до 08.03.2027), один хоп `www` → апекс
  через `domains/subsidii.ru.cust_nginx`.
- Cron: `* * * * * /usr/local/php84/bin/php …/artisan schedule:run` (Пн 04:20 — IndexNow).
- Ассеты собираются локально (`npm run build`) и уезжают в `public/build`.
- Деплой: rsync всего проекта (кроме `node_modules`, `.env`, тестов), затем
  `chown -R subsidii:access`, `optimize:clear && optimize`.

## DNS

Зона `/etc/bind/subsidii.ru.db`: A apex/www/mail/ftp/pop/smtp → `77.91.114.253`,
MX `10 subsidii.ru`, SPF `v=spf1 a mx ip4:77.91.114.253 ~all`,
DMARC `p=none (rua=info@subsidii.ru)`, DKIM `x._domainkey` (RSA 2048, DER base64),
TXT верификаций Яндекса и Google. Бэкапы: `/root/subsidii.ru.db.bak.*`.

## Почта

`info@subsidii.ru` создан (`add_email.sh info subsidii.ru …`), пароль — в credentials.
IMAP 993 и SMTP AUTH 587/465 проверены. При проверке с `127.0.0.1` TLS падает
(сертификат wildcard не покрывает IP) — тестировать с хостом `subsidii.ru`.

## Яндекс

- Метрика: счётчик **114962404** («subsidii.ru — справочник господдержки»),
  webvisor/clickmap/ecommerce включены.
- Вебмастер: `user_id 26949687`, host `https:subsidii.ru:443`, подтверждён **DNS TXT**
  (`yandex-verification: f1b52070353114b0`), `host_data_status = NOT_LOADED`.
- Sitemap через API не добавляется: `POST /sitemaps` → 405, `user-added-sitemaps` → 504.
  Sitemap указан в robots.txt; IndexNow принял 89 URL (202).
- Переобход главной поставлен в очередь (`POST /recrawl/queue`, 202, task
  `982351a0-f32f-11f1-9eca-d3deca47453a`), квота 150/150.

## Google Search Console

`sc-domain:subsidii.ru` добавлен 08.12.2026 через `../tools/gsc.py add subsidii.ru`:
DNS TXT подтверждён, права `siteOwner`, sitemap отправлен (`204`).
Проверить индексацию через 1–2 недели: `python3 tools/gsc.py inspect https://subsidii.ru/ subsidii.ru`.

## Грабли запуска

1. Домен был алиасом `pozition.ru`: убрать из `pozition.ru.pointers`, `/etc/virtual/domains`,
   `/etc/virtual/domainowners`, удалить симлинк `/etc/virtual/subsidii.ru`.
   `/etc/virtual/domains` править без `mv` (сохранять inode), иначе DA ломает права.
2. Зона уже существовала: убрать строку `zone "subsidii.ru"` из `named.conf`, `rndc reload`,
   создать аккаунт, восстановить зону из `/root/subsidii.ru.db.bak.*`.
3. После создания аккаунта DA **добавляет вторую строку zone** в `named.conf` — удалить
   дубликат, иначе `rndc reload` падает с «already exists».
4. DA API создания аккаунта: `ip=shared` не работает (единственный IP `status=server`),
   нужен `ip=77.91.114.253`.
5. `CMD_API_SSL` требует `type=server` (без него «Unknown certificate type»); запрос
   выпустил wildcard `*.subsidii.ru` на apex + www.
6. `nginx -t` из SSH падает «Too many open files» (ulimit 1024) — запускать с
   `ulimit -n 65535`, иначе reload молча не применяется.
7. `cust_nginx` подхватывается только после `action=rewrite&domain=<d>&value=nginx`
   через `dataskq d` (1–2 минуты).
8. Вебмастер API: добавлять хост надо `{"host_url":"https://subsidii.ru"}` — с `host_id`
   вернёт `ENTITY_VALIDATION_ERROR`, без схемы создаст `http:…:80`.
9. `DELETE` хоста возвращает пустое тело (204) — не парсить как JSON.

## Идеи развития

- Расширить каталог до 50–60 мер: региональные капиталы, выплаты на школьников, ЖКХ-льготы
  сельским специалистам, субсидии на газ, туризм.
- Сделать региональные страницы «субсидии в <регион>» после набора трафика.
- Добавить калькулятор маткапитала и проверку комплекта документов.
- Партнёрские ссылки: юристы/бухгалтеры (лидген), Ozon/WB — товары для дома.
- РСЯ после набора трафика; финансовая тема — высокий RPM.

## Что осталось

- Дождаться загрузки хоста в Вебмастере (`NOT_LOADED`) и проверить sitemap/индексацию.
- Через 1–2 недели: `gsc.py inspect`, при необходимости повторно запросить индексирование.
- Снять первые данные Метрики через 2–3 недели, скорректировать контент-план.
- Добавить сайт в Bing Webmaster Tools (импорт из GSC).
- Git-репозиторий: `git@github.com:bernetru/subsidii.git` (origin, ветка main).
  Первый коммит `3fa5c40` и push в `origin/main` — 08.12.2026.
