# WMSModular roadmap

This is a proposed six-month engineering direction, not a release promise. It is designed to support independent development and community participation. Phases depend on passing their acceptance gates.

## Current foundation

- Custom PHP MVC, relational persistence and web UI.
- Product, batch, location and movement modules; FEFO selection, stock alerts, shelf-life visualization and cost history.
- Kardex spreadsheet converter.
- Bilingual repository documentation, MIT licensing and synthetic import smoke tests.

## Month 1 — reproducible and secure foundations

- Document clean installation, supported database versions and rollback.
- Validate PHP/database migrations and CLI administrator initialization in temporary environments.
- Add CI checks for PHP syntax and Python tests; add a controlled integration environment.
- Review default credentials, role checks, CSRF and direct route access.
- Acceptance: a fresh demo installation is reproducible; no hardcoded active default password; existing databases are not reset.

## Month 2 — inventory correctness

- Test FEFO ordering, expired and blocked batches, reserved/committed stock and insufficient availability.
- Verify transaction rollback and concurrent movement consistency.
- Review duplicate SKU, batch and location constraints and import repeatability.
- Acceptance: inventory balance reconciles before and after each tested operation.

## Month 3 — robust import and operational evidence

- Add configurable mappings, schema validation, row-level error reporting and safe dry-run summaries.
- Validate historical cost aggregation, including the weighted-cost rule for multiple locations.
- Create reproducible synthetic datasets for different volumes and document performance with methodology.
- Acceptance: input, accepted records, rejected records and totals reconcile without making adoption or benchmark claims unsupported by evidence.

## Month 4 — operational usability

- Improve responsive layouts, keyboard accessibility, warehouse filters and shelf-life alert workflows.
- Explore barcode-assisted movements and exportable reports.
- Expand Portuguese and English onboarding and terminology.
- Acceptance: documented walkthrough of daily receiving, storage and outbound operations in an isolated test database.

## Month 5 — integration and extensibility

- Define versioned API contracts, authentication and input validation.
- Design ERP adapters, documented data exchange and integration tests.
- Acceptance: example integration runs with fictional data, access scopes and error handling.

## Month 6 — analytics and community readiness

- Prototype inventory risk and forecasting methods; evaluate against baseline metrics with uncertainty.
- Publish API examples, contribution guides, upgrade notes and release checklist.
- Gather feedback; prioritize issues by impact and evidence.
- Acceptance: independently reproducible demonstration and transparent test results.

## Beyond the initial roadmap

Investigate multi-site operations, picking optimization and capacity planning when the underlying inventory consistency and security foundations are validated.
