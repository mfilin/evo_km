# Evocms Template Registry

Статус: внедрено в целевую Evolution CMS CE 3.1.31; реестр перегенерирован
01.01.2027.  
База: `evo_km_ce31`  
Источник: `https://github.com/wrkandreev/evocms-template-registry`  
Commit: `63ddc01ae5f173757af8c79c2a5ea0c348e2da9b`

## Что внедрено

Репозиторий представляет собой пакет для Evolution CMS, а не визуальную тему.
Он добавлен в проект как vendor-пакет:

```text
src/core/vendor/wrkandreev/evocms-template-registry/
```

Поскольку для проекта ранее зафиксирован запрет на Composer и обновление
зависимостей, пакет подключён без Composer install/update:

- исходники пакета скопированы из зафиксированного commit;
- добавлена ручная PSR-4-регистрация в Composer autoload-файлах;
- добавлен custom service provider
  `src/core/custom/config/app/providers/EvocmsTemplateRegistryServiceProvider.php`;
- добавлен project config `src/core/custom/config/template-registry.php`.

Ядро Evolution CMS, PHP и существующие Composer dependencies не изменялись.

## Установленные части

- service provider `EvocmsTemplateRegistryServiceProvider`;
- Artisan-команды `template-registry:*`;
- manager module `Template Registry API`;
- route bridge `src/core/custom/routes.php`;
- plugin `Template Registry Auto Generate`, установленный выключенным;
- генерация реестра шаблонов в:

```text
src/core/custom/packages/Main/generated/registry/
```

Созданы:

- `templates.generated.json`;
- `templates.generated.php`;
- `templates.generated.md`.

## Актуальный снимок реестра

Команда:

```bash
php artisan template-registry:generate --format=all
```

выполнена успешно. `generated_at`: `2027-01-01T17:56:56+02:00`.

Сводка:

- `templates_total`: 6;
- `missing_controllers`: 2;
- `missing_views`: 2;
- `placeholder_views`: 0;
- `total_tvs_links`: 0;
- `unique_tvs`: 0;
- `client_settings_exists`: `false`;
- `multitv_installed`: `false`;
- `custom_tv_select_installed`: `false`;
- `templatesedit_installed`: `false`;
- `pagebuilder_installed`: `true`;
- `blang_installed`: `false`.

| template id | alias | controller | view | flags |
|---:|---|---|---|---|
| 1 |  | `EvolutionCMS\Main\Controllers\Controller` | `views/.blade.php` | `missing_controller`, `missing_view` |
| 2 | `home` | `EvolutionCMS\Main\Controllers\HomeController` | `views/home.blade.php` | — |
| 3 | `service` | `EvolutionCMS\Main\Controllers\ServiceController` | `views/service.blade.php` | — |
| 4 | `company` | `EvolutionCMS\Main\Controllers\CompanyController` | `views/company.blade.php` | — |
| 5 | `contacts` | `EvolutionCMS\Main\Controllers\ContactsController` | `views/contacts.blade.php` | — |
| 6 | `service-pricing` | `EvolutionCMS\Main\Controllers\ServicePricingController` | `views/service_pricing.blade.php` | `missing_controller`, `missing_view` |

Для `home`, `service`, `company`, `contacts` Registry не показывает
`missing_*`: файлы Controller и View существуют. `service-pricing` оставлен
классическим шаблоном, поэтому его `missing_*` ожидаемы. Диагностика
`missing_*` для template id 1 (`Minimal Template`) также ожидаема.

## Важное ограничение диагностики Registry

Registry проверяет **наличие файлов по конвенции** (`controller.source =
convention`, `view.source = convention`). Он не проверяет runtime-подключение
Controller в CMS.

Фактическая приёмка 01.01.2027 выявила два расхождения, которые Registry не
отражал; они исправлены 01.01.2027:

1. `evo_site_templates.templatecontroller` у шаблонов 2–6 был пуст, поэтому
   `TemplateProcessor` не создавал Controller и логировал
   `EvolutionCMS\Main\Controllers\BaseController not exists!`, а рендерил view
   напрямую. Теперь для шаблонов 2–5 заполнены `HomeController`,
   `ServiceController`, `CompanyController`, `ContactsController`; свежий GET
   `/` новых ошибок не пишет.
2. PSR-4 namespace `EvolutionCMS\Main\` не был зарегистрирован в autoload,
   поэтому `class_exists()` для всех четырёх Controllers возвращал `false`.
   Добавлен `src/core/custom/composer.json`, выполнен
   `composer dump-autoload`; теперь `class_exists()` возвращает `true` для
   всех четырёх Controllers.

Подробности и ограничения live-проверки:
`CONTROLLER_VIEW_IMPLEMENTATION.md`.

## Безопасность

- API включён, но требует manager access;
- write API выключен;
- access token не задан;
- публичный запрос `/api/template-registry` ожидаемо возвращает HTTP 403
  (`No manager access.`);
- автогенератор установлен выключенным, чтобы не менять реестр при каждой
  операции в Manager без отдельного решения.

## Проверки

- Artisan-команды обнаружены в `php artisan list`;
- `template-registry:generate --format=all` выполнена успешно;
- Registry не содержит дубликатов alias среди шаблонов;
- root сайта отвечает HTTP 200;
- PHP lint пакета: 43 файла, 0 ошибок;
- старая установка и база `evo_km` не затрагивались;
- backup перед изменениями:

```text
C:\Temp\opencode\template-registry-backup-20261228-233740
```
