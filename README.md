# Brainventory BE

Laravel 13 API backend for the [brainventory](../personal/brainventory) Angular frontend.
Replaces the NestJS `brainventory-api`. Target DB: **MySQL** (legacy source: universe-aims Yii2 ERP).

## Stack

- PHP 8.4 / Laravel 13
- Sanctum token auth
- MySQL 8 (docker-compose provided)

## Setup

```bash
composer install
cp .env.example .env && php artisan key:generate
docker compose up -d          # MySQL 8.4 on :3306 (db: brainventory)
php artisan migrate
php artisan serve --port=3000 # FE dev env expects http://localhost:3000/api
```

Open `http://localhost:3000/` for the module/route index page.

## Structure

```
app/
├── Http/
│   ├── Controllers/Api/V1/
│   │   ├── ApiController.php          # base: ok()/paginated()/notImplemented()
│   │   ├── CrudStubController.php     # shared REST stub for pending modules
│   │   ├── Auth/AuthController.php    # register/login/logout/refresh/me/passwords (WORKING)
│   │   ├── Stockcard/                 # Stockcard, Prices, Uoms, Subfields
│   │   ├── Coa/CoaController.php      # chart of accounts + /tree
│   │   ├── Codegen/CodegenController.php  # document numbering (legacy: docprefix/transnum)
│   │   ├── Masterfile/                # Customer, Supplier, Warehouse
│   │   ├── Transaction/               # PO, RO, SO, SalesJournal (+post/unpost)
│   │   └── Dashboard/DashboardController.php
│   ├── Requests/Api/V1/               # FormRequests (add per module)
│   └── Resources/Api/V1/              # API Resources (add per module)
├── Models/                            # Eloquent models (add after SQL analysis)
└── Services/                          # domain services (posting, stock costing, ledger)
database/
├── legacy/                            # drop the universe-aims SQL dump here for analysis
└── migrations/
routes/
├── api.php                            # /api/v1/* — mirrors FE service contracts
└── web.php                            # / — module + route index page
```

## API contract

Mirrors the Angular core services exactly (`src/app/core/*-api.service.ts`):

| FE service | Base URL |
|---|---|
| StockcardApiService | `/api/v1/stockcard` (+ `/barcode/{code}`, `/{id}/prices/{id}`, `/{id}/uoms/{id}`) |
| SubfieldApiService | `/api/v1/stockcard/subfields/{type}` — types: brand, model, class, location, size, category, group |
| CoaApiService | `/api/v1/coa` (+ `/tree`) |
| CodegenApiService | `/api/v1/codegen` (`/config`, `/config/{module}`, `/generate`) |
| (planned) | customers, suppliers, warehouses, purchase-orders, receiving-orders, sales-orders, sales-journals (+ `/{id}/post`, `/{id}/unpost`), dashboard/summary |

Responses: `{ "data": ... }`; lists: `{ "data": [...], "meta": { total, page, pageSize } }`.
Stubs return **501** until the legacy SQL dump (tables, stored procedures, triggers) is analyzed.

## Next steps

1. Drop legacy SQL dump into `database/legacy/` — analyze tables, stored procs, triggers.
2. Generate migrations + Eloquent models from the agreed schema.
3. Implement Stockcard + Subfields + COA + Codegen to parity with the NestJS API.
4. Wire `auth:sanctum` middleware onto the open route groups in `routes/api.php`.
5. Masterfiles, then transactions (posting logic into `app/Services/`).
