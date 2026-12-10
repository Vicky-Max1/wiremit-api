# Wiremit Transfers API

A Laravel API for creating and managing USD transfers to a customer's saved recipients. It uses PostgreSQL and charges 3% of the transfer amount, with a USD 2 minimum fee.

## Stack

- PHP 8.5 and Laravel 13
- PostgreSQL 17
- Docker Compose
- PHPUnit

## Start with Docker

Copy `.env.example` to `.env`, install dependencies, and generate the Laravel key:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate

```

Set `DB_PASSWORD` in `.env`, then start the app:

```powershell
docker compose up --build
```

Compose starts PostgreSQL, runs migrations and sample seeding, then serves the API at `http://localhost:8000`.

Check the health endpoint:

```powershell
Invoke-RestMethod http://localhost:8000/health
```

Stop with `Ctrl+C` or `docker compose down`. The named PostgreSQL volume persists between restarts. Avoid `docker compose down -v` unless you intend to delete the database volume.

## API endpoints

| Method | Endpoint | Behavior |
| --- | --- | --- |
| `GET` | `/health` | Returns `{"status":"ok"}` when the database is reachable. |
| `POST` | `/transfers` | Creates a transfer for a customer and their saved recipient. |
| `GET` | `/transfers/{id}` | Returns one transfer or `404`. |
| `PATCH` | `/transfers/{id}/cancel` | Cancels a pending transfer; returns `409` if it is not pending. |
| `GET` | `/customers/{id}/transfers` | Lists transfers newest first; optional `?status=PENDING` filter. |

Example request body:

```json
{
  "customerId": 1,
  "recipientId": 1,
  "amount": "100.00"
}
```

The API calculates the fee and total. Amounts must be between USD 10 and USD 1,000. Invalid input returns `400`.

## Database files and reports

`schema.sql` describes the PostgreSQL schema. `queries.sql` contains the three required reports: old pending transfers, current-month amount and fee totals by customer, and customers with no transfers.

Run the reports against the Docker database from PowerShell:

```powershell
Get-Content .\queries.sql | docker compose exec -T db psql -U postgres -d wiremit_api
```

## Tests and CI

Run the automated tests locally:

```powershell
php artisan test --compact
```

Tests use in-memory SQLite. GitHub Actions runs them on pushes and pull requests.

## Decisions and assumptions

- Fee calculations use integer cents to avoid floating-point errors; the database stores amounts to two decimal places.
- A recipient must belong to the customer creating the transfer.
- This practical stores and manages transfer records; it does not integrate with a payment provider.
- Authentication was outside the requested scope.
- The implementation focuses on backend API behavior, database design, and automated tests.

## Next improvements

1. **Authentication and authorization:** Identify the caller and ensure they can only create, view, list, or cancel transfers belonging to their account. The practical API currently accepts customer IDs directly and has no authentication.
2. **Payment provider integration:** Submit transfers to a provider and update statuses from verified provider responses or webhooks. This implementation records transfer requests but does not move money.
3. **Idempotency and concurrency handling:** Prevent a retried create request from producing duplicate transfers, and safely handle cancellation requests that arrive at the same time as payment updates.
4. **Pagination and monitoring:** Paginate customer transfer history as records grow, and add structured logs and monitoring to help diagnose failures.