# Спецификация PageBuilder — версия 1.1

## Статус

PageBuilder принят владельцем проекта и установлен в текущую тестовую
установку Evolution CMS CE 3.1.31 в версии **1.3.11**. Документ описывает
фактическую конфигурацию блоков и renderer.

## Принципы

- PageBuilder управляет композицией страниц, а не является хранилищем
  самостоятельных сущностей.
- Блоки принадлежат конкретному ресурсу.
- Повторяющиеся элементы находятся внутри блока, а не в отдельных
  технических ресурсах.
- Выбор страницы, товара, категории или изображения делается штатным
  контролом, не ручным вводом ID и не JSON.
- Блоки ограничиваются нужными шаблонами.
- HTML находится в файловом представлении.
- Не создавать отдельный блок для каждого визуального оттенка одной секции.
- Характеристики товара не являются PageBuilder-блоками: они хранятся в
  TV/структурированных полях ресурса товара.

## Блоки

| Блок | Назначение | Поля | Повторное использование |
|---|---|---|---|
| `hero` | Первый экран услуги/раздела | `eyebrow`, `title`, `text`, `image`, `image_alt`, `primary_link`, `secondary_link`, `theme` | Главная, услуги, каталоги |
| `text` | Произвольная текстовая секция | `title`, `body`, `anchor`, `width` | Любая контентная страница |
| `text_image` | Текст рядом с изображением | `title`, `body`, `image`, `alt`, `image_position`, `link` | Услуги и О компании |
| `service_cards` | Подборка услуг | `title`, repeat `items`: `resource`, `image`, `short`, `link_label` | Главная, ИТ-аутсорсинг |
| `advantages` | Преимущества | `title`, repeat `items`: `icon`, `title`, `text` | Главная, услуги |
| `gallery` | Фотографии работ | `title`, `source`/resource selection, repeat `items`: `image`, `alt`, `caption`, `link` | Услуги и галереи |
| `price_table` | Небольшой прайс | `title`, `note`, `columns`, repeat `rows`: `name`, `description`, `unit`, `price` | Услуги и прайсы |
| `news` | Лента новостей | `title`, `source_resource`, `limit`, `show_date`, `show_image` | Главная, услуги |
| `faq` | Вопросы и ответы | `title`, repeat `items`: `question`, `answer`, `open_first` | Услуги, 1С |
| `contact_form` | Форма обращения | `title`, `form_id`, `intro`, `success_text`, `recipient_key` | Контакты, услуги |
| `cta` | Призыв к действию | `title`, `text`, `button_label`, `button_link`, `theme` | Любая услуга |

## Ограничения блоков

- `catalog.source_resource` выбирает реальный каталог/категорию, не копирует
  товары в PageBuilder.
- `news.source_resource` выбирает раздел новостей, не хранит дубли заголовков.
- `gallery.source` выбирает реальную галерею, если она имеет собственный
  жизненный цикл; одиночные изображения могут быть повтором блока.
- `price_table` подходит для небольших фиксированных таблиц. Большой
  видеопрайс должен иметь отдельную модель данных или ресурсные строки.
- `contact_form.form_id` ссылается на файловую конфигурацию формы, а не на
  произвольный PHP-код в поле.
- `service_cards.resource`, `catalog.source_resource`,
  `news.source_resource` и `gallery.source` выбирают существующие ресурсы.
  Товар, новость, услуга, категория и галерея не дублируются в содержимом
  блока.

## Предлагаемая доступность

| Шаблон ресурса | Разрешённые блоки |
|---|---|
| `home` | hero, service_cards, advantages, news, gallery, cta |
| `service` | hero, text, text_image, advantages, faq, gallery, contact_form, cta |
| `service-pricing` | hero, text, price_table, advantages, contact_form, cta |
| `company` | hero, text, text_image, advantages, gallery, cta |
| `contacts` | text, contact_form, gallery/схема, cta |

## Проверки до приёмки

После появления PageBuilder нужно проверить создание, перемещение, удаление,
повтор, richtext, выбор ресурса/изображения, alt, пустые поля, сохранение
после повторного открытия и вывод на мобильном экране. Конфигурацию нельзя
считать готовой только по наличию формы в админке.

## Фактическая реализация CE 3.1.31

- Конфигурации блоков: `src/assets/plugins/pagebuilder/config/*.php`.
- Файловые шаблоны разметки: `src/assets/templates/pagebuilder/blocks/*.tpl`.
- Адаптивная CSS-основа: `src/assets/templates/pagebuilder/pagebuilder.css`.
- Выбор ресурсов выполняется штатным dropdown с `@SELECT`, изображения —
  штатным PageBuilder image field.
- Повторяемые элементы реализованы через PageBuilder `group`; ручной JSON и
  ручной ввод ID ресурсов не используются.
- `catalog` намеренно не реализован.
- `price_table` доступен только шаблону `service-pricing` (ID 6).
- Новости подготавливаются native snippet `PageBuilderNewsPrepare`;
  DocLister не устанавливался.
- URL выбранных ресурсов подготавливает native snippet
  `PageBuilderLinksPrepare`.
- Вызовы chunks используют синтаксис CE 3: `{{chunk_name}}`.

## История решения

| Дата | Решение | Статус |
|---|---|---|
| 28.12.2026 | Сохранить набор блоков и использовать PageBuilder для композиции, не для товаров и других сущностей | Согласовано владельцем |
| 28.12.2026 | Проверена согласованность правил PageBuilder с моделью ресурсов, товаров и категорий | Зафиксировано |

