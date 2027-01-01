# Приближение верхней части главной к оригиналу

Дата: 01.01.2027  
Оригинал для сравнения: `https://demo2.km-ini.ru/`  
База: `evo_km_ce31`  
Template: `home` (ID 2)

## Что изменено

В рамках задачи изменены только:

1. шапка сайта;
2. навигационное меню под шапкой;
3. главный баннер — одна статичная картинка;
4. плашки подразделов под баннером.

Нижние PageBuilder-секции, footer, Controller/View и логика PageBuilder не
переделывались. Нераскрытые placeholders в нижних секциях оставлены как есть
по договорённости.

### Шапка и навигация

Обновлены общие CMS-элементы, поэтому новая шапка и меню применяются на всех
страницах сайта:

- chunk `site_header` — разметка шапки в стиле оригинала:
  - лента «IT-аутсорсинг» (`lenta.png`);
  - название «КМ-ИНИЦИАТИВА» и подзаголовок;
  - телефоны `8 (927) 510-07-64`, `8 (8442) 50-07-64` и `info@km-ini.ru`;
  - контейнер `.site-shell` шириной `1140px` с отступом сверху `30px`;
- snippet `SiteMenu` — меню под шапкой:
  - светлая полоса `#eff4fa` высотой `47px`;
  - пункты центрированы, активный пункт подсвечивается;
  - для стартовой страницы выводится подпись «Главная»;
  - порядок пунктов изменён через `menuindex`:
    `Главная → О компании → Услуги → Стоимость услуг → Контакты`.

Ограничение: страниц «Новости» и «Статьи», как в оригинале, в текущей БД нет,
поэтому в меню используются существующие ресурсы сайта.

### Главный баннер

Добавлен новый PageBuilder-блок `home_banner`:

- конфигурация: `src/assets/plugins/pagebuilder/config/home_banner.php`;
- шаблон: `src/assets/templates/pagebuilder/blocks/home_banner.tpl`;
- в БД строка `evo_pagebuilder` с `id=45` переведена с `hero` на `home_banner`;
- выводится одна картинка `banner.jpg` (исходный слайд `c6.jpg` из оригинала),
  без карусели, стрелок и индикаторов — по условию «пока только 1 картинку».

### Плашки подразделов

Добавлен новый PageBuilder-блок `section_tiles`:

- конфигурация: `src/assets/plugins/pagebuilder/config/section_tiles.php`;
- шаблоны:
  - `src/assets/templates/pagebuilder/blocks/section_tiles.tpl`;
  - `src/assets/templates/pagebuilder/blocks/section_tiles_item.tpl`;
- в БД добавлена строка `evo_pagebuilder` (`id=52`, `index=1`) с 7 плашками:
  - IT - Аутсорсинг;
  - Обслуживание компьютеров;
  - Сети и телефония;
  - Видеонаблюдение;
  - 1С Предприятие;
  - Разработка программного обеспечения;
  - Создание и поддержка сайтов.
- стили: фон-градиент `#d6e7ec → #e9f2f4`, плашки `125×111px`,
  иконки `125×72px`, подписи `11px Tahoma` на фоне `#4cafcc`;
- все 7 плашек пока ведут на `/service`, так как отдельные страницы
  подразделов не создавались;
- на ширине до `1024px` плашки прокручиваются горизонтально.

### Изображения

Скопированы из оригинала в `src/assets/templates/original/images/`:

```text
banner.jpg   (c6.jpg, 909×291)
lenta.png    (126×130)
ico1.png … ico7.png (125×72)
```

### CSS

Изменён `src/assets/templates/pagebuilder/pagebuilder.css`:

- новые стили `.site-shell`, `.site-header__*`, `.site-nav`, `.site-menu`;
- стили `.pb-home-banner`, `.pb-home-tiles`, `.pb-home-tile`;
- чередование фонов `.pb-section` переведено с `:nth-child(even)` на
  `:nth-of-type(even)`, чтобы баннер и плашки не сбивали фон нижних секций;
- добавлены адаптивные правила для мобильной ширины.

## Изменения в БД

Перед изменениями сделан полный дамп базы:

```text
C:\Temp\opencode\before-home-original-top.sql
```

Изменены:

- `evo_site_htmlsnippets` (`site_header`);
- `evo_site_snippets` (`SiteMenu`);
- `evo_site_content` (`menuindex` для ID 1–5);
- `evo_pagebuilder`:
  - ID 45: `config = home_banner`, новые `values`;
  - ID 46–51: `index` увеличен на 1;
  - добавлена запись ID 52: `config = section_tiles`, `index = 1`.

## Проверки

- `/`, `/service`, `/company`, `/contacts`, `/service-pricing` — HTTP `200`;
- на всех страницах присутствуют новая шапка и меню, страницы ошибки нет;
- desktop `1440px`:
  - header: `x=150`, `y=30`, ширина `1140`, высота `80`;
  - меню: высота `47`;
  - баннер: `1140×291`;
  - плашки: высота блока `125`;
- mobile `390px`:
  - горизонтального переполнения страницы нет (`scrollWidth = 390`);
  - меню прокручивается горизонтально;
  - баннер масштабируется пропорционально (`370×118`);
  - плашки прокручиваются горизонтально;
- placeholders в нижних секциях остались (не исправлялись):
  `[+image_html+]`, `[+link_html+]`, `[+source_html+]`, `[+items+]`,
  `[+button_html+]`;
- Apache error log не менялся с `2026-12-28 20:18:29 UTC`;
- в `core/storage` нет файлов не от `www-data`;
- после очистки кэша новых ошибок в `evo_event_log` нет (`max id = 32`).

### Примечание по логам

Во время проверки в `evo_event_log` появились записи 31–32 со старой
несвязанной ошибкой:

```text
The "/var/www/html/core/storage//sessions" directory does not exist.
```

Она возникала при сборке мусора file-session и случайно отдавала страницу
`Error`. Каталог `core/storage/sessions` отсутствовал. Он создан от
`www-data:www-data` (`775`). После этого новых записей в `evo_event_log` нет.
Каталог находится в `core/storage` и не попадает в git.

## Скриншоты

- `docs/screenshots/comparison/local-header-1440.png`;
- `docs/screenshots/comparison/local-header-390.png`;
- `docs/screenshots/comparison/local-header-1440-full.png`;
- `docs/screenshots/comparison/local-header-390-full.png`.

## Файлы, добавленные/изменённые в git

```text
M  src/assets/templates/pagebuilder/pagebuilder.css
?? src/assets/plugins/pagebuilder/config/home_banner.php
?? src/assets/plugins/pagebuilder/config/section_tiles.php
?? src/assets/templates/original/images/banner.jpg
?? src/assets/templates/original/images/lenta.png
?? src/assets/templates/original/images/ico1.png … ico7.png
?? src/assets/templates/pagebuilder/blocks/home_banner.tpl
?? src/assets/templates/pagebuilder/blocks/section_tiles.tpl
?? src/assets/templates/pagebuilder/blocks/section_tiles_item.tpl
?? docs/screenshots/comparison/
?? HOMEPAGE_TOP_ALIGNMENT.md
```

Commit/push не выполнялись.
