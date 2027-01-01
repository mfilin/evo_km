# Compatibility Spike: Evolution CMS 3.5.13

Дата исследования: **28.12.2026**  
Целевая среда: **Evolution CMS 3.5.13, PHP 8.4.29, Composer 2.11.4,
Docker Desktop / Windows 11**.

## 1. Резюме

Исследование выполнено по локальным Composer-файлам и публичным источникам:
официальным GitHub-репозиториям, GitHub API releases/tags/commits, Packagist и
документации Evolution CMS.

В текущем `src/core/composer.json` исследуемые дополнения не заявлены. В
`src/core/composer.lock` записи для PageBuilder, DocLister, DLMenu,
FormLister, ClientSettings и sGallery не обнаружены. Установка и runtime-тесты
не выполнялись.

| Дополнение | Последняя найденная версия | Итоговый статус |
|---|---|---|
| PageBuilder | tag `v1.3.11`, 05.03.2020 | Условно совместимо — требуется тестирование |
| DocLister | `2.5.2.4`, 21.12.2020 | Совместимость не подтверждена |
| DLMenu | Отдельная актуальная версия не подтверждена | Совместимость не подтверждена |
| FormLister | `1.12.1.1`, 08.12.2020 | Условно совместимо — требуется тестирование |
| ClientSettings | tag `v2.2.0`, 29.04.2023 | Условно совместимо — требуется тестирование |
| Gallery / sGallery | `v1.9.0`, 23.11.2026 | Условно совместимо — требуется тестирование |

Ни для одного дополнения, кроме заявленных Composer constraints sGallery,
нет полной независимой матрицы, подтверждающей работу именно на Evolution
CMS 3.5.13 и PHP 8.4.29. Поэтому статус «Совместимо — подтверждено» не
присвоен.

## 2. Локальное состояние проекта

### Подтверждённые факты

- `src/core/composer.json` содержит Evolution CMS `3.5.13` и требование PHP
  `^8.3`; PHP 8.4.29 удовлетворяет этому ограничению.
- В direct requirements отсутствуют все шесть исследуемых дополнений.
- В `src/core/composer.lock` отсутствуют пакеты с именами, относящимися к
  PageBuilder, DocLister, DLMenu, FormLister, ClientSettings или sGallery.
- Core использует Laravel 12 components и собственный механизм установки
  пакетов через `php core/artisan package:installrequire`.
- `src/core/composer.json` использует Composer merge-plugin для
  `custom/composer.json`; это инфраструктурный механизм CMS, но он не
  подтверждает совместимость конкретного дополнения.

### Ограничение проверки

На этом этапе не запускались Composer-команды, установка пакетов, миграции,
Artisan package installer, runtime smoke tests или тесты Manager. Отсутствие
пакета в lock-файле подтверждает только его отсутствие в текущем lock-файле,
но не качество самого пакета.

---

## 3. PageBuilder

### 1. Назначение

PageBuilder — дополнение для создания редактируемых блоков/контейнеров
страницы с определёнными полями и шаблонами вывода. Оно соответствует
архитектурному требованию управлять композицией страниц через Manager.

### 2. Источник и ссылка на репозиторий

- Repository: [evocms-community/pagebuilder](https://github.com/evocms-community/pagebuilder)
- Документация: [EvoDOC PageBuilder](https://docs.evo.im/en/04_extras/pagebuilder.html)

### 3. Последняя версия и дата релиза

- Последний найденный tag: `v1.3.11`.
- Commit tag: `3253f050cea8c2c4933f9219484b52fd8f2f93a4`.
- Дата commit/tag: **05.03.2020**.
- Последний GitHub Release: `v1.3.0`, **22.02.2018**.
- Последний push в repository API: **23.08.2024**.
- Repository не archived, но активность по сравнению с текущей CMS
  ограничена.

### 4. Требования и зависимости

- README заявляет PHP `>=5.6`.
- В репозитории не найден `composer.json`; структура содержит `assets`,
  `install` и `manager`.
- Документация описывает установку как CMS/Extras-пакет, а не как
  самостоятельную Composer-библиотеку.
- Явная зависимость от конкретной версии Evolution CMS в README/release
  metadata не указана.
- Полный список runtime-зависимостей не зафиксирован в Composer metadata.

### 5. Совместимость с Evolution CMS 3.5.13

**Совместимость не подтверждена.**

Репозиторий является дополнением для Evolution CMS, но опубликованные
версии относятся к старой ветке Evolution и не содержат явного требования
или тестовой матрицы для CMS 3.5.13 с Laravel 12 components.

### 6. Совместимость с PHP 8.4.29

**Совместимость не подтверждена.**

Минимум `>=5.6` не является доказательством работы на PHP 8.4.29. Отдельная
проверка deprecated/removed PHP APIs и Manager lifecycle отсутствует.

### 7. Известные проблемы и ограничения

- Последний tag старый; modern Evolution/PHP 8.4 compatibility не заявлена.
- Нет Composer metadata с точными constraints.
- Пакет изменяет Manager, plugin/snippet и install assets, поэтому возможны
  конфликты с текущей архитектурой Manager.
- Формат PageBuilder-конфигураций и renderer нужно проверять на выбранной
  версии, а не считать совместимым по документации.

### 8. Альтернативы

- Нативные ресурсы + TV + файловые Blade/HTML views для небольшого числа
  страниц.
- Собственный минимальный блоковый слой в прикладном пакете после отдельного
  проектного решения.
- Другой актуальный PageBuilder-пакет только после проверки его источника и
  лицензии.

### 9. Итоговый статус

**Условно совместимо — требуется тестирование.**  
Пилот допустим только на staging-копии, зафиксировав tag `v1.3.11` или
другой согласованный commit. На production устанавливать без smoke test
нельзя.

---

## 4. DocLister

### 1. Назначение

DocLister — snippet/package для выборки и вывода ресурсов и данных по
параметрам сортировки, фильтрации, пагинации и шаблонам. DLMenu исторически
использует DocLister как базу.

### 2. Источник и ссылка на репозиторий

- Repository: [evolution-cms-extras/DocLister](https://github.com/evolution-cms-extras/DocLister)
- Upstream указан в metadata: [Pathologic/DocLister](https://github.com/Pathologic/DocLister)
- Packagist: [evolution-cms-extras/doclister](https://packagist.org/packages/evolution-cms-extras/doclister)
- Документация: [EvoDOC DocLister](https://docs.evo.im/en/04_extras/doclister/10_features.html)

### 3. Последняя версия и дата релиза

- Последний найденный release/tag: `2.5.2.4`.
- Дата release: **21.12.2020**.
- Commit: `1e8cba23b435edbc64dd80b24c9b796f806ff15a`.
- Packagist также показывает `dev-master`, связанный с веткой/tag
  `2.5.2.4`; дата публикации metadata — **22.08.2025**. Это дата
  публикации metadata, а не новый исходный релиз.
- Repository содержит старый кодовый baseline; полноценная современная
  PHP 8.4 release matrix не обнаружена.

### 4. Требования и зависимости

Composer metadata `2.5.2.4`:

- type: `evolutioncms-snippet`;
- PSR-4 `EvolutionCMS\DocLister\`;
- Laravel provider `EvolutionCMS\DocLister\DocListerServiceProvider`;
- runtime `require` в опубликованном metadata не содержит явного PHP или
  Evolution CMS constraint;
- `require-dev`: PHPUnit `4.2.*`,
  `agelxnash/modx-evo-database 1.4.*`.

Отсутствие runtime constraints не означает поддержку PHP 8.4.

### 5. Совместимость с Evolution CMS 3.5.13

**Совместимость не подтверждена.**

Формат package/provider ориентирован на Evolution CMS, но точная поддержка
3.5.13 и взаимодействие с текущим Laravel 12 core не заявлены. Для проекта
критичен benchmark на каталоге из 581 позиции.

### 6. Совместимость с PHP 8.4.29

**Совместимость не подтверждена.**

Runtime PHP constraint отсутствует, а `require-dev` использует PHPUnit 4.2,
что не является доказательством PHP 8.4 compatibility. Нужна проверка
deprecated APIs, SQL, TV joins, pagination и error handling.

### 7. Известные проблемы и ограничения

- Последний релиз старый.
- DLMenu и FormLister зависят от его поведения/интеграции.
- Старые тестовые зависимости не описывают текущий PHP.
- Возможны дополнительные SQL-запросы при TV-фильтрации.
- Для каталога нельзя принимать DocLister без измерения времени, SQL count,
  memory usage и корректности фильтров/пагинации.

### 8. Альтернативы

- Нативная выборка через модели Evolution CMS и один согласованный
  application service.
- Собственный read-model/index только после benchmark и при сохранении
  Resource как источника истины.
- Для меню — штатная выборка дерева ресурсов или другой проверенный
  menu-renderer.

### 9. Итоговый статус

**Совместимость не подтверждена.**  
Использовать в архитектуре можно только как кандидат на изолированный spike;
не считать базовым production-зависимым пакетом до тестирования.

---

## 5. DLMenu

### 1. Назначение

DLMenu — DocLister-based replacement для Wayfinder, предназначенный для
вывода многоуровневого меню из дерева документов, включая шаблоны, уровни,
активные ветки и подготовку данных.

### 2. Источник и ссылка на репозиторий

- Документация: [EvoDOC DLMenu](https://docs.evo.im/en/04_extras/dlmenu.html)
- Catalog: [Evolution CMS Extras](https://extras.evolution-cms.com/packages.html)
- Документированная связь: DLMenu использует параметры/механику DocLister.

Отдельный современный официальный GitHub repository или независимый
Packagist package для DLMenu в ходе исследования не подтверждён. В
рассмотренных источниках DLMenu выступает как часть экосистемы DocLister,
а не как самостоятельная современная Composer-библиотека.

### 3. Последняя версия и дата релиза

**Не подтверждены.** Публичный источник с однозначным актуальным tag/release
для самостоятельного DLMenu не найден.

### 4. Требования и зависимости

- Функциональная зависимость от DocLister подтверждается документацией.
- Точные Composer constraints, PHP requirement и Evolution CMS requirement
  для самостоятельного DLMenu не подтверждены.
- Способ установки отдельным Composer-пакетом не подтверждён.

### 5. Совместимость с Evolution CMS 3.5.13

**Совместимость не подтверждена.**

Наличие страницы в EvoDOC описывает назначение, но не гарантирует работу
реализации с CMS 3.5.13.

### 6. Совместимость с PHP 8.4.29

**Совместимость не подтверждена.** Отдельной PHP 8.4 matrix и современного
release artifact не найдено.

### 7. Известные проблемы и ограничения

- Нельзя оценивать DLMenu отдельно от выбранной версии DocLister.
- Не подтверждён самостоятельный канал версионирования.
- Использование старого snippet может привести к проблемам с modern
  parser/provider lifecycle и производительностью меню.

### 8. Альтернативы

- Нативное получение дерева ресурсов через модели Evolution CMS.
- Рендеринг меню в Blade/file views.
- Использование DocLister только после подтверждения его совместимости, если
  DLMenu поставляется в том же artifact и покрывается теми же тестами.

### 9. Итоговый статус

**Совместимость не подтверждена.**  
Не выбирать DLMenu как отдельную зависимость. Сначала подтвердить DocLister
и способ поставки конкретного artifact.

---

## 6. FormLister

### 1. Назначение

FormLister — processor для форм с controller lifecycle, фильтрацией,
валидацией, captcha/правилами и отправкой e-mail. Он может быть полезен для
контактных форм, но сам по себе не является моделью заявки каталога.

### 2. Источник и ссылка на репозиторий

- Repository: [evolution-cms-extras/FormLister](https://github.com/evolution-cms-extras/FormLister)
- Upstream указан в metadata: [Pathologic/FormLister](https://github.com/Pathologic/FormLister)
- Packagist: [evolution-cms-extras/formlister](https://packagist.org/packages/evolution-cms-extras/formlister)
- Документация: [EvoDOC FormLister](https://docs.evo.im/en/04_extras/formlister.html)

### 3. Последняя версия и дата релиза

- Последний release/tag: `1.12.1.1`.
- Дата release: **08.12.2020**.
- Commit: `8934b849cfe3ec2cf297e895231f06a31251d81a`.
- Packagist metadata опубликовано **09.09.2025**, но это не новый исходный
  release.
- Upstream `Pathologic/FormLister` продолжает иметь commits в 2026 году, но
  это не совпадает автоматически с опубликованным package
  `evolution-cms-extras/FormLister`.

### 4. Требования и зависимости

Composer metadata `1.12.1.1`:

- type: library;
- runtime dependency: `evolution-cms-extras/doclister: *`;
- PSR-4 `EvolutionCMS\FormLister\`;
- Laravel provider `EvolutionCMS\FormLister\FormListerServiceProvider`;
- assets публикуются через package extra;
- PHP constraint в metadata отсутствует.

Следовательно, FormLister наследует неопределённость совместимости
DocLister и не имеет зафиксированной PHP 8.4 matrix.

### 5. Совместимость с Evolution CMS 3.5.13

**Совместимость не подтверждена.**

Пакет создан для Evolution CMS, но release 1.12.1.1 старый и не содержит
явного constraint на 3.5.13. Не подтверждены текущий manager lifecycle,
CSRF integration и работа provider/assets с core 3.5.13.

### 6. Совместимость с PHP 8.4.29

**Совместимость не подтверждена.**

PHP requirement отсутствует. Старый release и зависимость на старый
DocLister требуют отдельной проверки на PHP 8.4.

### 7. Известные проблемы и ограничения

- Транзитивная зависимость от DocLister с wildcard `*`.
- Старая опубликованная версия.
- FormLister обрабатывает форму и уведомление, но не задаёт автоматически
  требуемые проектом сущности заявки, позиции, snapshots, статусы и историю.
- Нужно отдельно проверить CSRF, captcha/anti-spam, mail transport,
  validation и обработку ошибок.

### 8. Альтернативы

- Собственный узкий controller/service на штатных Laravel 12 components.
- Штатные CMS/HTTP validation mechanisms с отдельным persistence layer.
- FormLister можно оставить только для простых контактных форм, если его
  staging-проверка пройдёт; заявки каталога проектировать отдельно.

### 9. Итоговый статус

**Условно совместимо — требуется тестирование.**  
Кандидат для форм, но не готовая реализация заявок. Пилотировать только
вместе с выбранной версией DocLister.

---

## 7. ClientSettings

### 1. Назначение

ClientSettings — Manager module для создания и редактирования набора
пользовательских/сайтовых настроек. В проекте рассматривается как единый
источник общих контактов, e-mail и других Settings.

### 2. Источник и ссылка на репозиторий

- Repository: [evocms-community/clientsettings](https://github.com/evocms-community/clientsettings)
- Документация: [EvoDOC ClientSettings](https://docs.evo.im/en/04_extras/clientsettings.html)

### 3. Последняя версия и дата релиза

- Последний найденный tag: `v2.2.0`.
- Commit: `1aedd88e66b258f3b05549ed7f865fc2b89d7254`.
- Дата tag/commit: **29.04.2023**.
- Последний commit repository API: **04.11.2026** (`v2.2.0` не заменён новым
  tag).
- GitHub release metadata не содержит отдельного latest release.
- Repository не archived; в 2026 году были изменения в master.

### 4. Требования и зависимости

README заявляет:

- PHP `>=5.6`;
- Evolution CMS `>=1.4.35`.

Репозиторий не содержит `composer.json`; структура — классический Extras
module/plugin с `assets` и `install`. README требует переименовать sample
configuration files в рабочие configuration files.

Точные runtime dependencies и Composer installation contract для текущего
Evolution CMS 3.5.13 не зафиксированы.

### 5. Совместимость с Evolution CMS 3.5.13

**Совместимость не подтверждена.**

Широкое требование `EVO >=1.4.35` не является доказательством работы с
веткой 3.5.13, Manager UI и текущим package lifecycle. Нужен тест установки,
конфигурации и прав Manager.

### 6. Совместимость с PHP 8.4.29

**Совместимость не подтверждена.**

README указывает только нижнюю границу PHP 5.6. Это не описывает PHP 8.4
deprecated behavior и не заменяет runtime test.

### 7. Известные проблемы и ограничения

- Не Composer-native package в текущем источнике.
- Конфигурация требует файловых `.php` overrides/sample files.
- Нужно проверить, как module/plugin регистрируется в Evolution CMS 3.5.13,
  какие права нужны и как обновляются конфигурации.
- Нельзя объявлять ClientSettings совместимым только по наличию страницы
  EvoDOC.

### 8. Альтернативы

- Штатные CMS settings/config mechanism текущей версии.
- Site-specific settings service в `core/custom` после отдельного проектного
  решения.
- Простые неизменяемые deployment settings через environment/config, если
  они не должны редактироваться контент-менеджером.

### 9. Итоговый статус

**Условно совместимо — требуется тестирование.**  
Кандидат на staging-проверку Manager, но не подтверждённая зависимость.

---

## 8. Gallery / sGallery

### 1. Назначение

sGallery — plugin для прикрепления изображений и YouTube-видео к ресурсам
Evolution CMS, управления галереями и генерации производных изображений.

Вариант «Gallery» без конкретного пакета в публичных источниках не является
однозначной зависимостью. Поэтому ниже оценён конкретный пакет sGallery и
отдельно зафиксирована альтернатива Media Manager + TV.

### 2. Источник и ссылка на репозиторий

- Repository: [Seiger/sGallery](https://github.com/Seiger/sGallery)
- Packagist: [seiger/sgallery](https://packagist.org/packages/seiger/sgallery)
- Project page: [seiger.github.io/sGallery](https://seiger.github.io/sGallery/)

### 3. Последняя версия и дата релиза

- Последний release: `v1.9.0`.
- Дата публикации: **23.11.2026**.
- Commit: `8af92f5b0fc061456017e06853e324b58c0d867f`.
- Последний push repository API: **23.12.2026**.
- Repository активен, не archived; последняя ветка по API — `2.x`.

Важно: Packagist показывает:

- `v1.9.0` как стабильную ветку 1.x;
- `2.x-dev` как development line с другими constraints.

Для CMS 3.5.13 нельзя автоматически выбирать `2.x-dev`.

### 4. Требования и зависимости

Для `v1.9.0` Packagist указывает:

- PHP `^8.4`;
- `evolution-cms/evolution: ^3.5`;
- Laravel providers `sGalleryServiceProvider` и
  `ThumbServiceProvider`;
- optional `ext-exif`;
- optional `seiger/stask` для фоновой оптимизации изображений.

Packagist также указывает для более новых development branches:

- `2.x-dev`: PHP `^8.4`, Evolution CMS `^3.6`;
- `1.x-dev`: PHP `^8.4`, Evolution CMS `^3.5`.

Это ещё одна причина фиксировать стабильный tag, а не development branch.

### 5. Совместимость с Evolution CMS 3.5.13

**Условно совместимо — требуется тестирование.**

Это единственное исследованное дополнение с явным Composer constraint
`evolution-cms/evolution: ^3.5`, который включает 3.5.13. Однако это
constraint производителя пакета, а не доказательство интеграции именно с
текущей установленной сборкой. Нужны install smoke test, migrations,
Manager permissions, media paths и upgrade/repeat-migration test.

### 6. Совместимость с PHP 8.4.29

**Условно совместимо — требуется тестирование.**

`v1.9.0` явно требует PHP `^8.4`; PHP 8.4.29 удовлетворяет constraint.
Release notes указывают тестирование fresh installations на PHP 8.6 и native
GD/Imagick pipeline. Это подтверждает заявленный диапазон лучше, чем у
остальных кандидатов, но не заменяет тест на проекте.

### 7. Известные проблемы и ограничения

- `2.x-dev` требует Evolution CMS `^3.6` и не подходит как default для
  CMS 3.5.13.
- Для `v1.9.0` требуется проверить package migrations и повторный запуск.
- Опциональный `seiger/stask` добавляет отдельный runtime/heartbeat/runner
  контур; для базовой галереи его не следует включать без необходимости.
- Нужно проверить перенос существующих изображений, alt, подписи,
  thumbnails, права доступа и размер производных файлов.
- Прямого подтверждения на этой конкретной установке не было, потому статус
  не «Совместимо — подтверждено».

### 8. Альтернативы

- Нативный Media Manager + TV/структурированные поля ресурса.
- Файловая галерея с явными image/alt/caption fields без отдельного package.
- sGallery v1.9.0 как предпочтительный внешний кандидат после staging
  smoke test.

### 9. Итоговый статус

**Условно совместимо — требуется тестирование.**  
Наиболее сильный кандидат spike: `seiger/sgallery:v1.9.0` по заявленным
constraints, но не `2.x-dev`.

---

## 9. Сводная оценка рисков

| Дополнение | Состояние источника | PHP 8.4 | Evo 3.5.13 | Основной риск |
|---|---|---|---|---|
| PageBuilder | Последний tag 2020, repo push 2024 | Не подтверждено | Не подтверждено | Старый Manager/plugin code и отсутствие Composer metadata |
| DocLister | Release 2020 | Не подтверждено | Не подтверждено | Старый runtime/test baseline, неизвестная производительность |
| DLMenu | Отдельный release не найден | Не подтверждено | Не подтверждено | Зависимость от неподтверждённого DocLister |
| FormLister | Release 2020, upstream активнее fork | Не подтверждено | Не подтверждено | Wildcard dependency на DocLister и отсутствие PHP constraint |
| ClientSettings | Tag 2023, repo changes 2026 | Не подтверждено | Не подтверждено | Legacy module installation/configuration contract |
| sGallery 1.9.0 | Release 2026, repo активен | Заявлено `^8.4` | Заявлено `^3.5` | Нужно подтвердить migrations, Manager и файлы на конкретной сборке |

## 10. Рекомендации по дальнейшим действиям

1. **Не менять production и текущий проект.** Создать disposable/staging
   копию только после отдельного разрешения.
2. Зафиксировать выбранные artifacts:
   - PageBuilder — конкретный tag/commit, не плавающая ветка;
   - DocLister — `2.5.2.4` только как кандидат на тест;
   - FormLister — `1.12.1.1` только вместе с выбранным DocLister;
   - ClientSettings — `v2.2.0` только после проверки классического
     installation flow;
   - sGallery — `v1.9.0`, не `2.x-dev`;
   - DLMenu — не выбирать отдельно до выяснения artifact и зависимости.
3. Проверить пакеты штатным Evolution CMS installer flow из `core/`,
   используя предусмотренный проектом `package:installrequire`, а не прямой
   `composer require`. Это рекомендация для следующего этапа, не выполненная
   команда.
4. Для каждого пакета выполнить:
   - dry-run/проверку metadata;
   - чистую установку на staging;
   - проверку PHP 8.4.29 и Evolution CMS 3.5.13;
   - Manager permissions и cache;
   - provider/assets;
   - migrations и повторный запуск;
   - uninstall/rollback на копии.
5. Для DocLister/DLMenu провести benchmark:
   - каталог 581 товара;
   - фильтры и сортировка;
   - пагинация 10/20/50/100;
   - число SQL queries, latency и memory.
6. Для FormLister отдельно проверить CSRF, validation, captcha/anti-spam,
   mail transport и ошибки; persistence заявки не считать функцией FormLister
   по умолчанию.
7. Для sGallery отдельно проверить права Manager, alt/caption,
   thumbnails/WebP, migration/repeat migration и media paths.
8. Если старые list/form packages не проходят spike, использовать native
   Evolution/Laravel implementation для конкретной ответственности, не
   создавая необоснованный общий replacement до benchmark.

## 11. Источники исследования

- Локально:
  - `src/core/composer.json`;
  - `src/core/composer.lock`;
  - `src/AGENTS.md`.
- Evolution CMS:
  - [Evolution CMS documentation](https://docs.evo.im);
  - [Evolution CMS package installation guidance](https://github.com/evolution-cms/evolution/blob/3.5.x/AGENTS.md).
- PageBuilder:
  - [repository](https://github.com/evocms-community/pagebuilder);
  - [tags](https://github.com/evocms-community/pagebuilder/tags);
  - [EvoDOC](https://docs.evo.im/en/04_extras/pagebuilder.html).
- DocLister:
  - [repository](https://github.com/evolution-cms-extras/DocLister);
  - [Packagist](https://packagist.org/packages/evolution-cms-extras/doclister);
  - [EvoDOC](https://docs.evo.im/en/04_extras/doclister/10_features.html).
- DLMenu:
  - [EvoDOC](https://docs.evo.im/en/04_extras/dlmenu.html);
  - [Extras catalog](https://extras.evolution-cms.com/packages.html).
- FormLister:
  - [repository](https://github.com/evolution-cms-extras/FormLister);
  - [Packagist](https://packagist.org/packages/evolution-cms-extras/formlister);
  - [EvoDOC](https://docs.evo.im/en/04_extras/formlister.html).
- ClientSettings:
  - [repository](https://github.com/evocms-community/clientsettings);
  - [EvoDOC](https://docs.evo.im/en/04_extras/clientsettings.html).
- sGallery:
  - [repository](https://github.com/Seiger/sGallery);
  - [Packagist](https://packagist.org/packages/seiger/sgallery);
  - [release v1.9.0](https://github.com/Seiger/sGallery/releases/tag/v1.9.0).

## 12. Ограничения и статус решения

Этот отчёт — исследование, а не разрешение на установку. Решение о выборе
или установке дополнений не принималось. До отдельного согласования владельца
запрещены Composer changes, package installation, database migrations,
изменение PHP/конфигурации/Docker и любые изменения runtime проекта.
