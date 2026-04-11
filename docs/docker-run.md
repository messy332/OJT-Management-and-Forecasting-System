# Docker Run Guide

This project runs as a single `app` container (`nginx + php-fpm + queue worker`) on host port `8000`.

## 1) Start Docker

Make sure Docker Desktop is running before executing commands.

## 2) Build the system into Docker (first time or after major changes)

From project root:

```bash
docker compose down --remove-orphans
docker compose build app
docker compose up -d
docker compose exec app php artisan migrate --force
```

Open:

```text
http://localhost:8000
```

## 3) Run the system (normal)

From project root:

```bash
docker compose up -d --build
docker compose exec app php artisan optimize:clear
```

Open:

```text
http://localhost:8000
```

## 4) Which command should I run?

| Situation | Command |
|---|---|
| You only want to start existing containers | `docker compose up -d` |
| You changed PHP/JS/CSS code and want Docker to use new code | `docker compose up -d --build` |
| You changed `Dockerfile`, `docker/nginx.conf`, or `docker/supervisord.conf` | `docker compose up -d --build` |
| You changed `.env` values used by Laravel config | `docker compose exec app php artisan optimize:clear` then `docker compose restart app` |
| You have stale containers/weird state | `docker compose down --remove-orphans` then `docker compose up -d --build` |

## 5) Health checks

```bash
docker compose ps
docker compose logs --tail=100 app
docker compose exec app sh -lc "curl -sS -o /dev/null -w '%{http_code} %{time_total}\n' http://127.0.0.1/"
docker compose exec app php artisan migrate:status
docker compose exec app php artisan queue:monitor default --max=100000
```

Expected:
- container status is `Up`
- logs show `nginx`, `php-fpm`, and `queue` in `RUNNING` state
- curl returns `200 ...`
- queue monitor returns `OK`

## 6) Stop / restart

```bash
docker compose down
docker compose up -d
```

## 7) Full clean rerun (if stale containers or weird state)

```bash
docker compose down --remove-orphans
docker compose up -d --build
```

## 8) Run migrations manually

```bash
docker compose exec app php artisan migrate --force
```

## 9) Useful troubleshooting

### 504 Gateway Time-out

Check:

```bash
docker compose logs --tail=200 app
docker compose exec app sh -lc "tail -n 200 /var/log/nginx/error.log"
docker compose exec app sh -lc "tail -n 200 /var/www/html/storage/logs/laravel.log"
```

### Queue worker exits

Run:

```bash
docker compose exec app php artisan migrate --force
docker compose restart app
```

### Rebuild after dependency/config changes

```bash
docker compose up -d --build app
```

## 10) Render deployment references

- https://render.com/docs/deploy-php-laravel-docker
- https://render.com/docs/background-workers
- https://render.com/docs/health-checks
- https://render.com/docs/disks
- https://render.com/docs/deploys/
