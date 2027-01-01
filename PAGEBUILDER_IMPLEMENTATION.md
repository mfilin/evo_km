# PageBuilder Implementation Report

Статус: реализовано в тестовой установке  
Дата: 28.12.2026  
CMS: Evolution CMS Community Edition 3.1.31  
PHP: 8.4.29  
База: `evo_km_ce31`

## 1. Версия и источник

- Репозиторий: `https://github.com/evocms-community/pagebuilder`
- Версия: `v1.3.11`
- Зафиксированный commit: `3253f050cea8c2c4933f9219484b52fd8f2f93a4`
- Архив SHA-256:
  `6C001A703F6E29B95A7712AA308F1AEF5F7A6498DD98B37F601B0E12478804A2`

В выбранном репозитории отсутствует Composer package для этой установки.
PageBuilder установлен штатным legacy-способом из runtime-файлов,
`install/setup.data.sql`, install-шаблонов plugin/snippet и Manager events.
Evolution CMS и Composer dependencies не обновлялись.

## 2. Backup и состояние БД

Перед установкой создан backup:

```text
C:\Temp\opencode\pagebuilder-ce31-backup-20261228-223521
```

В backup сохранён дамп целевой базы:

```text
evo_km_ce31-before-pagebuilder.sql
```

Старая база `evo_km`, старый web source и DB volume не затрагивались.
DB-контейнер сохранил прежний ID и image `mysql:8.4`.

## 3. Установленные компоненты

### Runtime PageBuilder

```text
src/assets/plugins/pagebuilder/
src/assets/tvs/pagebuilder/pagebuilder.customtv.php
```

### CMS records

В `evo_km_ce31` созданы:

- таблица `evo_pagebuilder`;
- plugin `PageBuilder`;
- snippet `PageBuilder`;
- события `OnWebPageInit`, `OnManagerPageInit`, `OnDocFormRender`,
  `OnDocFormSave`, `OnBeforeEmptyTrash`, `OnDocDuplicate`;
- системные события `OnPBContainerRender` и `OnPBFieldRender`.

Дополнительные native snippets:

- `PageBuilderLinksPrepare` — URL и безопасные ссылки выбранных ресурсов,
  подготовка optional image markup;
- `PageBuilderNewsPrepare` — выборка дочерних новостей без DocLister;
- `SiteMenu` — минимальное меню из опубликованных корневых ресурсов.

### Templates и chunks

Созданы CMS templates:

| ID | Template |
|---:|---|
| 2 | `home` |
| 3 | `service` |
| 4 | `company` |
| 5 | `contacts` |
| 6 | `service-pricing` |

Созданы chunks CE 3:

- `page_meta`;
- `site_header`;
- `main_menu`;
- `site_footer`.

Вызов chunks использует синтаксис Evolution CMS CE 3: `{{chunk_name}}`.

## 4. Конфигурация блоков

Активные конфигурации находятся в:

```text
src/assets/plugins/pagebuilder/config/
```

Реализованы:

| Блок | Доступные templates |
|---|---|
| `hero` | `home`, `service`, `company` |
| `text` | `service`, `company`, `contacts` |
| `text_image` | `service`, `company` |
| `service_cards` | `home` |
| `advantages` | `home`, `service`, `company` |
| `gallery` | `home`, `service`, `company`, `contacts` |
| `price_table` | `service-pricing` |
| `news` | `home` |
| `faq` | `service` |
| `contact_form` | `service`, `contacts` |
| `cta` | `home`, `service`, `company`, `contacts` |

`catalog` намеренно не реализован.

### Контролы и данные

- ресурсы выбираются штатным `dropdown` через `@SELECT`, а не ручным вводом
  ID;
- изображения выбираются штатным PageBuilder image field;
- повторяемые элементы используют PageBuilder `group`;
- rich text использует штатный редактор CMS;
- HTML находится в `src/assets/templates/pagebuilder/blocks/*.tpl`;
- данные ресурсов не дублируются в блоках;
- HTML/JSON не требуется вручную вводить редактору;
- URL ресурсов подготавливаются native snippet-ом;
- для новостей используется выборка дочерних ресурсов без DocLister.

## 5. Проверки

### Выполнено

- PHP lint: 14 custom PHP files, `FAILED=0`;
- PageBuilder plugin/snippet зарегистрированы;
- таблица `evo_pagebuilder` создана;
- публичный smoke test: HTTP 200;
- Manager endpoint: HTTP 200;
- PHP 8.4.29 работает;
- renderer `home` проверен на `hero`, `service_cards`, `advantages`,
  `gallery`, `news`, `cta`;
- renderer `service` проверен на `hero`, `text`, `text_image`, `advantages`,
  `gallery`, `faq`, `contact_form`, `cta`;
- renderer `service-pricing` проверен на `price_table`;
- пустые поля проверены без PHP fatal/parse/warning diagnostics;
- адаптивная CSS-основа содержит mobile breakpoint `max-width: 700px`;
- временные блоки и изменения тестового ресурса удалены;
- после тестов `evo_pagebuilder` содержит 0 строк, ресурс ID 1 возвращён к
  template ID 1.

### Не выполнено полностью

Полный интерактивный тест Manager — создание, drag/reorder, duplicate, delete,
повторное открытие и визуальная проверка контролов — не был подтверждён через
авторизованную Manager-сессию: в текущей среде не подключён browser session с
аутентификацией. Plugin record, events, конфигурации и renderer проверены
read-only/техническими smoke-тестами.

После предоставления авторизованной Manager-сессии нужно пройти именно UI
чеклист:

1. открыть ресурс с template `home` или `service`;
2. создать блок и сохранить;
3. изменить порядок;
4. дублировать и удалить блок;
5. закрыть и повторно открыть ресурс;
6. проверить rich text, resource dropdown и image browser;
7. проверить пустые значения и мобильную ширину.

## 6. Ограничения

1. `contact_form` сейчас является только файловой разметкой формы. Обработка
   отправки не реализуется, потому что FormLister запрещён условиями этапа.
2. `news` выводит опубликованные дочерние ресурсы выбранного раздела. TV
   изображений и мигрированный контент отсутствуют, поэтому image data пока не
   заполняется.
3. `gallery` использует штатные image fields и resource selection. Gallery
   addon не устанавливался.
4. `price_table` ограничен небольшими фиксированными таблицами.
5. Commerce, DocLister, DLMenu, FormLister, ClientSettings, Gallery/sGallery
   не устанавливались.
6. Контент донора, ресурсы услуг, новости, статьи и полноценная главная
   страница не переносились и не разрабатывались.
7. Изменения ядра Evolution CMS отсутствуют.

## 7. Итог

PageBuilder 1.3.11 установлен в целевую CE 3.1.31 без изменения ядра,
обновления CMS или Composer dependencies. Одиннадцать согласованных блоков
настроены с файловым renderer и ограничениями по templates; `catalog`
оставлен отложенным. Тестовая база и ресурс после технических проверок
возвращены в чистое состояние.
