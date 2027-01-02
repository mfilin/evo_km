# Evolution CMS local Docker environment

Проект сайта КМ-ИНИЦИАТИВА на Evolution CMS CE 3.1.31. Репозиторий содержит
`src/.htaccess`, конфигурацию подключения к БД через переменные окружения,
миграции БД и идемпотентные сиды проекта в `src/core/custom/install/`.
Поэтому чистый клон разворачивается без старого тома БД и ручной настройки
в админке.

## Требования

- Docker Desktop с Docker Compose v2
- Git

## Первый запуск с чистого клона

1. Клонируйте репозиторий и перейдите в его корень:

   ```powershell
   git clone <URL-репозитория> evo_km_site
   cd evo_km_site
   ```

2. Создайте `.env` из примера и задайте свои пароли:

   ```powershell
   Copy-Item .env.example .env
   ```

   В `.env` обязательно замените `DB_PASSWORD`, `DB_ROOT_PASSWORD` и
   `CMS_ADMIN_PASSWORD`. Пароля администратора по умолчанию нет: без
   непустого `CMS_ADMIN_PASSWORD` установщик завершится с ошибкой. Остальные
   значения можно оставить по умолчанию: `APP_SOURCE_PATH=./src`,
   `DB_DATABASE=evo_km`, порты `8080/8081/8025`.

3. Соберите образ и поднимите контейнеры:

   ```powershell
   docker compose build
   docker compose up -d
   docker compose ps
   ```

   При первом старте web-entrypoint автоматически:

   - создаёт отсутствующие каталоги `core/storage/*`, `core/bootstrap/cache`
     и `assets/cache`;
   - от `www-data` выполняет `composer install --no-scripts`, если отсутствует
     `core/vendor/autoload.php`;
   - от `www-data` запускает установщик `core/custom/install/install.php --auto`;
   - выполняет 65 официальных install-миграций и миграцию таблицы PageBuilder;
   - загружает шаблоны, чанки, сниппеты, плагины, модули, роли, настройки и
     стартовый контент из `core/custom/install/data/project.json`;
   - создаёт администратора из переменных `CMS_ADMIN_*`, если пользователя
     ещё нет;
   - запускает Apache.

4. Дождитесь завершения установки и проверьте сайт:

   ```powershell
   docker compose logs -f web
   ```

   После строки `Evolution CMS project installation completed.` откройте
   http://localhost:8080 (должен вернуться HTTP 200). Вход в админку:
   http://localhost:8080/manager, логин и пароль — `CMS_ADMIN_USERNAME` и
   `CMS_ADMIN_PASSWORD` из `.env`.

## Повторный запуск и обновление данных

- Повторный `docker compose up -d` безопасен: при наличии `core/.install`
  установщик пропускает уже выполненную установку.
- Применить миграции и сиды проекта повторно (идемпотентный upsert):

  ```powershell
  docker compose run --rm cli /var/www/html/core/custom/install/install.php --force
  ```

- Сиды и миграции находятся в `src/core/custom/install/`; проектные данные —
  в `src/core/custom/install/data/project.json`.

## Локальные URL

- Сайт: http://localhost:8080
- Админка: http://localhost:8080/manager
- phpMyAdmin: http://localhost:8081
- Mailpit: http://localhost:8025

Для имени `evo-km.local` добавьте в hosts (от имени администратора):

```text
127.0.0.1 evo-km.local
```

и откройте http://evo-km.local:8080.

## Composer и Artisan

Запускайте Composer и Artisan внутри PHP-контейнера, а не на Windows.
Используйте сервис `cli` (работает от `www-data`, поэтому файлы кэша
получают правильного владельца) или явно указывайте `--user www-data`:

```powershell
# PHP / Artisan от www-data
docker compose run --rm cli -v
docker compose run --rm cli artisan cache:clear-full
docker compose run --rm cli artisan template-registry:generate --format=all

# Composer от www-data
docker compose run --rm --entrypoint composer cli --version

# Для запущенного web-контейнера
docker compose exec --user www-data web php -v
docker compose exec --user www-data web php artisan cache:clear-full
```

Не запускайте `docker compose exec web php artisan ...` от root: иначе в
`core/storage/bootstrap` появятся файлы, принадлежащие root (например
`sitePublishing.idx.php`), и сохранение настроек в админке сломается.

Хост БД внутри контейнеров — `db`, порт `3306`. Не используйте `localhost`
как хост БД внутри контейнера. Параметры БД передаются через переменные
`DB_*` из `.env`; конфигурация подключения лежит в
`src/core/custom/config/database/connections/default.php`.

## Примечания

- Данные MySQL хранятся в именованном томе Docker (`mysql_data`).
- `docker compose down` останавливает и удаляет контейнеры, но сохраняет том БД.
- Для полностью чистого локального перезапуска (удалить локальную БД и
  установить сайт заново) используйте `docker compose down -v`, затем снова
  `docker compose up -d`.
- Для изолированной проверки чистого клона можно задать отдельное имя проекта
  Compose (`docker compose -p <имя> ...`), чтобы не затрагивать рабочий том.
- Это локальная development-конфигурация. Перед production проверьте секреты,
  HTTPS, резервные копии, логи, права на файлы и стратегию развёртывания.
