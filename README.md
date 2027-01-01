# Evolution CMS local Docker environment

## Layout

- Docker configuration: `E:\dockers\evo_km_site`
- Application source: `D:\Projects\evo_km\src`

## First start (PowerShell)

1. Copy `.env.example` to `.env`.
2. Edit both database passwords in `.env`.
3. Ensure `D:\Projects\evo_km\src` exists.
4. From this directory run:

```powershell
docker compose config
docker compose build
docker compose up -d
docker compose ps
```

## Local URLs

- Apache: http://localhost:8080
- phpMyAdmin: http://localhost:8081
- Mailpit: http://localhost:8025

For the friendly hostname `evo-km.local`, add this line to the Windows hosts file
(as Administrator):

```text
127.0.0.1 evo-km.local
```

Then browse to http://evo-km.local:8080.

## Composer and database

Run Composer and Artisan inside the PHP container, not on Windows. Use the
`cli` service (runs as `www-data`, so generated cache files keep the correct
owner) or explicitly pass `--user www-data` to `exec`:

```powershell
# PHP / Artisan as www-data
docker compose run --rm cli -v
docker compose run --rm cli artisan cache:clear-full
docker compose run --rm cli artisan template-registry:generate --format=all

# Composer as www-data
docker compose run --rm --entrypoint composer cli --version

# Alternative for the running web container
docker compose exec --user www-data web php -v
docker compose exec --user www-data web php artisan cache:clear-full
```

Do not run `docker compose exec web php artisan ...` as root: it can create
root-owned files in `core/storage/bootstrap` (for example
`sitePublishing.idx.php`), which breaks settings saving in Manager.

Database host from the CMS container is `db`, port `3306`.
Do not use `localhost` as the database host inside the container.

## Notes

- MySQL data is persisted in the named Docker volume `mysql_data`.
- `docker compose down` stops and removes containers but keeps the database volume.
- `docker compose down -v` deletes the database volume. Do not use unless you intend to erase local DB data.
- This is a local development configuration. Before production, review secrets, HTTPS,
  backups, logging, file permissions, and deployment strategy.
