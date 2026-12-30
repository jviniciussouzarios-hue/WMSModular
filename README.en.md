# WMSModular

**A modular warehouse management system focused on FEFO, inventory visibility and shelf-life management.**

[Português (Brasil)](README.md) · [Roadmap](ROADMAP.md) · [Contributing](CONTRIBUTING.md) · [Security](SECURITY.md) · [MIT License](LICENSE)

## Mission

WMSModular is a Brazilian-developed, self-hosted Warehouse Management System (WMS) inspired by real logistics challenges. It combines batch-level inventory control, warehouse locations, expiration monitoring and financial visibility in an adaptable codebase.

Its mission is to make enterprise-oriented warehouse capabilities more accessible to independent developers, students, and small and medium-sized operations, especially in Brazil and Latin America. The project is an evolving foundation rather than a claim of market leadership or widespread adoption.

## Documented operational data

The project's historical Kardex ALMOX import (April 2026 reporting period) recorded:

| Documented metric | Result |
|---|---:|
| Source spreadsheet rows | ~118,000 |
| Unique products | 11,787 |
| Batches with positive balance | 11,836 |
| Physical stock | 96,383,997 units |
| Inventory value | BRL 41,286,762.83 |
| Monthly cost records (5 months) | 14,452 |
| Warehouse locations | 53 |

These figures describe a previously documented import, not download counts, active users, commercial adoption or a performance benchmark. They were not independently reprocessed in this update.

## Existing capabilities

- FEFO (First Expired, First Out) ordering for released batches and available-balance calculations.
- Batch, product, warehouse location, reservation, commitment and blocked-stock management.
- Interactive shelf-life Gantt and expiration windows (7, 30, 90, 180 and 365 days).
- Operational dashboards for inventory valuation, expiration risk, stockouts, and stock movement.
- Kardex XLSX import with monthly cost and balance history.
- User accounts, role levels, bcrypt authentication, CSRF protections and an audit log.
- Responsive Portuguese-language web interface, light/dark themes, and Canvas charts.

![WMSModular architecture](docs/images/architecture.png)

## Visual demonstration

![Fictional shelf-life analysis](docs/images/shelf-life-demo.png)

The [static dashboard preview](docs/demo/index.html) is based on the existing design system and uses exclusively fictional figures. Clone or download the repository and open the file in a browser. It is an illustrative preview, not a screenshot of a running PHP deployment or a live operational system.

## Technology

| Layer | Stack |
|---|---|
| Application | PHP 8.2+, custom MVC |
| Database | MySQL-compatible relational database, PDO |
| Interface | HTML5, CSS3, Vanilla JavaScript, Canvas |
| Import | Python 3, openpyxl, python-dateutil |

## Local setup

Requirements: PHP 8.2+ with PDO MySQL, an Apache-compatible local web setup and a MySQL-compatible database. The legacy migrations use `ADD COLUMN IF NOT EXISTS`; use a database supporting it or adapt the migration SQL. Full end-to-end setup still needs a clean-environment integration test.

1. Clone the repository to a web-server directory accessible as `/WMSModular/`.
2. Create an empty database and a dedicated database user. Copy `.env.example` to `.env` and set credentials and a random application secret.
3. Apply migrations and configure your administrator:

   ```bash
   mysql -u wms_user -p wms_demo < migration_paintflow.sql
   mysql -u wms_user -p wms_demo < migration_kardex_v2.sql
   mysql -u wms_user -p wms_demo < migration_historico_custo.sql
   php scripts/create_admin.php
   ```

4. Store the generated admin password securely and open `http://localhost/WMSModular/`. Existing active admins are unchanged unless you explicitly use `--rotate`.

### Try synthetic data

Use a **new, isolated demo database**. The generated workbook contains fictional records only and is compatible with the existing importer.

```bash
python -m pip install -r requirements.txt
python scripts/generate_demo_kardex.py
python importar_kardex.py examples/generated/kardex_demo.xlsx --report-date 2026-12-01 --output examples/generated/demo_import.sql
mysql -u wms_user -p wms_demo < examples/generated/demo_import.sql
mysql -u wms_user -p wms_demo < examples/demo_shelf_life.sql
python -m unittest discover -s tests -v
```

The optional final SQL enriches only synthetic batches with example expiry dates. The Python tests cover generation and SQL conversion, not database execution or PHP end-to-end behavior.

## How it works

The PHP router dispatches requests to controllers and models. Operational data is stored in relational tables. The Python importer converts a Kardex workbook into SQL for inspection before database import. Missing expiry dates use a sentinel date excluded from expiration alerts. For real import operations, back up your database, provide the correct reference date and review the generated SQL before execution.

## Development direction

See the [six-month roadmap](ROADMAP.md) for release gates, automated FEFO and transaction tests, secure deployment, import reconciliation, internationalized documentation, ERP integration, and future inventory forecasting research. These are objectives, not claims of implemented functionality.

## Data and licensing

The software and its documentation are distributed under the [MIT License](LICENSE). The maintainer has confirmed authorization to publish the historical Kardex workbook; publication does not automatically grant reuse rights over third-party data. Use the synthetic generator for public demos and development tests.

The project welcomes constructive issues and contributions; see [CONTRIBUTING.md](CONTRIBUTING.md).

Maintainer: **Jose Vinicius de Souza Rios**, Brazil.
