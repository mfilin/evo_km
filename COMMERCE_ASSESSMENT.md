# Commerce в Evolution CE 3.1.31 — техническая оценка

Дата исследования: **28.12.2026**  
Целевая платформа проекта: **Evolution CMS CE 3.1.31 + Commerce**.  
Текущая локальная установка Evolution CMS 3.5.13 не переключалась и не
изменялась.

## 1. Краткий вывод

Commerce — реально существующее отдельное дополнение Evolution CMS, а не
встроенный commerce-модуль CE 3.1.31. Официальный исходный код находится в
репозитории
[evocms-community/commerce](https://github.com/evocms-community/commerce).
Последний найденный стабильный tag — **0.12.2**, его commit
`c5c3fbe09fc9b52da6a4e911a2b41b369accce29` датирован **04.07.2024**.

Пакет представляет собой классический архив дополнения: `install/` содержит
плагины, snippets и Manager module, а `assets/plugins/commerce/src/` —
application/API-код. В репозитории нет `composer.json`; README предлагает
скачать архив со страницы репозитория, а не подключать библиотеку как
Composer-пакет ([README 0.12.2](https://github.com/evocms-community/commerce/blob/0.12.2/README.md)).

Commerce покрывает значительную часть **корзины и заявок**:

- сессионную корзину;
- добавление, изменение количества и удаление позиций;
- оформление через FormLister;
- хранение заявки и позиций в собственных таблицах;
- снимок названия, цены, количества и options позиции;
- Manager orders;
- статусы и историю статусов;
- email-уведомления.

Но Commerce **не покрывает штатно весь требуемый каталог**. Встроенной модели
товара, производителя, характеристик, импорта, индекса, фильтров по
производителю или повторяемого импорта в пакете не найдено. Товаром считается
ресурс Evolution CMS, а название и цена берутся из полей ресурса/TV. Каталог
должен быть построен проектным кодом, DocLister или другим read-layer.

Итог: Commerce можно рассматривать как кандидата на **инфраструктуру корзины
заявок и хранения заказов**, но не как готовую замену утверждённой модели
каталога. Перед выбором нужна отдельная staging-проверка на CE 3.1.31 и PHP
8.4.29. Установка в рамках этого исследования не выполнялась.

---

## 2. Целевой baseline и источники

### 2.1 Evolution CE 3.1.31

Официальный релиз:

- [Evolution CE 3.1.31](https://github.com/evocms-community/evolution/releases/tag/3.1.31)
- дата публикации: **15.08.2026**;
- release notes отдельно упоминают исправление `SqlFormatter.php` для PHP 8.4:
  [PR #557](https://github.com/evocms-community/evolution/pull/557).

В release notes Commerce не указан как часть исходного релиза. Самостоятельный
репозиторий Commerce, отдельные tags и install-архив подтверждают, что Commerce
поставляется как дополнение. Упоминание Commerce в списке компонентов,
Manager-интерфейсе или CSS само по себе не считалось доказательством; вывод
основан на структуре официального репозитория Commerce.

### 2.2 Зафиксированная версия Commerce

Для оценки зафиксирован tag **0.12.2**, а не плавающая ветка `master`.

- [tag 0.12.2](https://github.com/evocms-community/commerce/releases/tag/0.12.2)
- [tag tree](https://github.com/evocms-community/commerce/tree/0.12.2)
- [release API](https://api.github.com/repos/evocms-community/commerce/releases/latest)
- [commit 0.12.2](https://github.com/evocms-community/commerce/commit/c5c3fbe09fc9b52da6a4e911a2b41b369accce29)

README заявляет только нижние границы **Evolution CMS >=1.4.6** и
**PHP >=7.1**. Это декларация пакета, а не матрица тестирования CE 3.1.31 /
PHP 8.4.29.

### 2.3 Уровни достоверности

- **Подтверждено** — видно в конкретном файле исходного кода или официальной
  документации.
- **Частично** — функция есть, но не в форме, достаточной для требования
  проекта.
- **Не подтверждено** — найдено назначение или constraint, но нет runtime
  теста на целевой связке.
- Runtime-установка, миграции и benchmark запрещены на этом этапе и не
  выполнялись.

---

## 3. Устройство Commerce

### 3.1 Структура пакета

В tag `0.12.2` подтверждены следующие части:

```text
commerce/
├── install/
│   └── assets/
│       ├── plugins/
│       │   ├── Commerce.tpl
│       │   └── CommerceInstall.tpl
│       ├── snippets/
│       │   ├── Cart.tpl
│       │   ├── Order.tpl
│       │   ├── PriceConvert.tpl
│       │   ├── PriceFormat.tpl
│       │   └── Wishlist.tpl
│       └── modules/
│           └── Commerce.tpl
└── assets/plugins/commerce/
    ├── autoload.php
    ├── src/
    │   ├── Carts/
    │   ├── Controllers/
    │   ├── Processors/
    │   ├── Module/
    │   ├── Currency.php
    │   ├── Statuses.php
    │   └── Commerce.php
    ├── templates/front/
    └── templates/module/
```

Источники:

- [repository tree 0.12.2](https://github.com/evocms-community/commerce/tree/0.12.2)
- [recursive source tree API](https://api.github.com/repos/evocms-community/commerce/git/trees/c5c3fbe09fc9b52da6a4e911a2b41b369accce29?recursive=1)

### 3.2 Подключение

`install/assets/plugins/CommerceInstall.tpl`:

- регистрирует группу событий Commerce;
- создаёт таблицы Commerce;
- создаёт базовые статусы;
- создаёт валюту по умолчанию;
- включает plugin Commerce;
- удаляет installer plugin после выполнения.

`install/assets/plugins/Commerce.tpl`:

- загружает `assets/plugins/commerce/autoload.php`;
- создаёт сервис `Commerce\Commerce` и контейнеры `currency`, `carts`,
  `statuses`;
- регистрирует Manager menu;
- подключает обработку `OnPageNotFound` для URL `commerce/...`;
- запускает product placeholders на `OnLoadWebDocument`;
- подключает JavaScript корзины на `OnWebPagePrerender`.

Следовательно, пакет не является только CSS/Manager-заготовкой: он содержит
исполняемый PHP-код, установщик, таблицы и API. При этом способ поставки —
архивный install flow, а не Composer package.

### 3.3 Snippets, controllers и API

Подтверждены:

- `Cart` — отображает корзину через DocLister;
- `Order` — строит форму заказа через FormLister;
- `PriceConvert` и `PriceFormat`;
- `Wishlist`;
- `Commerce\Controllers\Cart`;
- `Commerce\Controllers\Order`;
- `Commerce\Processors\OrdersProcessor`;
- cart stores: `SessionCartStore`, `CookiesCartStore`,
  `CustomTableCart`, `OrderCart`;
- Manager controllers: `OrdersController`, `StatusesController`,
  `CurrencyController`.

Источники:

- [Cart.tpl](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/snippets/Cart.tpl)
- [Order.tpl](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/snippets/Order.tpl)
- [Commerce.tpl](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/plugins/Commerce.tpl)
- [OrdersProcessor.php](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Processors/OrdersProcessor.php)
- [OrdersController.php](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Module/Controllers/OrdersController.php)

### 3.4 Таблицы БД

Установщик явно создаёт или изменяет следующие таблицы:

| Таблица | Назначение |
|---|---|
| `commerce_orders` | заявка: контакты, amount, currency, fields, status, hash, customer, timestamps |
| `commerce_order_products` | позиции: `product_id`, `title`, `price`, `count`, options, meta, position |
| `commerce_order_history` | история статусов, комментарий, notify, Manager user, timestamp |
| `commerce_order_payments` | платежи и их состояние |
| `commerce_order_statuses` | справочник статусов и настройки уведомлений |
| `commerce_currency` | валюты и форматирование |

Источник: [CommerceInstall.tpl, создание таблиц](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/plugins/CommerceInstall.tpl).

Важное ограничение: таблицы Commerce не являются таблицами товарного
каталога. `product_id` указывает на внешний объект, а `title` и `price`
сохраняются как данные позиции заказа.

---

## 4. Поддержка требований сайта

Обозначения:

- **Штатно** — функция есть в Commerce в нужной форме;
- **Частично** — есть механизм, но требуется проектная обвязка или есть
  ограничение;
- **Доработка** — реализация возможна поверх API, но не предоставляется
  готовым Commerce;
- **Отсутствует** — в исследованном исходном коде готовая функция не найдена.

### 4.1 Товары и каталог

| Требование | Статус | Обоснование и необходимая работа |
|---|---|---|
| Карточки товаров | Частично | Товаром является ресурс CMS; Commerce подставляет product placeholders и работает с product ID. Карточка и её шаблон остаются проектной частью. [Commerce.tpl](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/plugins/Commerce.tpl) |
| Артикул | Доработка | Специального `product_code` в таблицах/настройках Commerce не найдено. Оставить артикул в TV/структурированном поле ресурса. |
| Цена | Частично | Есть настраиваемое имя поля цены, по умолчанию `price`, и `CustomTableCart` читает его из строки ресурса. Это не полноценная товарная модель. [настройки](https://docs.evo.im/04_extras/commerce/01_nastrojki.html) |
| Изображения | Частично | В Manager order selector используется TV `image`; галерея, alt, подписи и импорт медиа Commerce не предоставляет. [OrdersController](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Module/Controllers/OrdersController.php) |
| Характеристики | Доработка | `options`/`meta` существуют у позиции корзины, но это не справочник характеристик товара и не схема TV. |
| Категории | Доработка | Выборка товаров по ресурсам/родителям возможна через DocLister; Commerce не создаёт модель категорий. |
| Производители | Отсутствует | Единый справочник производителей и связь с товаром в Commerce не найдены. Нужна реализация на ресурсах/модели/TV по отдельному решению. |
| Активность товара | Частично | `product_templates` и обычная публикация ресурсов могут ограничивать выборку, но отдельные поля availability/stock не реализованы. |
| Вывод товаров | Частично | Commerce snippets используют DocLister для корзины и селектора товаров, но общий каталог не является функцией Commerce. |
| Фильтр по категориям | Доработка | Реализуется проектной выборкой ресурсов/DocLister; готового Commerce filter API не найдено. |
| Фильтр по производителям | Отсутствует | Нужен справочник и фильтрация проекта. |
| Сортировка по названию/цене | Доработка | Для каталога требуется собственная конфигурация списка; Commerce не заявляет каталоговый listing API. |
| Пагинация | Доработка | DocLister умеет pagination, но в Commerce это применено к заказам и внутренним выборкам, а не к готовому каталогу сайта. |
| Размеры 10/20/50/100 | Отсутствует | Значение `orders_display` относится к Manager orders, не к каталогу товаров. |
| 581 товар | Не подтверждено | Benchmark не проводился. Нельзя считать, что старый DocLister/TV-подход будет иметь приемлемое число SQL-запросов. |

Вывод по каталогу: утверждённое решение «товар и категория — ресурсы
Evolution CMS, Resource — источник истины» совместимо с Commerce, но Commerce
не заменяет `CatalogController`, TV-контракт, справочник производителей,
фильтры и benchmark.

### 4.2 Корзина

| Требование | Статус | Обоснование |
|---|---|---|
| Добавление товара | Штатно | `data-commerce-action="add"` и `Cart` API описаны в [разметке товара](https://docs.evo.im/04_extras/commerce/03_razmetka-tovara.html). |
| Изменение количества | Штатно | Cart API и JS поддерживают update; правила количества проверяются cart classes. |
| Удаление позиции | Штатно | Документация описывает remove по row/ID; исходник содержит `remove` и `removeById`. |
| Отображение состава | Штатно | `Cart.tpl` выводит позиции через DocLister и front templates. |
| Сохранение между страницами | Штатно, с оговоркой | `SessionCartStore` хранит корзину в `$_SESSION`; cookie store также есть. Это не persistent cart для гостя между браузерами. |
| Корзина именно заявок без оплаты | Частично | Архитектурно возможно не подключать payment plugin, но Commerce спроектирован также для online payment; нужные поля и маршруты надо ограничить проектной конфигурацией. |

Источник реализации session cart:
[SessionCartStore.php](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Carts/SessionCartStore.php).

### 4.3 Заявки

| Требование | Статус | Обоснование |
|---|---|---|
| Оформление без онлайн-оплаты | Частично | Форма может работать без выбранного payment method, но код Commerce содержит payment lifecycle и default payment settings. Нужен smoke test сценария без оплаты. |
| Контактные данные | Штатно | `name`, `email`, `phone` — поля order; `Order.tpl` добавляет базовую валидацию. |
| Комментарий | Частично | Дополнительные поля сохраняются JSON в `commerce_orders.fields`, но комментарий нужно добавить в form template/rules и проверить Manager display. |
| Уникальный номер | Штатно | Auto-increment `commerce_orders.id`; также генерируется hash. |
| Дата создания | Штатно | `created_at` сохраняется при создании order. |
| Товары и количество | Штатно | `commerce_order_products` хранит `product_id` и `count`. |
| Снимок названия | Штатно | `title` записывается из cart item при создании order. |
| Снимок артикула | Доработка | Отдельного поля article/code нет; его нужно передать в `meta`/расширенное поле и определить контракт, иначе исторический снимок не гарантирован. |
| Email-уведомление | Штатно, с настройкой | `Order.tpl` и `OrdersProcessor` используют mailer для администратора/копии покупателю; transport и шаблоны нужно проверить на staging. |
| Статусы в Manager | Штатно | Есть `StatusesController`, список, создание/изменение/удаление статусов. [StatusesController](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Module/Controllers/StatusesController.php) |
| История статусов | Штатно | `commerce_order_history` хранит статус, комментарий, пользователя и дату; `OrdersProcessor::addOrderHistory` вызывается при изменении. |

Ключевой нюанс: штатно сохранены название, цена и количество позиции, но
артикул не является отдельной колонкой. Архитектурное требование snapshot
артикула нельзя считать выполненным без небольшой доработки и теста
формата `meta` либо расширения таблицы.

### 4.4 Миграция

| Требование | Статус | Оценка |
|---|---|---|
| Импорт товаров и категорий | Доработка | Импортировать в ресурсы и TV проекта; Commerce не содержит importer. |
| Импорт производителей | Отсутствует | Нужен единый справочник и mapping. |
| Импорт изображений и документов | Отсутствует | Нужен отдельный файловый/media importer и mapping. |
| Сохранение связей | Доработка | Можно реализовать через `product_external_id`, resource IDs и mapping таблицу; Commerce не решает задачу. |
| Повторяемый импорт без дублей | Отсутствует | Нужен idempotent importer с ключами и dry-run; в Commerce такого механизма не найдено. |

---

## 5. Сравнение с утверждённой архитектурой 1.1

| Архитектурное решение | Совместимость с Commerce | Рекомендация |
|---|---|---|
| Товар — реальный ресурс Evolution CMS | Да | Сохранить. Это соответствует тому, как Commerce получает product ID/title/price. |
| Категория — ресурс Evolution CMS | Да, но не готово | Сохранить. Каталоговую иерархию и breadcrumbs реализовать проектным кодом. |
| Производители — единый справочник | Не штатно | Не отказываться от решения; реализовать отдельно после выбора способа хранения. |
| Resource — источник истины | Да | Сохранить. Commerce order item должен только фиксировать snapshot, не становиться источником карточки. |
| Индекс только после benchmark | Да | Сохранить. Commerce не доказывает потребность в индексе. |
| Корзина — заявки, не продажа | Частично | Использовать cart/order pipeline без payment; убрать из пользовательского сценария доставку и оплату. |
| Онлайн-оплата не нужна | Не является default-архитектурой | Не подключать payment plugins; явно протестировать no-payment flow. |
| Личный кабинет не нужен | Да | Не использовать customer account; Commerce поддерживает `customer_id`, но проект может оставить его пустым. |
| DocLister для первоначального каталога | Технически возможно | Только после отдельного CE 3.1.31/PHP 8.4 smoke test и benchmark. Commerce сам зависит от DocLister для корзины и Manager. |
| FormLister для форм | Технически возможно | Commerce `Order` напрямую вызывает FormLister; версию и PHP-совместимость нужно проверить отдельно. |

Commerce не является основанием для автоматического изменения документов
`docs/PROJECT_ARCHITECTURE.md` и `docs/CONTENT_MODEL.md`.

---

## 6. PHP 8.4.29 и активность разработки

### 6.1 Evolution CE

Release notes CE 3.1.31 содержат отдельный PHP 8.4 fix для `SqlFormatter.php`.
Это полезный признак поддержки PHP 8.4 в самой CMS, но не подтверждение
совместимости Commerce.

### 6.2 Commerce

README Commerce 0.12.2 заявляет PHP `>=7.1`, а сам tag содержит legacy-код
Evolution и прямые обращения к `$modx->db`, plugin events, `$_SESSION`,
архивным snippet/provider contracts и старому Manager module lifecycle.

Найденная активность:

- tag 0.12.2 — 04.07.2024;
- `master` после tag продолжает развиваться; к 15.12.2026 в API видны новые
  commits, включая перенос JavaScript в локальные assets;
- `master` уже содержит версию plugin `0.13.2`, то есть это не тот же
  artifact, что зафиксированный 0.12.2.

Источники:

- [commits Commerce](https://github.com/evocms-community/commerce/commits/master)
- [comparison 0.12.2...master](https://github.com/evocms-community/commerce/compare/0.12.2...master)

### 6.3 Статус совместимости

**PHP 8.4.29: не подтверждено.**

Причины:

1. constraint `>=7.1` не является тестовой матрицей;
2. tag 0.12.2 не содержит заявления о PHP 8.4;
3. Commerce использует старые CMS APIs и зависит от совместимых версий
   DocLister/FormLister;
4. runtime-тест на CE 3.1.31/PHP 8.4.29 запрещён и не выполнялся.

Практический риск — не только syntax/deprecation errors, но и несовпадение
Manager, event, database abstraction и FormLister/DocLister contracts.

---

## 7. Известные риски и производительность

### 7.1 Риски

- **Зависимость от DocLister и FormLister.** Commerce snippets `Cart` и
  `Order`, Manager selector и orders list используют их API.
- **Legacy install/migrations.** Installer выполняет SQL `CREATE TABLE` и
  последовательные `ALTER TABLE` с подавлением ошибок для некоторых
  операций. Повторный запуск требует проверки на копии.
- **PHP 8.4.** Заявленный минимум PHP 7.1 не гарантирует работу на 8.4.
- **Позиционный snapshot.** `title` и `price` сохраняются, но article/code
  отсутствует как отдельный контракт.
- **Безопасность.** Нужно проверить CSRF, escaping, permissions, доступ к
  order hash и корректность email-полей на реальной CE-сборке.
- **Нет importer.** Migration, duplicate detection и rollback полностью
  остаются проектной ответственностью.
- **Модель цены.** Commerce рассчитывает total из cart items; без
  согласованного правила нужно проверить, не будет ли цена повторно читаться
  из изменившегося ресурса до отправки заявки.

### 7.2 Каталог из 581 товара

Commerce не предоставляет benchmark и не имеет готового catalog controller.
`Cart.tpl` и Manager selector вызывают DocLister с конкретными document IDs,
но это не доказывает эффективность публичного каталога с фильтрами и TV.

Обязательные измерения:

- страницы 10/20/50/100;
- сортировка по названию и цене;
- фильтры category/manufacturer;
- первая страница, последняя страница и пустой результат;
- количество SQL queries;
- latency p50/p95;
- peak memory;
- запросы к TV без N+1;
- cache hit/miss;
- Manager order list отдельно от public catalog.

Индексную таблицу нельзя добавлять только из-за наличия Commerce. Она
допускается по ранее утверждённому правилу только после benchmark.

---

## 8. Commerce против собственной реализации

| Область | Commerce | Собственная реализация |
|---|---|---|
| Корзина в сессии | Готовый API и JS | Нужно написать cart state, actions и templates |
| Заявка и позиции | Готовые таблицы и processor | Нужно спроектировать schema, transaction и persistence |
| Snapshot title/price/count | Есть | Реализуется явно и под полным контролем |
| Snapshot article | Нет отдельного штатного поля | Можно заложить как обязательную колонку |
| Статусы и история | Есть Manager и таблица history | Нужно разработать Manager UI и audit trail |
| Email | Есть templates/mailer integration | Нужно разработать notification service |
| Каталог ресурсов | Только низкоуровневая интеграция через DocLister | Можно точно реализовать CatalogController и TV contract |
| Производители | Нет | Можно сделать единый справочник без дублирования |
| Import/idempotency | Нет | Можно спроектировать под legacy IDs и повторный dry-run |
| PHP 8.4 confidence | Не подтверждена | Зависит от собственного кода и тестов |
| Стоимость первого этапа | Ниже для корзины/Manager orders | Выше, особенно для заявок/statuses |
| Риск vendor lock-in | Средний: Commerce schema/API | Ниже, но ответственность полностью у проекта |

### Рекомендация по выбору

Полная собственная реализация не даёт автоматического преимущества: Commerce
уже содержит важный и нетривиальный слой orders/history/Manager. Рациональная
архитектура — **гибрид**:

1. Resource/TV/project services остаются источником каталога;
2. Commerce используется только после теста как cart/order/status engine;
3. проект добавляет узкую адаптацию для комментария, snapshot артикула,
   no-payment сценария и email;
4. каталог, производители, importer и benchmark остаются отдельными
   проектными компонентами;
5. если Commerce не проходит PHP 8.4 или staging smoke test, только тогда
   выбирать собственную реализацию заявок с сохранением той же архитектуры.

---

## 9. Повторная оценка дополнений для CE 3.1.31

Выводы из прежнего spike для CMS 3.5.13 автоматически на CE 3.1.31 не
переносятся. Ниже — новая оценка по роли в Commerce и целевой платформе.

| Дополнение | Роль рядом с Commerce CE 3.1.31 | Статус для проекта |
|---|---|---|
| PageBuilder | Композиция страниц, не товарный каталог и не Commerce dependency | Отдельно проверять на CE 3.1.31; не нужен для Commerce spike |
| DocLister | Критическая зависимость Commerce для `Cart`, order forms и Manager lists | Обязательный совместный spike; без него Commerce нельзя оценить runtime |
| DLMenu | Menu layer, Commerce не требует его для хранения товаров | Не нужен для Commerce; проверять отдельно только для меню |
| FormLister | Commerce `Order.tpl` напрямую запускает FormLister | Обязательный совместный spike для оформления заявки |
| ClientSettings | Общие настройки сайта, Commerce имеет собственные plugin settings | Опционален; не считать заменой Commerce configuration без API-теста |
| Gallery / sGallery | Медиа и галереи, Commerce использует отдельное TV `image` | Не dependency Commerce; для CE 3.1.31 актуальные constraints требуют отдельной проверки, нативный Media Manager остаётся альтернативой |

### Важные уточнения

- DocLister и FormLister нельзя исключить из Commerce compatibility test,
  даже если для публичного каталога будет выбран собственный query layer:
  они используются самим Commerce.
- PageBuilder, DLMenu, ClientSettings и sGallery не следует устанавливать
  «заодно» с Commerce: их совместимость, необходимость и migration scope
  независимы.
- Для sGallery известные ранее constraints ветки `1.8.x/1.9.x` ориентированы
  на более новые Evolution CMS (`^3.3`/`^3.5`), поэтому они не подтверждают
  совместимость с CE 3.1.31.
- ClientSettings с широким legacy requirement также не имеет доказанной
  runtime-матрицы для CE 3.1.31/PHP 8.4.

---

## 10. План следующего технического тестирования

Тестирование допустимо только на disposable/staging-копии, не в текущей
установке.

### Фаза A — artifact и окружение

1. Зафиксировать CE **3.1.31**, Commerce **0.12.2**, совместимые версии
   DocLister и FormLister отдельными hashes/tags.
2. Проверить содержимое архива и список изменяемых файлов до установки.
3. Проверить PHP 8.4.29, MySQL/MariaDB, extensions, mail transport и права
   файлов.
4. Не использовать `master` Commerce в качестве замены tag 0.12.2 без
   отдельного решения: между tag и master есть 32 commit.

### Фаза B — install/upgrade/rollback

1. Выполнить штатный для CE способ установки дополнения на staging.
2. Зафиксировать SQL schema до/после и список созданных events/plugins/module.
3. Проверить чистую установку, повторный запуск installer, cache clear,
   отключение и rollback на копии.
4. Проверить Manager permissions для orders/statuses/currency.

### Фаза C — Commerce functional smoke test

1. Создать тестовые ресурсы-товары с `pagetitle`, `product_code`, `price`,
   `image`, `product_available` и category hierarchy.
2. Проверить add/update/remove/display cart между страницами.
3. Отправить заявку без payment method.
4. Проверить name, email, phone, comment, unique id, timestamps.
5. Проверить наличие в позиции title/price/count и отдельную передачу
   snapshot article.
6. Проверить email admin/customer, ошибки mail transport и повторную отправку.
7. В Manager проверить редактирование заявки, смену статуса, comment,
   notify и полную историю с user/date.

### Фаза D — catalog benchmark

1. Загрузить synthetic dataset из 581 товара, не смешивая его с production.
2. Реализовать только тестовый listing без индексной таблицы.
3. Сравнить native query/TV access и DocLister.
4. Замерить page sizes 10/20/50/100, sort/filter, SQL count, latency,
   memory и cache.
5. Только по результатам решить, нужен ли индексный слой.

### Фаза E — migration rehearsal

1. Выполнить dry-run mapping products/categories/manufacturers/media.
2. Повторить импорт на том же input и убедиться в отсутствии дублей.
3. Проверить lost links, missing images, unique product codes и report.
4. Проверить rollback/import into empty copy.

### Критерии блокировки

Тест считается неуспешным без дальнейшей доработки, если обнаружены:

- fatal/deprecation errors PHP 8.4;
- повреждение Manager или невозможность загрузить module;
- неидемпотентный installer;
- потеря позиции, количества или snapshot при order;
- невозможность no-payment checkout;
- отсутствие CSRF/validation/escaping в согласованном сценарии;
- неприемлемые SQL/latency на 581 товаре;
- невозможность воспроизводимого rollback.

---

## 11. Итоговая рекомендация

1. **Не считать Commerce частью CE 3.1.31 и не считать его готовым
   каталогом.** Это отдельный legacy package с хорошим order/cart ядром.
2. **Сохранить архитектуру 1.1:** товары и категории — ресурсы, производители
   — единый справочник, Resource — источник истины, индекс — только после
   benchmark.
3. **Рассматривать Commerce 0.12.2 как кандидата на cart/order/status
   subsystem**, а не как основание менять content model.
4. **Обязательно тестировать Commerce вместе с DocLister и FormLister**, так
   как они зашиты в его snippets и Manager.
5. Не подключать payment plugins, delivery и customer account в проектном
   сценарии до отдельного решения.
6. Не устанавливать PageBuilder, DLMenu, ClientSettings или sGallery в рамках
   Commerce spike без независимого обоснования.
7. Совместимость с PHP 8.4.29 считать **не подтверждённой** до staging
   runtime test, несмотря на то что CE 3.1.31 содержит отдельные PHP 8.4
   исправления.

Рекомендуемое решение после успешного staging-теста: **Commerce для
корзины/заявок/статусов + собственный CatalogController и migration layer**.
При провале Commerce-теста — узкая собственная реализация заявок с теми же
сущностями и snapshot/history контрактом, без изменения утверждённой модели
ресурсов.

---

## 12. Ограничения исследования

- Commerce, DocLister и FormLister не устанавливались.
- Composer-файлы, Docker, БД и исходники проекта не изменялись.
- Не запускались миграции, runtime smoke tests и performance benchmark.
- Отчёт не является разрешением на переключение CMS или установку дополнений.
- Текущая локальная Evolution CMS 3.5.13 оставлена нетронутой.

### Основные источники

- [Evolution CE 3.1.31 release](https://github.com/evocms-community/evolution/releases/tag/3.1.31)
- [Commerce repository](https://github.com/evocms-community/commerce)
- [Commerce tag 0.12.2](https://github.com/evocms-community/commerce/tree/0.12.2)
- [Commerce README 0.12.2](https://github.com/evocms-community/commerce/blob/0.12.2/README.md)
- [Commerce installer](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/plugins/CommerceInstall.tpl)
- [Commerce plugin](https://github.com/evocms-community/commerce/blob/0.12.2/install/assets/plugins/Commerce.tpl)
- [OrdersProcessor](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Processors/OrdersProcessor.php)
- [Orders Manager controller](https://github.com/evocms-community/commerce/blob/0.12.2/assets/plugins/commerce/src/Module/Controllers/OrdersController.php)
- [Evolution Commerce documentation](https://docs.evo.im/04_extras/commerce.html)
- [Commerce settings](https://docs.evo.im/04_extras/commerce/01_nastrojki.html)
- [Product markup](https://docs.evo.im/04_extras/commerce/03_razmetka-tovara.html)
- [Order checkout](https://docs.evo.im/04_extras/commerce/05_oformlenie-zakaza.html)
- [Project architecture 1.1](docs/PROJECT_ARCHITECTURE.md)
- [Content model 1.1](docs/CONTENT_MODEL.md)
