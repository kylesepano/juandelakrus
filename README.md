# Juan de la Krus

Juan de la Krus is a Laravel 12 + React browser RPG inspired by Filipino folklore, barangay fantasy locations, and respectful light-versus-darkness themes.

## Requirements

- PHP 8.2+
- Composer
- Node 24+
- PostgreSQL 14+
- PHP PostgreSQL extensions enabled: `pdo_pgsql` and `pgsql`

This project is PostgreSQL-first. It does not use SQLite or MySQL for application data.

## Setup

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan game:assets
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000`.

## PostgreSQL

Create a local database named `juan_de_la_krus`, then set:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=juan_de_la_krus
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

On XAMPP PHP, enable these lines in `php.ini` if migrations report `could not find driver`:

```ini
extension=pdo_pgsql
extension=pgsql
```

## Seed Accounts

- Player: `juan@example.com` / `password`
- Admin: `admin@example.com` / `password`

## Assets

Generated placeholders live in `public/assets`:

- `characters`, `enemies`, `npc`
- `icons`, `equipment`, `skills`
- `maps`, `ui`, `effects`, `audio`, `logo`

Regenerate them with:

```bash
php artisan game:assets
```

`ASSET_PROMPTS.md` contains replacement prompts for future AI art production.

## API

- `GET /api/game`
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/player`
- `POST /api/battles`
- `POST /api/battles/{battle}/act`
- `POST /api/quests/{quest}/accept`
- `POST /api/quests/{quest}/complete`
- `POST /api/shop/buy`
- `GET|POST|PATCH|DELETE /api/admin/{type}`
