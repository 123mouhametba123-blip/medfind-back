# MediProxi — API Laravel (medfind-back)

Backend de **MediProxi**, une application de recherche de médicaments et de pharmacies de garde au Sénégal.
Développé en **PHP 8.2 / Laravel 12** avec authentification **Laravel Sanctum** et base **SQLite** (MySQL possible).

## Fonctionnalités

### Recherche publique
- `GET /api/search` : recherche par nom commercial ou générique (DCI), filtres `city`, `neighborhood`, `on_duty`, `latitude`/`longitude`, tri par prix puis par distance (formule de Haversine), pagination (20 résultats).
- `GET /api/medicines`, `GET /api/medicines/{medicine}`, `GET /api/medicines/{medicine}/availability`
- `GET /api/pharmacies`, `GET /api/pharmacies/{pharmacy}`
- `POST /api/reports` : signaler une information fausse (sans compte)

### Comptes et rôles (Sanctum)
Trois rôles définis dans `App\Models\User` : `patient`, `pharmacy`, `admin`.
- `POST /api/register`, `POST /api/login`, `GET /api/me`, `POST /api/logout`

### Espace pharmacie (`role:pharmacy`)
- `GET/PUT /api/pharmacy/profile`
- `GET/POST/DELETE /api/pharmacy/stocks` et `GET /api/pharmacy/stock-history`
- `GET/POST/DELETE /api/pharmacy/duty-periods` (périodes de garde)

### Espace administration (`role:admin`)
- `GET /api/admin/dashboard`
- `GET /api/admin/pharmacies`, `PATCH /api/admin/pharmacies/{pharmacy}/approve`, `.../suspend`
- `GET /api/admin/reports`, `PATCH /api/admin/reports/{report}/resolve`
- `POST/PUT/DELETE /api/admin/medicines`

Toutes les routes protégées attendent `Authorization: Bearer <jeton>`.
Seules les pharmacies validées (`is_approved = true`) avec `quantity > 0` apparaissent dans les résultats.

## Modèle de données
`User`, `Pharmacy`, `Medicine`, `Stock`, `StockHistory`, `DutyPeriod`, `Report` (migrations dans `database/migrations/`).

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
# API : http://localhost:8000/api/search?q=doliprane
```

Pour MySQL : renseigner `DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dans `.env`.

## Tests

```bash
php artisan test
```

## Stack
Laravel 12 · PHP 8.2 · Laravel Sanctum · Eloquent · SQLite/MySQL · PHPUnit · Pint
