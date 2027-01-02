# Document Tracking System - local testing Docker setup
# Folder: docker/test/

## What this is
A self-contained Docker image (PHP 8.5.12 + SQLite) for testing the app locally on Windows/macOS/Linux.
Nothing is installed on your Synology NAS — this runs on your own machine.

## Files
- `Dockerfile`        — PHP 8.5.12 FPM + Laravel extensions + Composer
- `start.sh`          — key:generate, migrate, db:seed, storage:link, then `php artisan serve :8000`
- `docker-compose.yml` — exposes port 8000, mounts source code for live editing

## Live editing (no rebuild needed)
The `docker-compose.yml` bind-mounts your project root into the container:

```
C:\Users\kamatis\Documents\dev\trackingsystem  ->  /app  (container)
```

Edit Blade, PHP, or CSS/JS on Windows, refresh the browser at `http://localhost:8000`, and see changes immediately — no `docker compose build` needed.

## Why SQLite
`composer.json` / `.env.example` already default to SQLite (`DB_CONNECTION=sqlite`), so no MariaDB container is required for testing.

## Run it

```bash
# From the repo root
cd docker/test

# Build + start (first time pulls PHP image and runs composer install — takes a minute or two)
docker compose up --build

# Open in browser
# http://localhost:8000

# Edit code on Windows, then just refresh. No rebuild needed.
# To stop: Ctrl+C, then `docker compose down`
```

## Login
After the container starts, check `database/seeders` for default admin/staff credentials. To reset a password:

```bash
docker compose exec app php artisan tinker --execute="App\Models\User::where('username','Admin')->first()->update(['password'=>'your-new-password']);"
```

## Notes
- PHP version: 8.5.12 (matches the production `Dockerfile`; meets the `^8.2` minimum in `composer.json`).
- Named volumes (`dts-vendor`, `dts-storage`, `dts-bootstrap-cache`) keep Composer packages and SQLite data persistent across `docker compose down`/`up` cycles.
- This is separate from the production `docker/` folder used for your Synology DSM deployment.
- If you add new PHP packages via Composer, rebuild: `docker compose build && docker compose up` (the named vendor volume preserves previously installed packages).
