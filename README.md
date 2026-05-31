# ABRA ↔ Xchange Integration Service

Automated purchase of software licenses: connects the **ABRA** ERP (REST API) with the **Xchange** distribution platform (SOAP).

The service runs in the background (cron / console), monitors stock cards marked for Xchange, and when stock goes negative it creates an issued purchase order, buys a license key, and writes the serial number to a goods receipt in ABRA.

## What this project does

1. Finds stock cards flagged for Xchange with a negative real quantity.
2. Verifies the paid received order.
3. Creates an **issued purchase order** in ABRA.
4. Via Xchange API: reserve → finalize → **serial number (license)**.
5. Creates a **goods receipt** and adds purchased keys to the stock batch.

Detailed process diagram: [docs/PROCESS.md](docs/PROCESS.md).

## Technology

| Layer | Stack |
|--------|--------|
| Framework | [Nette](https://nette.org) 2.4, Latte, Tracy |
| ERP | ABRA Gen (`kaczmi/abragen-web-api-wrapper`) |
| Licenses | Xchange B2B (PHP `SoapClient`) |
| CLI / cron | Kdyby Console (`app:check-xchange`) |
| Runtime | PHP 7.4+, ext-soap |
| Container | Docker (Apache + cron) |

## Project structure

```
app/
  cron/           # Console commands
  services/       # Workflow orchestration
  models/         # ABRA – stock, orders, receipts
  models/xchange/ # SOAP client – ping, reserve, finalize, void
  config/         # NEON configuration
docs/             # Process documentation
tests/            # Nette Tester
docker/           # Dockerfile
www/              # Document root
```

## Installation

### Requirements

- PHP 7.4+ with the `soap` extension
- [Composer](https://getcomposer.org/)
- Access to ABRA API and Xchange
- Package `kaczmi/abragen-web-api-wrapper` (Composer, see `auth.json`)

```bash
composer install
cp app/config/config.local.neon.dist app/config/config.local.neon

mkdir -p temp log
chmod 777 temp log
```

### Configuration

File `app/config/config.local.neon` (in `.gitignore`), template: `app/config/config.local.neon.dist`.

| Section | Description |
|-------|--------|
| `abraConnection` | ABRA API host, database, user, password |
| `xchangeConnection` | WSDL URL, Xchange user, password |
| `cc` | Card details for prepayment products (optional) |

Sample configs for test/production: `config.local.neon.test`, `config.local.neon.prod`.

## Running

### Docker

```bash
docker compose up -d --build
```

Application: **http://localhost:8380**

Cron in the container runs `app:check-xchange` every 30 minutes (`docker/Dockerfile`).

### Locally (PHP built-in server)

```bash
php -S localhost:8000 -t www
```

### Console commands

```bash
php www/index.php app:check-xchange
php www/index.php app:test-xchange-api
php www/index.php app:test-xchange-api 1172-101
```

In Docker:

```bash
docker compose exec webserver php /var/www/html/www/index.php app:check-xchange
```

## Code quality

```bash
composer cs        # PHPCS
composer cs-fix    # PHPCBF
composer phpstan   # PHPStan (level 5)
composer test              # unit tests (no API)
composer test:integration  # integration tests (require config.local.neon + Xchange)
composer check             # cs + phpstan + unit tests
```

Unit tests: `tests/Unit/` (ping parsing, order rules, stock, exceptions).

Integration tests (optional):

```bash
INTEGRATION_TESTS=1 composer test:integration
```

Configuration: `phpcs.xml`, `phpstan.neon`, script `./codefix.sh`.

## Web interface

| URL | Description |
|-----|--------|
| `/` | Service overview |
| `/health` | Health check (Xchange ping) |
| `/homepage/health` | Health check (alias) |

## Architecture

- **Models** (`app/models/`, `app/models/xchange/`) – ABRA REST and Xchange SOAP calls
- **Service** `XchangeFulfillmentService` – workflow orchestration
- **Cron** `CheckXchangeCommand` – periodic service execution
- **DI** – `app/config/config.neon`

## Security

- Do not commit `app/config/config.local.neon`.
- Disable Tracy debug in production (`setDebugMode(false)` in `bootstrap.php`).
