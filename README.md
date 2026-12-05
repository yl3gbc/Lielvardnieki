# Lielvardnieki

Lielvārdes Romas katoļu draudzes lapa (lielvardnieki.online). Laravel 13 + DuckDB, darbojas no Docker Hub attēla `yl3gbc/ylff-php-duckdb`. Statuss un darāmo saraksts: [STATUS.md](STATUS.md).

## Pirmā palaišana

```bash
cp .env.example .env                       # UID/GID: ieraksti savu (id -u un id -g)
cp laravel-app/.env.example laravel-app/.env
mkdir -p data

docker compose pull
docker compose run --rm php composer install      # vai composer update, ja nav composer.lock
docker compose run --rm php php artisan key:generate
docker compose run --rm php php artisan migrate --force
docker compose up -d
```

Ja attēlā nav `composer`:

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD/laravel-app:/app" composer:2 install --ignore-platform-reqs
```

Aizpildi S3 (`AWS_*`) mainīgos failā `laravel-app/.env`.

## DuckDB piezīmes

- DB fails: `data/lielvardnieki.duckdb` (nav gitā). Vienlaikus rakstīt var tikai viens process.
- Migrācijas un seed palaid, kad vietne apturēta: `docker compose stop php`, tad `docker compose run --rm php php artisan migrate`, tad `docker compose up -d`.
- Sesijas un kešs ir failos, rindas `sync`, tāpēc DuckDB glabā tikai saturu.
