# Базовая архитектура сайта на Evolution CMS CE 3.1.31

Статус: базовая архитектура + PageBuilder + Template Registry + Controller/View
(runtime-подключение Controllers исправлено; полная приёмка не пройдена)  
Дата обновления: 01.01.2027  
Проект: перенос `km-ini.ru`

## 1. Результаты проверки CMS

### 1.1. Сводка

| Проверка | Результат |
|---|---|
| Версия CMS | Evolution CMS Community Edition 3.1.31 |
| Публичная часть | `http://localhost:8080/` — HTTP 200 |
| Manager | `/manager/` с `Accept-Language: ru` — HTTP 200, форма входа доступна; без заголовка — штатный 404 |
| Установщик | Удалён после установки; `/install/index.php` — HTTP 404 |
| База данных | Подключение к `evo_km_ce31` успешно; старая `evo_km` не затрагивалась |
| Ресурсы | 5 ресурсов: `id=1` (`minimal-base`, `home`, `site_start=1`) + `service`, `company`, `contacts`, `service-pricing` |
| Шаблоны CMS | 6 записей в `evo_site_templates`; `templatecontroller` заполнен для шаблонов 2–5 |
| PageBuilder | 1.3.11; 7 строк `evo_pagebuilder` для документа 1 |
| Template Registry | Установлен, реестр сгенерирован 01.01.2027 |
| Controller/View | 4 Controller и 4 Blade view; PSR-4 autoload и `templatecontroller` подключены, главная исполняется через `HomeController` |
| PHP | 8.4.29 |
| MySQL | 8.4.10 |
| Apache | Работает, VirtualHost отвечает |
| CMS bootstrap | `BOOTSTRAP_OK`, PHP lint успешен |

Версия подтверждена одновременно по `src/core/factory/version.php` и Manager
assets (`v=3.1.31`).

### 1.2. PHP-расширения

Проверены и доступны:

`PDO`, `pdo_mysql`, `curl`, `gd`, `json`, `mbstring`, `xml`, `dom`,
`SimpleXML`, `zip`, `intl`, `opcache`.

### 1.3. Подключение к БД

PHP-подключение через Docker-сеть к `db` и базе `evo_km_ce31` успешно.
Целевая база содержит штатную структуру CMS, PageBuilder и 5 ресурсов:
`minimal-base` (`home`) и созданные 01.01.2027 `service`, `company`,
`contacts`, `service-pricing`; старый контент не переносился. Старая БД
`evo_km` не затрагивалась.

### 1.4. Логи и ошибки

- Apache error log `/var/log/apache2/evo-error.log` не менялся с
  `2026-12-28 20:18:29 UTC`: новые проверки 01.01.2027 не добавили PHP
  Fatal/Warning в Apache log.
- Исторические записи в Apache log относятся к установке/настройке
  (`headers already sent`, `bootstrap/cache` fatal, запрет доступа к `core/`).
- `docker logs evo_km_web` за 01.01.2027 содержит только старт Apache и
  штатное предупреждение `AH00558 ServerName`.
- В `evo_event_log` до исправления было 30 записей, включая
  `EvolutionCMS\Main\Controllers\BaseController not exists!` из-за пустого
  `templatecontroller`; запись 29 — отдельная ошибка `storage/sessions` при
  внешнем запросе к `/m`, не связанная с Controller/View.
- После исправления (autoload + `templatecontroller`) свежий GET `/` вернул
  `200 OK` и не добавил новых записей в `evo_event_log` (`max id` остался 30).
- В HTML главной нет PHP Fatal/Parse/Blade ошибок, но остаются нераскрытые
  placeholders PageBuilder (см. раздел 7).

### 1.5. Создание ресурсов и проверка редактирования

01.01.2027 с отдельного разрешения пользователя созданы 4 ресурса:
`service` (id 2), `company` (id 3), `contacts` (id 4), `service-pricing` (id 5).
Перед вставкой сделан backup:
`C:\Temp\opencode\before-add-resources-content.sql`.

Все страницы после очистки кэша отвечают `200 OK` (входные URL без суффикса
дают штатный `301` на `.html`, так как `friendly_url_suffix = .html`).
HTML содержит layout, меню из 5 пунктов, без PHP/Blade ошибок. PageBuilder-блоки
для новых ресурсов не добавлялись.

Manager login page доступна, но авторизованный CRUD и сохранение PageBuilder
live всё ещё не проверялись: нет подтверждённых manager-учётных данных,
изменение `evo_pagebuilder` не выполнялось.

## 2. Технические ограничения CE 3.1.31

1. Чистая установка не содержит DocLister, DLMenu, FormLister, ClientSettings,
   multiTV, custom TV select, templatesedit, Gallery/sGallery. Установлены
   PageBuilder 1.3.11 и Template Registry.
2. Установщик удалён и доступен только как 404.
3. Для PHP 8.4 сохранён локальный compatibility fix `~E_STRICT` в
   `src/core/bootstrap.php`.
4. В `evo_km_ce31` 5 ресурсов: `minimal-base` (`home`) и созданные
   `service`, `company`, `contacts`, `service-pricing`. URL без суффикса
   отвечают `301` на `*.html` из-за `friendly_url_suffix = .html`, конечные
   страницы — `200 OK`. PageBuilder-блоков у новых ресурсов пока нет.
5. Manager endpoint доступен с `Accept-Language: ru`; при отсутствии заголовка
   `/manager/` и `/manager/index.php` возвращают 404 по коду
   `manager/index.php`.
6. PSR-4 для `EvolutionCMS\Main\` зарегистрирован через
   `src/core/custom/composer.json` и `composer dump-autoload`; все 4 Controllers
   загружаются (`class_exists() === true`). Каталог `vendor/` в Git не
   отслеживается, поэтому после деплоя нужно пересобрать autoload.
7. Поле `evo_site_templates.templatecontroller` заполнено для шаблонов 2–5
   (`HomeController`, `ServiceController`, `CompanyController`,
   `ContactsController`), поэтому `TemplateProcessor` вызывает Controller.
   Главная исполняется через `HomeController`; новых ошибок
   `BaseController not exists!` больше нет.
8. В CE 3.1.31 изменения массива `$values` из `PageBuilderLinksPrepare` не
   возвращаются в `PageBuilder::prepareData()` через `runSnippet()`; в HTML
   остаются placeholders `[+primary_link_html+]`, `[+image_html+]` и др.
9. Старые проектные документы версии 1.1 местами содержат историческую связку
   `Evolution 3.5.13 + PHP 8.4`. Фактическая базовая связка:
   `CE 3.1.31 + PHP 8.4.29`.
10. Каталог, корзина, Commerce, заказы и интернет-магазин в этап не входят.

## 3. Архитектурные исходные решения

Сохраняются утверждённые решения из проектных документов:

- самостоятельные страницы, услуги, новости, статьи, категории и галереи —
  реальные ресурсы Evolution CMS;
- общая разметка выносится в layout/chunks, данные не копируются в HTML;
- PageBuilder отвечает только за композицию страницы, а не за самостоятельные
  сущности;
- публичные URL донора сохраняются, изменения выполняются только через
  согласованную карту 301;
- стиль донора сохраняется: сине-серо-белая гамма, широкая центральная
  область, баннеры, карточки, таблицы и понятная сервисная навигация;
- каталоги и Commerce отложены и не входят в каркас первого этапа.

## 4. Структура шаблонов

### 4.1. Фактически созданные шаблоны (`evo_site_templates`)

| ID | Templatename / alias | Назначение | Controller/View |
|---:|---|---|---|
| 1 | `Minimal Template` / пусто | Штатный минимальный шаблон | нет, `missing_*` в Registry |
| 2 | `home` / `home` | Главная, PageBuilder | `HomeController`, `views/home.blade.php` (подключено, live через Controller) |
| 3 | `service` / `service` | Типовая услуга, PageBuilder | `ServiceController`, `views/service.blade.php` (подключено, нет ресурса) |
| 4 | `company` / `company` | О компании, PageBuilder | `CompanyController`, `views/company.blade.php` (подключено, нет ресурса) |
| 5 | `contacts` / `contacts` | Контакты, PageBuilder | `ContactsController`, `views/contacts.blade.php` (подключено, нет ресурса) |
| 6 | `service-pricing` / `service-pricing` | Классический шаблон с PageBuilder `price_table` | нет, намеренно классический |

Текстовое содержимое шаблонов 2–6 одинаковое:

```html
<!doctype html><html lang="ru"><head>{{page_meta}}</head><body>{{site_header}}<main>[[PageBuilder]][*content*]</main>{{site_footer}}</body></html>
```

Связь страницы с шаблоном задаётся полем `template` ресурса; родительская
структура и URL задаются `parent` и `alias`.

### 4.2. Запланированные, но не созданные шаблоны

`base`, `news-list`, `news-item`, `article-list`, `article-item`,
`album-list`, `album` — проектные типы из архитектурных документов; в текущей
БД они не созданы.

`service` является единственным базовым шаблоном услуги. `service-pricing`
существует как отдельный классический шаблон для прайса.

## 5. Структура чанков

### 5.1. Фактически созданные chunks (`evo_site_htmlsnippets`)

| Chunk | Назначение | Фактическое содержимое |
|---|---|---|
| `page_meta` | title, viewport, description, CSS | `[*pagetitle*]`, `[*description*]`, `[(site_url)]assets/templates/pagebuilder/pagebuilder.css` |
| `site_header` | `<header>`, логотип, меню | `{{main_menu}}` |
| `main_menu` | Меню по ресурсам | `[[SiteMenu]]` |
| `site_footer` | Подвал | `KM-INI` |

### 5.2. Запланированные, но не созданные chunks

`breadcrumbs`, `side-navigation`, `news-card`, `service-card`, `section`,
`section-items` — проектные chunks, в БД отсутствуют.

## 6. Структура сниппетов

### 6.1. Фактически установленные сниппеты

| Snippet | Назначение |
|---|---|
| `PageBuilder` | Рендер секций текущего ресурса из `evo_pagebuilder` |
| `SiteMenu` | Нативное меню из опубликованных ресурсов верхнего уровня |
| `PageBuilderLinksPrepare` | Подготовка ссылок/изображений/empty-state для блоков PageBuilder |
| `PageBuilderNewsPrepare` | Нативная выборка дочерних новостей для блока `news` |

DocLister/DLMenu/FormLister и другие дополнительные пакеты не
устанавливались.

### 6.2. Запланированные, но не созданные сниппеты

`Breadcrumbs`, `NewsList`, `ArticleList`, `ViewHelpers`.

## 7. Модель данных главной страницы

### 7.1. Фактическое состояние

В `evo_pagebuilder` для `document_id=1` хранятся 7 строк (все `visible=1`):

| Порядок | Блок | Ключевые данные |
|---:|---|---|
| 0 | `hero` | eyebrow, H1, текст, CTA labels, theme=default; image/links пустые |
| 1 | `service_cards` | title `Наши услуги`, `items=[]`, empty_state |
| 2 | `advantages` | title и 4 пункта с icon/title/text |
| 3 | `text_image` | title, body, link_label, anchor `about-company`, image_position=right |
| 4 | `gallery` | title `Наши работы`, `items=[]`, `source_resource` пусто, empty_state |
| 5 | `news` | title, limit=3, show_date/show_image, `source_resource` пусто, empty_state |
| 6 | `cta` | title, text, button_label, button_link_resource пусто, anchor `contact` |

### 7.2. Фактический рендер

Главная отдаёт HTTP 200, 7 секций PageBuilder, корректные `page_meta`,
`site_header`, `site_footer`, один `H1`, без PHP/Blade ошибок.

Однако из-за дефекта передачи `$values` через `PageBuilder::prepareData()` в
HTML остаются литеральные placeholders:

```text
[+primary_link_html+] [+secondary_link_html+] [+image_html+]
[+link_html+] [+source_html+] [+items+] [+button_html+]
```

Это же затронет рендер `service`/`company`/`contacts` и классический
`service-pricing` при заполненных блоках. Дефект не исправлялся в рамках
приёмки Controller/View. Созданные ресурсы `service`, `company`, `contacts`,
`service-pricing` пока не имеют строк в `evo_pagebuilder`, поэтому на них
секции PageBuilder не выводятся.

### 7.3. Сохранение и редактирование

Сценарий сохранения PageBuilder через Manager live не проверялся. Для отдельной
проверки потребуется тестовый ресурс/учётная запись и разрешение на изменение
данных с последующим откатом.

## 8. Приёмка Controller/View и Registry

Подробные отчёты:

- `CONTROLLER_VIEW_IMPLEMENTATION.md`;
- `TEMPLATE_REGISTRY_IMPLEMENTATION.md`.

Краткий итог:

- Registry: для `home/service/company/contacts` нет `missing_*`; для id 1 и
  `service-pricing` пропуски ожидаемы.
- HTTP: `/` — 200; `/manager/` с `Accept-Language: ru` — 200;
  `/service`, `/company`, `/contacts`, `/service-pricing` — `301` на `*.html`,
  конечные страницы — `200 OK`.
- Browser desktop 1440×900 и mobile 390×844: горизонтального overflow нет,
  header/footer и меню видимы, пункт меню кликабелен.
- Скриншоты: `docs/screenshots/acceptance/`.
- Live-вызов Controller для главной подтверждён после исправления 01.01.2027:
  PSR-4 autoload `EvolutionCMS\Main\` зарегистрирован, `templatecontroller`
  шаблонов 2–5 заполнен. Свежий GET `/` — 200, новых
  `BaseController not exists!` в `evo_event_log` нет.
- Ресурсы `service`, `company`, `contacts`, `service-pricing` созданы;
  страницы отдают layout с меню и без ошибок. PageBuilder-блоки для них
  не заполнялись.

## 9. Вопросы, требующие решения

1. Согласовать исправление передачи данных `prepare` в PageBuilder/сниппетах
   для устранения нераскрытых placeholders.
2. Согласовать наполнение PageBuilder-блоками новых ресурсов (включая
   `price_table` для `service-pricing`) и live-проверку их рендера.
3. Предоставить manager-учётные данные или согласовать безопасный сценарий
   проверки сохранения PageBuilder с тестовым ресурсом и откатом.
4. Утвердить версии и необходимость DocLister/DLMenu, FormLister,
   ClientSettings, Gallery либо принять native/query-подход без дополнений.
5. Передать legacy-экспорт БД, `/uploads`, `/assets`, документы и карту URL
   для переноса контента.

## 10. Итог и границы текущего этапа

Установка Evolution CMS CE 3.1.31, PageBuilder 1.3.11, Template Registry и
Controller/View работоспособны на уровне файловых, CLI- и read-only проверок.
01.01.2027 исправлены два runtime-блокера Controller/View: добавлен PSR-4
autoload для `EvolutionCMS\Main\` и заполнен `templatecontroller` шаблонов
2–5. Главная live-исполняется через `HomeController`, ошибка
`BaseController not exists!` больше не возникает.

Ресурсы `service` (id 2), `company` (id 3), `contacts` (id 4) и
`service-pricing` (id 5) созданы 01.01.2027; их страницы live отвечают 200
(через `301` на `*.html`), меню содержит 5 пунктов.

Полная приёмка **не пройдена**: новые ресурсы не наполнены PageBuilder-блоками,
блок `price_table` классического `service-pricing` live не проверялся;
сохранение PageBuilder в Manager не проверялось; остаются нераскрытые
placeholders PageBuilder на главной. Подробности и доказательства —
в `CONTROLLER_VIEW_IMPLEMENTATION.md`.
