# Controller/View внедрение

Дата проверки: 01.01.2027  
CMS: Evolution CMS CE 3.1.31  
База: `evo_km_ce31`  
Статус приёмки: **НЕ ПРОЙДЕНА (частично)** — runtime-подключение Controller
исправлено 01.01.2027: PSR-4 autoload зарегистрирован, `templatecontroller`
заполнен для шаблонов 2–5, главная исполняется через `HomeController`.
Также созданы ресурсы `service`, `company`, `contacts`, `service-pricing`;
все страницы отвечают 200 (после штатного 301 на `.html`). Остаётся дефект
placeholders PageBuilder и непроверенное сохранение PageBuilder в Manager.

## 1. Добавленные файлы

### Namespace

- `src/core/custom/config/cms/settings/ControllerNamespace.php`
- Значение: `EvolutionCMS\Main\Controllers\`
- Настройка читается CMS: `evo()->getConfig('ControllerNamespace')` возвращает
  `EvolutionCMS\Main\Controllers\`.

### Controllers

Каталог: `src/core/custom/packages/Main/src/Controllers/`

| Шаблон | Controller | Состояние |
|---|---|---|
| `home` (id 2) | `HomeController` | добавлен, PHP lint успешен |
| `service` (id 3) | `ServiceController` | добавлен, PHP lint успешен |
| `company` (id 4) | `CompanyController` | добавлен, PHP lint успешен |
| `contacts` (id 5) | `ContactsController` | добавлен, PHP lint успешен |

Все четыре класса:

- `final`, namespace `EvolutionCMS\Main\Controllers`;
- наследуют `EvolutionCMS\TemplateController`;
- минимальные, без собственной бизнес-логики.

### Views

Каталог: `src/views/`

| Шаблон | View | Состояние |
|---|---|---|
| `home` | `home.blade.php` | Blade compile + PHP lint успешны |
| `service` | `service.blade.php` | Blade compile + PHP lint успешны |
| `company` | `company.blade.php` | Blade compile + PHP lint успешны |
| `contacts` | `contacts.blade.php` | Blade compile + PHP lint успешны |

Все view имеют одинаковую структуру:

- `evo_parser($modx->getChunk('page_meta'))` в `<head>`;
- `evo_parser($modx->getChunk('site_header'))` перед `<main>`;
- `$modx->runSnippet('PageBuilder')` внутри `<main>`;
- `evo_parser($modx->getChunk('site_footer'))` после `<main>`.

`service-pricing` (id 6) намеренно оставлен классическим шаблоном без
Controller/View.

## 2. Что подтверждено

| Проверка | Результат |
|---|---|
| PHP lint Controllers и `ControllerNamespace.php` | Успешно |
| Blade compile и PHP lint всех 4 view | Успешно |
| Registry для `home/service/company/contacts` | `missing_controller=false`, `missing_view=false` |
| PSR-4 `EvolutionCMS\Main\` в autoload | Зарегистрирован: `custom/packages/Main/src/` |
| `class_exists()` для 4 Controllers | `true`, все наследуют `TemplateController` |
| `custom/composer.json` | Валиден (Composer warnings только про license/version) |
| `composer dump-autoload` | Успешно, 3978 классов |
| `templatecontroller` шаблонов 2–5 | `HomeController`, `ServiceController`, `CompanyController`, `ContactsController` |
| `HomeController` в documentObject | `templatealias=home`, `templatecontroller=HomeController` |
| HTTP `/` после подключения | `200 OK`, 7 секций PageBuilder |
| Новые записи `BaseController not exists!` после подключения | Отсутствуют (max event id не изменился после GET `/`) |
| Ресурсы 2–5 | Созданы: `service`, `company`, `contacts`, `service-pricing` |
| `/service`, `/company`, `/contacts`, `/service-pricing` | `301` → `*.html`, итог `200 OK` |
| HTML новых страниц | По 1 `<html>/<head>/<body>/<header>/<footer>`, меню из 5 пунктов, ошибок нет |
| HTML главной | 1 `<!doctype html>`, 1 `<html>`, 1 `<head>`, 1 `<body>`, 1 `<header>`, 1 `<footer>` |
| Секции PageBuilder на главной | 7: `hero`, `service_cards`, `advantages`, `text_image`, `gallery`, `news`, `cta` |
| H1 на главной | `ИТ-решения для стабильной работы вашего бизнеса` |
| PHP Fatal/Parse/Blade ошибки в HTML | Не обнаружены |
| Browser desktop 1440×900 | Горизонтального overflow нет, header/footer видимы |
| Browser mobile 390×844 | Горизонтального overflow нет, меню видимо |
| Клик по пункту меню на mobile | Переход на `/`, HTTP 200 |
| `/manager/` с `Accept-Language: ru` | `200 OK`, форма входа доступна |
| `/manager/` без `Accept-Language` | `404` — штатная проверка заголовка в `manager/index.php` |

Скриншоты сохранены в `docs/screenshots/acceptance/`:

- `home-desktop-1440.png`;
- `home-mobile-390.png`;
- `manager-login.png`;
- `service-404-desktop.png`;
- `company-404-desktop.png`;
- `contacts-404-desktop.png`;
- `service-pricing-404-desktop.png`.

Скриншоты `*-404-desktop.png` сняты до создания ресурсов и отражают
историческое состояние; после создания ресурсов эти URL отдают 200 через
штатный редирект на `.html`.

## 3. Выявленные дефекты и ограничения

### 3.1. Controllers не вызываются CMS — ИСПРАВЛЕНО 01.01.2027

До исправления поле `templatecontroller` было пустым во всех записях
`evo_site_templates`. Из-за этого `TemplateProcessor` не создавал Controller,
а писал в `evo_event_log`:

```text
EvolutionCMS\Main\Controllers\BaseController not exists!
```

и рендерил Blade view по alias напрямую.

Исправление: по решению пользователя выполнены два изменения.

1. Заполнено поле `templatecontroller` в `evo_site_templates`:

| ID | Alias | `templatecontroller` |
|---:|---|---|
| 2 | `home` | `HomeController` |
| 3 | `service` | `ServiceController` |
| 4 | `company` | `CompanyController` |
| 5 | `contacts` | `ContactsController` |
| 6 | `service-pricing` | пусто (классический шаблон) |

Перед изменением сделан backup таблицы:
`C:\Temp\opencode\before-controller-wiring-templates.sql`.

2. В `src/core/custom/composer.json` добавлен PSR-4-маппинг:

```json
{
  "name": "evolutioncms/custom",
  "autoload": {
    "psr-4": {
      "EvolutionCMS\\Main\\": "packages/Main/src/"
    }
  }
}
```

Выполнен `composer dump-autoload --no-interaction --no-scripts`. В
`src/core/vendor/composer/autoload_psr4.php` появилась строка:

```php
'EvolutionCMS\\Main\\' => array($baseDir . '/custom/packages/Main/src'),
```

`src/core/custom/.gitignore` дополнен исключением `!composer.json`, чтобы файл
попадал в Git. Каталог `vendor/` игнорируется (`src/.gitignore`), поэтому
после деплоя autoload нужно пересобрать командой Composer.

Проверка после исправления:

```text
ControllerNamespace='EvolutionCMS\Main\Controllers\'
HomeController class_exists=yes subclass=yes
ServiceController class_exists=yes subclass=yes
CompanyController class_exists=yes subclass=yes
ContactsController class_exists=yes subclass=yes
```

Document object главной:

```text
alias=minimal-base
template=2
templatealias=home
templatecontroller=HomeController
```

Свежий GET `/` вернул `200 OK`, 7 секций PageBuilder; новых записей
`BaseController not exists!` в `evo_event_log` после запроса не появилось.
Это подтверждает, что для главной CMS проходит ветку Controller
(`HomeController`), а не fallback с логом об отсутствующем `BaseController`.

### 3.2. Классы Controllers недоступны через autoloader — ИСПРАВЛЕНО 01.01.2027

Причина была в отсутствии PSR-4-маппинга `EvolutionCMS\Main\` и файла
`src/core/custom/composer.json`: Composer искал контроллеры по пути
`src/core/src/Main/Controllers/...`, а фактически они лежат в
`src/core/custom/packages/Main/src/Controllers/...`.

После добавления `custom/composer.json` и выполнения `composer dump-autoload`
все четыре `class_exists()` возвращают `true`, все классы являются подклассами
`EvolutionCMS\TemplateController`.

### 3.3. Нераскрытые placeholders PageBuilder

В HTML главной остаются литеральные placeholders:

```text
[+primary_link_html+]
[+secondary_link_html+]
[+image_html+]
[+link_html+]
[+source_html+]
[+items+]
[+button_html+]
```

Причина проверена CLI-тестом: в CE 3.1.31 вызов `PageBuilderLinksPrepare` через
`$modx->runSnippet()` не возвращает изменения массива `$values` в
`PageBuilder::prepareData()` — после вызова не появляются ключи
`primary_link_html`, `image_html`, `button_html` и др. Placeholder остаётся,
потому что `parseText()` не заменяет отсутствующий в массиве данных ключ.

Это дефект этапа PageBuilder/сниппетов, не Controller/View. Конфигурации
PageBuilder, содержимое `evo_pagebuilder` и сниппеты в рамках приёмки не
изменялись.

### 3.4. Ресурсы для service/company/contacts/service-pricing — СОЗДАНЫ 01.01.2027

После отдельного разрешения пользователя в `evo_site_content` добавлены
4 опубликованных ресурса верхнего уровня:

| ID | Pagetitle | Alias | Template | Menuindex |
|---:|---|---|---:|---:|
| 2 | Услуги | `service` | 3 (`service`) | 2 |
| 3 | О компании | `company` | 4 (`company`) | 3 |
| 4 | Контакты | `contacts` | 5 (`contacts`) | 4 |
| 5 | Стоимость услуг | `service-pricing` | 6 (`service-pricing`) | 5 |

Перед вставкой сделан backup таблицы:
`C:\Temp\opencode\before-add-resources-content.sql`.

Проверка после создания ресурсов и очистки кэша:

- `/service`, `/company`, `/contacts`, `/service-pricing` отвечают `301` на
  `*.html` (штатный `friendly_url_suffix = .html`), конечный URL — `200 OK`;
- HTML каждой страницы: 1 `<html>`, 1 `<head>`, 1 `<body>`, 1 `<header>`,
  1 `<footer>`, меню из 5 пунктов, PHP/Blade/marker-ошибок нет;
- новые ошибки в `evo_event_log` не появились (`max id` остался 30);
- у `service`, `company`, `contacts` в documentObject:
  `ServiceController`, `CompanyController`, `ContactsController`;
- у `service-pricing` `templatecontroller` пуст — используется классический
  шаблон без Controller/View;
- PageBuilder-блоков для новых ресурсов пока нет, поэтому их тело ниже
  header/footer пустое.

Скриншоты `*-404-desktop.png` в `docs/screenshots/acceptance/` оставлены как
исторические и больше не соответствуют текущим URL.

### 3.5. Сохранение PageBuilder не проверено live

Данные `evo_pagebuilder` для документа 1 прочитаны: 7 строк в порядке
`hero`, `service_cards`, `advantages`, `text_image`, `gallery`, `news`, `cta`.
Целостность записей на чтение подтверждена.

Сценарий сохранения через Manager не выполнялся: нет подтверждённых
manager-учётных данных, а изменение `evo_pagebuilder` запрещено условиями
приёмки. Manager login page доступна (`/manager/` с `Accept-Language: ru`),
но авторизованный CRUD/save не тестировался.

Классический шаблон `service-pricing` (id 6), конфигурация PageBuilder
`price_table` с `show_in_templates => [6]` и ресурс с этим шаблоном теперь
существуют. Страница `/service-pricing.html` отвечает `200 OK` и рендерит
layout; блок `price_table` не заполнялся, поэтому live-проверка самого
прайс-блока не выполнялась.

## 4. Логи

- Apache error log `/var/log/apache2/evo-error.log` не менялся с
  `2026-12-28 20:18:29 UTC`; новых записей после проверок 01.01.2027 нет.
- `docker logs evo_km_web` за 01.01.2027 содержит только старт Apache и
  штатное предупреждение `AH00558 ServerName`.
- `evo_event_log`: 30 записей до исправления. Записи 2–28 и 30 — следствие
  пустого `templatecontroller` (`BaseController not exists!`). Запись 29
  (16:38:49 UTC) — отдельная ошибка `storage/sessions` при внешнем запросе к
  `/m` с двойным портом, к Controller/View не относится. После исправления
  свежий GET `/` новых записей не создал (`max id` остался 30).
- PHP Fatal/Parse/Blade ошибок в HTML и Apache error log не обнаружено.

## 5. Итог

Fixes 01.01.2027:

- `templatecontroller` заполнен для шаблонов 2–5;
- PSR-4 autoload `EvolutionCMS\Main\` зарегистрирован, все 4 Controllers
  загружаются и наследуют `TemplateController`;
- главная live-исполняется через `HomeController`, ошибка
  `BaseController not exists!` больше не пишется.

Приёмка **не может считаться пройденной** до отдельного решения по:

1. устранению потери изменений `$values` в `PageBuilder::prepareData()` и
   нераскрытых placeholders на главной;
2. заполнению PageBuilder-блоков для новых ресурсов (включая `price_table`
   для `service-pricing`) и live-проверке их рендера;
3. проверке сохранения PageBuilder в Manager с тестовым ресурсом и
   последующим откатом/удалением тестовых данных.
