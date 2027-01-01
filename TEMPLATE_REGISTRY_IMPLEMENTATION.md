# Evocms Template Registry

Статус: внедрено в целевую Evolution CMS CE 3.1.31  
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
- добавлен custom service provider;
- добавлен project config `core/custom/config/template-registry.php`.

Ядро Evolution CMS, PHP и существующие Composer dependencies не изменялись.

## Установленные части

- service provider `EvocmsTemplateRegistryServiceProvider`;
- Artisan-команды `template-registry:*`;
- manager module `Template Registry API`;
- route bridge `core/custom/routes.php`;
- plugin `Template Registry Auto Generate`, установленный выключенным;
- генерация реестра шаблонов в:

```text
src/core/custom/packages/Main/generated/registry/
```

Созданы:

- `templates.generated.json`;
- `templates.generated.php`;
- `templates.generated.md`.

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
- root сайта отвечает HTTP 200;
- PHP lint пакета: 43 файла, 0 ошибок;
- старая установка и база `evo_km` не затрагивались;
- backup перед изменениями:

```text
C:\Temp\opencode\template-registry-backup-20261228-233740
```

## Ограничение текущего проекта

Текущие шаблоны сайта используют классические Evolution CMS templates и
PageBuilder, а не Blade controllers/views. Поэтому сгенерированный registry
показывает `missing_controller` и `missing_view` для этих шаблонов. Это
диагностические предупреждения registry, а не ошибка frontend-рендера.
